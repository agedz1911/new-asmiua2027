<div>
    <livewire:breadcrumbs title="Welcome Message" category="Congress Information" />

    <section class="py-16 sm:py-24 bg-base-300 md:-mt-20 px-3">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                @foreach ($messages as $message)
                @php
                $people = collect([
                    ['name' => $message->name, 'title' => $message->title, 'image' => $message->image],
                    ['name' => $message->name2, 'title' => $message->title2, 'image' => $message->image2],
                    ['name' => $message->name3, 'title' => $message->title3, 'image' => $message->image3],
                ])->filter(fn ($person) => filled($person['name']))->values();
                @endphp
                <div style="animation-delay: {{ $loop->index * 100 }}ms"
                    class="opacity-0 animate-fade-up card bg-base-300 rounded-3xl shadow-xl hover:shadow-accent/15 transition-shadow duration-300 border border-t-4 border-accent/30 border-t-accent hover:border-accent py-6 px-1 group hover:cursor-pointer w-full ">
                    <div class="card-body">
                        <div
                            class="text-secondary flex flex-wrap gap-x-10 gap-y-6 items-center justify-center md:justify-start mb-4">
                            @foreach ($people as $person)
                            <div class="flex flex-col md:flex-row gap-3 items-center justify-center md:justify-start">
                                <div class="{{ $people->count() > 1 ? 'w-24 h-24' : 'w-32 h-32' }} shrink-0">
                                    <div
                                        class="w-full h-full rounded-full p-1 bg-linear-to-br from-primary via-secondary to-primary shadow-lg">
                                        <img src="{{ asset($person['image']) }}"
                                            onerror="this.src='https://placehold.co/400x400/191410/D4AF37?text={{ urlencode($person['name']) }}'"
                                            alt="{{ $person['name'] }}"
                                            class="w-full h-full rounded-full object-cover object-top border-2 border-accent group-hover:scale-105 transition-transform duration-500" />
                                    </div>
                                </div>
                                <div class="text-center md:text-left">
                                    <h3
                                        class="font-bold {{ $people->count() > 1 ? 'text-lg md:text-xl' : 'text-2xl md:text-3xl' }} text-primary mt-2">
                                        {{ $person['name'] }}</h3>
                                    <p class="text-secondary mt-1 {{ $people->count() > 1 ? 'text-sm' : '' }}">{{
                                        $person['title'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="border-t border-accent/30 pt-6 px-1 text-justify">
                            {!! str($message->description)->markdown()->sanitizeHtml() !!}
                        </div>
                        <div
                            class="mt-4 card-footer border-t border-accent/30 flex flex-wrap gap-x-10 gap-y-4 justify-center md:justify-start">
                            @foreach ($people as $person)
                            <div class="flex flex-col gap-1 mt-5">  
                                <h3 class="font-bold text-lg text-primary mt-2">{{ $person['name'] }}</h3>
                                <p class="text-xs text-secondary mt-1">{{ $person['title'] }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>