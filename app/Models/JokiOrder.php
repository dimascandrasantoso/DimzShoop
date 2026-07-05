<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JokiOrder extends Model
{
    use HasFactory;

    protected $table = 'joki_orders';

    protected $fillable = [
        'user_id',
        'invoice_id',
        'moonton_email',
        'moonton_password',
        'login_via',
        'nickname_request_hero',
        'from_rank',
        'from_tier',
        'from_star',
        'to_rank',
        'to_tier',
        'to_star',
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
}
