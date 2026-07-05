<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'description',
        'image',
        'status',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

        $path = $this->normalizePath($this->image);

        if (Storage::disk('public')->exists($path)) {
            return url('/simg/' . $path);
        }

        $filename = basename($path);
        if ($filename !== $path) {
            foreach (['product-images', 'joki-logos', 'payment-proofs'] as $dir) {
                $alt = $dir . '/' . $filename;
                if (Storage::disk('public')->exists($alt)) {
                    return url('/simg/' . $alt);
                }
            }
        }

        return url('/simg/' . $path);
    }

    private function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#^[A-Za-z]:/(/)?#', '', $path);
        $path = preg_replace('#^(/)?storage/app/public/#', '', $path);
        $path = preg_replace('#^(/)?public/storage/#', '', $path);
        $path = preg_replace('#^/+#', '', $path);
        return $path;
    }
}
