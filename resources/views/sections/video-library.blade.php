<!-- 6. SIGNATURE 10-MINUTE ROUTINE & VIDEO LIBRARY PREVIEW -->
<section id="video-library" class="py-20 lg:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <!-- Featured Signature Routine Banner -->
    <div class="rounded-[2rem] bg-sand border border-forest/10 p-7 sm:p-12 grid lg:grid-cols-12 gap-10 items-center mb-20">
      <div class="lg:col-span-6 relative">
        <div class="aspect-[16/10] rounded-2xl overflow-hidden shadow-lg bg-forest relative group cursor-pointer" onclick="openVideoModal('Signature 10-Minute Daily Spine & Hip Awakening', '10:24 • All Levels • No Equipment')">
          <img
            src="https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=900&q=80"
            onerror="this.style.display='none'"
            alt="Signature 10-Minute Daily Routine"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
          />
          <div class="absolute inset-0 bg-forest/35 flex items-center justify-center">
            <div class="w-16 h-16 rounded-full bg-alabaster text-forest flex items-center justify-center shadow-xl group-hover:scale-110 transition">
              <svg class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </div>
          </div>
          <span class="absolute bottom-3.5 left-3.5 px-3 py-1 rounded-full bg-forest/90 text-alabaster text-xs font-semibold">Free Preview &bull; 10:24</span>
        </div>
      </div>

      <div class="lg:col-span-6 space-y-5">
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Signature Method</span>
        <h2 class="text-3xl sm:text-4xl font-semibold text-forest leading-tight">
          The 10-Minute Daily Routine That Changes Everything
        </h2>
        <p class="text-mutedText text-base leading-relaxed">
          Consistency beats intensity. Designed specifically for busy schedules and bodies over 35+, this intelligent 10-minute sequence lubricates every major joint, decompresses the spine, and builds deep core stability without exhaustion.
        </p>
        <div class="flex flex-wrap gap-3 pt-1">
          <button onclick="openVideoModal('Signature 10-Minute Daily Spine & Hip Awakening', '10:24 • All Levels • No Equipment')" class="px-6 py-3.5 rounded-full bg-forest hover:bg-terracotta text-alabaster text-sm font-semibold transition">
            ▶ Watch Free Sample Class
          </button>
          <button onclick="addToCart('course-10min', 'The 10-Minute Daily Reset (28-Day Program)', 59, 'Signature Course')" class="px-6 py-3.5 rounded-full border border-forest/25 hover:border-forest text-forest text-sm font-semibold transition">
            Enroll Full Program — $59
          </button>
        </div>
      </div>
    </div>

    <!-- Categorized Video Library Preview -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">On-Demand Sanctuary</span>
        <h3 class="text-3xl sm:text-4xl font-semibold text-forest mt-2">Explore the Video Library</h3>
      </div>
      <div class="flex flex-wrap gap-2" id="library-tabs">
        <button onclick="renderVideoLibrary('Morning Mobility')" class="lib-tab px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster transition">Morning Mobility</button>
        <button onclick="renderVideoLibrary('Pain-Free Spine')" class="lib-tab px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">Pain-Free Spine</button>
        <button onclick="renderVideoLibrary('Evening Yin')" class="lib-tab px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">Evening Yin</button>
      </div>
    </div>

    <div id="video-library-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7"></div>
  </div>
</section>
