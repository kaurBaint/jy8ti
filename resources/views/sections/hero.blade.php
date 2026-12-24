<!-- 1. STARTING HD PHOTO SLIDER & ATTRACTIVE YOGA & FITNESS INTRO -->
<section class="hero-section-bg relative overflow-hidden pt-6 pb-20 lg:pt-8 lg:pb-24 bg-gradient-to-b from-alabaster via-alabaster to-sand/55">
  <!-- Subtle Sacred Mandala Watermark -->
  <svg class="animate-mandala pointer-events-none absolute -top-24 -right-24 w-[520px] h-[520px] text-forest/[0.04]" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="0.6">
    <circle cx="100" cy="100" r="92" />
    <circle cx="100" cy="100" r="72" stroke-dasharray="4 4" />
    <circle cx="100" cy="100" r="52" />
    <polygon points="100,12 176,144 24,144" />
    <polygon points="100,188 176,56 24,56" />
  </svg>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 relative z-10 space-y-12 lg:space-y-16">
    <!-- PART A: FULL-WIDTH HD YOGA & FITNESS PHOTO SLIDER -->
    <div
      id="hero-slider"
      class="relative h-[410px] sm:h-[510px] lg:h-[590px] w-full rounded-[2rem] overflow-hidden shadow-2xl border-2 border-white bg-forest group"
      onmouseenter="pauseHeroSlider()"
      onmouseleave="resumeHeroSlider()"
    >
      @foreach ($heroSlides as $index => $slide)
        <div
          class="hero-slide absolute inset-0 {{ $index === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0 pointer-events-none' }}"
          data-slide-index="{{ $index }}"
        >
          <img
            src="{{ $slide['img'] }}"
            alt="{{ $slide['alt'] }}"
            class="w-full h-full object-cover object-center"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-charcoal/90 via-charcoal/35 to-charcoal/15"></div>

          <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10 lg:p-14 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div class="max-w-2xl space-y-3 text-alabaster">
              <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-gold text-charcoal text-[11px] font-extrabold uppercase tracking-widest shadow-md">
                <span class="w-1.5 h-1.5 rounded-full bg-terracotta"></span>
                {{ $slide['badge'] }}
              </span>
              <h2 class="font-editorial text-3xl sm:text-5xl lg:text-[3.5rem] font-semibold leading-[1.06] text-white drop-shadow-sm">
                {{ $slide['title'] }}
              </h2>
              <p class="text-sm sm:text-base text-alabaster/90 max-w-xl leading-relaxed">
                {{ $slide['subtitle'] }}
              </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0 pb-6 sm:pb-0">
              <button onclick="openBookingModal('Studio & Live Class Pass', 'Flexible Morning or Evening Session')" class="px-6 py-3.5 rounded-full bg-terracotta hover:bg-terracottaDark text-white text-xs sm:text-sm font-semibold tracking-wide transition shadow-lg">
                Book Your Mat →
              </button>
              <a href="#schedule" class="px-6 py-3.5 rounded-full bg-white/15 hover:bg-white hover:text-forest backdrop-blur-md border border-white/30 text-white text-xs sm:text-sm font-semibold transition">
                View Timetable
              </a>
            </div>
          </div>
        </div>
      @endforeach

      <!-- Previous / Next Controls -->
      <button
        type="button"
        onclick="prevHeroSlide()"
        aria-label="Previous Slide"
        class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-charcoal/45 hover:bg-terracotta text-white backdrop-blur-md border border-white/25 flex items-center justify-center transition shadow-lg"
      >
        ←
      </button>
      <button
        type="button"
        onclick="nextHeroSlide()"
        aria-label="Next Slide"
        class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-charcoal/45 hover:bg-terracotta text-white backdrop-blur-md border border-white/25 flex items-center justify-center transition shadow-lg"
      >
        →
      </button>

      <!-- Bottom Dots & Slide Counter -->
      <div class="absolute bottom-5 right-6 sm:bottom-6 sm:right-10 z-20 flex items-center gap-3 bg-charcoal/45 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/15">
        <div class="flex items-center gap-2" id="hero-slider-dots">
          @foreach ($heroSlides as $index => $slide)
            <button
              type="button"
              onclick="goToHeroSlide({{ $index }})"
              aria-label="Go to slide {{ $index + 1 }}"
              class="hero-dot h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-gold' : 'w-2.5 bg-white/50 hover:bg-white' }}"
            ></button>
          @endforeach
        </div>
        <span id="hero-slide-counter" class="text-[11px] font-bold text-white/90 tracking-wider pl-1 border-l border-white/20">
          01 / {{ str_pad((string) count($heroSlides), 2, '0', STR_PAD_LEFT) }}
        </span>
      </div>
    </div>

    <!-- PART B: ATTRACTIVE YOGA & FITNESS EDITORIAL INTRO BELOW SLIDER -->
    <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
      <!-- Left Column: Inspiring Yoga & Fitness Copy + Highlights + CTAs -->
      <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
        <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-sand border border-forest/15 text-forest text-xs font-bold uppercase tracking-widest">
          <span class="w-2 h-2 rounded-full bg-terracotta"></span>
          Global Online &bull; New Delhi &bull; Dubai
        </div>

        <h1 class="font-editorial font-semibold text-forest leading-[1.06] tracking-tight" style="font-size: clamp(2.45rem, 4.4vw, 4.1rem);">
          Move with <span class="italic font-normal text-terracotta">Strength,</span> Breathe with Freedom — Transform Body &amp; Mind.
        </h1>

        <p class="text-base sm:text-lg text-mutedText max-w-2xl mx-auto lg:mx-0 leading-relaxed">
          A global Yoga &bull; Fitness &bull; Wellness &bull; Lifestyle brand, bringing together movement, strength, flexibility, mindfulness and holistic wellbeing. Join us through <strong class="text-forest font-semibold">Global Online Sessions</strong> or at our studios in <strong class="text-forest font-semibold">New Delhi, India</strong> and <strong class="text-forest font-semibold">Dubai, UAE</strong>.
        </p>

        <!-- 3 Quick Yoga & Fitness Pillars -->
        <div class="grid sm:grid-cols-3 gap-3 text-left max-w-2xl mx-auto lg:mx-0">
          <div class="p-3.5 rounded-2xl bg-white border border-forest/10 shadow-xs">
            <span class="text-xs font-bold text-terracotta uppercase tracking-wider block">01 • Strength</span>
            <p class="text-sm font-semibold text-forest mt-0.5">Lean Core &amp; Posture</p>
          </div>
          <div class="p-3.5 rounded-2xl bg-white border border-forest/10 shadow-xs">
            <span class="text-xs font-bold text-terracotta uppercase tracking-wider block">02 • Mobility</span>
            <p class="text-sm font-semibold text-forest mt-0.5">Pain-Free Flexibility</p>
          </div>
          <div class="p-3.5 rounded-2xl bg-white border border-forest/10 shadow-xs">
            <span class="text-xs font-bold text-terracotta uppercase tracking-wider block">03 • Calm</span>
            <p class="text-sm font-semibold text-forest mt-0.5">Deep Stress Relief</p>
          </div>
        </div>

        <!-- Primary & Secondary CTAs -->
        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-1">
          <a href="#schedule" class="w-full sm:w-auto px-8 py-4 rounded-full bg-forest hover:bg-forestLight text-alabaster font-semibold text-sm tracking-wide transition shadow-lg shadow-forest/20 text-center">
            Explore Weekly Schedule
          </a>
          <button onclick="openAuthModal('trial')" class="w-full sm:w-auto px-8 py-4 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm tracking-wide transition shadow-lg shadow-terracotta/25">
            Start 7-Day Free Trial
          </button>
        </div>
      </div>

      <!-- Right Column: Interactive Sacred Breath Pacer + Trust Metrics + Review Card -->
      <div class="lg:col-span-5 space-y-5">
        <!-- Interactive Sacred Breath Pacer Widget -->
        <div class="p-5 rounded-3xl bg-white border border-forest/12 shadow-md flex items-center justify-between gap-4">
          <div class="flex items-center gap-4">
            <div class="relative w-14 h-14 flex items-center justify-center shrink-0">
              <div id="breath-ring" class="absolute inset-0 rounded-full bg-terracotta/20 scale-75 breath-orb"></div>
              <div id="breath-core" class="w-9 h-9 rounded-full bg-forest text-alabaster flex items-center justify-center text-sm shadow breath-orb">
                🪷
              </div>
            </div>
            <div class="text-left">
              <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-terracotta">Sacred Breath Pacer</span>
                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-sand text-forest">4-4-6 Reset</span>
              </div>
              <p id="breath-instruction" class="text-sm font-semibold text-forest mt-0.5">Tap start for a calm nervous system reset</p>
            </div>
          </div>
          <button id="breath-toggle-btn" onclick="toggleBreathPacer()" class="px-4 py-2.5 rounded-full bg-sand hover:bg-forest hover:text-alabaster text-forest text-xs font-bold transition shrink-0">
            Start Breath
          </button>
        </div>

        <!-- Highlight Quote Card -->
        <div class="p-5 rounded-3xl bg-gradient-to-br from-forest to-forestLight text-alabaster shadow-lg border border-gold/30 flex items-center gap-4">
          <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl shrink-0">🌿</div>
          <div>
            <div class="flex items-center gap-1 text-gold text-xs">★★★★★</div>
            <p class="text-sm font-semibold text-white mt-0.5">“My lower back pain vanished in 3 weeks and my daily energy doubled.”</p>
            <p class="text-[11px] text-alabaster/75 mt-1">Elena M. — Inner Circle Member</p>
          </div>
        </div>

        <!-- Trust Metrics Bar -->
        <div class="p-5 rounded-3xl bg-white border border-forest/10 shadow-xs grid grid-cols-3 gap-4 text-center">
          <div>
            <p class="font-editorial text-2xl sm:text-3xl font-bold text-forest">12+ Yrs</p>
            <p class="text-xs text-mutedText mt-0.5">Holistic Guidance</p>
          </div>
          <div class="border-x border-forest/10">
            <p class="font-editorial text-2xl sm:text-3xl font-bold text-terracotta">4,500+</p>
            <p class="text-xs text-mutedText mt-0.5">Global Students</p>
          </div>
          <div>
            <p class="font-editorial text-2xl sm:text-3xl font-bold text-forest">4.9 ★</p>
            <p class="text-xs text-mutedText mt-0.5">Studio Rating</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
