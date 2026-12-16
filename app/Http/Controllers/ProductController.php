<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request, ?Kategori $kategori = null): View
    {
        $items = Produk::cachedCatalog();

        $q = trim((string) $request->query('q', ''));
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $items = $items->filter(fn (Produk $p) => str_contains(mb_strtolower((string) $p->nama), $needle)
                || str_contains(mb_strtolower((string) $p->deskripsi), $needle));
        }

        $kategoriId = $kategori ? (int) $kategori->id_kategori : ($request->filled('kategori') ? (int) $request->query('kategori') : null);
        if ($kategoriId) {
            $items = $items->where('id_kategori', $kategoriId);
        }

        $urut = (string) $request->query('urut', '');
        $items = match ($urut) {
            'termurah' => $items->sortBy(fn (Produk $p) => (float) $p->harga),
            'termahal' => $items->sortByDesc(fn (Produk $p) => (float) $p->harga),
            'terlaris' => $items->sortByDesc(fn (Produk $p) => (int) ($p->reviews_count ?? 0)),
            default => $items->sortByDesc(fn (Produk $p) => (int) $p->id_produk),
        };

        $items = $items->values();
        $perPage = 12;
        $page = max(1, (int) $request->query('page', 1));
        $produk = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('produk.index', [
            'produk' => $produk,
            'kategoriAktif' => $kategori,
            'daftarKategori' => Kategori::cachedList(),
        ]);
    }

    public function show(Produk $produk): View
    {
        $produk->load('kategori')->loadAvg('reviews', 'rating')->loadCount('reviews');

        $terkait = Produk::cachedCatalog()
            ->where('id_kategori', $produk->id_kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->take(4)
            ->values();

        return view('produk.show', [
            'produk' => $produk,
            'ulasan' => $produk->reviews()->with('user:id_user,nama,avatar')->latest()->paginate(5),
            'terkait' => $terkait,
        ]);
    }
}
