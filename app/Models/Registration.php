<?php

namespace App\Models;

use Database\Factories\RegistrationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    /** @use HasFactory<RegistrationFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'payment_proof',
        'payment_status',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'ticket_code',
        'status',
        'email_sent_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'email_sent_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    public function checkinLogs(): HasMany
    {
        return $this->hasMany(CheckinLog::class);
    }

    public function latestCheckInLog(): HasOne
    {
        return $this->hasOne(CheckinLog::class)->latestOfMany('scanned_at');
    }

    public function latestSuccessfulCheckInLog(): HasOne
    {
        return $this->hasOne(CheckinLog::class)
            ->ofMany(
                ['scanned_at' => 'max', 'id' => 'max'],
                fn (Builder $query) => $query->where('status', 'success'),
            );
    }
}
