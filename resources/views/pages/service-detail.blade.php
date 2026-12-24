@extends('layouts.app')

@section('title', $service['title'] . ' — JT8TI')

@section('content')
<section class="hero-section-bg py-12 lg:py-20">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
      <a href="{{ route('home') }}#services-directory" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-forest hover:text-terracotta transition">
        ← Back to All Services
      </a>
      <span class="px-3.5 py-1 rounded-full bg-sand text-forest text-xs font-bold uppercase tracking-wider">
        {{ $service['category'] }}
      </span>
    </div>

    <div class="bg-white rounded-[2rem] border border-forest/15 shadow-xl overflow-hidden grid lg:grid-cols-12">
      <div class="lg:col-span-5 relative min-h-[300px] lg:min-h-[480px] bg-forest">
        <img
          src="{{ $service['img'] }}"
          onerror="this.style.display='none'"
          alt="{{ $service['title'] }}"
          class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-charcoal/70 via-transparent to-transparent"></div>
        <div class="absolute bottom-5 left-5 right-5 flex flex-wrap gap-2">
          <span class="px-3 py-1 rounded-full bg-gold text-forest text-xs font-extrabold uppercase tracking-wider">
            {{ $service['badge'] }}
          </span>
          <span class="px-3 py-1 rounded-full bg-alabaster/95 text-forest text-xs font-semibold">
            {{ $service['duration'] }}
          </span>
        </div>
      </div>

      <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">{{ $service['format'] }}</span>
          <h1 class="font-editorial text-3xl sm:text-5xl font-semibold text-forest leading-tight">
            {{ $service['title'] }}
          </h1>
          <div class="flex items-baseline gap-2">
            <span id="page-service-price" class="text-3xl sm:text-4xl font-bold text-forest">${{ $service['price'] }}</span>
            <span class="text-xs text-mutedText">
              {{ $service['is_donation'] ? 'One-time conscious contribution' : 'Full session / course access' }}
            </span>
          </div>
          <p class="text-sm sm:text-base text-mutedText leading-relaxed">
            {{ $service['full_desc'] }}
          </p>

          <div class="pt-2">
            <h2 class="text-xs font-bold uppercase tracking-widest text-forest mb-3">What’s Included</h2>
            <ul class="space-y-2.5 text-sm text-forest">
              @foreach ($service['highlights'] as $item)
                <li class="flex items-start gap-2.5">
                  <span class="text-terracotta font-bold">✓</span>
                  <span>{{ $item }}</span>
                </li>
              @endforeach
            </ul>
          </div>

          @if ($service['is_donation'])
            <div class="pt-3">
              <label class="block text-xs font-bold uppercase tracking-wider text-forest mb-2">Choose Contribution Amount</label>
              <div class="flex flex-wrap gap-2" id="page-donation-btns">
                @foreach ([25, 50, 100, 250] as $amt)
                  <button
                    type="button"
                    onclick="selectPageDonation({{ $amt }})"
                    data-amt="{{ $amt }}"
                    class="page-donation-btn px-5 py-2.5 rounded-full text-xs font-bold transition {{ $amt === $service['price'] ? 'bg-forest text-alabaster' : 'bg-sand text-forest' }}"
                  >
                    ${{ $amt }}
                  </button>
                @endforeach
              </div>
            </div>
          @else
            <div class="pt-3">
              <label for="page-service-location" class="block text-xs font-bold uppercase tracking-wider text-forest mb-2">Preferred Format / Location</label>
              <select id="page-service-location" class="w-full sm:w-auto px-4 py-3 rounded-xl border border-forest/15 bg-alabaster text-sm font-medium text-forest">
                <option value="Global Online (Live Zoom)">Global Online (Live Zoom)</option>
                <option value="New Delhi Studio, India">New Delhi Studio, India</option>
                <option value="Dubai Studio, UAE">Dubai Studio, UAE</option>
              </select>
            </div>
          @endif
        </div>

        <div class="pt-4 border-t border-forest/10 flex flex-col sm:flex-row gap-3">
          <button
            type="button"
            onclick="purchasePageService()"
            class="flex-1 py-4 px-6 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition shadow-lg"
          >
            {{ $service['is_donation'] ? 'Add Contribution to Bag' : 'Purchase & Add to Bag' }} — <span id="page-cta-price">${{ $service['price'] }}</span> →
          </button>
          <button
            type="button"
            onclick="openBookingModal('{{ addslashes($service['title']) }}', '{{ addslashes($service['duration'] . ' • ' . $service['format']) }}')"
            class="px-7 py-4 rounded-full border-2 border-forest text-forest hover:bg-forest hover:text-alabaster font-semibold text-sm transition"
          >
            Schedule / Inquire
          </button>
        </div>
      </div>
    </div>

    <!-- Explore Other Services -->
    <div class="mt-16">
      <div class="flex items-end justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Continue Exploring</span>
          <h2 class="text-2xl sm:text-4xl font-semibold text-forest mt-1">More Ways to Practice &amp; Heal</h2>
        </div>
      </div>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach (array_slice($otherServices, 0, 4) as $other)
          <a href="{{ route('services.show', $other['slug']) }}" class="luxury-card bg-white rounded-2xl p-5 border border-forest/10 flex flex-col justify-between">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-terracotta">{{ $other['category'] }}</span>
              <h3 class="text-xl font-semibold text-forest mt-1">{{ $other['title'] }}</h3>
              <p class="text-xs text-mutedText mt-2 line-clamp-2">{{ $other['short_desc'] }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-forest/10 flex items-center justify-between text-xs font-bold text-forest">
              <span>${{ $other['price'] }}</span>
              <span class="text-terracotta">View Details →</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
  <script>
    window.SANCTUARY_DATA = @json($sanctuaryData);
    window.SANCTUARY_ROUTES = {
      bookings: @json(route('bookings.store')),
      trials: @json(route('trials.store')),
      freebies: @json(route('freebies.store')),
      concierge: @json(route('concierge.store')),
      newsletter: @json(route('newsletter.store')),
      checkout: @json(route('checkout.store')),
    };

    let selectedPageServicePrice = {{ (int) $service['price'] }};

    function selectPageDonation(amount) {
      selectedPageServicePrice = amount;
      const priceEl = document.getElementById('page-service-price');
      const ctaEl = document.getElementById('page-cta-price');
      if (priceEl) priceEl.textContent = `$${amount}`;
      if (ctaEl) ctaEl.textContent = `$${amount}`;
      document.querySelectorAll('.page-donation-btn').forEach(btn => {
        const active = Number(btn.dataset.amt) === amount;
        btn.className = active
          ? 'page-donation-btn px-5 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition'
          : 'page-donation-btn px-5 py-2.5 rounded-full text-xs font-bold bg-sand text-forest transition';
      });
    }

    function purchasePageService() {
      const isDonation = {{ $service['is_donation'] ? 'true' : 'false' }};
      const locEl = document.getElementById('page-service-location');
      const locSuffix = locEl ? ` (${locEl.value})` : ` ($${selectedPageServicePrice})`;
      const id = isDonation ? `{{ $service['id'] }}-${selectedPageServicePrice}` : '{{ $service['id'] }}';
      const title = isDonation ? `{{ addslashes($service['title']) }} ($${selectedPageServicePrice})` : `{{ addslashes($service['title']) }}${locSuffix}`;
      addToCart(id, title, selectedPageServicePrice, '{{ addslashes($service['category']) }}');
    }
  </script>
@endpush
