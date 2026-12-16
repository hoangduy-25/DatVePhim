<?php

namespace App\Models;

use App\Enums\RefundStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundRequest extends Model
{
    protected $fillable = [
        'booking_id',
        'user_id',
        'reason',
        'refund_amount',
        'status',
        'admin_note',
        'approved_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'refund_amount' => 'integer',
            'status' => RefundStatus::class,
            'processed_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
