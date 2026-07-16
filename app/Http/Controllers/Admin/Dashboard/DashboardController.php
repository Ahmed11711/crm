<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\NextAction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * GET /api/v1/admin/dashboard
     *
     * لو المستخدم AGENT: بيرجع بياناته هو بس (assigned_to = user id)
     * لو مش AGENT (Admin/Manager..): بيرجع كل البيانات
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $isAdmin = $user->role === 'ADMIN';
        $isAgent = !$isAdmin; // أي دور غير ADMIN بيتعامل معاه كـ "يشوف بياناته هو بس"

        $clientsBase = Client::query();
        if ($isAgent) {
            $clientsBase->where('assigned_to', $user->id);
        }

        $totalLeads = (clone $clientsBase)->count();

        $contactedLeads = (clone $clientsBase)
            ->whereNotIn('status', ['NO_ANSWER', 'DEAD'])
            ->count();

        $interestedLeads = (clone $clientsBase)->where('status', 'INTERESTED')->count();
        $followUps       = (clone $clientsBase)->where('status', 'FOLLOW_UP')->count();
        $closedWon       = (clone $clientsBase)->where('status', 'DEAL')->count();
        $closedLost      = (clone $clientsBase)->where('status', 'DEAD')->count();

        $conversionRate = $totalLeads === 0
            ? 0
            : (int) round(($closedWon / $totalLeads) * 100);

        // Today's pending actions
        $actionsQuery = NextAction::with(['client:id,name'])
            ->where('status', 'PENDING');

        if ($isAgent) {
            $actionsQuery->where('assigned_to', $user->id);
        }

        $todaysActions = $actionsQuery
            ->orderBy('date')
            ->orderBy('time')
            ->get()
            ->map(function (NextAction $action) {
                return [
                    'id'         => (string) $action->id,
                    'leadId'     => (string) $action->client_id,
                    'leadName'   => $action->client->name ?? null,
                    'assignedTo' => (string) $action->assigned_to,
                    'title'      => $action->title,
                    'type'       => $action->type,
                    'priority'   => $action->priority,
                    'status'     => $action->status,
                    'date'       => optional($action->date)->format('Y-m-d'),
                    'time'       => $action->time
                        ? Carbon::parse($action->time)->format('H:i')
                        : null,
                ];
            })
            ->values();

        return response()->json([
            'stats' => [
                'totalLeads'      => $totalLeads,
                'contactedLeads'  => $contactedLeads,
                'interestedLeads' => $interestedLeads,
                'followUps'       => $followUps,
                'closedWon'       => $closedWon,
                'closedLost'      => $closedLost,
                'conversionRate'  => $conversionRate,
            ],
            'todaysActions' => $todaysActions,
            'isAgent'       => $isAgent,
        ]);
    }
}
