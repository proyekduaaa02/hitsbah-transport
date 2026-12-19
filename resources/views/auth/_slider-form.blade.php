@php
    $daftar = old('auth_form') ? old('auth_form') === 'register' : (bool) ($isRegister ?? false);
    $errLogin = ! $daftar ? $errors : new \Illuminate\Support\MessageBag;
    $errDaftar = $daftar ? $errors : new \Illuminate\Support\MessageBag;
@endphp

<style>
    .auth-wrapper{position:relative;overflow:hidden;display:flex;justify-content:center;align-items:center;padding:48px 16px;min-height:640px;width:100%;background:#020617}
    .auth-container{position:relative;z-index:10;width:100%;max-width:900px;min-height:560px;background:#ffffff;border-radius:28px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,.35);color:#111827;opacity:1 !important;visibility:visible !important}
    .auth-form-box{position:absolute;top:0;left:0;width:50%;height:100%;min-height:560px;overflow-y:auto;transition:transform .6s ease-in-out,opacity .6s ease-in-out}
    .auth-form-box form{display:flex;flex-direction:column;justify-content:center;min-height:100%;padding:36px 48px}
    .auth-signin{z-index:2;opacity:1}
    .auth-signup{z-index:1;opacity:0}
    .auth-container.right-panel-active .auth-signin{transform:translateX(100%);opacity:0;z-index:1}
    .auth-container.right-panel-active .auth-signup{transform:translateX(100%);opacity:1;z-index:5;animation:authSliderShow .6s}
    @keyframes authSliderShow{0%,49.99%{opacity:0;z-index:1}50%,100%{opacity:1;z-index:5}}
    .auth-overlay-wrap{position:absolute;top:0;left:50%;width:50%;height:100%;min-height:560px;overflow:hidden;z-index:100;border-radius:90px 0 0 90px;transition:transform .6s ease-in-out,border-radius .6s ease-in-out}
    .auth-container.right-panel-active .auth-overlay-wrap{transform:translateX(-100%);border-radius:0 90px 90px 0}
    .auth-overlay{position:relative;left:-100%;width:200%;height:100%;background:linear-gradient(135deg,#ef4444 0%,#dc2626 45%,#b91c1c 100%);color:#ffffff;transform:translateX(0);transition:transform .6s ease-in-out}
    .auth-overlay::before,.auth-overlay::after{content:"";position:absolute;border-radius:9999px;background:rgba(255,255,255,.08);pointer-events:none}
    .auth-overlay::before{width:260px;height:260px;top:-90px;left:38%}
    .auth-overlay::after{width:200px;height:200px;bottom:-70px;right:6%}
    .auth-container.right-panel-active .auth-overlay{transform:translateX(50%)}
    .auth-panel{position:absolute;top:0;display:flex;flex-direction:column;align-items:center;justify-content:center;width:50%;height:100%;padding:0 44px;text-align:center;transition:transform .6s ease-in-out}
    .auth-panel-left{left:0;transform:translateX(-20%)}
    .auth-panel-right{right:0;transform:translateX(0)}
    .auth-container.right-panel-active .auth-panel-left{transform:translateX(0)}
    .auth-container.right-panel-active .auth-panel-right{transform:translateX(20%)}
    .auth-panel h2{font-size:28px;font-weight:800;line-height:1.2;color:#ffffff}
    .auth-panel p{margin:14px 0 28px;font-size:14px;line-height:1.7;color:rgba(255,255,255,.9);max-width:300px}
    .auth-brand{display:inline-flex;align-items:center;gap:8px;align-self:flex-start;padding:6px 12px;border-radius:9999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
    .auth-brand span{width:6px;height:6px;border-radius:9999px;background:#dc2626}
    .auth-title{margin-top:14px;font-size:28px;font-weight:800;line-height:1.2;color:#111827}
    .auth-sub{margin-top:6px;font-size:14px;color:#6b7280}
    .auth-fields{display:flex;flex-direction:column;gap:12px;margin-top:22px}
    .auth-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .auth-input{display:block;width:100%;height:44px;padding:0 14px;border:0;border-radius:10px;background:#f3f4f6;color:#111827;font-size:14px;outline:none;transition:background-color .2s,box-shadow .2s}
    .auth-input::placeholder{color:#9ca3af}
    .auth-input:focus{background:#ffffff;box-shadow:0 0 0 2px #fca5a5}
    .auth-input.is-invalid{box-shadow:0 0 0 1.5px #dc2626}
    .auth-pw-wrap{position:relative;width:100%}
    .auth-input-pw{padding-right:44px}
    .toggle-password-btn{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:transparent;border:none;padding:4px;cursor:pointer;color:#64748b;display:flex;align-items:center;justify-content:center;z-index:5;transition:color .2s ease}
    .toggle-password-btn:hover{color:#0f172a}
    .toggle-password-btn .icon-eye-off{display:none}
    .toggle-password-btn.is-visible .icon-eye{display:none}
    .toggle-password-btn.is-visible .icon-eye-off{display:block}
    textarea.auth-input{height:auto;min-height:64px;padding:11px 14px;resize:none;line-height:1.5}
    .auth-error{margin-top:5px;font-size:12px;color:#dc2626}
    .auth-check{display:flex;align-items:center;gap:8px;font-size:13px;color:#4b5563;cursor:pointer}
    .auth-check input{width:16px;height:16px;accent-color:#dc2626}
    .auth-remember-row{display:flex;align-items:center;justify-content:space-between;gap:12px}
    .auth-forgot{font-size:12px;font-weight:700;color:#dc2626;text-decoration:none;white-space:nowrap;transition:color .2s}
    .auth-forgot:hover{color:#b91c1c;text-decoration:underline}
    .auth-notice{margin-top:14px;padding:10px 12px;border-radius:10px;background:#ecfdf5;border:1px solid #a7f3d0;color:#047857;font-size:13px;line-height:1.5}
    .auth-btn{display:inline-flex;align-items:center;justify-content:center;width:100%;height:46px;margin-top:20px;border:0;border-radius:10px;background:#dc2626;color:#ffffff;font-size:13px;font-weight:800;letter-spacing:.14em;cursor:pointer;box-shadow:0 10px 20px -10px rgba(220,38,38,.7);transition:background-color .2s,transform .1s}
    .auth-btn:hover{background:#b91c1c}
    .auth-btn:active{transform:scale(.98)}
    .auth-ghost{display:inline-flex;align-items:center;justify-content:center;height:44px;padding:0 44px;border:1px solid #ffffff;border-radius:9999px;background:transparent;color:#ffffff;font-size:13px;font-weight:800;letter-spacing:.14em;text-decoration:none;transition:background-color .2s,transform .1s}
    .auth-ghost:hover{background:rgba(255,255,255,.15)}
    .auth-ghost:active{transform:scale(.97)}
    .auth-tabs{display:none}
    .auth-switch{display:none}
    @media (max-width:768px){
        .auth-wrapper{min-height:calc(100vh - 68px);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px 16px 96px;background:#020617}
        .auth-container{width:100%;max-width:400px;height:auto;min-height:unset;margin:0 auto;border-radius:24px;padding:20px 20px 24px;box-shadow:0 12px 32px rgba(15,23,42,.08);background:#ffffff}
        .auth-form-box{position:relative;width:100%;height:auto;min-height:unset;overflow:visible;transform:none !important;opacity:1 !important;animation:none !important}
        .auth-form-box form{padding:0;min-height:unset}
        .auth-brand{align-self:center}
        .auth-title,.auth-sub{text-align:center}
        .auth-title{font-size:24px}
        .auth-fields{gap:13px;margin-top:18px}
        .auth-btn{margin-top:18px}
        .auth-signup{display:none}
        .auth-container.right-panel-active .auth-signin{display:none}
        .auth-container.right-panel-active .auth-signup{display:block}
        .auth-overlay-wrap{display:none}
        .auth-tabs{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin:0 0 18px 0;padding:5px;border-radius:14px;background:#f3f4f6}
        .auth-tab{display:flex;align-items:center;justify-content:center;height:40px;border-radius:10px;font-size:13px;font-weight:800;letter-spacing:.1em;color:#6b7280;text-decoration:none;transition:background-color .25s,color .25s}
        .auth-container:not(.right-panel-active) .auth-tab[data-auth-switch="login"],.auth-container.right-panel-active .auth-tab[data-auth-switch="register"]{background:linear-gradient(135deg,#ef4444,#b91c1c);color:#ffffff;box-shadow:0 8px 16px -10px rgba(220,38,38,.8)}
        .auth-switch{display:block;margin-top:14px;text-align:center;font-size:13px;color:#6b7280}
        .auth-switch a{font-weight:700;color:#dc2626;text-decoration:none}
    }
    @media (max-width:400px){
        .auth-row{grid-template-columns:1fr}
    }
</style>

<div class="auth-wrapper">
    <img src="https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1920&q=80" onerror="this.onerror=null;this.src='{{ asset('images/login-car.webp') }}';" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full scale-100 object-cover object-center opacity-85">
    <div class="pointer-events-none absolute inset-0 bg-slate-950/45" style="background-image: radial-gradient(circle at center, transparent 35%, rgba(2, 6, 23, 0.55) 100%);" aria-hidden="true"></div>
    <div id="auth-container" class="auth-container {{ $daftar ? 'right-panel-active' : '' }}" data-url-login="{{ route('login') }}" data-url-register="{{ route('register') }}">
        <div class="auth-tabs">
            <a href="{{ route('login') }}" class="auth-tab" data-auth-switch="login">MASUK</a>
            <a href="{{ route('register') }}" class="auth-tab" data-auth-switch="register">DAFTAR</a>
        </div>

        <div class="auth-form-box auth-signin">
            <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                @csrf
                <input type="hidden" name="auth_form" value="login">
                <span class="auth-brand"><span></span>{{ $site['site_name'] }}</span>
                <h1 class="auth-title">Masuk ke Akun</h1>
                <p class="auth-sub">Lanjutkan belanja dan pantau jadwal pemasangan Anda.</p>
                @if (session('status'))<p class="auth-notice">{{ session('status') }}</p>@endif
                <div class="auth-fields">
                    <div>
                        <label for="login-email" class="sr-only">Email</label>
                        <input id="login-email" type="email" name="email" value="{{ $daftar ? '' : old('email') }}" placeholder="Email" autocomplete="email" required @class(['auth-input', 'is-invalid' => $errLogin->has('email')])>
                        @if ($errLogin->has('email'))<p class="auth-error">{{ $errLogin->first('email') }}</p>@endif
                    </div>
                    <div>
                        <label for="login-password" class="sr-only">Password</label>
                        <div class="auth-pw-wrap">
                            <input id="login-password" type="password" name="password" placeholder="Password" autocomplete="current-password" required @class(['auth-input', 'auth-input-pw', 'is-invalid' => $errLogin->has('password')])>
                            <button type="button" class="toggle-password-btn no-loading" data-no-loading="true" data-pw-target="login-password" aria-label="Tampilkan password">
                                <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                            </button>
                        </div>
                        @if ($errLogin->has('password'))<p class="auth-error">{{ $errLogin->first('password') }}</p>@endif
                    </div>
                    <div class="auth-remember-row">
                        <label class="auth-check"><input type="checkbox" name="remember" value="1" @checked(! $daftar && old('remember'))> Ingat saya</label>
                        <a href="{{ route('password.request') }}" class="auth-forgot">Lupa password?</a>
                    </div>
                </div>
                <button type="submit" class="auth-btn">MASUK</button>
                <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}" data-auth-switch="register">Daftar sekarang</a></p>
            </form>
        </div>

        <div class="auth-form-box auth-signup">
            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf
                <input type="hidden" name="auth_form" value="register">
                <input type="text" name="website" style="display:none" tabindex="-1" autocomplete="off">
                <span class="auth-brand"><span></span>{{ $site['site_name'] }}</span>
                <h1 class="auth-title">Buat Akun Baru</h1>
                <p class="auth-sub">Daftar gratis untuk belanja aksesoris dan booking pemasangan.</p>
                <div class="auth-fields">
                    <div>
                        <label for="register-nama" class="sr-only">Nama Lengkap</label>
                        <input id="register-nama" type="text" name="nama" value="{{ $daftar ? old('nama') : '' }}" placeholder="Nama Lengkap" autocomplete="name" required @class(['auth-input', 'is-invalid' => $errDaftar->has('nama')])>
                        @if ($errDaftar->has('nama'))<p class="auth-error">{{ $errDaftar->first('nama') }}</p>@endif
                    </div>
                    <div>
                        <label for="register-email" class="sr-only">Email</label>
                        <input id="register-email" type="email" name="email" value="{{ $daftar ? old('email') : '' }}" placeholder="Email" autocomplete="email" required @class(['auth-input', 'is-invalid' => $errDaftar->has('email')])>
                        @if ($errDaftar->has('email'))<p class="auth-error">{{ $errDaftar->first('email') }}</p>@endif
                    </div>
                    <div>
                        <label for="register-alamat" class="sr-only">Alamat</label>
                        <textarea id="register-alamat" name="alamat" rows="2" placeholder="Alamat Lengkap" required @class(['auth-input', 'is-invalid' => $errDaftar->has('alamat')])>{{ $daftar ? old('alamat') : '' }}</textarea>
                        @if ($errDaftar->has('alamat'))<p class="auth-error">{{ $errDaftar->first('alamat') }}</p>@endif
                    </div>
                    <div>
                        <div class="auth-row">
                            <div>
                                <label for="register-password" class="sr-only">Password</label>
                                <div class="auth-pw-wrap">
                                    <input id="register-password" type="password" name="password" placeholder="Password (min. 8)" autocomplete="new-password" required @class(['auth-input', 'auth-input-pw', 'is-invalid' => $errDaftar->has('password')])>
                                    <button type="button" class="toggle-password-btn no-loading" data-no-loading="true" data-pw-target="register-password" aria-label="Tampilkan password">
                                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                        <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label for="register-password-confirmation" class="sr-only">Konfirmasi Password</label>
                                <div class="auth-pw-wrap">
                                    <input id="register-password-confirmation" type="password" name="password_confirmation" placeholder="Ulangi Password" autocomplete="new-password" required @class(['auth-input', 'auth-input-pw', 'is-invalid' => $errDaftar->has('password')])>
                                    <button type="button" class="toggle-password-btn no-loading" data-no-loading="true" data-pw-target="register-password-confirmation" aria-label="Tampilkan password">
                                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                        <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @if ($errDaftar->has('password'))<p class="auth-error">{{ $errDaftar->first('password') }}</p>@endif
                    </div>
                </div>
                <button type="submit" class="auth-btn">DAFTAR</button>
                <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}" data-auth-switch="login">Masuk</a></p>
            </form>
        </div>

        <div class="auth-overlay-wrap">
            <div class="auth-overlay">
                <div class="auth-panel auth-panel-left">
                    <h2>Selamat Datang Kembali!</h2>
                    <p>Masuk untuk memantau status pesanan, pembayaran, dan jadwal pemasangan aksesoris mobil Anda.</p>
                    <a href="{{ route('login') }}" class="auth-ghost" data-auth-switch="login">MASUK</a>
                </div>
                <div class="auth-panel auth-panel-right">
                    <h2>Halo, Pelanggan Baru!</h2>
                    <p>Belanja aksesoris mobil berkualitas dan booking jadwal pemasangan langsung di bengkel {{ $site['site_name'] }}.</p>
                    <a href="{{ route('register') }}" class="auth-ghost" data-auth-switch="register">DAFTAR</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var container = document.getElementById('auth-container');
        if (!container) return;
        container.querySelectorAll('[data-auth-switch]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                var isRegister = el.getAttribute('data-auth-switch') === 'register';
                container.classList.toggle('right-panel-active', isRegister);
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', isRegister ? container.dataset.urlRegister : container.dataset.urlLogin);
                }
            });
        });
        container.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-pw-target'));
                if (!target) return;
                var show = target.type === 'password';
                target.type = show ? 'text' : 'password';
                btn.classList.toggle('is-visible', show);
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    })();
</script>
