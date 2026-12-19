<?php

namespace App\Models;

use App\Notifications\ResetPasswordIndonesian;
use App\Notifications\VerifyEmailIndonesia;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements MustVerifyEmailContract
{
    use HasFactory, Notifiable, MustVerifyEmail;

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SUPER_ADMIN = 'super_admin';

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    /** `role` sengaja tidak masuk $fillable (mass assignment protection). */
    protected $fillable = ['nama', 'email', 'avatar', 'password', 'alamat'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
        ];
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordIndonesian($token));
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailIndonesia());
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class, 'id_user', 'id_user');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'id_user', 'id_user');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'id_user', 'id_user');
    }

    public function serviceBookings(): HasMany
    {
        return $this->hasMany(ServiceBooking::class, 'id_user', 'id_user');
    }

    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class, 'user_id', 'id_user');
    }

    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Admin',
            default => 'Pelanggan',
        };
    }

    public function dashboardUrl(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => route('superadmin.dashboard'),
            self::ROLE_ADMIN => route('admin.dashboard'),
            default => route('user.dashboard'),
        };
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        if (str_starts_with($this->avatar, 'data:image') || str_starts_with($this->avatar, 'http')) {
            return $this->avatar;
        }

        if (! Storage::disk('public')->exists($this->avatar)) {
            return null;
        }

        return asset('storage/'.$this->avatar);
    }

    public function getOrCreateCart(): Cart
    {
        return $this->cart()->firstOrCreate([]);
    }

    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function scopeSearch($query, ?string $kata)
    {
        return $query->when($kata, fn ($q) => $q->where(function ($q) use ($kata) {
            $q->where('nama', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%");
        }));
    }
}
