<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JokiProduct extends Model
{
    use HasFactory;

    protected $table = 'joki_products';

    protected $fillable = [
        'name',
        'price',
        'icon_class',
        'logo',
    ];

    public function getLogoUrlAttribute()
    {
        if (!$this->logo) {
            return null;
        }

        $path = $this->normalizePath($this->logo);

        if (Storage::disk('public')->exists($path)) {
            return url('/simg/' . $path);
        }

        $filename = basename($path);
        if ($filename !== $path) {
            foreach (['joki-logos', 'product-images', 'payment-proofs'] as $dir) {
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
