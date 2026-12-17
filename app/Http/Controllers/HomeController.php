<?php

namespace App\Http\Controllers;

use App\Models\InstallationService;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $catalog = Produk::cachedCatalog();
        $services = InstallationService::cachedAll();
        $kategori = Kategori::cachedWithProductCount();
        $kategori->each(function (Kategori $k) use ($catalog): void {
            $sample = $catalog->first(fn (Produk $p): bool => (int) $p->id_kategori === (int) $k->id_kategori && ! empty($p->gambar_url));
            $k->setAttribute('preview_gambar_url', $sample?->gambar_url);
        });

        $homeCached = Cache::get('public_home_data');
        if (! is_array($homeCached)) {
            Cache::forget('public_home_data');
            $homeCached = Cache::remember('public_home_data', 600, function (): array {
                return [
                    'testimoni' => Review::query()
                        ->with(['user:id_user,nama,avatar', 'produk:id_produk,nama'])
                        ->where('rating', '>=', 4)
                        ->latest()
                        ->take(3)
                        ->get()
                        ->map(function (Review $r): array {
                            $row = $r->getAttributes();
                            $row['user_data'] = $r->user ? $r->user->getAttributes() : null;
                            $row['produk_data'] = $r->produk ? $r->produk->getAttributes() : null;

                            return $row;
                        })
                        ->all(),
                ];
            });
        }

        $testimoni = collect($homeCached['testimoni'] ?? [])->map(function (array $row): Review {
            $userData = $row['user_data'] ?? null;
            $produkData = $row['produk_data'] ?? null;
            unset($row['user_data'], $row['produk_data']);

            $review = new Review;
            $review->setRawAttributes($row, true);
            $review->exists = true;

            if (is_array($userData)) {
                $u = new User;
                $u->setRawAttributes($userData, true);
                $u->exists = true;
                $review->setRelation('user', $u);
            }

            if (is_array($produkData)) {
                $p = new Produk;
                $p->setRawAttributes($produkData, true);
                $p->exists = true;
                $review->setRelation('produk', $p);
            }

            return $review;
        });

        $produkUnggulan = $catalog
            ->sortByDesc(fn (Produk $p) => [((int) ($p->reviews_count ?? 0)), (int) $p->id_produk])
            ->take(8)
            ->values();

        return view('home', [
            'totalProduk' => $catalog->count(),
            'totalJasa' => $services->count(),
            'produkUnggulan' => $produkUnggulan,
            'kategori' => $kategori,
            'jasa' => $services->take(4)->values(),
            'testimoni' => $testimoni,
        ]);
    }
}
