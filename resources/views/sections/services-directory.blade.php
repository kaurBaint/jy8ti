<!-- 3B. INTERACTIVE SERVICES DIRECTORY (LINKTREE-INSPIRED CLICKABLE MENU) -->
<section id="services-directory" class="py-20 lg:py-24 bg-sand/70 border-y border-forest/10">
  <div class="max-w-3xl mx-auto px-4 sm:px-6">
    <div class="text-center mb-10 space-y-3">
      <div class="inline-block rounded-2xl overflow-hidden shadow-lg border-2 border-gold/60 bg-[#F5F0E6]">
        <img
          src="{{ asset('images/jy8ti-logo.jpg') }}"
          alt="JT8TI — Movement • Wellness • Longevity"
          class="h-20 w-auto object-contain"
        />
      </div>
      <span class="block text-xs font-bold uppercase tracking-[0.22em] text-terracotta">@JT8TI.wellness &bull; Find the Light. Live in Balance.</span>
      <h2 class="text-3xl sm:text-5xl font-semibold text-forest">Sessions, Courses &amp; Retreats</h2>
      <p class="text-sm sm:text-base text-mutedText max-w-xl mx-auto leading-relaxed">
        Tap any service below to explore full session details, choose Global Online or Studio (New Delhi / Dubai), and purchase or book instantly.
      </p>
    </div>

    <div class="space-y-3.5" id="services-directory-list">
      @foreach ($services as $service)
        <div
          role="button"
          tabindex="0"
          onclick="openServiceModal('{{ $service['slug'] }}')"
          onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openServiceModal('{{ $service['slug'] }}'); }"
          class="luxury-card group w-full bg-white rounded-2xl border border-forest/12 px-4 sm:px-6 py-4 flex items-center justify-between gap-4 cursor-pointer shadow-xs"
        >
          <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
            <div class="w-12 h-12 rounded-xl overflow-hidden bg-sand shrink-0 border border-forest/10">
              <img
                src="{{ $service['img'] }}"
                onerror="this.style.display='none'"
                alt="{{ $service['title'] }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
              />
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-lg sm:text-xl font-semibold text-forest group-hover:text-terracotta transition truncate">
                  {{ $service['title'] }}
                </h3>
                <span class="px-2.5 py-0.5 rounded-full bg-sand text-[10px] font-bold uppercase tracking-wider text-forest">
                  {{ $service['badge'] }}
                </span>
              </div>
              <p class="text-xs text-mutedText mt-0.5 truncate">
                {{ $service['short_desc'] }}
              </p>
            </div>
          </div>

          <div class="flex items-center gap-3 shrink-0">
            <span class="hidden sm:inline-block text-sm font-bold text-forest">
              {{ $service['is_donation'] ? 'From $' . $service['price'] : '$' . $service['price'] }}
            </span>
            <span class="px-3 py-1.5 rounded-full bg-sand group-hover:bg-terracotta text-forest text-xs font-bold transition">
              Details &amp; Buy
            </span>
            <span class="text-mutedText group-hover:text-forest text-base font-bold leading-none px-1" aria-hidden="true">⋮</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
