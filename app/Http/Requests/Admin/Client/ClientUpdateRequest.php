<?php

namespace App\Http\Requests\Admin\Client;

use App\Http\Requests\BaseRequest\BaseRequest;
use App\Models\Client;
use Illuminate\Validation\Rule;

class ClientUpdateRequest extends BaseRequest
{
    public function rules(): array
    {
        $client = $this->route('client');

        $clientId = $client instanceof Client
            ? $client->id
            : $client;

        return [
            'name' => 'sometimes|required|string|max:255',

            'phone' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('clients', 'phone')->ignore($clientId),
            ],

            'whatsapp' => 'sometimes|nullable|string|max:20',
            'email' => 'sometimes|nullable|email|max:255',
            'company_name' => 'sometimes|nullable|string|max:255',
            'city' => 'sometimes|nullable|string|max:255',

            'category' => 'sometimes|required|in:RESTAURANT,REAL_ESTATE,MEDICAL,BEAUTY_CLINIC,E_COMMERCE,RETAIL,FASHION,FOOD_BEVERAGE,TRAVEL,EDUCATION,CORPORATE,STARTUP,OTHER',

            'status' => 'sometimes|required|in:DEAD,NOT_INTERESTED,INTERESTED,FOLLOW_UP,MEETING,DEAL,PREPARING_PROPOSAL,PROPOSAL_SENT,NO_ANSWER',

            'source' => 'sometimes|nullable|string|max:255',
            'campaign_name' => 'sometimes|nullable|string|max:255',
            'interested_service' => 'sometimes|nullable|string|max:255',

            'assigned_to' => 'sometimes|nullable|integer|exists:users,id',

            'lead_next_action' => 'sometimes|nullable|in:CALL,WHATSAPP,EMAIL,SEND_PROPOSAL,PREPARE_PROPOSAL,FOLLOW_UP,MEETING,RECONTACT,CLOSE_DEAL,NONE',

            // Social Links
            'social_links' => 'sometimes|nullable|array',
            'social_links.facebook' => 'nullable|string|max:255',
            'social_links.instagram' => 'nullable|string|max:255',
            'social_links.tiktok' => 'nullable|string|max:255',
            'social_links.linkedin' => 'nullable|string|max:255',
            'social_links.website' => 'nullable|string|max:255',
            'social_links.whatsapp' => 'nullable|string|max:255',
            'social_links.other' => 'nullable|string|max:255',

            // Notes
            'notes' => 'sometimes|nullable|array',
            'notes.*.text' => 'required_with:notes|string',
            'notes.*.next_action' => 'nullable|in:CALL,WHATSAPP,EMAIL,SEND_PROPOSAL,PREPARE_PROPOSAL,FOLLOW_UP,MEETING,RECONTACT,CLOSE_DEAL,NONE',

            // Documents
            'documents' => 'sometimes|nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp|max:10240',

            'documents_categories' => 'sometimes|nullable|array',
            'documents_categories.*' => 'in:PROPOSAL,CONTRACT,QUOTATION,PROOF,IMAGE,OTHER',

            'documents_notes' => 'sometimes|nullable|array',
            'documents_notes.*' => 'nullable|string',
        ];
    }
}
