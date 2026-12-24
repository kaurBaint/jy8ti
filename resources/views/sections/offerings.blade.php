<!-- 3. FOUR CORE OFFERINGS GRID -->
<section id="offerings" class="py-20 lg:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="text-center max-w-3xl mx-auto mb-16">
      <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Holistic Pathways</span>
      <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-3">Different Paths, One Intention</h2>
      <p class="text-mutedText mt-4 text-base sm:text-lg leading-relaxed">
        Whether you are stepping onto a mat for the first time, seeking personalized 1-on-1 therapeutic recovery, or bringing mindfulness to your workplace or teen—we meet you right where you are.
      </p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-7">
      @foreach ($offerings as $offering)
        <div class="luxury-card bg-white rounded-3xl overflow-hidden border border-forest/10 flex flex-col">
          <div class="aspect-[16/11] overflow-hidden bg-sand relative">
            <img
              src="{{ $offering['img'] }}"
              onerror="this.style.display='none'"
              alt="{{ $offering['title'] }}"
              class="w-full h-full object-cover"
            />
            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full {{ $offering['badge_class'] }} text-xs font-semibold shadow-xs">{{ $offering['badge'] }}</span>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-semibold text-forest">{{ $offering['title'] }}</h3>
              <p class="text-sm text-mutedText mt-2 leading-relaxed">
                {{ $offering['description'] }}
              </p>
            </div>
            @if ($offering['type'] === 'link')
              <a href="{{ $offering['href'] }}" class="mt-6 w-full py-3 rounded-full bg-sand hover:bg-forest text-forest hover:text-alabaster font-semibold text-sm text-center transition">
                {{ $offering['cta'] }}
              </a>
            @else
              <button onclick="openBookingModal('{{ addslashes($offering['modal_title']) }}', '{{ addslashes($offering['modal_subtitle']) }}')" class="mt-6 w-full py-3 rounded-full bg-sand hover:bg-forest text-forest hover:text-alabaster font-semibold text-sm transition">
                {{ $offering['cta'] }}
              </button>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
