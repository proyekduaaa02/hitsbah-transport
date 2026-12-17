@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="relative flex min-h-[calc(100vh-80px)] items-center justify-center overflow-hidden bg-slate-50 bg-automotive-grid px-4 py-10 pb-24 lg:py-14 lg:pb-14">
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-red-500/5 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-slate-900/5 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 grid w-full max-w-[1000px] grid-cols-1 overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl shadow-slate-900/10 lg:grid-cols-12">
        <div class="flex flex-col justify-center p-7 sm:p-10 lg:col-span-6 lg:p-12">
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-red-100 bg-red-50 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-red-600">
                <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                HITSBAH TRANSPORT
            </span>
            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Masuk ke Akun</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Lanjutkan belanja dan pantau jadwal pemasangan Anda.</p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-red-200/80 bg-red-50 px-4 py-3 text-xs text-red-700 sm:text-sm" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" novalidate class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="auth_form" value="login">

                <div>
                    <label for="login-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition-all focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-500/10 @error('email') border-red-400 @enderror">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="login-password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </span>
                        <input id="login-password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required class="w-full rounded-xl border border-slate-200 bg-slate-50/80 py-3 pl-10 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition-all focus:border-red-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-500/10 @error('password') border-red-400 @enderror">
                        <button type="button" id="toggleLoginPassword" class="no-loading absolute right-3 top-1/2 flex -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg p-1 text-slate-400 transition-colors hover:text-slate-700" data-no-loading="true" aria-label="Tampilkan password">
                            <svg class="icon-eye h-4.5 w-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            <svg class="icon-eye-off hidden h-4.5 w-4.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 0 0 2.828 2.83M9.363 5.365A9.466 9.466 0 0 1 12 5c4.478 0 8.268 2.943 9.543 7a9.97 9.97 0 0 1-1.563 3.029m-2.14 2.138A9.956 9.956 0 0 1 12 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 0 1 3.746-4.782"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between gap-3 pt-0.5">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-600 sm:text-sm">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 text-red-600 accent-red-600 focus:ring-red-500/20">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-red-600 transition-colors hover:text-red-500">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-red-500 active:translate-y-0">
                    <span>Masuk ke Akun</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500 sm:text-sm">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-red-600 transition-colors hover:text-red-500">Daftar sekarang</a>
            </p>
        </div>

        <div class="relative hidden flex-col justify-between overflow-hidden bg-slate-950 p-10 text-white lg:col-span-6 lg:flex xl:p-12">
            <img src="https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?auto=format&fit=crop&w=1920&q=80" onerror="this.onerror=null;this.src='{{ asset('images/login-car.webp') }}';" alt="HITSBAH Transport Automotive" class="absolute inset-0 h-full w-full scale-105 object-cover object-center opacity-45" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-slate-950/80 to-red-950/55" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-20 -right-20 h-72 w-72 rounded-full bg-red-600/25 blur-3xl" aria-hidden="true"></div>

            <div class="relative z-10">
                <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-red-300 backdrop-blur-md">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-400"></span>
                    AKSES PELANGGAN
                </span>
            </div>

            <div class="relative z-10 my-auto py-8">
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-white">Halo, Pelanggan Baru!</h2>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-slate-300">Belanja aksesoris mobil berkualitas dan booking jadwal pemasangan langsung di bengkel HITSBAH Transport.</p>

                <ul class="mt-6 space-y-3 text-sm text-slate-200">
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/10 p-1.5 text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        </span>
                        <span>Stok &amp; harga aksesoris real-time</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/10 p-1.5 text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        </span>
                        <span>Booking jadwal bengkel tanpa antre</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/10 p-1.5 text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                        </span>
                        <span>Pantau status pesanan &amp; pembayaran</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10">
                <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-md transition-all duration-300 hover:bg-white hover:text-slate-950">
                    <span>Daftar Akun Baru</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('toggleLoginPassword');
        var input = document.getElementById('login-password');
        if (!btn || !input) return;

        var eyeOpen = btn.querySelector('.icon-eye');
        var eyeOff = btn.querySelector('.icon-eye-off');

        btn.addEventListener('click', function () {
            var isHidden = input.getAttribute('type') === 'password';
            input.setAttribute('type', isHidden ? 'text' : 'password');
            btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            if (eyeOpen && eyeOff) {
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeOff.classList.toggle('hidden', !isHidden);
            }
        });
    })();
</script>
@endsection
