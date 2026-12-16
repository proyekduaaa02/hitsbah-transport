<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class InstallationService extends Model
{
    protected $table = 'installation_services';

    protected $primaryKey = 'id_services';

    protected $fillable = ['nama', 'deskripsi', 'harga', 'durasi_pemasangan'];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'durasi_pemasangan' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(ServiceBooking::class, 'id_services', 'id_services');
    }

    public function multiBookings(): BelongsToMany
    {
        return $this->belongsToMany(ServiceBooking::class, 'booking_services', 'id_service', 'id_booking')
            ->withPivot('price')
            ->withTimestamps();
    }

    /** Contoh: "90 menit" atau "2 jam 30 menit" */
    public function getDurasiLabelAttribute(): string
    {
        $menit = $this->durasi_pemasangan;
        if ($menit < 60) {
            return $menit.' menit';
        }
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        return $sisa ? "{$jam} jam {$sisa} menit" : "{$jam} jam";
    }

    public static function cachedAll(): Collection
    {
        $cached = Cache::get('public_services_all');
        if (! is_array($cached)) {
            Cache::forget('public_services_all');
            $cached = Cache::remember(
                'public_services_all',
                600,
                fn (): array => static::query()->orderBy('harga')->get()->toArray()
            );
        }

        return static::hydrate($cached);
    }

    public static function clearCache(): void
    {
        Cache::forget('public_services_all');
        Cache::forget('public_home_data');
    }
}
