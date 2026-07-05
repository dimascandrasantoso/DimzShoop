<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TopupProduct extends Model
{
    use HasFactory;

    protected $table = 'topup_products';

    protected $fillable = [
        'diamond_package',
        'price'
    ];
}