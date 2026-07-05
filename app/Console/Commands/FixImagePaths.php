<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FixImagePaths extends Command
{
    protected $signature = 'images:fix-paths';
    protected $description = 'Fix corrupted/absolute image paths in database';

    public function handle()
    {
        $this->info('Checking product images...');
        $fixed = 0;

        $products = DB::table('products')->whereNotNull('image')->get();
        foreach ($products as $p) {
            $original = $p->image;
            $cleaned = $this->cleanPath($original);
            if ($cleaned !== $original) {
                DB::table('products')->where('id', $p->id)->update(['image' => $cleaned]);
                $this->line("  Fixed product #{$p->id}: {$original} -> {$cleaned}");
                $fixed++;
            }
        }

        $joki = DB::table('joki_products')->whereNotNull('logo')->get();
        foreach ($joki as $j) {
            $original = $j->logo;
            $cleaned = $this->cleanPath($original);
            if ($cleaned !== $original) {
                DB::table('joki_products')->where('id', $j->id)->update(['logo' => $cleaned]);
                $this->line("  Fixed joki #{$j->id}: {$original} -> {$cleaned}");
                $fixed++;
            }
        }

        $orders = DB::table('topup_orders')->whereNotNull('payment_proof')->get();
        foreach ($orders as $o) {
            $original = $o->payment_proof;
            $cleaned = $this->cleanPath($original);
            if ($cleaned !== $original) {
                DB::table('topup_orders')->where('id', $o->id)->update(['payment_proof' => $cleaned]);
                $this->line("  Fixed topup_order #{$o->id}: {$original} -> {$cleaned}");
                $fixed++;
            }
        }

        $jokiOrders = DB::table('joki_orders')->whereNotNull('payment_proof')->get();
        foreach ($jokiOrders as $jo) {
            $original = $jo->payment_proof;
            $cleaned = $this->cleanPath($original);
            if ($cleaned !== $original) {
                DB::table('joki_orders')->where('id', $jo->id)->update(['payment_proof' => $cleaned]);
                $this->line("  Fixed joki_order #{$jo->id}: {$original} -> {$cleaned}");
                $fixed++;
            }
        }

        $this->newLine();
        if ($fixed > 0) {
            $this->info("Total {$fixed} path(s) fixed.");
        } else {
            $this->info('All paths are already correct. No fixes needed.');
        }

        return Command::SUCCESS;
    }

    private function cleanPath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#^[A-Za-z]:(/)?#', '', $path);
        $path = preg_replace('#^storage/app/public/#', '', $path);
        $path = preg_replace('#^public/storage/#', '', $path);
        $path = preg_replace('#^storage/#', '', $path);
        $path = preg_replace('#^public/#', '', $path);
        $path = ltrim($path, '/');
        return $path;
    }
}
