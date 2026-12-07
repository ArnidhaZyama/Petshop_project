<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    protected $fillable = [
        'product_id',
        'batch_code',
        'stock_quantity',
        'expired_at',
        'received_at',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}