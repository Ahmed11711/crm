<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientActivity extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['client_id', 'action_type', 'action_title', 'description', 'old_status', 'new_status', 'sales_agent_id', 'attachments'];

    protected $casts = ['attachments' => 'array'];

    public function salesAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_agent_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
