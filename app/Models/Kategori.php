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
        $cached = Cache::get('kategori_list');
        if (! is_array($cached)) {
            Cache::forget('kategori_list');
            $cached = Cache::remember(
                'kategori_list',
                600,
                fn (): array => static::query()->orderBy('nama')->get()->toArray()
            );
        }

        return static::hydrate($cached);
    }

    public static function cachedWithProductCount(): Collection
    {
        $cached = Cache::get('kategori_with_count');
        if (! is_array($cached)) {
            Cache::forget('kategori_with_count');
            $cached = Cache::remember(
                'kategori_with_count',
                600,
                fn (): array => static::query()->withCount('produk')->orderBy('nama')->get()->toArray()
            );
        }

        return static::hydrate($cached);
    }

    public static function clearCache(): void
    {
        Cache::forget('kategori_list');
        Cache::forget('kategori_with_count');
        Cache::forget('public_home_data');
    }
}
