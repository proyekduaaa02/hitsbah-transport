@props(['jasa', 'index' => null])
<article class="group card relative flex h-full flex-col overflow-hidden p-5 transition duration-300 ease-out before:absolute before:inset-x-0 before:top-0 before:h-1 before:origin-left before:scale-x-0 before:bg-gradient-to-r before:from-red-600 before:to-rose-400 before:transition-transform before:duration-300 before:content-[''] hover:-translate-y-1.5 hover:shadow-[0_22px_44px_-22px_rgba(17,17,17,0.28)] group-hover:before:scale-x-100 hover:before:scale-x-100">
    @if ($index !== null)
        <span class="font-display tabular-nums pointer-events-none absolute right-5 top-4 select-none text-3xl font-black text-slate-100 transition-colors group-hover:text-red-100">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
    @endif
    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent-soft text-accent transition duration-300 group-hover:bg-accent group-hover:text-white">
        <x-icon name="wrench" size="h-6 w-6" class="transition duration-300 group-hover:-rotate-12 group-hover:scale-110" />
    </div>
    <h3 class="mt-4 text-base font-semibold text-fg"><a href="{{ route('jasa.show', $jasa) }}" class="transition-colors hover:text-accent">{{ $jasa->nama }}</a></h3>
    <p class="mt-2 line-clamp-3 flex-1 text-sm text-muted">{{ $jasa->deskripsi }}</p>
    <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
        <div>
            <p class="font-display text-lg font-extrabold tabular-nums text-fg">{{ rupiah($jasa->harga) }}</p>
            <p class="mt-1 inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600"><x-icon name="clock" size="h-3.5 w-3.5" /> {{ $jasa->durasi_label }}</p>
        </div>
        <a href="{{ route('jasa.show', $jasa) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-accent transition duration-300 md:translate-y-1 md:opacity-0 md:group-hover:translate-y-0 md:group-hover:opacity-100 md:group-focus-within:translate-y-0 md:group-focus-within:opacity-100">
            Booking <x-icon name="arrow-right" size="h-4 w-4" class="transition group-hover:translate-x-0.5" />
        </a>
    </div>
</article>
