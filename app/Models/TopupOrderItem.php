<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopupOrderItem extends Model
{
    use HasFactory;

    protected $table = 'topup_order_items';

    protected $fillable = [
        'topup_order_id',
        'product_id',
        'topup_product_id',
        'quantity',
        'price_snapshot'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function topupProduct()
    {
        return $this->belongsTo(TopupProduct::class, 'topup_product_id');
    }

    public function getProductDisplayNameAttribute()
    {
        if ($this->product_id && $this->product) {
            return $this->product->name;
        }
        if ($this->topup_product_id && $this->topupProduct) {
            return $this->topupProduct->diamond_package;
        }
        return 'Diamond';
    }
}
