<div>
  <section class="hero min-h-screen" style="background-image: url('{{asset('assets/images/background/bg.png')}}');">
    <div class="hero-overlay bg-base-300/60"></div>
    <div class="hero-content text-neutral-content">
      <div class="max-w-7xl flex flex-col items-center justify-between sm:flex-row">
        <div class="w-full sm:w-1/2 order-2 sm:order-1">
          <div class="mb-5 flex items-center">
            <img src="{{asset($setting->site_logo ?? '')}}" alt="{{ $setting->site_name ?? '' }}" class="w-full text-primary">
          </div>
          <h1 class="text-center md:text-start">
            <span
              class="bg-linear-to-b from-secondary to-accent bg-clip-text text-transparent w-fit text-2xl sm:text-4xl font-bold">
              The 50th Annual Scientific Meeting of
              Indonesian Urological Association (ASMIUA 2027)
            </span>
          </h1>
          <p class="text-lg text-center md:text-start italic tracking-wider my-1 text-secondary">in conjunction with</p>
          <h1 class="text-center md:text-start">
            <span
              class="bg-linear-to-b from-secondary to-accent bg-clip-text text-transparent w-fit text-lg sm:text-2xl font-bold">
              21st Biennal Meeting of the
              Asia Pacific Society for Sexual Medicine (APSSM)
            </span>
          </h1>
          <p class="my-5 text-secondary">
            "{{ $detail?->event_theme }}"
          </p>
          <div class="card shadow-lg shadow-accent/10 ">
            <div class="card-body text-secondary">
              <div class="inline-flex flex-wrap items-center mb-2 gap-3">
                <div class="flex items-center gap-1.5">
                  <i class="fa fa-calendar-o text-3xl"></i>
                  <div class="flex-1 min-w-0 ms-4">
                    <p class="text-sm font-medium  truncate">
                      {{ $detail?->event_date_description }}
                    </p>
                    <p class="text-sm truncate">
                      {{ $detail?->event_date }}
                    </p>
                  </div>
                </div>
                <div class="flex items-center gap-1.5">
                  <i class="fa fa-map-marker text-3xl"></i>
                  <div class="flex-1 min-w-0 ms-4">
                    <p class="text-sm font-medium  truncate">
                      {{ $detail?->event_location }}
                    </p>
                    <p class="text-sm truncate">
                      {{ $detail?->event_location_description }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- <button
            class="btn btn-outline btn-primary rounded-2xl my-2">
            <span class="w-2 h-2 rounded-full bg-accent animate-ping"></span>
            <span class="">Register</span>
          </button> -->
        </div>
        <div class="w-full sm:w-1/2 order-1 sm:order-2 mt-16 sm:mt-0">
          <livewire:flyer />
        </div>
      </div>
    </div>
  </section>

  <section class="bg-linear-to-b from-accent to-base-100 px-10 py-10">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
      <div
        class="grid grid-cols-2 md:grid-cols-4 gap-6 divide-y md:divide-y-0 md:divide-x divide-accent/80 ">

        <div class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-100">
          <h2 class="card-title text-primary text-2xl">
            <span data-target="150">0+</span>
          </h2>
          <p class="">Speakers</p>
        </div>

        <div class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-200">
          <h2 class="card-title text-primary text-2xl">
            <span data-target="4">0+</span>
          </h2>
          <p class="">Congress days</p>
        </div>

        <div class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-300">
          <h2 class="card-title text-primary text-2xl">
            <span data-target="10">0+</span>
          </h2>
          <p class="">Workshop & Live Surgeries</p>
        </div>

        <div class="flex flex-col items-center justify-center gap-2 group cursor-pointer opacity-0 animate-fade-up animation-delay-400">
          <h2 class="card-title text-primary text-2xl">
            <span data-target="50">0+</span>
          </h2>
          <p class="">Parallel sessions</p>
        </div>

      </div>
    </div>
  </section>

  <x-section.card-menu />

  <livewire:carousel-sponsor />

  <section class="sm:pt-12 sm:pb-18 py-14 relative">
    <div class="pointer-events-none  absolute -z-10 -top-24 -left-24 w-64 h-64 rounded-full bg-accent/20 blur-3xl">
    </div>
    <div id="countdown-section" class="w-full max-w-4xl mx-auto">
      <div class=" overflow-hidden rounded-3xl p-6 sm:p-10">
        <div class="relative z-10 text-center space-y-6">
          <div class="space-y-2">
            <span
              class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase text-secondary border border-primary/70">
              <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
              Join us
            </span>
            <h2 class="text-3xl sm:text-5xl font-bold text-primary tracking-wide uppercase">
              Bali Awaits
            </h2>
            <p class="text-secondary pt-1 text-xs sm:text-sm">
              {{$detail?->event_date}} | {{$detail?->event_location}} {{$detail?->event_location_description}}
            </p>
          </div>
          @if ($detail?->date_countdown)
          <div id="countdown-grid" data-countdown-date="{{ $detail->date_countdown->toIso8601String() }}" class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 pt-2">
            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="days">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Days
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="hours">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Hours
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-base-100 hover:bg-accent border border-accent hover:border-primary p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/10">
              <div
                class="text-3xl sm:text-5xl font-extrabold tracking-tight text-secondary group-hover:text-white transition-colors tabular-nums"
                id="minutes">
                00
              </div>
              <div
                class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-primary group-hover:text-white transition-colors">
                Minutes
              </div>
              <div
                class="mt-3 h-1 w-8 mx-auto rounded-full bg-primary/30 group-hover:w-14 group-hover:bg-white transition-all duration-300">
              </div>
            </div>

            <div
              class="group relative rounded-2xl bg-linear-to-t from-accent to-primary text-white p-4 sm:p-6 shadow-md shadow-white/20 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-primary/30">
              <div class="pointer-events-none absolute inset-x-0 bottom-0 h-10 opacity-25 overflow-hidden">
                <svg class="w-[200%] h-full animate-wave-fast" viewBox="0 0 1200 120" preserveAspectRatio="none">
                  <path d="M0,40 C150,80 450,0 600,40 C750,80 1050,0 1200,40 L1200,120 L0,120 Z" fill="#ffffff"></path>
                </svg>
              </div>
              <div class="text-3xl sm:text-5xl font-extrabold tracking-tight tabular-nums" id="seconds">
                00
              </div>
              <div class="mt-1.5 text-xs sm:text-sm font-semibold uppercase tracking-widest text-white">
                Seconds
              </div>
              <div class="mt-3 h-1 w-10 mx-auto rounded-full bg-primary/50 animate-soft-pulse"></div>
            </div>
          </div>
          <p id="countdown-finished" class="hidden">The event has started.</p>
          @else
          <p>Countdown date is not available.</p>
          @endif

          <div class="py-6">
            <button class="btn btn-accent btn-outline rounded-xl uppercase px-4"><i class="fa-solid fa-edit mr-2"></i>
              Register Now</button>
          </div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 sm:h-24 overflow-hidden leading-none">

          <svg class="absolute bottom-0 left-0 w-[200%] h-full animate-wave-slow text-primary/15" viewBox="0 0 1200 120"
            preserveAspectRatio="none">
            <path d="M0,30 C150,80 450,-20 600,30 C750,80 1050,-20 1200,30 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-[200%] h-4/5 animate-wave-medium text-secondary/20"
            viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,50 C150,0 450,100 600,50 C750,0 1050,100 1200,50 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

          <svg class="absolute bottom-0 left-0 w-[200%] h-3/5 animate-wave-fast text-primary/20" viewBox="0 0 1200 120"
            preserveAspectRatio="none">
            <path d="M0,45 C150,85 450,5 600,45 C750,85 1050,5 1200,45 L1200,120 L0,120 Z" fill="currentColor"></path>
          </svg>

        </div>
      </div>
    </div>
  </section>
</div>