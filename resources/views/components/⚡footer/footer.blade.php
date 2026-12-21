<footer id="footer-contact" class="bg-base-100 border-t-2 border-primary mt-auto">
    @foreach ($settings?->webDetails ?? [] as $setting)
    <div class="border-b border-primary/20 ">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <h3 class="text-4xl font-bold text-accent">{{$settings?->site_name ?? '' }}</h3>
                <p class="text-sm mt-1 italic">Theme: {{ $setting->event_theme ?? '' }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <div class="space-y-4">
                <img src="{{asset('assets/images/logo-dark.png')}}" alt="ASMIUA 2027 × APSSM Logo" class="w-44 md:w-36">
                <div class="text-xs leading-relaxed ">
                    @if ($setting->event_title !== null)
                    {!! str($setting->event_title)->markdown() !!}
                    @endif
                </div>
                {{-- <p class="text-xs leading-relaxed">
                    The 50th Annual Scientific Meeting of <br> Indonesian Urological Association (ASMIUA 2027) <br>
                    in conjunction with <br> 21st Biennal Meeting of the <br> Asia Pacific Society for Sexual Medicine
                    (APSSM)
                </p> --}}
                <div class="flex gap-3 pt-1">
                    <a href="https://www.instagram.com/{{ $setting->instagram_icon }}" target="_blank"
                        aria-label="Instagram"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/{{ $setting->whatsapp_icon }}" target="_blank" aria-label="WhatsApp"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-brands fa-whatsapp"></i></a>
                    <a href="tel:{{ $setting->mobile_icon }}" target="_blank" aria-label="Mobile"
                        class="w-9 h-9 rounded-lg bg-obsidian-card border border-primary/30 hover:bg-primary hover:text-obsidian flex items-center justify-center transition-colors"><i
                            class="fa-solid fa-mobile-screen-button"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="font-extrabold text-accent text-sm uppercase tracking-widest mb-4">Quick Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{route('welcome-message')}}" wire:navigate
                            class="hover:text-accent transition-colors">Welcome Messages</a></li>
                    <li><a href="{{route('faculties')}}" wire:navigate
                            class="hover:text-accent transition-colors">Faculties</a></li>
                    <li><a href="{{route('at-glance')}}" wire:navigate
                            class="hover:text-accent transition-colors">Scientific Program</a></li>
                    <li><a href="{{route('reg&acc')}}" wire:navigate
                            class="hover:text-accent transition-colors">Registration</a></li>
                    <li><a href="{{route('submission-abstract')}}" wire:navigate
                            class="hover:text-accent transition-colors">Submission</a></li>
                    <li><a href="{{route('venue')}}" wire:navigate class="hover:text-accent transition-colors">Venue</a>
                    </li>
                </ul>
            </div>

            <!-- Congress Secretariat -->
            <div>
                <h4 class="font-extrabold text-accent text-sm uppercase tracking-wider mb-4">Congress Secretariat
                </h4>
                <ul class="space-y-3 text-sm text-ivory-muted">
                    @if ($setting->event_secretariat !== null)
                    <li class="flex items-start gap-2.5">
                        {!! str($setting->event_secretariat)->markdown() !!}
                    </li>
                    @endif
                    @if ($setting->event_email !== null)
                    <li class="flex items-center gap-2.5">
                        {!! str($setting->event_email)->markdown() !!}
                    </li>
                    @endif
                    @if ($setting->event_phone !== null)
                    <li class="flex items-center gap-2.5">
                        {!! str($setting->event_phone)->markdown() !!}
                    </li>
                    @endif
                    @if ($setting->event_whatsapp !== null)
                    <li class="flex items-center gap-2.5">
                        {!! str($setting->event_whatsapp)->markdown() !!}
                    </li>
                    @endif
                    @if ($setting->event_instagram !== null)
                    <li class="flex items-center gap-2.5">
                        {!! str($setting->event_instagram)->markdown() !!}
                    </li>
                    @endif
                    @if ($setting->event_mobile !== null)
                    <li class="flex items-center gap-2.5">
                        {!! str($setting->event_mobile)->markdown() !!}
                    </li>
                    @endif
                </ul>
            </div>
        </div>

    </div>
    <div class="sm:py-5 py-2 bg-base-300 border-t border-primary/15 ">
        <div
            class="w-full max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-secondary/30">
            <p>MIS - IT Pharma-Pro © {{ now()->year }}</p>
            <div class="flex gap-5">
                <a class="hover:text-accent hover:cursor-pointer">Privacy Policy</a>
                <a class="hover:text-accent hover:cursor-pointer">Terms & Conditions</a>
            </div>
        </div>
    </div>
    @endforeach
</footer>