<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_contains((string) config('app.url'), 'https://') || $this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::defaultView('vendor.pagination.hitsbah');
        Paginator::defaultSimpleView('vendor.pagination.hitsbah');

        View::composer('*', function ($view) {
            static $site = null;

            if ($site === null) {
                $site = [];
                try {
                    $site = Setting::semua();
                } catch (\Throwable) {
                }
            }

            $view->with('site', $site + [
                'site_name' => 'HITSBAH Transport',
                'nama_usaha' => 'HITSBAH Transport',
                'alamat' => 'Desa Pengauban, Kecamatan Lelea, Kabupaten Indramayu',
                'kontak' => '0812-0000-0000',
                'email' => 'info@hitsbahtransport.test',
                'deskripsi' => 'Penyedia aksesoris mobil dan jasa pemasangan profesional.',
            ]);
        });

        View::composer('components.navbar', function ($view) {
            $jumlah = 0;
            $notifications = [];
            $unread = 0;
            $user = Auth::user();

            if ($user && $user->isUser()) {
                $cacheKey = 'nav_user_'.$user->id_user;
                $navData = Cache::get($cacheKey);

                if (! is_array($navData)) {
                    Cache::forget($cacheKey);
                    $navData = Cache::remember($cacheKey, 60, function () use ($user): array {
                        $cartCount = (int) DB::table('cart_item')
                            ->join('carts', 'carts.id', '=', 'cart_item.id_cart')
                            ->where('carts.id_user', $user->id_user)
                            ->sum('cart_item.jumlah');

                        $rows = $user->userNotifications()
                            ->select(['id', 'user_id', 'order_id', 'title', 'message', 'type', 'is_read', 'created_at'])
                            ->latest('id')
                            ->take(10)
                            ->get();

                        $items = $rows->map(fn ($n) => [
                            'id' => $n->id,
                            'title' => $n->title,
                            'message' => $n->message,
                            'is_read' => (bool) $n->is_read,
                            'created_at_human' => $n->created_at?->diffForHumans(),
                        ])->all();

                        $unreadCount = count($items) < 10
                            ? collect($items)->where('is_read', false)->count()
                            : $user->userNotifications()->where('is_read', false)->count();

                        return [
                            'cart_count' => $cartCount,
                            'notifications' => $items,
                            'unread' => $unreadCount,
                        ];
                    });
                }

                $jumlah = (int) ($navData['cart_count'] ?? 0);
                $notifications = $navData['notifications'] ?? [];
                $unread = (int) ($navData['unread'] ?? 0);
            }

            $view->with([
                'jumlahKeranjang' => $jumlah,
                'navNotifications' => $notifications,
                'navUnread' => $unread,
            ]);
        });
    }
}