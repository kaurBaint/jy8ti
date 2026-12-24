<!-- Sticky Glassmorphism Navigation Header -->
<header class="sticky top-0 z-40 glass-header border-b border-forest/10">
  <div id="scroll-progress" class="h-[2.5px] bg-gradient-to-r from-forest via-terracotta to-gold w-0 transition-all duration-150"></div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex items-center justify-between h-20">
      <!-- Brand Logo -->
      <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
        <img
          src="{{ asset('images/jy8ti-logo.jpg') }}"
          alt="JT8TI — Movement • Wellness • Longevity"
          class="h-12 w-auto rounded-xl object-contain shadow-sm border border-gold/40 bg-[#F5F0E6] group-hover:scale-105 transition"
        />
        <div class="hidden sm:block">
          <span class="font-editorial text-2xl font-bold tracking-wide text-forest block leading-none">JT8TI</span>
          <span class="text-[9px] uppercase tracking-[0.20em] text-mutedText font-semibold block mt-1">Movement &bull; Wellness &bull; Longevity</span>
        </div>
      </a>

      <!-- Desktop Navigation Links -->
      @php($navBase = request()->routeIs('home') ? '' : route('home'))
      <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-charcoal/85">
        <a href="{{ $navBase }}#offerings" class="hover:text-terracotta transition">Offerings</a>
        <a href="{{ $navBase }}#services-directory" class="hover:text-terracotta transition">Services</a>
        <a href="{{ $navBase }}#schedule" class="hover:text-terracotta transition">Schedule</a>
        <a href="{{ $navBase }}#dosha-hub" class="hover:text-terracotta transition">Ayurveda Quiz</a>
        <a href="{{ $navBase }}#store" class="hover:text-terracotta transition">Courses &amp; Books</a>
        <a href="{{ $navBase }}#memberships" class="hover:text-terracotta transition">Memberships</a>
        <a href="{{ $navBase }}#journal" class="hover:text-terracotta transition">Journal</a>
      </nav>

      <!-- Action Buttons -->
      <div class="flex items-center gap-2.5 sm:gap-3">
        <!-- Live Color Theme Dropdown -->
        <div class="relative" id="theme-switcher-wrapper">
          <button
            type="button"
            id="theme-switcher-btn"
            onclick="toggleThemeMenu()"
            aria-label="Select Color Theme"
            aria-expanded="false"
            class="flex items-center gap-2 px-3.5 py-2 rounded-full bg-sand hover:bg-sandDark border border-forest/15 text-forest text-xs font-semibold transition"
          >
            <span class="w-3.5 h-3.5 rounded-full border border-forest/30 shrink-0" id="active-theme-dot" style="background:#F5F0E6"></span>
            <span class="hidden sm:inline" id="active-theme-label">Warm Ivory</span>
            <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <!-- Theme Dropdown Menu (4 Colors) -->
          <div id="theme-menu" class="hidden absolute right-0 mt-2.5 w-64 rounded-2xl bg-white border border-forest/15 shadow-2xl p-2 z-50">
            <p class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-mutedText">Choose Color Theme</p>
            <div class="space-y-1 mt-1">
              <button type="button" onclick="setSiteTheme('midnight-teal')" data-theme-option="midnight-teal" class="theme-option-btn w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-sand/70 transition">
                <div class="flex items-center gap-2.5">
                  <span class="w-4 h-4 rounded-full border border-black/15 shrink-0" style="background:#102F35"></span>
                  <div>
                    <span class="text-xs font-bold text-forest block">Midnight Teal</span>
                    <span class="text-[11px] text-mutedText">#102F35</span>
                  </div>
                </div>
                <span class="theme-check hidden text-xs font-bold text-gold">✓</span>
              </button>

              <button type="button" onclick="setSiteTheme('warm-ivory')" data-theme-option="warm-ivory" class="theme-option-btn w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-sand/70 transition">
                <div class="flex items-center gap-2.5">
                  <span class="w-4 h-4 rounded-full border border-black/15 shrink-0" style="background:#F5F0E6"></span>
                  <div>
                    <span class="text-xs font-bold text-forest block">Warm Ivory</span>
                    <span class="text-[11px] text-mutedText">#F5F0E6</span>
                  </div>
                </div>
                <span class="theme-check hidden text-xs font-bold text-gold">✓</span>
              </button>

              <button type="button" onclick="setSiteTheme('champagne-gold')" data-theme-option="champagne-gold" class="theme-option-btn w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-sand/70 transition">
                <div class="flex items-center gap-2.5">
                  <span class="w-4 h-4 rounded-full border border-black/15 shrink-0" style="background:#C6A269"></span>
                  <div>
                    <span class="text-xs font-bold text-forest block">Champagne Gold</span>
                    <span class="text-[11px] text-mutedText">#C6A269</span>
                  </div>
                </div>
                <span class="theme-check hidden text-xs font-bold text-gold">✓</span>
              </button>

              <button type="button" onclick="setSiteTheme('soft-sage')" data-theme-option="soft-sage" class="theme-option-btn w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-left hover:bg-sand/70 transition">
                <div class="flex items-center gap-2.5">
                  <span class="w-4 h-4 rounded-full border border-black/15 shrink-0" style="background:#B7C5B8"></span>
                  <div>
                    <span class="text-xs font-bold text-forest block">Soft Sage</span>
                    <span class="text-[11px] text-mutedText">#B7C5B8</span>
                  </div>
                </div>
                <span class="theme-check hidden text-xs font-bold text-gold">✓</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Cart Drawer Trigger -->
        <button onclick="toggleCartDrawer(true)" aria-label="Open Shopping Bag" class="relative p-2.5 rounded-full bg-sand hover:bg-sandDark text-forest transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
          <span id="cart-badge" class="hidden absolute -top-1 -right-1 w-5 h-5 rounded-full bg-terracotta text-white text-[11px] font-bold flex items-center justify-center shadow">0</span>
        </button>

        <!-- Primary CTA -->
        <button onclick="openBookingModal('Studio & Live Class Pass', 'Flexible Morning or Evening Session')" class="hidden sm:inline-flex px-5 py-2.5 rounded-full bg-forest hover:bg-terracotta text-alabaster text-sm font-semibold transition shadow-sm">
          Book a Class
        </button>

        <!-- Mobile Menu Toggle -->
        <button onclick="toggleMobileMenu()" aria-label="Toggle Menu" class="lg:hidden p-2.5 rounded-full bg-sand text-forest">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Slide-Down Drawer -->
  <div id="mobile-menu" class="hidden lg:hidden bg-alabaster border-t border-forest/10 px-6 py-6 space-y-4 shadow-xl">
    <div class="flex flex-col space-y-3 text-base font-medium text-forest">
      <a href="#offerings" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Offerings &amp; 1:1 Coaching</a>
      <a href="#services-directory" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Sessions, Courses &amp; Retreats</a>
      <a href="#schedule" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Weekly Class Schedule</a>
      <a href="#dosha-hub" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Ayurveda Dosha Quiz</a>
      <a href="#store" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Online Courses &amp; E-Books</a>
      <a href="#memberships" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Studio Memberships</a>
      <a href="#gift-cards" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Gift Cards &amp; Room Rental</a>
      <a href="#journal" onclick="toggleMobileMenu()" class="py-1.5 hover:text-terracotta">Recipes, Reflections &amp; Tips</a>
    </div>
    <div class="pt-3 border-t border-forest/10 space-y-3">
      <div>
        <label for="mobile-theme-select" class="block text-[11px] font-bold uppercase tracking-wider text-mutedText mb-2">Color Theme</label>
        <select id="mobile-theme-select" onchange="setSiteTheme(this.value)" class="w-full px-4 py-2.5 rounded-xl border border-forest/20 bg-white text-xs font-bold text-forest focus:outline-none">
          <option value="midnight-teal">Midnight Teal – #102F35</option>
          <option value="warm-ivory" selected>Warm Ivory – #F5F0E6</option>
          <option value="champagne-gold">Champagne Gold – #C6A269</option>
          <option value="soft-sage">Soft Sage – #B7C5B8</option>
        </select>
      </div>
      <button onclick="toggleMobileMenu(); openBookingModal('Studio & Live Class Pass', 'Flexible Morning or Evening Session')" class="w-full py-3.5 rounded-full bg-forest text-alabaster font-semibold text-sm">
        Book a Class Now
      </button>
    </div>
  </div>
</header>
