<?php

namespace App\Models;

use Database\Factories\CheckinLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckinLog extends Model
{
    /** @use HasFactory<CheckinLogFactory> */
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'scanner_link_id',
        'raw_code',
        'scanned_at',
        'status',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function scannerLink(): BelongsTo
    {
        return $this->belongsTo(ScannerLink::class);
    }
}
