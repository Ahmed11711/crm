<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientSocialLink extends Model
{
    protected $table = 'client_social_links';

    protected $fillable = ['client_id', 'facebook', 'instagram', 'tiktok', 'linkedin', 'website', 'whatsapp', 'other'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
