<div class="space-y-4">
    <div>
        <div class="mb-2.5 flex items-start sm:items-center justify-between gap-2">
            <span class="form-label mb-0">Pilih Jasa Pemasangan @if ($opsional)<span class="font-normal text-ink-500">(opsional, bisa lebih dari satu)</span>@else<span class="font-normal text-ink-500">(bisa pilih lebih dari satu)</span>@endif</span>
            <span x-show="selectedServices.length > 0" x-cloak class="shrink-0 whitespace-nowrap rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700" x-text="selectedServices.length + ' jasa dipilih'"></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 sm:gap-3">
            @foreach ($jasa as $j)
                <label class="relative flex cursor-pointer items-start gap-3 rounded-xl border p-3 sm:p-4 transition-all duration-150"
                       :class="isSelected('{{ $j->id_services }}') ? 'border-red-600 bg-red-50/60 ring-1 ring-red-600/20 shadow-sm' : 'border-slate-200 bg-white hover:border-slate-300'">
                    <input type="checkbox"
                           name="services[]"
                           value="{{ $j->id_services }}"
                           class="sr-only"
                           :checked="isSelected('{{ $j->id_services }}')"
                           @change="toggleService('{{ $j->id_services }}')">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md border transition-colors"
                          :class="isSelected('{{ $j->id_services }}') ? 'border-red-600 bg-red-600 text-white' : 'border-slate-300 bg-white text-transparent'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm sm:text-base font-bold leading-snug text-slate-900">{{ $j->nama }}</span>
                        <span class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-bold text-red-600">{{ rupiah($j->harga) }}</span>
                            <span class="text-slate-500">&bull; &plusmn; {{ $j->durasi_label }}</span>
                        </span>
                    </span>
                </label>
            @endforeach
        </div>

        @error('services')<p class="form-error mt-2">{{ $message }}</p>@enderror
        @error('services.*')<p class="form-error mt-2">{{ $message }}</p>@enderror
    </div>

    <div x-show="selectedServices.length > 0" x-cloak class="rounded-xl border border-slate-200 bg-slate-50/80 p-3.5 sm:p-4">
        <div class="flex items-center justify-between gap-2 border-b border-slate-200/80 pb-2">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Ringkasan Jasa Terpilih</span>
            <span class="shrink-0 whitespace-nowrap text-xs font-bold text-red-700" x-text="selectedServices.length + ' layanan'"></span>
        </div>
        <ul class="mt-2 divide-y divide-slate-200/60">
            <template x-for="item in selectedList" :key="item.id">
                <li class="flex items-start justify-between gap-3 py-1.5 text-xs sm:text-sm">
                    <span class="flex-1 min-w-0 leading-snug text-slate-700" x-text="item.nama"></span>
                    <span class="shrink-0 whitespace-nowrap font-semibold text-slate-900" x-text="rupiah(item.harga)"></span>
                </li>
            </template>
        </ul>
        <div class="mt-2 space-y-1.5 border-t border-slate-200 pt-2.5 text-xs sm:text-sm">
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium text-slate-600">Total Estimasi Waktu</span>
                <span class="shrink-0 whitespace-nowrap font-semibold text-slate-900" x-text="'± ' + totalDurasiLabel"></span>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="font-semibold text-slate-800">Total Estimasi Biaya</span>
                <span class="shrink-0 whitespace-nowrap font-extrabold text-red-600" x-text="rupiah(hargaJasa)"></span>
            </div>
        </div>
    </div>

    <div x-show="selectedServices.length > 0" x-cloak class="space-y-4">
        <div class="flex items-start gap-2 rounded-lg bg-ink-50 p-3 text-xs text-ink-600">
            <x-icon name="map-pin" size="h-4 w-4" class="mt-0.5 text-brand-600" />
            <span>Pemasangan dilakukan <strong>di tempat (bengkel {{ $site['site_name'] }})</strong>: {{ $site['alamat'] }}. Total estimasi waktu &plusmn; <span x-text="totalDurasiLabel"></span>.</span>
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
