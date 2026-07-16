<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'whatsapp',
        'email',
        'company_name',
        'city',
        'category',
        'status',
        'source',
        'campaign_name',
        'interested_service',
        'assigned_to',
        'lead_next_action',
        'last_contact_date',
        'next_follow_up_date',
    ];

    protected $casts = [
        'last_contact_date' => 'datetime',
        'next_follow_up_date' => 'datetime',
    ];

    public array $searchable = ['name', 'phone', 'company_name'];
    public array $filterable = ['category', 'status', 'lead_next_action', 'assigned_to'];
    public array $allowedFields = ['id', 'name', 'phone', 'whatsapp', 'email', 'company_name', 'city', 'category', 'status', 'source', 'campaign_name', 'interested_service', 'assigned_to', 'lead_next_action', 'last_contact_date', 'next_follow_up_date', 'created_at', 'updated_at'];

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function socialLinks(): HasOne
    {
        return $this->hasOne(ClientSocialLink::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ClientNote::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ClientDocument::class)->latest();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ClientActivity::class)->latest();
    }
}
