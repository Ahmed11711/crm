<?php

namespace App\Http\Resources\Admin\Client;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'whatsapp' => $this->whatsapp,
            'email' => $this->email,
            'companyName' => $this->company_name,
            'city' => $this->city,
            'category' => $this->category,
            'status' => $this->status,
            'source' => $this->source,
            'campaignName' => $this->campaign_name,
            'interestedService' => $this->interested_service,
            'assignedTo' => $this->assigned_to,
            'assignedToName' => $this->whenLoaded('assignedTo', fn() => $this->assignedTo?->name),
            'leadNextAction' => $this->lead_next_action,
            'lastContactDate' => $this->last_contact_date,
            'nextFollowUpDate' => $this->next_follow_up_date,
            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,

            'socialLinks' => $this->whenLoaded('socialLinks', function () {
                return $this->socialLinks ? [
                    'facebook' => $this->socialLinks->facebook,
                    'instagram' => $this->socialLinks->instagram,
                    'tiktok' => $this->socialLinks->tiktok,
                    'linkedin' => $this->socialLinks->linkedin,
                    'website' => $this->socialLinks->website,
                    'whatsapp' => $this->socialLinks->whatsapp,
                    'other' => $this->socialLinks->other,
                ] : null;
            }),

            'notes' => $this->whenLoaded('notes', fn() => $this->notes->map(fn($n) => [
                'id' => $n->id,
                'text' => $n->text,
                'userName' => $n->user?->name,
                'createdAt' => $n->created_at,
            ])),

            'attachments' => $this->whenLoaded('documents', fn() => $this->documents->map(fn($d) => [
                'id' => $d->id,
                'fileName' => $d->file_name,
                'fileType' => $d->file_type,
                'fileUrl' => $d->file_url,
                'fileSize' => $d->file_size,
                'category' => $d->category,
                'note' => $d->note,
                'uploadDate' => $d->created_at,
            ])),

            'activityTimeline' => $this->whenLoaded('activities', fn() => $this->activities
                ->sortByDesc('created_at')->values()->map(fn($a) => [
                    'id' => $a->id,
                    'actionType' => $a->action_type,
                    'actionTitle' => $a->action_title,
                    'description' => $a->description,
                    'oldStatus' => $a->old_status,
                    'status' => $a->new_status,
                    'salesAgentName' => $a->salesAgent?->name,
                    'date' => $a->created_at,
                ])),
        ];
    }
}
