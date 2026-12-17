<footer class="site-footer mt-20 border-t border-slate-200/80 bg-white text-muted">
    <div data-stagger="90" style="display: grid; grid-template-columns: 1.4fr 0.7fr 1.2fr 1.3fr; gap: 2.5rem; align-items: start;" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div>
            <x-logo />
            <p class="mt-4 max-w-xs text-sm leading-relaxed">{{ $site['deskripsi'] }}</p>
        </div>

        <div>
            <h3 style="margin-top: 0;" class="text-sm font-semibold uppercase tracking-wider text-fg">Menu</h3>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ([['Home', route('home')], ['Produk', route('produk.index')], ['Jasa', route('jasa.index')], ['Tentang', route('home').'#tentang']] as [$l, $u])
                    <li><a href="{{ $u }}" class="inline-block transition duration-200 hover:translate-x-0.5 hover:text-red-600">{{ $l }}</a></li>
                @endforeach
                <li>@auth<a href="{{ auth()->user()->dashboardUrl() }}" class="inline-block transition duration-200 hover:translate-x-0.5 hover:text-red-600">Dashboard</a>@else<a href="{{ route('login') }}" class="inline-block transition duration-200 hover:translate-x-0.5 hover:text-red-600">Login</a>@endauth</li>
            </ul>
        </div>

        <div>
            <h3 style="margin-top: 0;" class="text-sm font-semibold uppercase tracking-wider text-fg">Kontak</h3>
            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex items-start gap-2">
                    <x-icon name="map-pin" size="h-5 w-5" style="flex-shrink: 0;" class="mt-0.5 text-accent" />
                    <span>{{ $site['alamat'] }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <x-icon name="phone" size="h-5 w-5" style="flex-shrink: 0;" class="text-accent" />
                    <span>{{ $site['kontak'] }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <x-icon name="mail" size="h-5 w-5" style="flex-shrink: 0;" class="text-accent" />
                    <span class="break-all">{{ $site['email'] }}</span>
                </li>
            </ul>
        </div>

        <div>
            <h3 style="margin-top: 0;" class="text-sm font-semibold uppercase tracking-wider text-fg">Lokasi Kami</h3>
            <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 shadow-sm">
                <iframe src="https://maps.google.com/maps?q=Desa%20Pengauban%2C%20Kecamatan%20Lelea%2C%20Kabupaten%20Indramayu&t=&z=13&ie=UTF8&iwloc=&output=embed" style="height: 155px; width: 100%; display: block; border: 0;" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi HITSBAH Transport"></iframe>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=Desa+Pengauban%2C+Kecamatan+Lelea%2C+Kabupaten+Indramayu%2C+Jawa+Barat" target="_blank" rel="noopener noreferrer" class="mt-3 inline-block text-sm font-semibold text-red-700 transition duration-200 hover:translate-x-0.5">Lihat Rute di Google Maps &rarr;</a>
        </div>
    </div>

    <div class="border-t border-line py-5 text-center text-xs">&copy; {{ date('Y') }} {{ $site['nama_usaha'] }}. Seluruh hak cipta dilindungi.</div>
</footer>