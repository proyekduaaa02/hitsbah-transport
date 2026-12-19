@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<style>
    .ev-page{background:#f8fafc;min-height:calc(100vh - 4rem);padding:40px 16px}
    .ev-card{max-width:480px;margin:0 auto;background:#ffffff;border-radius:20px;border:1px solid #e2e8f0;box-shadow:0 10px 30px -10px rgba(15,23,42,.08);overflow:hidden}
    .ev-head{background:#dc2626;color:#ffffff;padding:32px 28px;text-align:center}
    .ev-head-icon{width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,.2);margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:28px}
    .ev-head-title{font-size:24px;font-weight:800;line-height:1.3;margin:0}
    .ev-head-sub{font-size:14px;opacity:.9;margin-top:6px}
    .ev-body{padding:32px 28px}
    .ev-message{font-size:15px;color:#334155;line-height:1.6;margin-bottom:24px}
    .ev-message strong{color:#0f172a}
    .ev-email{display:inline-block;margin-bottom:24px;padding:10px 16px;border-radius:10px;background:#f1f5f9;color:#475569;font-size:14px;font-weight:700;border:1px solid #e2e8f0;word-break:break-all}
    .ev-actions{display:flex;flex-direction:column;gap:12px}
    .ev-btn{display:inline-flex;align-items:center;justify-content:center;width:100%;height:46px;border-radius:12px;background:#dc2626;color:#ffffff;font-size:14px;font-weight:700;letter-spacing:.08em;text-decoration:none;box-shadow:0 8px 18px -8px rgba(220,38,38,.7);transition:background-color .2s,transform .15s}
    .ev-btn:hover{background:#b91c1c;transform:translateY(-1px)}
    .ev-btn-outline{display:inline-flex;align-items:center;justify-content:center;width:100%;height:44px;border-radius:12px;border:1.5px solid #cbd5e1;background:#ffffff;color:#0f172a;font-size:14px;font-weight:700;text-decoration:none;transition:border-color .2s,color .2s,background-color .2s}
    .ev-btn-outline:hover{border-color:#dc2626;color:#dc2626;background:#fef2f2}
    .ev-divider{display:flex;align-items:center;gap:12px;margin:20px 0;color:#94a3b8;font-size:12px;font-weight:600}
    .ev-divider::before,.ev-divider::after{content:'';flex:1;height:1px;background:#e2e8f0}
    .ev-footer{text-align:center;margin-top:24px;font-size:13px;color:#64748b}
    .ev-footer a{color:#dc2626;font-weight:700;text-decoration:none}
    .ev-footer a:hover{text-decoration:underline}
    @media (max-width:480px){
        .ev-page{padding:20px 16px}
        .ev-head{padding:24px 20px}
        .ev-body{padding:24px 20px}
    }
</style>

<div class="ev-page">
    <div class="ev-card">
        <div class="ev-head">
            <div class="ev-head-icon">&#10003;</div>
            <h1 class="ev-head-title">Verifikasi Email Anda</h1>
            <p class="ev-head-sub">HITSBAH Transport</p>
        </div>
        <div class="ev-body">
            <p class="ev-message">Silakan cek email Anda (<span class="ev-email">{{ auth()->user()->email }}</span>) untuk verifikasi akun Anda. Klik tautan verifikasi yang telah kami kirim untuk melanjutkan.</p>
            <div class="ev-actions">
                <form action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <button type="submit" class="ev-btn">Kirim Ulang Email Verifikasi</button>
                </form>
                <div class="ev-divider">ATAU</div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="ev-btn-outline">Keluar</button>
                </form>
            </div>
        </div>
        <div class="ev-footer">
            Belum menerima email? <a href="{{ route('verification.send') }}">Kirim ulang di sini</a>.
        </div>
    </div>
</div>
@endsection
