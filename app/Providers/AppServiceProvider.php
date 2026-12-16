<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
            $user = Auth::user();
            if ($user && $user->isUser()) {
                $jumlah = (int) DB::table('cart_item')
                    ->join('carts', 'carts.id_cart', '=', 'cart_item.id_cart')
                    ->where('carts.id_user', $user->id_user)
                    ->sum('cart_item.jumlah');
            }
            $view->with('jumlahKeranjang', $jumlah);
        });
    }
}