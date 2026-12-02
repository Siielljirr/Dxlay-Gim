
<a href="{{ url('/gim/' . $game->id_game) }}"
   class="group block overflow-hidden rounded-md bg-panel transition hover:-translate-y-1 hover:shadow-xl hover:shadow-black/40">

    <div class="aspect-[4/3] overflow-hidden bg-tile">
        @if ($game->cover_url)
            <img
                src="{{ $game->cover_url }}"
                alt="{{ $game->nama_game }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
            >
        @else
            <div class="flex h-full items-center justify-center text-sm text-slate-400">
                Foto belum tersedia
            </div>
        @endif
    </div>

    <div class="p-3">
        <div class="truncate text-sm font-bold">
            {{ $game->nama_game }}
        </div>

        <div class="mt-1 flex items-center justify-between text-xs">
            <span class="text-slate-400">
                {{ $game->category?->nama_category ?? '-' }}
            </span>

            <span class="{{ $game->harga > 0 ? 'text-orange-400' : 'text-brand' }} font-semibold">
                {{ $game->harga_label }}
            </span>
        </div>
    </div>
</a>
