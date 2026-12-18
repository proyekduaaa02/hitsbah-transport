@php
    $isReset = $mode === 'reset';
@endphp

<style>
    .pw-wrapper{position:relative;overflow:hidden;display:flex;justify-content:center;align-items:center;padding:48px 16px;min-height:640px;width:100%;background:#020617}
    .pw-container{position:relative;z-index:10;width:100%;max-width:900px;min-height:560px;background:#ffffff;border-radius:28px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,.35);color:#111827}
    .pw-form{position:relative;width:50%;min-height:560px;display:flex;flex-direction:column;justify-content:center;padding:36px 48px}
    .pw-visual{position:absolute;top:0;right:0;width:50%;height:100%;min-height:560px;display:flex;align-items:center;justify-content:center;padding:0 44px;overflow:hidden;border-radius:90px 0 0 90px;background:linear-gradient(135deg,#ef4444 0%,#dc2626 45%,#b91c1c 100%);color:#ffffff;text-align:center}
    .pw-visual::before,.pw-visual::after{content:"";position:absolute;border-radius:9999px;background:rgba(255,255,255,.08);pointer-events:none}
    .pw-visual::before{width:260px;height:260px;top:-90px;left:38%}
    .pw-visual::after{width:200px;height:200px;bottom:-70px;right:6%}
    .pw-visual-content{position:relative;z-index:2}
    .pw-visual h2{font-size:28px;font-weight:800;line-height:1.2;color:#ffffff}
    .pw-visual p{margin:14px 0 28px;font-size:14px;line-height:1.7;color:rgba(255,255,255,.9);max-width:300px}
    .auth-brand{display:inline-flex;align-items:center;gap:8px;align-self:flex-start;padding:6px 12px;border-radius:9999px;background:#fef2f2;color:#dc2626;font-size:11px;font-weight:800;letter-spacing:.14em;text-transform:uppercase}
    .auth-brand span{width:6px;height:6px;border-radius:9999px;background:#dc2626}
    .auth-title{margin-top:14px;font-size:28px;font-weight:800;line-height:1.2;color:#111827}
    .auth-sub{margin-top:6px;font-size:14px;color:#6b7280}
    .auth-fields{display:flex;flex-direction:column;gap:12px;margin-top:22px}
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
    .auth-error{margin-top:5px;font-size:12px;color:#dc2626}
    .auth-notice{margin-top:14px;padding:10px 12px;border-radius:10px;background:#ecfdf5;border:1px solid #a7f3d0;color:#047857;font-size:13px;line-height:1.5}
    .auth-btn{display:inline-flex;align-items:center;justify-content:center;width:100%;height:46px;margin-top:20px;border:0;border-radius:10px;background:#dc2626;color:#ffffff;font-size:13px;font-weight:800;letter-spacing:.14em;cursor:pointer;box-shadow:0 10px 20px -10px rgba(220,38,38,.7);transition:background-color .2s,transform .1s}
    .auth-btn:hover{background:#b91c1c}
    .auth-btn:active{transform:scale(.98)}
    .auth-ghost{display:inline-flex;align-items:center;justify-content:center;height:44px;padding:0 44px;border:1px solid #ffffff;border-radius:9999px;background:transparent;color:#ffffff;font-size:13px;font-weight:800;letter-spacing:.14em;text-decoration:none;transition:background-color .2s,transform .1s}
    .auth-ghost:hover{background:rgba(255,255,255,.15)}
    .auth-ghost:active{transform:scale(.97)}
    .auth-switch{display:none}
    @media (max-width:768px){
        .pw-wrapper{min-height:calc(100vh - 68px);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:20px 16px 96px;background:#020617}
        .pw-container{width:100%;max-width:400px;height:auto;min-height:unset;margin:0 auto;border-radius:24px;padding:20px 20px 24px;box-shadow:0 12px 32px rgba(15,23,42,.08);background:#ffffff}
        .pw-form{position:relative;width:100%;min-height:unset;padding:0}
        .pw-form form{padding:0;min-height:unset}
        .pw-visual{display:none}
        .auth-brand{align-self:center}
        .auth-title,.auth-sub{text-align:center}
        .auth-title{font-size:24px}
        .auth-fields{gap:13px;margin-top:18px}
        .auth-btn{margin-top:18px}
        .auth-switch{display:block;margin-top:14px;text-align:center;font-size:13px;color:#6b7280}
        .auth-switch a{font-weight:700;color:#dc2626;text-decoration:none}
    }
</style>

<div class="pw-wrapper">
    <img src="https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1920&q=80" onerror="this.onerror=null;this.src='{{ asset('images/login-car.webp') }}';" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full scale-100 object-cover object-center opacity-85">
    <div class="pointer-events-none absolute inset-0 bg-slate-950/45" style="background-image: radial-gradient(circle at center, transparent 35%, rgba(2, 6, 23, 0.55) 100%);" aria-hidden="true"></div>
    <div class="pw-container">
        <div class="pw-form">
            <form method="POST" action="{{ $isReset ? route('password.update') : route('password.email') }}" novalidate>
                @csrf
                @if ($isReset)<input type="hidden" name="token" value="{{ $token }}">@endif
                <span class="auth-brand"><span></span>{{ $site['site_name'] }}</span>
                <h1 class="auth-title">{{ $isReset ? 'Atur Ulang Password' : 'Lupa Password?' }}</h1>
                <p class="auth-sub">{{ $isReset ? 'Buat password baru untuk mengamankan akun Anda.' : 'Masukkan email terdaftar untuk menerima tautan pengaturan ulang password.' }}</p>
                @if (session('status'))<p class="auth-notice">{{ session('status') }}</p>@endif
                <div class="auth-fields">
                    <div>
                        <label for="password-email" class="sr-only">Email</label>
                        <input id="password-email" type="email" name="email" value="{{ old('email', $isReset ? $email : '') }}" placeholder="Email" autocomplete="email" required @class(['auth-input', 'is-invalid' => $errors->has('email')])>
                        @if ($errors->has('email'))<p class="auth-error">{{ $errors->first('email') }}</p>@endif
                    </div>
                    @if ($isReset)
                        <div>
                            <label for="reset-password" class="sr-only">Password Baru</label>
                            <div class="auth-pw-wrap">
                                <input id="reset-password" type="password" name="password" placeholder="Password Baru (min. 8)" autocomplete="new-password" required @class(['auth-input', 'auth-input-pw', 'is-invalid' => $errors->has('password')])>
                                <button type="button" class="toggle-password-btn no-loading" data-no-loading="true" data-pw-target="reset-password" aria-label="Tampilkan password">
                                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="reset-password-confirmation" class="sr-only">Konfirmasi Password Baru</label>
                            <div class="auth-pw-wrap">
                                <input id="reset-password-confirmation" type="password" name="password_confirmation" placeholder="Ulangi Password Baru" autocomplete="new-password" required @class(['auth-input', 'auth-input-pw', 'is-invalid' => $errors->has('password')])>
                                <button type="button" class="toggle-password-btn no-loading" data-no-loading="true" data-pw-target="reset-password-confirmation" aria-label="Tampilkan password">
                                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                                </button>
                            </div>
                            @if ($errors->has('password'))<p class="auth-error">{{ $errors->first('password') }}</p>@endif
                        </div>
                    @endif
                </div>
                <button type="submit" class="auth-btn">{{ $isReset ? 'ATUR ULANG PASSWORD' : 'KIRIM LINK RESET' }}</button>
                <p class="auth-switch">Ingat password Anda? <a href="{{ route('login') }}">Masuk</a></p>
            </form>
        </div>
        <div class="pw-visual">
            <div class="pw-visual-content">
                <h2>{{ $isReset ? 'Password Baru' : 'Lupa Password?' }}</h2>
                <p>{{ $isReset ? 'Gunakan password minimal 8 karakter dan hindari kombinasi yang mudah ditebak.' : 'Kami akan mengirim tautan pengaturan ulang password ke email terdaftar Anda.' }}</p>
                <a href="{{ route('login') }}" class="auth-ghost">KEMBALI MASUK</a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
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
