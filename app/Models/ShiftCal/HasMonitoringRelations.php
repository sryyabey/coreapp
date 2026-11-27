<?php

namespace App\Models\ShiftCal;

use App\Models\App;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasMonitoringRelations
{
    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function proposer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposer_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'partner_user_id');
    }

    public function outbox(): BelongsTo
    {
        return $this->belongsTo(PushOutbox::class, 'outbox_id');
    }
}
