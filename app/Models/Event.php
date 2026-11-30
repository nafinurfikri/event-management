<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'event_date',
        'quota',
        'price',
        'payment_instructions',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'quota' => 'integer',
        'price' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $event): void {
            if (filled($event->slug)) {
                return;
            }

            $base = Str::slug($event->title) ?: 'event';
            $slug = $base;

            while (static::query()->where('slug', $slug)->exists()) {
                $slug = $base.'-'.Str::lower(Str::random(4));
            }

            $event->slug = $slug;
        });
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function activeRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)
            ->whereIn('payment_status', ['pending', 'approved'])
            ->where('status', '!=', 'cancelled');
    }

    public function scannerLinks(): HasMany
    {
        return $this->hasMany(ScannerLink::class);
    }
}
