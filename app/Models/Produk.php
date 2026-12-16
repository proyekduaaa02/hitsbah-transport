<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Produk extends Model
{
    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = ['id_kategori', 'nama', 'deskripsi', 'harga', 'stok', 'gambar'];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_produk', 'id_produk');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'id_produk', 'id_produk');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_produk', 'id_produk');
    }

    /** URL gambar produk, atau null jika belum ada (view menampilkan placeholder). */
    /** URL gambar produk, atau null jika belum ada. */
    public function getGambarUrlAttribute(): ?string
    {
        $gambar = trim((string) ($this->attributes['gambar'] ?? ''));

        if ($gambar === '') {
            return null;
        }

        // Ubah backslash Windows menjadi slash biasa.
        $gambar = str_replace('\\', '/', $gambar);

        // Jika gambar menggunakan URL eksternal, gunakan URL tersebut.
        if (filter_var($gambar, FILTER_VALIDATE_URL)) {
            return $gambar;
        }

        // Bersihkan path absolut Windows menjadi path relatif.
        if (preg_match('~storage/app/public/(.+)$~i', $gambar, $matches)) {
            $gambar = $matches[1];
        }

        // Hilangkan awalan folder jika masih ada.
        $gambar = preg_replace('~^(?:(?:public|storage)/)+~i', '', $gambar);

        $gambar = ltrim($gambar, '/');

        if ($gambar === '') {
            return null;
        }

        if (str_starts_with($gambar, 'images/')) {
            return asset($gambar);
        }

        return asset('storage/' . $gambar);
    }

    /** Rating rata-rata; memakai withAvg() bila tersedia agar tidak N+1. */
    public function getRatingRataAttribute(): float
    {
        $avg = $this->attributes['reviews_avg_rating'] ?? null;

        return round((float) ($avg ?? $this->reviews()->avg('rating')), 1);
    }

    public function getJumlahUlasanAttribute(): int
    {
        return (int) ($this->attributes['reviews_count'] ?? $this->reviews()->count());
    }

    public static function cachedCatalog(): Collection
    {
        $cached = Cache::get('public_products_catalog');
        if (! is_array($cached)) {
            Cache::forget('public_products_catalog');
            $cached = Cache::remember('public_products_catalog', 600, function (): array {
                return static::query()
                    ->with('kategori:id_kategori,nama')
                    ->withRating()
                    ->latest('id_produk')
                    ->get()
                    ->map(function (self $p): array {
                        $row = $p->getAttributes();
                        $row['kategori_data'] = $p->kategori ? $p->kategori->getAttributes() : null;

                        return $row;
                    })
                    ->all();
            });
        }

        $items = array_map(function (array $row): self {
            $kategoriData = $row['kategori_data'] ?? null;
            unset($row['kategori_data']);

            $model = new self;
            $model->setRawAttributes($row, true);
            $model->exists = true;

            if (is_array($kategoriData)) {
                $kat = new Kategori;
                $kat->setRawAttributes($kategoriData, true);
                $kat->exists = true;
                $model->setRelation('kategori', $kat);
            }

            return $model;
        }, $cached);

        return new Collection($items);
    }

    public static function clearCache(): void
    {
        Cache::forget('public_products_catalog');
        Cache::forget('public_home_data');
    }

    public function scopeWithRating(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating')->withCount('reviews');
    }

    public function scopeSearch(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, fn ($q) => $q->where('nama', 'like', "%{$kata}%"));
    }

    public function scopeUrut(Builder $query, ?string $urutan): Builder
    {
        return match ($urutan) {
            'harga_asc' => $query->orderBy('harga'),
            'harga_desc' => $query->orderByDesc('harga'),
            default => $query->latest('id_produk'),
        };
    }
}
