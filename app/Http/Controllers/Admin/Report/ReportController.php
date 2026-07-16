<?php

namespace App\Http\Controllers\Admin\Report;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientNote;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ApiResponseTrait;

    /**
     * أداء مندوبي المبيعات.
     * - الأدمن: بيشوف كل المندوبين.
     * - المندوب: بيشوف بياناته هو بس.
     *
     * الأرقام بتتحسب من جدول clients على أساس assigned_to + status الحالي،
     * ماعدا contactedToday اللي بيتحسب من last_contact_date بتاريخ اليوم
     * (أو التاريخ اللي جاي في ?date=YYYY-MM-DD).
     */
    public function performance(Request $request): JsonResponse
    {
        $date = $request->input('date', now()->toDateString());
        $authUser = auth('api')->user();

        $agentsQuery = User::where('role', 'SALES');
        if ($authUser->role !== 'ADMIN') {
            $agentsQuery->where('id', $authUser->id);
        }
        $agents = $agentsQuery->get(['id', 'name']);

        $result = $agents->map(function ($agent) use ($date) {
            $baseQuery = Client::where('assigned_to', $agent->id);

            return [
                'agentId' => $agent->id,
                'agentName' => $agent->name,
                'totalLeads' => (clone $baseQuery)->count(),
                'contactedToday' => (clone $baseQuery)->whereDate('last_contact_date', $date)->count(),
                'interested' => (clone $baseQuery)->where('status', 'INTERESTED')->count(),
                'noAnswer' => (clone $baseQuery)->where('status', 'NO_ANSWER')->count(),
                'followUps' => (clone $baseQuery)->where('status', 'FOLLOW_UP')->count(),
                'meetings' => (clone $baseQuery)->where('status', 'MEETING')->count(),
                'closedWon' => (clone $baseQuery)->where('status', 'DEAL')->count(),
                'preparingProposal' => (clone $baseQuery)->where('status', 'PREPARING_PROPOSAL')->count(),
                'proposalSent' => (clone $baseQuery)->where('status', 'PROPOSAL_SENT')->count(),
                'dead' => (clone $baseQuery)->where('status', 'DEAD')->count(),
                'notInterested' => (clone $baseQuery)->where('status', 'NOT_INTERESTED')->count(),
            ];
        });

        return $this->successResponse($result, 'Performance retrieved successfully');
    }

    /**
     * سجل الملاحظات المضافة في يوم معيّن (افتراضياً النهاردة).
     * - الأدمن: بيشوف كل الملاحظات.
     * - المندوب: بيشوف ملاحظاته هو بس (user_id = المندوب).
     */
    public function notesLog(Request $request): JsonResponse
    {
        $date = $request->input('date', now()->toDateString());
        $authUser = auth('api')->user();

        $query = ClientNote::with(['client:id,name', 'user:id,name'])
            ->whereDate('created_at', $date);

        if ($authUser->role !== 'ADMIN') {
            $query->where('user_id', $authUser->id);
        }

        $notes = $query->latest()->get()->map(function ($note) {
            return [
                'id' => $note->id,
                'clientId' => $note->client_id,
                'clientName' => $note->client->name ?? null,
                'userName' => $note->user->name ?? null,
                'text' => $note->text,
                'status' => $note->status,
                'createdAt' => $note->created_at,
            ];
        });

        return $this->successResponse($notes, 'Notes log retrieved successfully');
    }
}
