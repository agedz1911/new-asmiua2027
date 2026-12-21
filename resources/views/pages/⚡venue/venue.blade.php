<div>
    <livewire:breadcrumbs title="Venue" category="Visiting" />

    <section class="py-16 sm:py-24 bg-base-300 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($venue)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: The Alana Yogyakarta & Cultural Highlights -->
                <div class="lg:col-span-6 space-y-6">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold text-neutral leading-tight">
                        {{ $venue->name }}
                    </h2>
                    <p class="text-white/50 leading-relaxed text-sm sm:text-md text-justify">
                        {{ $venue->caption }}
                    </p>

                    <div>
                        {!! str($venue->description)->markdown()->sanitizeHtml() !!}
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('visiting') }}" wire:navigate
                            class="btn btn-accent border-none rounded-full px-7 font-bold shadow-md hover:shadow-xl hover:shadow-neutral/10">
                            {{$venue->url_button}} <i
                                class="fa-solid fa-arrow-right ml-2 transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Yogyakarta Destination Photo Collage -->
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-2 gap-4">
                        @if ($mainPicture = $venue->pictures->first())
                        <div
                            class="col-span-2 relative rounded-3xl overflow-hidden shadow-xl h-60 border-4 border-accent">
                            <img src="{{ asset('storage/' . $mainPicture->image) }}"
                                onerror="this.src='https://placehold.co/900x450/967b1b/FFFFFF?text=Image+Not+Found'"
                                alt="{{ $mainPicture->title }}" class="w-full h-full object-cover" />
                            <div
                                class="absolute inset-0 bg-linear-to-t from-accent/90 via-transparent to-transparent flex items-end p-5">
                                <div>
                                    <span class="badge bg-accent border-none font-bold text-xs">{{
                                        $mainPicture->caption }}</span>
                                    <p class="font-display font-bold text-lg mt-1">
                                        {{ $mainPicture->title }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Additional pictures -->
                        @foreach ($venue->pictures->skip(1) as $picture)
                        <div class="relative rounded-2xl overflow-hidden shadow-lg h-44 border-2 border-white">
                            <img src="{{ asset('storage/' . $picture->image) }}"
                                onerror="this.src='https://placehold.co/450x350/1C9EB7/FFFFFF?text=Image+Not+Found'"
                                alt="{{ $picture->title }}" class="w-full h-full object-cover" />
                            <div
                                class="absolute inset-0 bg-linear-to-t from-slate-900/80 to-transparent flex items-end p-4">
                                <p class="font-bold text-sm text-white">{{ $picture->title }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="mt-8 py-2 overflow-hidden">
                <iframe class="w-full h-96 rounded-2xl shadow-lg shadow-primary/50"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3942.903891802298!2d115.2240997748215!3d-8.79509958990767!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2432481681435%3A0x28d2de6bdbd07735!2sBali%20Nusa%20Dua%20Convention%20Center!5e0!3m2!1sen!2sid!4v1797837742349!5m2!1sen!2sid"
                    style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>

            @else
            <p class="text-center text-neutral/70">Venue information is not available yet.</p>
            @endif
        </div>
    </section>
</div>