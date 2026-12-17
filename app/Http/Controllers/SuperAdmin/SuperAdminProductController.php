<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Admin\ManageController;
use App\Http\Requests\ProductRequest;
use App\Models\Kategori;
use App\Models\Produk;
use App\Services\AdminNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuperAdminProductController extends ManageController
{
    protected string $prefix = 'superadmin';

    protected string $layout = 'layouts.super-admin';

    public function index(Request $request): View
    {
        $daftar = Produk::query()
            ->select(['id_produk', 'id_kategori', 'nama', 'harga', 'stok', 'gambar'])
            ->with('kategori:id_kategori,nama')
            ->search($request->query('q'))
            ->when($request->query('kategori'), fn ($q, $k) => $q->where('id_kategori', (int) $k))
            ->when($request->query('stok') === 'menipis', fn ($q) => $q->where('stok', '<=', 5))
            ->urut($request->query('urut'))
            ->paginate(15)
            ->withQueryString();

        return $this->render('super-admin.products.index', [
            'products' => $daftar,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->render('super-admin.products.form', [
            'produk' => new Produk(['stok' => 0]),
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->storeAsWebp($request->file('gambar'));
        }

        $product = Produk::create($data);
        AdminNotificationService::checkAndNotifyStock($product);
        Produk::clearCache();
        Kategori::clearCache();
        Cache::forget('superadmin_dashboard_stats');

        return redirect()->route('superadmin.products.index')->with('success', 'Data produk berhasil ditambahkan.');
    }

    public function edit(Produk $product): View
    {
        return $this->render('super-admin.products.form', [
            'produk' => $product,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(ProductRequest $request, Produk $product): RedirectResponse
    {
        $data = $request->safe()->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $this->storeAsWebp($request->file('gambar'));
        }

        $product->update($data);
        $product->refresh();
        AdminNotificationService::checkAndNotifyStock($product);
        Produk::clearCache();
        Kategori::clearCache();
        Cache::forget('superadmin_dashboard_stats');

        return redirect()->route('superadmin.products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah ada dalam riwayat pesanan.');
        }

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();
        Produk::clearCache();
        Kategori::clearCache();
        Cache::forget('superadmin_dashboard_stats');

        return back()->with('success', 'Data produk berhasil dihapus.');
    }

    private function storeAsWebp(UploadedFile $file, string $directory = 'products', int $maxWidth = 500, int $quality = 72): string
    {
        $raw = $file->getRealPath() ? @file_get_contents($file->getRealPath()) : false;
        if ($raw === false || ! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return $file->store($directory, 'public');
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return $file->store($directory, 'public');
        }

        if (function_exists('exif_read_data') && in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg'], true)) {
            $exif = @exif_read_data($file->getRealPath());
            $orientation = $exif['Orientation'] ?? null;
            $rotated = match ($orientation) {
                3 => @imagerotate($src, 180, 0),
                6 => @imagerotate($src, -90, 0),
                8 => @imagerotate($src, 90, 0),
                default => false,
            };
            if ($rotated) {
                imagedestroy($src);
                $src = $rotated;
            }
        }

        $origWidth = imagesx($src);
        $origHeight = imagesy($src);

        if ($origWidth > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = max(1, (int) round($origHeight * ($maxWidth / $origWidth)));
            $canvas = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
            imagefill($canvas, 0, 0, $transparent);
            imagecopyresampled($canvas, $src, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($src);
            $src = $canvas;
        } else {
            imagepalettetotruecolor($src);
            imagealphablending($src, true);
            imagesavealpha($src, true);
        }

        ob_start();
        imagewebp($src, null, $quality);
        $webpData = ob_get_clean();
        imagedestroy($src);

        if ($webpData === false || $webpData === '') {
            return $file->store($directory, 'public');
        }

        $path = trim($directory, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, $webpData);

        return $path;
    }
}
