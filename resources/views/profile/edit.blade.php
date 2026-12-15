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
    .pf-avatar{position:relative;width:76px;height:76px;border-radius:50%;border:4px solid #ffffff;background:#111827;color:#ffffff;box-shadow:0 6px 16px rgba(0,0,0,.12);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;text-transform:uppercase;overflow:hidden;cursor:pointer}
    .pf-avatar-img{width:100%;height:100%;object-fit:cover;object-position:center;display:block}
    .pf-avatar-overlay{position:absolute;inset:0;background:rgba(15,23,42,.55);color:#ffffff;font-size:12px;font-weight:700;letter-spacing:.02em;text-transform:none;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s ease}
    .pf-avatar:hover .pf-avatar-overlay{opacity:1}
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
    .pf-pw-fields{max-height:0;opacity:0;overflow:hidden;margin-top:0;transition:max-height .3s ease,opacity .22s ease,margin-top .22s ease}
    .pf-pw-box.is-open .pf-pw-fields{max-height:520px;opacity:1;margin-top:16px;padding-top:14px;border-top:1px solid #e2e8f0}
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
                        <label for="pf-avatar-input" class="pf-avatar" title="Ganti foto profil">
                            <img id="pf-avatar-preview" src="{{ $user->avatar_url ?? '' }}" alt="{{ $user->nama }}" class="pf-avatar-img" style="{{ $user->avatar_url ? '' : 'display:none;' }}">
                            <span id="pf-avatar-initial" style="{{ $user->avatar_url ? 'display:none;' : '' }}">{{ mb_substr($user->nama, 0, 1) }}</span>
                            <span class="pf-avatar-overlay">Ganti</span>
                        </label>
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
                        $pwOpen = $errors->has('current_password') || $errors->has('password') || $errors->has('password_lama') || $errors->has('password_baru') || $errors->has('password_confirmation');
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
                            <div class="pf-field">
                                <label for="pf-password-lama" class="pf-label">Password Lama</label>
                                <div class="pf-input-wrap">
                                    <input id="pf-password-lama" type="password" name="password_lama" autocomplete="current-password" class="pf-input pf-input-pw {{ $errors->has('password_lama') ? 'is-invalid' : '' }}">
                                    <button type="button" class="pf-eye" data-pf-toggle="pf-password-lama" aria-label="Tampilkan password">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                    </button>
                                </div>
                                @error('password_lama')<p class="pf-err">{{ $message }}</p>@enderror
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
                                    <label for="pf-password-confirmation" class="pf-label">Konfirmasi Password</label>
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

<script>
    (function () {
        var box = document.getElementById('pf-pw-box');
        var head = document.getElementById('pf-pw-head');
        var btn = document.getElementById('pf-pw-btn');
        var pwIds = ['pf-password-lama', 'pf-password', 'pf-password-confirmation'];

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
                        el.type = 'password';
                    }
                });
            }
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
                if (avatarInitial) avatarInitial.style.display = 'block';
                removeBtn.style.display = 'none';
            });
        }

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
