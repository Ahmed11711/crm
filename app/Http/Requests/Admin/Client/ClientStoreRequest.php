<?php

namespace App\Http\Requests\Admin\Client;

use App\Http\Requests\BaseRequest\BaseRequest;

class ClientStoreRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            // بيانات العميل الأساسية
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:clients,phone',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',

            'category' => 'required|in:RESTAURANT,REAL_ESTATE,MEDICAL,BEAUTY_CLINIC,E_COMMERCE,RETAIL,FASHION,FOOD_BEVERAGE,TRAVEL,EDUCATION,CORPORATE,STARTUP,OTHER',
            'status' => 'sometimes|required|in:DEAD,NOT_INTERESTED,INTERESTED,FOLLOW_UP,MEETING,DEAL,PREPARING_PROPOSAL,PROPOSAL_SENT,NO_ANSWER',

            'source' => 'nullable|string|max:255',
            'campaign_name' => 'nullable|string|max:255',
            'interested_service' => 'nullable|string|max:255',

            'assigned_to' => 'nullable|integer|exists:users,id',

            'lead_next_action' => 'nullable|in:CALL,WHATSAPP,EMAIL,SEND_PROPOSAL,PREPARE_PROPOSAL,FOLLOW_UP,MEETING,RECONTACT,CLOSE_DEAL,NONE',

            // السوشيال ميديا (كائن واحد)
            'social_links' => 'nullable|array',
            'social_links.facebook' => 'nullable|string|max:255',
            'social_links.instagram' => 'nullable|string|max:255',
            'social_links.tiktok' => 'nullable|string|max:255',
            'social_links.linkedin' => 'nullable|string|max:255',
            'social_links.website' => 'nullable|string|max:255',
            'social_links.whatsapp' => 'nullable|string|max:255',
            'social_links.other' => 'nullable|string|max:255',

            // النوتس (مصفوفة نوتس ممكن تتبعت مع نفس الطلب)
            'notes' => 'nullable|array',
            'notes.*.text' => 'required_with:notes|string',
            'notes.*.next_action' => 'nullable|in:CALL,WHATSAPP,EMAIL,SEND_PROPOSAL,PREPARE_PROPOSAL,FOLLOW_UP,MEETING,RECONTACT,CLOSE_DEAL,NONE',

            // الدوكيومنتس (مصفوفة ملفات + بيانات موازية بنفس الترتيب)
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp|max:10240',
            'documents_categories' => 'nullable|array',
            'documents_categories.*' => 'in:PROPOSAL,CONTRACT,QUOTATION,PROOF,IMAGE,OTHER',
            'documents_notes' => 'nullable|array',
            'documents_notes.*' => 'nullable|string',
        ];
    }
}
