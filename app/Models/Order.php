<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'merchant_id',
        'delivery_date',
        'total_price',
        'status',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Customer yang memesan
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Merchant yang menerima pesanan
    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id');
    }

    // Item dalam order
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}