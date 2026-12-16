@extends($layout)
@section('title', 'Profil Saya')

@section('content')
<style>
    .pf-page{background:#f8fafc;min-height:calc(100vh - 4rem);padding:36px 16px 64px}
    .pf-shell{max-width:580px;width:100%;margin:0 auto}
    .pf-back{display:inline-flex;align-items:center;gap:6px;margin-bottom:16px;font-size:13px;font-weight:600;color:#64748b;text-decoration:none;transition:color .2s ease,transform .2s ease}
    .pf-back:hover{color:#dc2626;transform:translateX(-2px)}
    .pf-card{width:100%;background:#ffffff;border-radius:24px;overflow:hidden;box-shadow:0 12px 32px rgba(15,23,42,.06);border:1px solid #f1f5f9}
    .pf-banner{height:105px;position:relative;overflow:hidden;background:linear-gradient(135deg,#111827 0%,#1f2937 55%,#991b1b 100%)}
    .pf-banner::before{content:"";position:absolute;right:-36px;top:-44px;width:180px;height:180px;border-radius:9999px;background:radial-gradient(circle,rgba(239,68,68,.35) 0%,rgba(239,68,68,0) 70%);pointer-events:none}
    .pf-banner::after{content:"";position:absolute;right:24px;bottom:-28px;width:120px;height:120px;border-radius:9999px;border:1px solid rgba(255,255,255,.12);pointer-events:none}
    .pf-identity{padding:0 28px 22px;text-align:center;border-bottom:1px solid #f1f5f9}
    .pf-avatar-wrap{position:relative;width:76px;height:76px;margin:-38px auto 12px;z-index:2}
    .pf-avatar{position:relative;width:76px;height:76px;border-radius:50%;border:4px solid #ffffff;background:#111827;color:#ffffff;box-shadow:0 6px 16px rgba(0,0,0,.12);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;text-transform:uppercase;overflow:hidden;cursor:pointer;padding:0;transition:transform .2s ease,box-shadow .2s ease}
    .pf-avatar:hover{transform:scale(1.04);box-shadow:0 10px 22px rgba(15,23,42,.2)}
    .pf-avatar-img{width:100%;height:100%;object-fit:cover;object-position:center;display:block}
    .pf-lightbox{position:fixed;inset:0;z-index:9999;background:rgba(15,23,42,.82);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);display:none;align-items:center;justify-content:center;padding:20px}
    .pf-lightbox.is-open{display:flex}
    .pf-lightbox-box{position:relative;display:flex;flex-direction:column;align-items:center;gap:14px;max-width:92vw}
    .pf-lightbox-close{position:fixed;top:20px;right:20px;width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,.25);background:rgba(15,23,42,.65);color:#ffffff;font-size:22px;line-height:1;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background-color .2s ease,transform .2s ease}
    .pf-lightbox-close:hover{background:rgba(220,38,38,.9);transform:scale(1.06)}
    .pf-lightbox-img{max-width:340px;max-height:340px;width:85vw;height:85vw;object-fit:cover;object-position:center;border-radius:24px;box-shadow:0 20px 50px rgba(0,0,0,.4);border:3px solid rgba(255,255,255,.2);background:#111827}
    .pf-lightbox-init{max-width:340px;max-height:340px;width:85vw;height:85vw;border-radius:24px;box-shadow:0 20px 50px rgba(0,0,0,.4);border:3px solid rgba(255,255,255,.2);background:linear-gradient(135deg,#111827 0%,#7f1d1d 100%);color:#ffffff;display:flex;align-items:center;justify-content:center;font-size:96px;font-weight:800;text-transform:uppercase}
    .pf-lightbox-name{color:#ffffff;font-size:16px;font-weight:700;text-align:center;text-shadow:0 2px 8px rgba(0,0,0,.4)}
    .pf-avatar-actions{display:inline-flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:10px}
    .pf-pill-change{display:inline-flex;align-items:center;justify-content:center;background:#f8fafc;border:1px solid #cbd5e1;color:#334155;font-size:12px;font-weight:600;padding:5px 12px;border-radius:999px;cursor:pointer;transition:background-color .18s ease,border-color .18s ease}
    .pf-pill-change:hover{background:#f1f5f9;border-color:#94a3b8}
    .pf-pill-remove{display:inline-flex;align-items:center;justify-content:center;background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:12px;font-weight:600;padding:5px 12px;border-radius:999px;cursor:pointer;transition:background-color .18s ease,border-color .18s ease}
    .pf-pill-remove:hover{background:#fee2e2;border-color:#fca5a5}
    .pf-name{font-size:20px;font-weight:800;color:#0f172a;line-height:1.25}
    .pf-email{margin-top:4px;font-size:13px;color:#64748b;word-break:break-all}
    .pf-badge{display:inline-flex;align-items:center;gap:6px;margin-top:10px;padding:4px 12px;border-radius:9999px;background:#fef2f2;color:#dc2626;font-size:12px;font-weight:700}
    .pf-body{padding:24px 28px 28px}
    .pf-alert{display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:12px;margin-bottom:18px;font-size:13px;font-weight:600}
    .pf-alert-success{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
    .pf-alert-error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
    .pf-row-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .pf-field{margin-bottom:14px}
    .pf-field:last-child{margin-bottom:0}
    .pf-label{display:block;margin-bottom:6px;font-size:13px;font-weight:600;color:#334155}
    .pf-req{color:#dc2626}
    .pf-input-wrap{position:relative}
    .pf-input{display:block;width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:12px;background:#ffffff;color:#0f172a;font-size:14px;outline:none;transition:border-color .2s ease,box-shadow .2s ease}
    .pf-input-pw{padding-right:42px}
    .pf-input:focus{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.1)}
    .pf-input.is-invalid{border-color:#dc2626}
    textarea.pf-input{resize:vertical;min-height:84px;line-height:1.5}
    .pf-eye{position:absolute;right:8px;top:50%;transform:translateY(-50%);width:30px;height:30px;border:0;background:transparent;color:#64748b;cursor:pointer;display:flex;align-items:center;justify-content:center;border-radius:8px;transition:color .2s ease,background-color .2s ease}
    .pf-eye:hover{color:#dc2626;background:#f1f5f9}
    .pf-err{margin-top:5px;font-size:12px;color:#dc2626;font-weight:500}
    .pf-pw-box{margin-top:18px;padding:14px 16px;border-radius:14px;background:#f8fafc;border:1px solid #e2e8f0;transition:border-color .2s ease}
    .pf-pw-box.is-open{border-color:#fecaca}
    .pf-pw-head{display:flex;align-items:center;justify-content:space-between;gap:12px;cursor:pointer;user-select:none}
    .pf-pw-head-left{display:flex;align-items:center;gap:10px;min-width:0}
    .pf-pw-icon{width:34px;height:34px;border-radius:10px;background:#fef2f2;color:#dc2626;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .pf-pw-title{font-size:14px;font-weight:700;color:#0f172a;line-height:1.25}
    .pf-pw-sub{font-size:12px;color:#64748b;margin-top:2px}
    .pf-pw-toggle-btn{display:inline-flex;align-items:center;gap:4px;padding:6px 12px;border-radius:9999px;border:1px solid #fecaca;background:#ffffff;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;flex-shrink:0;transition:background-color .2s ease,color .2s ease,border-color .2s ease}
    .pf-pw-toggle-btn:hover{background:#fef2f2}
    .pf-pw-box.is-open .pf-pw-toggle-btn{background:#f1f5f9;border-color:#cbd5e1;color:#475569}
    .pf-pw-box.is-open .pf-pw-toggle-btn:hover{background:#e2e8f0;color:#0f172a}
    .pf-pw-fields{max-height:0;opacity:0;overflow:hidden;margin-top:0;transition:max-height .35s ease,opacity .22s ease,margin-top .22s ease}
    .pf-pw-box.is-open .pf-pw-fields{max-height:680px;opacity:1;margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0}
    .pf-otp-banner{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding:12px 14px;border-radius:12px;background:#ffffff;border:1px solid #e2e8f0;margin-bottom:14px}
    .pf-otp-info{font-size:12.5px;color:#475569;line-height:1.45}
    .pf-otp-info strong{color:#0f172a}
    .pf-otp-btn{display:inline-flex;align-items:center;justify-content:center;padding:7px 14px;border-radius:999px;border:1px solid #fecaca;background:#fef2f2;color:#dc2626;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;transition:background-color .18s ease,color .18s ease}
    .pf-otp-btn:hover:not(:disabled){background:#dc2626;color:#ffffff}
    .pf-otp-btn:disabled{opacity:.6;cursor:not-allowed}
    .pf-otp-status{margin-bottom:12px;font-size:12px;font-weight:600;display:none}
    .pf-otp-status.is-ok{display:block;color:#047857}
    .pf-otp-status.is-err{display:block;color:#dc2626}
    .pf-otp-input{letter-spacing:4px;text-align:center;font-weight:700;font-size:16px}
    .pf-otp-row{display:flex;align-items:center;gap:10px}
    .pf-otp-row .pf-input{flex:1;min-width:0}
    .pf-otp-verify-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 18px;border-radius:999px;border:0;background:#dc2626;color:#ffffff;font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;flex-shrink:0;transition:background-color .18s ease,transform .15s ease}
    .pf-otp-verify-btn:hover:not(:disabled){background:#b91c1c;transform:translateY(-1px)}
    .pf-otp-verify-btn:disabled{opacity:.6;cursor:not-allowed}
    .pf-verified-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;color:#047857;font-size:13px;font-weight:700;margin-bottom:14px;width:100%}
    .pf-actions{margin-top:22px;display:flex;justify-content:flex-end}
    .pf-btn-save{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;border:0;border-radius:12px;background:linear-gradient(135deg,#dc2626 0%,#b91c1c 100%);color:#ffffff;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 10px 20px -8px rgba(220,38,38,.65);transition:transform .18s ease,box-shadow .18s ease,filter .18s ease}
    .pf-btn-save:hover{transform:translateY(-1px);box-shadow:0 14px 24px -8px rgba(185,28,28,.75);filter:brightness(1.03)}
    .pf-btn-save:active{transform:translateY(0)}
    @media (max-width:560px){
        .pf-row-2{grid-template-columns:1fr}
        .pf-identity{padding:0 20px 20px}
        .pf-body{padding:20px}
        .pf-btn-save{width:100%}
    }
</style>

<div class="{{ $layout === 'layouts.app' ? 'pf-page' : '' }}">
    <div class="pf-shell">
        @if ($layout === 'layouts.app')
            <a href="{{ route('user.dashboard') }}" class="pf-back">&larr; Kembali ke Dashboard</a>
        @endif

        <div class="pf-card">
            <form method="POST" action="{{ $aksi }}" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')

                <div class="pf-banner"></div>

                <div class="pf-identity">
                    <div class="pf-avatar-wrap">
                        @php
                            $pfAvatarSrc = $user->avatar
                                ? (str_starts_with($user->avatar, 'data:image') ? $user->avatar : $user->avatar_url)
                                : null;
                            $pfInitials = strtoupper(mb_substr($user->nama, 0, 2));
                        @endphp
                        <button type="button" id="pf-avatar-btn" class="pf-avatar" aria-label="Lihat foto profil">
                            <img id="pf-avatar-preview" src="{{ $pfAvatarSrc ?? '' }}" alt="{{ $user->nama }}" class="pf-avatar-img w-full h-full object-cover rounded-full" style="{{ $pfAvatarSrc ? '' : 'display:none;' }}">
                            <span id="pf-avatar-initial" class="flex items-center justify-center text-xl font-bold leading-none" style="{{ $pfAvatarSrc ? 'display:none;' : '' }}">{{ $pfInitials }}</span>
                        </button>
                        <input id="pf-avatar-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
                        <input id="pf-remove-avatar" type="hidden" name="hapus_avatar" value="0">
                    </div>
                    <h1 class="pf-name">{{ $user->nama }}</h1>
                    <p class="pf-email">{{ $user->email }}</p>
                    <span class="pf-badge">{{ $layout === 'layouts.app' ? 'Pelanggan HITSBAH Transport' : $user->roleLabel() }}</span>
                    <div>
                        <div class="pf-avatar-actions">
                            <label for="pf-avatar-input" class="pf-pill-change">Ganti Foto</label>
                            @if ($user->avatar_url)
                                <button type="button" id="pf-remove-btn" class="pf-pill-remove">Hapus Foto</button>
                            @endif
                        </div>
                    </div>
                    @error('avatar')<p class="pf-err">{{ $message }}</p>@enderror
                </div>

                <div class="pf-body">
                    @if (session('success'))
                        <div class="pf-alert pf-alert-success">
                            <x-icon name="check" size="h-4 w-4" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="pf-alert pf-alert-error">
                            <span>Periksa kembali input Anda. Terdapat data yang belum sesuai.</span>
                        </div>
                    @endif

                    <div class="pf-row-2">
                        <div class="pf-field">
                            <label for="pf-nama" class="pf-label">Nama Lengkap <span class="pf-req">*</span></label>
                            <input id="pf-nama" type="text" name="nama" value="{{ old('nama', $user->nama) }}" required autocomplete="name" class="pf-input {{ $errors->has('nama') ? 'is-invalid' : '' }}">
                            @error('nama')<p class="pf-err">{{ $message }}</p>@enderror
                        </div>
                        <div class="pf-field">
                            <label for="pf-email" class="pf-label">Email <span class="pf-req">*</span></label>
                            <input id="pf-email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="pf-input {{ $errors->has('email') ? 'is-invalid' : '' }}">
                            @error('email')<p class="pf-err">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="pf-field">
                        <label for="pf-alamat" class="pf-label">Alamat <span class="pf-req">*</span></label>
                        <textarea id="pf-alamat" name="alamat" rows="3" required class="pf-input {{ $errors->has('alamat') ? 'is-invalid' : '' }}">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')<p class="pf-err">{{ $message }}</p>@enderror
                    </div>

                    @php
                        $otpVerified = \Illuminate\Support\Facades\Cache::get('pwd_verified_'.$user->id_user) === true;
                        $pwOpen = $errors->hasAny(['password', 'password_confirmation']);
                    @endphp
                    <div id="pf-pw-box" class="pf-pw-box {{ $pwOpen ? 'is-open' : '' }}">
                        <div id="pf-pw-head" class="pf-pw-head" role="button" tabindex="0" aria-expanded="{{ $pwOpen ? 'true' : 'false' }}" aria-controls="pf-pw-fields">
                            <div class="pf-pw-head-left">
                                <span class="pf-pw-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2Zm10-10V7a4 4 0 0 0-8 0v4h8Z"/></svg>
                                </span>
                                <div>
                                    <p class="pf-pw-title">Ubah Password</p>
                                    <p class="pf-pw-sub">Klik untuk mengganti password akun Anda</p>
                                </div>
                            </div>
                            <button type="button" id="pf-pw-btn" class="pf-pw-toggle-btn">{{ $pwOpen ? 'Batal' : 'Ganti Password ▾' }}</button>
                        </div>

                        <div id="pf-pw-fields" class="pf-pw-fields">
                            <div id="pf-step-1" style="{{ $otpVerified ? 'display:none;' : '' }}">
                                <div class="pf-otp-banner">
                                    <div class="pf-otp-info">
                                        Kode verifikasi 6 digit akan dikirim ke:<br>
                                        <strong>{{ $user->email }}</strong>
                                    </div>
                                    <button type="button" id="pf-otp-send" class="pf-otp-btn no-loading" data-no-loading="true" data-otp-url="{{ route('profile.password.otp') }}">Kirim Kode Verifikasi</button>
                                </div>
                                <p id="pf-otp-status" class="pf-otp-status" role="status"></p>

                                <div id="pf-otp-row-wrap" class="pf-field" style="display:none;">
                                    <label for="pf-password-otp" class="pf-label">Kode Verifikasi Email (6 Digit)</label>
                                    <div class="pf-otp-row">
                                        <input id="pf-password-otp" type="text" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="000000" class="pf-input pf-otp-input">
                                        <button type="button" id="pf-otp-verify" class="pf-otp-verify-btn no-loading" data-no-loading="true" data-verify-url="{{ route('profile.password.otp.verify') }}">Verifikasi Kode</button>
                                    </div>
                                    <p id="pf-otp-err" class="pf-err" style="display:none;"></p>
                                </div>
                            </div>

                            <div id="pf-step-2" style="{{ $otpVerified ? '' : 'display:none;' }}">
                                <div class="pf-verified-pill">
                                    <span>&#10003; Email Terverifikasi &mdash; Silakan masukkan password baru Anda</span>
                                </div>

                                <div class="pf-row-2">
                                    <div class="pf-field">
                                        <label for="pf-password" class="pf-label">Password Baru</label>
                                        <div class="pf-input-wrap">
                                            <input id="pf-password" type="password" name="password" autocomplete="new-password" class="pf-input pf-input-pw {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                            <button type="button" class="pf-eye" data-pf-toggle="pf-password" aria-label="Tampilkan password">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                            </button>
                                        </div>
                                        @error('password')<p class="pf-err">{{ $message }}</p>@enderror
                                    </div>

                                    <div class="pf-field">
                                        <label for="pf-password-confirmation" class="pf-label">Konfirmasi Password Baru</label>
                                        <div class="pf-input-wrap">
                                            <input id="pf-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="pf-input pf-input-pw {{ $errors->has('password') ? 'is-invalid' : '' }}">
                                            <button type="button" class="pf-eye" data-pf-toggle="pf-password-confirmation" aria-label="Tampilkan password">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pf-actions">
                        <button type="submit" class="pf-btn-save">
                            <x-icon name="check" size="h-4 w-4" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="pf-lightbox" class="pf-lightbox" role="dialog" aria-modal="true" aria-label="Preview Foto Profil">
    <button type="button" id="pf-lightbox-close" class="pf-lightbox-close" aria-label="Tutup preview">&times;</button>
    <div class="pf-lightbox-box">
        <img id="pf-lightbox-img" src="{{ $pfAvatarSrc ?? '' }}" alt="{{ $user->nama }}" class="pf-lightbox-img" style="{{ $pfAvatarSrc ? '' : 'display:none;' }}">
        <div id="pf-lightbox-init" class="pf-lightbox-init" style="{{ $pfAvatarSrc ? 'display:none;' : '' }}">{{ $pfInitials }}</div>
        <p class="pf-lightbox-name">{{ $user->nama }}</p>
    </div>
</div>

<script>
    (function () {
        var box = document.getElementById('pf-pw-box');
        var head = document.getElementById('pf-pw-head');
        var btn = document.getElementById('pf-pw-btn');
        var pwIds = ['pf-password-otp', 'pf-password', 'pf-password-confirmation'];

        function togglePasswordBox() {
            if (!box || !head || !btn) return;
            var opened = box.classList.toggle('is-open');
            head.setAttribute('aria-expanded', opened ? 'true' : 'false');
            btn.textContent = opened ? 'Batal' : 'Ganti Password \u25BE';
            if (!opened) {
                pwIds.forEach(function (id) {
                    var el = document.getElementById(id);
                    if (el) {
                        el.value = '';
                        if (id !== 'pf-password-otp') el.type = 'password';
                    }
                });
            }
        }

        var otpBtn = document.getElementById('pf-otp-send');
        var otpStatus = document.getElementById('pf-otp-status');
        var otpRowWrap = document.getElementById('pf-otp-row-wrap');
        var otpInput = document.getElementById('pf-password-otp');
        var otpVerifyBtn = document.getElementById('pf-otp-verify');
        var otpErr = document.getElementById('pf-otp-err');
        var step1 = document.getElementById('pf-step-1');
        var step2 = document.getElementById('pf-step-2');
        var pwNewInput = document.getElementById('pf-password');
        var otpTimer = null;

        function startOtpCountdown(seconds) {
            if (!otpBtn) return;
            if (otpTimer) clearInterval(otpTimer);
            var sisa = seconds;
            otpBtn.disabled = true;
            otpBtn.textContent = 'Kirim Ulang (' + sisa + 's)';
            otpTimer = setInterval(function () {
                sisa -= 1;
                if (sisa <= 0) {
                    clearInterval(otpTimer);
                    otpBtn.disabled = false;
                    otpBtn.textContent = 'Kirim Ulang Kode';
                } else {
                    otpBtn.textContent = 'Kirim Ulang (' + sisa + 's)';
                }
            }, 1000);
        }

        if (otpBtn) {
            otpBtn.addEventListener('click', function () {
                var url = otpBtn.getAttribute('data-otp-url');
                var csrf = document.querySelector('meta[name="csrf-token"]');
                if (!url) return;
                otpBtn.disabled = true;
                otpBtn.textContent = 'Mengirim...';
                if (otpStatus) {
                    otpStatus.className = 'pf-otp-status';
                    otpStatus.textContent = '';
                }
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                    },
                    credentials: 'same-origin'
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data.ok) {
                        if (otpStatus) {
                            otpStatus.className = 'pf-otp-status is-ok';
                            otpStatus.textContent = result.data.message;
                        }
                        if (otpRowWrap) otpRowWrap.style.display = 'block';
                        if (otpInput) otpInput.focus();
                        startOtpCountdown(60);
                    } else {
                        if (otpStatus) {
                            otpStatus.className = 'pf-otp-status is-err';
                            otpStatus.textContent = (result.data && result.data.message) ? result.data.message : 'Gagal mengirim kode verifikasi.';
                        }
                        otpBtn.disabled = false;
                        otpBtn.textContent = 'Kirim Kode Verifikasi';
                    }
                })
                .catch(function () {
                    if (otpStatus) {
                        otpStatus.className = 'pf-otp-status is-err';
                        otpStatus.textContent = 'Terjadi kesalahan jaringan saat mengirim kode.';
                    }
                    otpBtn.disabled = false;
                    otpBtn.textContent = 'Kirim Kode Verifikasi';
                });
            });
        }

        if (otpVerifyBtn && otpInput) {
            otpVerifyBtn.addEventListener('click', function () {
                var url = otpVerifyBtn.getAttribute('data-verify-url');
                var csrf = document.querySelector('meta[name="csrf-token"]');
                var otpVal = (otpInput.value || '').trim();
                if (!url) return;
                if (otpErr) {
                    otpErr.style.display = 'none';
                    otpErr.textContent = '';
                }
                otpVerifyBtn.disabled = true;
                otpVerifyBtn.textContent = 'Memeriksa...';

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ otp: otpVal })
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data.verified) {
                        if (step1) step1.style.display = 'none';
                        if (step2) step2.style.display = 'block';
                        if (pwNewInput) pwNewInput.focus();
                    } else {
                        if (otpErr) {
                            otpErr.style.display = 'block';
                            otpErr.textContent = (result.data && result.data.message) ? result.data.message : 'Kode verifikasi salah atau sudah kedaluwarsa.';
                        }
                        otpVerifyBtn.disabled = false;
                        otpVerifyBtn.textContent = 'Verifikasi Kode';
                    }
                })
                .catch(function () {
                    if (otpErr) {
                        otpErr.style.display = 'block';
                        otpErr.textContent = 'Terjadi kesalahan jaringan saat memverifikasi kode.';
                    }
                    otpVerifyBtn.disabled = false;
                    otpVerifyBtn.textContent = 'Verifikasi Kode';
                });
            });
        }

        if (head) {
            head.addEventListener('click', function () {
                togglePasswordBox();
            });
            head.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    togglePasswordBox();
                }
            });
        }

        var avatarInput = document.getElementById('pf-avatar-input');
        var avatarPreview = document.getElementById('pf-avatar-preview');
        var avatarInitial = document.getElementById('pf-avatar-initial');
        var removeAvatar = document.getElementById('pf-remove-avatar');
        var removeBtn = document.getElementById('pf-remove-btn');

        if (avatarInput && avatarPreview) {
            avatarInput.addEventListener('change', function () {
                var file = avatarInput.files && avatarInput.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function (ev) {
                    avatarPreview.src = ev.target.result;
                    avatarPreview.style.display = 'block';
                    if (avatarInitial) avatarInitial.style.display = 'none';
                    if (removeAvatar) removeAvatar.value = '0';
                };
                reader.readAsDataURL(file);
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                if (removeAvatar) removeAvatar.value = '1';
                if (avatarInput) avatarInput.value = '';
                if (avatarPreview) {
                    avatarPreview.src = '';
                    avatarPreview.style.display = 'none';
                }
                if (avatarInitial) avatarInitial.style.display = 'flex';
                removeBtn.style.display = 'none';
            });
        }

        var avatarBtn = document.getElementById('pf-avatar-btn');
        var lightbox = document.getElementById('pf-lightbox');
        var lightboxClose = document.getElementById('pf-lightbox-close');
        var lightboxImg = document.getElementById('pf-lightbox-img');
        var lightboxInit = document.getElementById('pf-lightbox-init');

        function syncLightboxSource() {
            if (!lightboxImg || !lightboxInit) return;
            var hasPhoto = avatarPreview && avatarPreview.style.display !== 'none' && avatarPreview.getAttribute('src');
            if (hasPhoto) {
                lightboxImg.src = avatarPreview.src;
                lightboxImg.style.display = 'block';
                lightboxInit.style.display = 'none';
            } else {
                lightboxImg.style.display = 'none';
                lightboxInit.style.display = 'flex';
            }
        }

        function closeLightbox() {
            if (lightbox) lightbox.classList.remove('is-open');
        }

        if (avatarBtn && lightbox) {
            avatarBtn.addEventListener('click', function () {
                syncLightboxSource();
                lightbox.classList.add('is-open');
            });
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
        }

        if (lightboxClose) {
            lightboxClose.addEventListener('click', closeLightbox);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });

        document.querySelectorAll('[data-pf-toggle]').forEach(function (eyeBtn) {
            eyeBtn.addEventListener('click', function () {
                var input = document.getElementById(eyeBtn.getAttribute('data-pf-toggle'));
                if (!input) return;
                input.type = input.type === 'password' ? 'text' : 'password';
            });
        });
    })();
</script>
@endsection
