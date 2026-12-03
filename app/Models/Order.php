<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    public const PENDING = 'pending';
    public const PAID = 'paid';
    public const REJECTED = 'rejected';

    protected $fillable = [
        'reference', 'user_id', 'content_id', 'amount', 'currency', 'method', 'status',
        'payer_name', 'payer_phone', 'transaction_ref', 'receipt_path', 'notes',
        'admin_note', 'reviewed_by', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
