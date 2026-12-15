<style>
    .sp-select{position:relative;width:100%;max-width:100%}
    .sp-trigger{display:flex;align-items:center;justify-content:space-between;gap:10px;width:100%;min-height:46px;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:12px;background:#ffffff;color:#0f172a;font-size:14px;font-weight:500;text-align:left;cursor:pointer;transition:border-color .2s ease,box-shadow .2s ease}
    .sp-trigger.is-open{border-color:#dc2626;box-shadow:0 0 0 3px rgba(220,38,38,.1)}
    .sp-trigger.is-invalid{border-color:#dc2626}
    .sp-trigger-text{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .sp-trigger-arrow{width:18px;height:18px;color:#64748b;flex-shrink:0;transition:transform .2s ease}
    .sp-trigger.is-open .sp-trigger-arrow{transform:rotate(180deg);color:#dc2626}
    .sp-menu{position:absolute;left:0;right:0;top:calc(100% + 6px);width:100%;max-width:100%;box-sizing:border-box;z-index:50;background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;box-shadow:0 12px 28px rgba(15,23,42,.12);max-height:260px;overflow-y:auto}
    .sp-option{display:block;width:100%;padding:11px 14px;border:0;border-bottom:1px solid #f1f5f9;background:#ffffff;text-align:left;cursor:pointer;white-space:normal;word-break:break-word;transition:background-color .15s ease}
    .sp-option:last-child{border-bottom:0}
    .sp-option:hover{background:#f8fafc}
    .sp-option.is-selected{background:#fef2f2}
    .sp-opt-title{display:block;font-weight:600;font-size:13.5px;color:#0f172a;line-height:1.35}
    .sp-opt-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:3px;font-size:12px;line-height:1.3}
    .sp-opt-price{font-weight:700;color:#dc2626}
    .sp-opt-dur{color:#64748b}
</style>

@php
    $opsiJasa = $jasa->mapWithKeys(fn ($j) => [
        (string) $j->id_services => $j->nama.' — '.rupiah($j->harga).' ('.$j->durasi_label.')',
    ])->all();
    $placeholderJasa = $opsional ? 'Tanpa jasa pemasangan' : 'Pilih jasa pemasangan';
@endphp

<div class="space-y-4">
    <div x-data="{ openSelect: false, labels: @js($opsiJasa), emptyLabel: @js($placeholderJasa) }" @click.outside="openSelect = false" @keydown.escape.window="openSelect = false">
        <label for="id_services" class="form-label">Jasa Pemasangan @if ($opsional)<span class="font-normal text-ink-500">(opsional)</span>@endif</label>
        <input type="hidden" id="id_services" name="id_services" :value="idServices">
        <div class="sp-select">
            <button type="button" @click="openSelect = !openSelect" class="sp-trigger no-loading {{ $errors->has('id_services') ? 'is-invalid' : '' }}" :class="openSelect ? 'is-open' : ''" data-no-loading="true" aria-haspopup="listbox" :aria-expanded="openSelect">
                <span class="sp-trigger-text" x-text="(idServices && labels[String(idServices)]) ? labels[String(idServices)] : emptyLabel"></span>
                <svg class="sp-trigger-arrow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
            </button>

            <div x-show="openSelect" x-cloak class="sp-menu" role="listbox">
                @if ($opsional)
                    <button type="button" class="sp-option no-loading" data-no-loading="true" :class="!idServices ? 'is-selected' : ''" @click="idServices = ''; jam = ''; muatSlot(); openSelect = false;">
                        <span class="sp-opt-title">Tanpa jasa pemasangan</span>
                    </button>
                @endif
                @foreach ($jasa as $j)
                    <button type="button" class="sp-option no-loading" data-no-loading="true" :class="String(idServices) === '{{ $j->id_services }}' ? 'is-selected' : ''" @click="idServices = '{{ $j->id_services }}'; jam = ''; muatSlot(); openSelect = false;">
                        <span class="sp-opt-title">{{ $j->nama }}</span>
                        <span class="sp-opt-meta">
                            <span class="sp-opt-price">{{ rupiah($j->harga) }}</span>
                            <span class="sp-opt-dur">&bull; {{ $j->durasi_label }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
        @error('id_services')<p class="form-error">{{ $message }}</p>@enderror
    </div>

    <div x-show="idServices" x-cloak class="space-y-4">
        <div class="flex items-start gap-2 rounded-lg bg-ink-50 p-3 text-xs text-ink-600">
            <x-icon name="map-pin" size="h-4 w-4" class="mt-0.5 text-brand-600" />
            <span>Pemasangan dilakukan <strong>di tempat (bengkel {{ $site['site_name'] }})</strong>: {{ $site['alamat'] }}. Durasi &plusmn; <span x-text="durasi || '-'"></span>.</span>
        </div>

        <div>
            <label for="tanggal" class="form-label">Tanggal Pemasangan</label>
            <input id="tanggal" type="date" name="tanggal" x-model="tanggal" @change="jam = ''; muatSlot()" min="{{ now()->toDateString() }}" max="{{ now()->addDays(60)->toDateString() }}" class="form-input {{ $errors->has('tanggal') ? 'border-accent' : '' }}">
            @error('tanggal')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div x-show="tanggal">
            <span class="form-label">Jam Tersedia</span>
            <div x-show="memuat" class="flex items-center gap-2 text-sm text-ink-500"><svg class="spinner h-4 w-4" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg> Memuat jadwal...</div>
            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4" x-show="!memuat">
                <template x-for="s in slots" :key="s.jam">
                    <button type="button" :disabled="!s.tersedia" @click="jam = s.jam"
                            class="rounded-lg border px-3 py-2 text-sm font-semibold transition disabled:cursor-not-allowed disabled:bg-ink-50 disabled:text-ink-300 disabled:line-through"
                            :class="jam === s.jam ? 'border-brand-600 bg-brand-600 text-white shadow' : 'border-ink-200 bg-white text-ink-800 hover:border-brand-500'"
                            x-text="s.jam"></button>
                </template>
            </div>
            <p x-show="pesan" x-text="pesan" class="mt-2 text-sm text-accent"></p>
            @error('jam')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <input type="hidden" name="jam" :value="jam">
    </div>
</div>
