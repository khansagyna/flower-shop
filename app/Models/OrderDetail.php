<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];

    // RELASI: detail milik order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // RELASI: detail milik produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
