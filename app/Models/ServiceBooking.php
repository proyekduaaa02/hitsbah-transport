<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class ServiceBooking extends Model
{
    protected $table = 'services_booking';

    protected $primaryKey = 'id_services_booking';

    protected $fillable = ['id_user', 'id_order', 'id_services', 'jadwal_pemasangan', 'status_pemasangan', 'harga'];

    protected function casts(): array
    {
        return [
            'jadwal_pemasangan' => 'datetime',
            'harga' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'id_order', 'id_order');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(InstallationService::class, 'id_services', 'id_services');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(InstallationService::class, 'booking_services', 'id_booking', 'id_service')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function getServiceListAttribute(): Collection
    {
        $list = $this->services;
        if ($list->isNotEmpty()) {
            return $list;
        }

        return collect([$this->service])->filter()->values();
    }

    public function getServiceNamesAttribute(): string
    {
        $names = $this->service_list->pluck('nama')->filter()->implode(', ');

        return $names !== '' ? $names : 'Jasa Pemasangan';
    }

    public function getTotalDurasiMenitAttribute(): int
    {
        $sum = (int) $this->service_list->sum('durasi_pemasangan');

        return $sum > 0 ? $sum : 60;
    }

    public function getTotalDurasiLabelAttribute(): string
    {
        $menit = $this->total_durasi_menit;
        if ($menit < 60) {
            return $menit.' menit';
        }
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        return $sisa ? "{$jam} jam {$sisa} menit" : "{$jam} jam";
    }

    /** Booking yang masih memakai slot jadwal. */
    public function scopeMemakaiSlot(Builder $query): Builder
    {
        return $query->where('status_pemasangan', '!=', 'dibatalkan');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status_pemasangan', ['menunggu', 'dijadwalkan', 'diproses']);
    }
}
