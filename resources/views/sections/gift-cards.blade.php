<!-- 9. SANCTUARY ROOM RENTAL & INTERACTIVE GIFT CARD STUDIO -->
<section id="gift-cards" class="py-20 lg:py-28 bg-sand/70 border-y border-forest/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-16">
    <!-- Sanctuary Room Rental Banner -->
    <div class="bg-white rounded-[2rem] border border-forest/10 p-7 sm:p-11 grid lg:grid-cols-12 gap-8 items-center shadow-xs">
      <div class="lg:col-span-5 aspect-[16/10] rounded-2xl overflow-hidden bg-sand">
        <img
          src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=800&q=80"
          onerror="this.style.display='none'"
          alt="Sunlit Sanctuary Room Rental"
          class="w-full h-full object-cover"
        />
      </div>
      <div class="lg:col-span-7 space-y-4">
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">For Teachers, Healers &amp; Facilitators</span>
        <h3 class="text-3xl sm:text-4xl font-semibold text-forest">Book Our Sunlit Sanctuary Room</h3>
        <p class="text-mutedText text-base leading-relaxed">
          Host your weekend sound bath, breathwork circle, or private therapy sessions in our tranquil acoustic-treated studio. Equipped with cork mats, organic bolsters, tea lounge, and Bose sound.
        </p>
        <div class="flex flex-wrap gap-3 pt-2">
          <button onclick="openBookingModal('Sanctuary Room Rental Inquiry', 'Hourly ($65/hr) or Full-Day Retreat Space')" class="px-6 py-3.5 rounded-full bg-forest hover:bg-terracotta text-alabaster text-sm font-semibold transition">
            Inquire Room Availability →
          </button>
        </div>
      </div>
    </div>

    <!-- Interactive Digital Gift Card Studio -->
    <div class="bg-white rounded-[2rem] border border-forest/10 p-7 sm:p-12 grid lg:grid-cols-12 gap-10 items-center shadow-xs">
      <div class="lg:col-span-6 space-y-5">
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Give the Gift of Presence</span>
        <h2 class="text-3xl sm:text-5xl font-semibold text-forest">Digital Wellness Gift Card</h2>
        <p class="text-mutedText text-sm sm:text-base leading-relaxed">
          Customize a digital voucher valid toward any studio class pack, 1-on-1 Reiki/yoga session, online course, or membership. Delivered instantly by email.
        </p>

        <!-- Theme Selector -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-forest mb-2">1. Select Card Aesthetic</label>
          <div class="flex flex-wrap gap-2.5">
            <button onclick="setGiftTheme('forest')" id="theme-forest" class="px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster ring-2 ring-offset-2 ring-forest transition">Forest Sage</button>
            <button onclick="setGiftTheme('terracotta')" id="theme-terracotta" class="px-4 py-2 rounded-full text-xs font-bold bg-terracotta text-white transition">Terracotta Sunset</button>
            <button onclick="setGiftTheme('gold')" id="theme-gold" class="px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest border border-gold transition">Pure Gold</button>
          </div>
        </div>

        <!-- Amount Selector -->
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-forest mb-2">2. Choose Gift Value</label>
          <div class="flex flex-wrap gap-2.5" id="gift-amount-btns">
            <button onclick="setGiftAmount(50)" class="gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-forest text-alabaster transition">$50</button>
            <button onclick="setGiftAmount(100)" class="gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-sand text-forest hover:bg-sandDark transition">$100</button>
            <button onclick="setGiftAmount(150)" class="gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-sand text-forest hover:bg-sandDark transition">$150</button>
            <button onclick="setGiftAmount(250)" class="gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-sand text-forest hover:bg-sandDark transition">$250</button>
          </div>
        </div>

        <!-- Live Recipient Name & Personal Message -->
        <div class="grid sm:grid-cols-2 gap-3 pt-1">
          <input id="gift-name-input" oninput="updateGiftPreview()" type="text" placeholder="Recipient's Name" class="px-4 py-3 rounded-2xl bg-alabaster border border-forest/15 text-sm focus:outline-none focus:border-forest" />
          <input id="gift-msg-input" oninput="updateGiftPreview()" type="text" placeholder="Short note (e.g. Breathe & unwind)" class="px-4 py-3 rounded-2xl bg-alabaster border border-forest/15 text-sm focus:outline-none focus:border-forest" />
        </div>

        <button onclick="addCustomizedGiftCard()" class="px-8 py-4 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition shadow-md">
          Add Gift Card to Bag (<span id="gift-cta-amt">$50</span>)
        </button>
      </div>

      <!-- Live Gift Card Preview -->
      <div class="lg:col-span-6">
        <div id="gift-card-preview" class="max-w-md mx-auto rounded-3xl bg-gradient-to-br from-forest via-forestLight to-charcoal text-alabaster p-8 sm:p-9 shadow-2xl border border-gold/40 transition-all duration-300">
          <div class="flex items-start justify-between gap-3">
            <div>
              <p class="text-[10px] uppercase tracking-[0.26em] text-gold font-bold">Official Sanctuary Voucher</p>
              <h4 class="font-editorial text-2xl sm:text-3xl font-bold mt-1">JT8TI</h4>
              <p class="text-[10px] uppercase tracking-[0.18em] opacity-75">Movement &bull; Wellness &bull; Longevity</p>
            </div>
            <img
              src="{{ asset('images/jy8ti-logo.jpg') }}"
              alt="JT8TI Logo"
              class="h-12 w-auto rounded-xl object-contain border border-gold/40 bg-[#F5F0E6] shadow-sm shrink-0"
            />
          </div>

          <div class="my-8">
            <p id="gift-preview-msg" class="font-editorial italic text-2xl leading-snug opacity-95">
              “A sanctuary for body, breath &amp; stillness.”
            </p>
            <p id="gift-preview-name" class="text-xs uppercase tracking-widest mt-4 opacity-80">
              Prepared For: Someone Special
            </p>
          </div>

          <div class="pt-4 border-t border-current/15 flex items-end justify-between">
            <div>
              <p class="text-[10px] uppercase tracking-wider opacity-70">Valid Studio &amp; Online</p>
              <p class="text-xs opacity-90 mt-0.5">Never Expires</p>
            </div>
            <span id="gift-preview-amt" class="text-3xl sm:text-4xl font-bold text-gold">$50</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
