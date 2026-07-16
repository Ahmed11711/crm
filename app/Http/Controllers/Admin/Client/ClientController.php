<?php

namespace App\Http\Controllers\Admin\Client;

use App\Repositories\Client\ClientRepositoryInterface;
use App\Http\Controllers\BaseController\BaseController;
use App\Http\Requests\Admin\Client\ClientStoreRequest;
use App\Http\Requests\Admin\Client\ClientUpdateRequest;
use App\Http\Resources\Admin\Client\ClientResource;
use App\Models\ClientActivity;
use App\Models\ClientDocument;
use App\Models\ClientNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientController extends BaseController
{
    public function __construct(ClientRepositoryInterface $repository)
    {
        parent::__construct();

        $this->initService(
            repository: $repository,
            collectionName: 'Client'
        );
        $this->withRelationships = ['assignedTo', 'socialLinks', 'notes.user', 'documents', 'activities.salesAgent'];

        $this->storeRequestClass = ClientStoreRequest::class;
        $this->updateRequestClass = ClientUpdateRequest::class;
        $this->resourceClass = ClientResource::class;
    }

    /**
     * قبل إنشاء العميل: نشيل من الـ payload أي مفاتيح مش أعمدة حقيقية
     * في جدول clients (زي notes/documents/social_links) عشان الـ
     * Client::create() ميحاولش يكتبهم في الجدول الغلط.
     */
    protected function beforeStore(array $data, Request $request): array
    {
        return $this->stripNonColumnFields($data);
    }

    /**
     * نحفظ حالة العميل قبل التعديل عشان نستخدمها بعدين في afterUpdate
     * (BaseController مبيبعتش الحالة القديمة بشكل منفصل)، وكمان ننضّف
     * الـ payload من نفس المفاتيح اللي مش أعمدة في جدول clients.
     */
    protected function beforeUpdate(array $data, $existingRecord, Request $request): array
    {
        $request->attributes->set('old_status', $existingRecord->status);
        $request->attributes->set('old_assigned_to', $existingRecord->assigned_to);

        return $this->stripNonColumnFields($data);
    }

    /**
     * السوشيال لينكس/النوتس/الدوكيومنتس ليها جداول منفصلة (client_social_links،
     * client_notes، client_documents) وبتتعالج في afterStore/afterUpdate عن طريق
     * العلاقات، مش أعمدة على جدول clients نفسه. لازم نشيلهم من الـ array قبل
     * ما توصل لـ $record->create()/update() وإلا الـ SQL هتفشل بـ
     * "Unknown column" لأن العمود ده مش موجود في جدول clients أصلاً.
     */
    private function stripNonColumnFields(array $data): array
    {
        unset(
            $data['social_links'],
            $data['notes'],
            $data['documents'],
            $data['documents_categories'],
            $data['documents_notes'],
        );

        return $data;
    }

    /**
     * بعد إنشاء العميل: نسجل السوشيال لينكس + النوتس + الدوكيومنتس
     * اللي جم مع نفس الـ request، وكمان أول سطر في التايم لاين.
     */
    protected function afterStore($record, Request $request): void
    {
        ClientActivity::create([
            'client_id' => $record->id,
            'action_type' => 'LEAD_CREATED',
            'action_title' => 'تم إنشاء العميل',
            'sales_agent_id' => auth('api')->id(),
            'new_status' => $record->status,
        ]);

        if ($record->assigned_to) {
            ClientActivity::create([
                'client_id' => $record->id,
                'action_type' => 'CLIENT_ASSIGNED',
                'action_title' => 'تم تعيين العميل لمندوب مبيعات',
                'sales_agent_id' => auth('api')->id(),
            ]);
        }

        $this->syncSocialLinks($record, $request);
        $this->storeNotes($record, $request);
        $this->storeDocuments($record, $request);
    }

    /**
     * بعد تعديل العميل: نحدّث السوشيال لينكس، نضيف أي نوتس/دوكيومنتس جداد،
     * ونسجل في التايم لاين لو الحالة أو المسؤول اتغيروا.
     */
    protected function afterUpdate($updatedRecord, $oldRecord, Request $request): void
    {
        $oldStatus = $request->attributes->get('old_status');
        $oldAssignedTo = $request->attributes->get('old_assigned_to');

        if ($request->has('status') && $oldStatus !== $updatedRecord->status) {
            ClientActivity::create([
                'client_id' => $updatedRecord->id,
                'action_type' => 'STATUS_CHANGED',
                'action_title' => 'تم تغيير حالة العميل',
                'old_status' => $oldStatus,
                'new_status' => $updatedRecord->status,
                'sales_agent_id' => auth('api')->id(),
            ]);
        }

        if ($request->has('assigned_to') && $oldAssignedTo !== $updatedRecord->assigned_to) {
            ClientActivity::create([
                'client_id' => $updatedRecord->id,
                'action_type' => 'CLIENT_REASSIGNED',
                'action_title' => 'تم إعادة تعيين العميل',
                'sales_agent_id' => auth('api')->id(),
            ]);
        }

        $this->syncSocialLinks($updatedRecord, $request);
        $this->storeNotes($updatedRecord, $request);
        $this->storeDocuments($updatedRecord, $request);
    }

    /**
     * إنشاء أو تحديث السوشيال لينكس بتاعة العميل (علاقة واحد لواحد).
     */
    private function syncSocialLinks($client, Request $request): void
    {
        if (!$request->has('social_links')) {
            return;
        }

        $links = collect($request->input('social_links', []))
            ->map(fn($value) => $this->normalizeUrl($value))
            ->toArray();

        $client->socialLinks()->updateOrCreate(
            ['client_id' => $client->id],
            $links
        );

        ClientActivity::create([
            'client_id' => $client->id,
            'action_type' => 'SOCIAL_LINKS_UPDATED',
            'action_title' => 'تم تحديث روابط السوشيال ميديا',
            'sales_agent_id' => auth('api')->id(),
        ]);
    }

    /**
     * إضافة أي نوتس جديدة اتبعتت مع الـ request.
     */
    private function storeNotes($client, Request $request): void
    {
        $notes = $request->input('notes', []);
        if (empty($notes)) {
            return;
        }

        foreach ($notes as $noteData) {
            ClientNote::create([
                'client_id' => $client->id,
                'user_id' => auth('api')->id(),
                'text' => $noteData['text'],
                'status' => $client->status,
                'next_action' => $noteData['next_action'] ?? null,
            ]);

            ClientActivity::create([
                'client_id' => $client->id,
                'action_type' => 'NOTE_ADDED',
                'action_title' => 'تمت إضافة ملاحظة',
                'sales_agent_id' => auth('api')->id(),
            ]);
        }

        $client->update(['last_contact_date' => now()]);
    }

    /**
     * رفع أي دوكيومنتس جديدة اتبعتت مع الـ request.
     * الشكل المتوقع: documents[] (ملفات) + documents_categories[] + documents_notes[] بنفس الترتيب.
     */
    private function storeDocuments($client, Request $request): void
    {
        $files = $request->file('documents', []);
        if (empty($files)) {
            return;
        }

        $categories = $request->input('documents_categories', []);
        $notes = $request->input('documents_notes', []);

        foreach ($files as $index => $file) {
            $filename = time() . '_' . Str::random(6) . '_' . $file->getClientOriginalName();
            $path = $file->storeAs("uploads/clients/{$client->id}", $filename, 'public');

            ClientDocument::create([
                'client_id' => $client->id,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getClientMimeType(),
                'file_url' => Storage::disk('public')->url($path),
                'file_size' => $file->getSize(),
                'uploaded_by' => auth('api')->id(),
                'category' => $categories[$index] ?? 'OTHER',
                'note' => $notes[$index] ?? null,
            ]);

            ClientActivity::create([
                'client_id' => $client->id,
                'action_type' => 'FILE_UPLOADED',
                'action_title' => 'تم رفع ملف',
                'sales_agent_id' => auth('api')->id(),
            ]);
        }
    }

    /**
     * إضافة https:// تلقائيًا لو مفقودة، زي ما مطلوب في التوثيق.
     */
    private function normalizeUrl(?string $value): ?string
    {
        if (empty($value)) {
            return $value;
        }

        if (!Str::startsWith($value, ['http://', 'https://'])) {
            return 'https://' . $value;
        }

        return $value;
    }
}
