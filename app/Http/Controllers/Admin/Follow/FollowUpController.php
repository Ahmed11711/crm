<?php

namespace App\Http\Controllers\Admin\Follow;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    use ApiResponseTrait;

    /**
     * قائمة العملاء اللي حالتهم FOLLOW_UP، بغض النظر عن next_follow_up_date.
     * - الأدمن: بيشوف كل العملاء.
     * - المندوب: بيشوف عملاءه هو بس (assigned_to = المندوب).
     */
    public function index(Request $request): JsonResponse
    {
        $authUser = auth('api')->user();

        $query = Client::with('assignedTo:id,name')
            ->where('status', 'FOLLOW_UP');

        if ($authUser->role !== 'ADMIN') {
            $query->where('assigned_to', $authUser->id);
        }

        $clients = $query->latest('next_follow_up_date')->get()->map(function ($client) {
            return [
                'id' => $client->id,
                'name' => $client->name,
                'phone' => $client->phone,
                'status' => $client->status,
                'nextFollowUpDate' => $client->next_follow_up_date,
                'assignedTo' => $client->assigned_to,
                'assignedToName' => $client->assignedTo->name ?? null,
            ];
        });

        return $this->successResponse($clients, 'Follow-ups retrieved successfully');
    }
}
