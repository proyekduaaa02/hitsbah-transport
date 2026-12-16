<?php

use App\Models\Produk;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('products:fix-images', function () {
    $mapping = [
        'sarung jok' => 'images/products/sarung-jok.webp',
        'karpet' => 'images/products/karpet-mobil.webp',
        'cover stir' => 'images/products/cover-stir.webp',
        'spoiler' => 'images/products/spoiler-belakang.webp',
        'mudguard' => 'images/products/karet-lumpur.webp',
        'karet lumpur' => 'images/products/karet-lumpur.webp',
        'talang air' => 'images/products/door-visor.webp',
        'door visor' => 'images/products/door-visor.webp',
        'head unit' => 'images/products/head-unit.webp',
        'kamera mundur' => 'images/products/kamera-mundur.webp',
        'dashcam' => 'images/products/dashcam.webp',
        'lampu utama' => 'images/products/lampu-led-h4.webp',
        'led h4' => 'images/products/lampu-led-h4.webp',
        'fog lamp' => 'images/products/fog-lamp-led.webp',
        'ambient light' => 'images/products/ambient-light.webp',
        'alarm' => 'images/products/alarm-mobil.webp',
        'sensor parkir' => 'images/products/sensor-parkir.webp',
        'kunci pengaman stir' => 'images/products/kunci-stir.webp',
        'steering lock' => 'images/products/kunci-stir.webp',
    ];

    $updated = 0;
    foreach (Produk::all() as $produk) {
        $name = Str::lower($produk->nama);
        foreach ($mapping as $keyword => $path) {
            if (Str::contains($name, $keyword)) {
                $produk->update(['gambar' => $path]);
                $updated++;
                $this->line("[{$produk->id_produk}] {$produk->nama} -> {$path}");
                break;
            }
        }
    }

    $this->info("Selesai: {$updated} produk diperbarui.");
})->purpose('Sinkronkan path gambar produk ke file WebP yang sesuai');
