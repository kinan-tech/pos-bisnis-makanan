<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'description',
        'user_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'stock_before' => 'integer',
        'stock_after' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeBadgeAttribute(): string
    {
        return match ($this->type) {
            'in' => '<span class="badge bg-success">Barang Masuk</span>',
            'sale' => '<span class="badge bg-danger">Penjualan</span>',
            'adjustment' => '<span class="badge bg-warning text-dark">Penyesuaian</span>',
            default => '<span class="badge bg-secondary">' . $this->type . '</span>',
        };
    }
}
