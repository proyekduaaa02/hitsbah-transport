<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = ['nama', 'deskripsi'];

    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }

    public static function cachedList(): Collection
    {
        return Cache::remember(
            'kategori_list',
            3600,
            fn () => static::query()->orderBy('nama')->get()
        );
    }

    public static function cachedWithProductCount(): Collection
    {
        return Cache::remember(
            'kategori_with_count',
            3600,
            fn () => static::query()->withCount('produk')->orderBy('nama')->get()
        );
    }

    public static function clearCache(): void
    {
        Cache::forget('kategori_list');
        Cache::forget('kategori_with_count');
    }
}
