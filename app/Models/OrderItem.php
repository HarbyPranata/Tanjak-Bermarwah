<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    // Detail pesanan milik satu transaksi
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Detail pesanan terhubung ke satu produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
