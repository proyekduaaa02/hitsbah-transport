<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'layout' => match ($user->role) {
                'super_admin' => 'layouts.super-admin',
                'admin' => 'layouts.admin',
                default => 'layouts.app',
            },
            'aksi' => match ($user->role) {
                'super_admin' => route('superadmin.profile.update'),
                'admin' => route('admin.profile.update'),
                default => route('user.profile.update'),
            },
        ]);
    }

    public function sendPasswordOtp(Request $request): JsonResponse
    {
        $user = $request->user();
        $otp = (string) random_int(100000, 999999);
        $cacheKey = 'pwd_otp_'.$user->id_user;

        Cache::put($cacheKey, Hash::make($otp), now()->addMinutes(10));

        try {
            Mail::raw(
                "Halo {$user->nama},\n\nKode verifikasi (OTP) untuk mengubah password akun HITSBAH Transport Anda adalah:\n\n{$otp}\n\nKode ini berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.",
                function ($message) use ($user) {
                    $message->to($user->email)
                        ->subject('Kode Verifikasi Ubah Password - HITSBAH Transport');
                }
            );
        } catch (Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Gagal mengirim email verifikasi: '.$e->getMessage(),
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Kode verifikasi 6 digit telah dikirim ke '.$user->email.'.',
        ]);
    }

    public function verifyPasswordOtp(Request $request): JsonResponse
    {
        $user = $request->user();
        $otp = preg_replace('/\D+/', '', (string) $request->input('otp'));
        $cacheKey = 'pwd_otp_'.$user->id_user;
        $hashedOtp = Cache::get($cacheKey);

        if (strlen($otp) !== 6 || ! $hashedOtp || ! Hash::check($otp, (string) $hashedOtp)) {
            return response()->json([
                'verified' => false,
                'message' => 'Kode verifikasi salah atau sudah kedaluwarsa.',
            ], 422);
        }

        Cache::forget($cacheKey);
        Cache::put('pwd_verified_'.$user->id_user, true, now()->addMinutes(15));

        return response()->json([
            'verified' => true,
            'message' => 'Email berhasil diverifikasi.',
        ]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->filled('password')) {
            $verifiedKey = 'pwd_verified_'.$user->id_user;

            if (Cache::get($verifiedKey) !== true) {
                throw ValidationException::withMessages([
                    'password' => 'Silakan verifikasi kode OTP email terlebih dahulu sebelum mengganti password.',
                ]);
            }

            $user->password = Hash::make($request->input('password'));
            Cache::forget($verifiedKey);
        }

        $user->fill($request->only('nama', 'email', 'alamat'));

        if ($request->boolean('hapus_avatar') && ! $request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'data:image')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = null;
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && ! str_starts_with($user->avatar, 'data:image')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $this->encodeAvatarDataUri($request->file('avatar'));
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    private function encodeAvatarDataUri(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $raw = $path ? @file_get_contents($path) : false;

        if ($raw === false) {
            throw ValidationException::withMessages([
                'avatar' => 'Gagal membaca file foto profil.',
            ]);
        }

        if (! function_exists('imagecreatefromstring')) {
            $mime = $file->getMimeType() ?: 'image/jpeg';

            return 'data:'.$mime.';base64,'.base64_encode($raw);
        }

        $src = @imagecreatefromstring($raw);
        if (! $src) {
            throw ValidationException::withMessages([
                'avatar' => 'Format gambar tidak dapat diproses.',
            ]);
        }

        if ($path && function_exists('exif_read_data') && in_array(strtolower($file->getClientOriginalExtension()), ['jpg', 'jpeg'], true)) {
            $exif = @exif_read_data($path);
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
        $maxDim = 300;
        $scale = min($maxDim / max($origWidth, 1), $maxDim / max($origHeight, 1), 1);
        $targetWidth = max(1, (int) round($origWidth * $scale));
        $targetHeight = max(1, (int) round($origHeight * $scale));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $src, 0, 0, 0, 0, $targetWidth, $targetHeight, $origWidth, $origHeight);

        ob_start();
        imagejpeg($canvas, null, 82);
        $jpegData = ob_get_clean();

        imagedestroy($src);
        imagedestroy($canvas);

        if ($jpegData === false) {
            throw ValidationException::withMessages([
                'avatar' => 'Gagal mengonversi foto profil.',
            ]);
        }

        return 'data:image/jpeg;base64,'.base64_encode($jpegData);
    }
}
