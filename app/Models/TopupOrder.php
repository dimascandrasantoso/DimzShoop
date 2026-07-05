<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopupOrder extends Model
{
    use HasFactory;

    protected $table = 'topup_orders';

    protected $fillable = [
        'user_id',
        'invoice_id',
        'user_id_game',
        'zone_id_game',
        'total_price',
        'payment_method',
        'status',
        'payment_proof',
        'confirmed_at',
        'rejection_reason',
        'is_hidden',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TopupOrderItem::class, 'topup_order_id');
    }
}