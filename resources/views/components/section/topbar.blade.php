<div class="sm:flex flex-row justify-between items-center bg-base-100/50 py-2 px-3 border-b border-secondary/50">

    <div class="hidden md:flex flex-wrap items-center gap-3 sm:gap-3 text-xs">
        <span class="flex items-center gap-1.5 text-secondary font-semibold">
            <i class="fa-regular fa-calendar-days text-secondary"></i>
            @if ($detail?->event_date)
            <span>{{ $detail->event_date }}</span>
            @endif
        </span>
        <!-- <span class="hidden md:inline text-secondary/30">|</span>
        <span class="hidden md:flex items-center gap-1.5 text-secondary font-semibold">
            <i class="fa-solid fa-location-dot text-secondary"></i>
            <span>Bali Nusa Dua Convention Center (BNDCC), Bali</span>
        </span> -->
    </div>

    <div class="flex items-center justify-between gap-3 text-xs ml-auto">
        <button class="hover:text-primary transition-colors hidden md:flex items-center gap-1.5 cursor-pointer">
            <i class="fa-solid fa-file-lines text-secondary"></i>
            <span>Submit an Abstract</span>
        </button>
        <span class="text-secondary/25 hidden md:block">|</span>
        @if ($detail?->whatsapp_icon)
        <a href="https://wa.me/{{ $detail->whatsapp_icon }}">
            <i class="fa-brands fa-whatsapp"></i>
            <span>{{ $detail->whatsapp_icon }}</span>
        </a>
        @endif
    </div>
</div>