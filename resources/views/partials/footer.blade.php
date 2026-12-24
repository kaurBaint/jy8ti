<!-- 13. STUDIO LOCATION, HOURS & LUXURY FOOTER -->
<footer class="bg-charcoal text-alabaster/85 pt-16 pb-12 border-t border-white/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="grid md:grid-cols-2 lg:grid-cols-12 gap-10 pb-14 border-b border-white/10">
      <!-- Brand Column -->
      <div class="lg:col-span-4 space-y-4">
        <div class="flex items-center gap-3.5">
          <img
            src="{{ asset('images/jy8ti-logo.jpg') }}"
            alt="JT8TI — Movement • Wellness • Longevity"
            class="h-14 w-auto rounded-2xl object-contain shadow-md border border-gold/40 bg-[#F5F0E6]"
          />
          <div>
            <span class="font-editorial text-2xl font-bold tracking-wide text-white block leading-none">JT8TI</span>
            <span class="text-[10px] uppercase tracking-[0.20em] text-gold font-semibold block mt-1">Find the Light. Live in Balance.</span>
          </div>
        </div>
        <p class="text-sm text-alabaster/75 leading-relaxed">
          A global Yoga &bull; Fitness &bull; Wellness &bull; Lifestyle brand, bringing together movement, strength, flexibility, mindfulness and holistic wellbeing.
        </p>
        <p class="text-xs text-gold font-semibold">
          hello@jt8ti.com &bull;
          <a href="tel:+971585482911" class="hover:text-white transition underline decoration-gold/40 underline-offset-4">+971 58 548 2911</a>
        </p>
      </div>

      <!-- Quick Links -->
      <div class="lg:col-span-2 space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-white">Explore</h4>
        <ul class="space-y-2 text-sm text-alabaster/70">
          <li><a href="#offerings" class="hover:text-gold transition">1:1 Coaching</a></li>
          <li><a href="#schedule" class="hover:text-gold transition">Class Schedule</a></li>
          <li><a href="#dosha-hub" class="hover:text-gold transition">Dosha Quiz</a></li>
          <li><a href="#store" class="hover:text-gold transition">Courses &amp; Books</a></li>
          <li><a href="#memberships" class="hover:text-gold transition">Memberships</a></li>
        </ul>
      </div>

      <!-- Locations & Teaching Reach + Hours -->
      <div class="lg:col-span-6 bg-white/5 rounded-3xl p-6 border border-white/10 grid sm:grid-cols-2 gap-6">
        <div>
          <span class="text-[11px] font-bold uppercase tracking-widest text-gold">Locations &amp; Teaching Reach</span>
          <h4 class="font-editorial text-2xl text-white mt-1">Global &amp; Studio Sanctuary</h4>
          <ul class="text-sm text-alabaster/80 mt-3 space-y-2 leading-relaxed">
            <li class="flex items-start gap-2"><span class="text-gold mt-0.5">&bull;</span> <span>Global Online Yoga &amp; Wellness Sessions</span></li>
            <li class="flex items-start gap-2"><span class="text-gold mt-0.5">&bull;</span> <span>Studio Presence: New Delhi, India</span></li>
            <li class="flex items-start gap-2"><span class="text-gold mt-0.5">&bull;</span> <span>Studio Presence: Dubai, United Arab Emirates</span></li>
          </ul>
          <button onclick="openBookingModal('Studio Visit & Online Consultation', 'New Delhi, Dubai or Global Online')" class="mt-4 text-xs font-bold text-terracotta hover:text-gold transition">
            Book a Studio Visit or Online Intro →
          </button>
        </div>
        <div>
          <span class="text-[11px] font-bold uppercase tracking-widest text-gold">Studio Hours &amp; Direct Line</span>
          <ul class="text-sm text-alabaster/75 mt-2 space-y-1.5">
            <li class="flex justify-between"><span>Mon – Fri:</span> <span>06:30 – 21:00</span></li>
            <li class="flex justify-between"><span>Saturday:</span> <span>08:00 – 19:00</span></li>
            <li class="flex justify-between"><span>Sunday:</span> <span>09:00 – 17:00</span></li>
          </ul>
          <p class="text-xs text-gold font-semibold mt-4">
            Call / WhatsApp: <a href="tel:+971585482911" class="hover:text-white transition">+971 58 548 2911</a>
          </p>
          <p class="text-xs text-alabaster/55 mt-1.5">Global live-stream sessions across IST, GST &amp; GMT time zones.</p>
        </div>
      </div>
    </div>

    <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-alabaster/55">
      <p>© {{ date('Y') }} JT8TI — Movement &bull; Wellness &bull; Longevity. All rights reserved.</p>
      <div class="flex gap-6">
        <a href="#journal" class="hover:text-white transition">Privacy Policy</a>
        <a href="#memberships" class="hover:text-white transition">Terms of Practice</a>
        <a href="#gift-cards" class="hover:text-white transition">Gift Voucher Policy</a>
      </div>
    </div>
  </div>
</footer>
