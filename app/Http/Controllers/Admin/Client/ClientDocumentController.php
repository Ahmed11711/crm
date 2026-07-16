<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientActivity;
use App\Models\ClientDocument;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Storage;

class ClientDocumentController extends Controller
{
    use ApiResponseTrait;

    public function destroy($clientId, $documentId)
    {
        $document = ClientDocument::where('client_id', $clientId)->find($documentId);

        if (!$document) {
            return $this->errorResponse('Document not found', 404);
        }

        $path = str_replace(Storage::disk('public')->url(''), '', $document->file_url);
        Storage::disk('public')->delete($path);

        $document->delete();

        ClientActivity::create([
            'client_id' => $clientId,
            'action_type' => 'FILE_DELETED',
            'action_title' => 'تم حذف ملف',
            'sales_agent_id' => auth('api')->id(),
        ]);

        return $this->successResponse(null, 'Document deleted successfully');
    }
}
