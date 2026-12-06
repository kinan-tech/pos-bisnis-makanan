<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'user_id',
        'table_number',
        'total_amount',
        'discount_amount',
        'payment_method',
        'paid_amount',
        'change_amount',
        'status',
        'kitchen_status',
        'note',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedPaidAttribute(): string
    {
        return 'Rp ' . number_format($this->paid_amount, 0, ',', '.');
    }

    public function getFormattedChangeAttribute(): string
    {
        return 'Rp ' . number_format($this->change_amount, 0, ',', '.');
    }

    public function getPaymentMethodBadgeAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => '<span class="badge bg-success">Tunai (Cash)</span>',
            'transfer' => '<span class="badge bg-primary">Transfer Bank</span>',
            'qris' => '<span style="display: inline-block; background-color: #ffc107; color: #000; padding: 4px 8px; border-radius: 4px; font-weight: bold;">QRIS</span>',
            'ewallet' => '<span class="badge bg-info text-dark">E-Wallet</span>',
            default => '<span class="badge bg-secondary">' . strtoupper($this->payment_method) . '</span>',
        };
    }
}
