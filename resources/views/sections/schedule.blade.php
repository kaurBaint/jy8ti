<!-- 4. INTERACTIVE WEEKLY CLASS SCHEDULE -->
<section id="schedule" class="py-20 lg:py-28 bg-sand/70 border-y border-forest/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
      <div>
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">In-Studio &amp; Livestream Timetable</span>
        <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-2">Weekly Sanctuary Schedule</h2>
      </div>
      <p class="text-sm text-mutedText max-w-md">
        Filter by day or practice style and reserve your mat in one click. Mats, organic bolsters, and herbal tea are always complimentary.
      </p>
    </div>

    <!-- Day & Style Pill Filters -->
    <div class="bg-white p-4 sm:p-5 rounded-3xl border border-forest/10 shadow-xs mb-8 space-y-4">
      <div class="flex flex-wrap items-center gap-2" id="day-filters">
        <span class="text-xs font-bold uppercase tracking-wider text-mutedText mr-2">Day:</span>
        <button onclick="filterScheduleDay('All')" class="day-btn px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster transition">All Days</button>
        @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
          <button onclick="filterScheduleDay('{{ $day }}')" class="day-btn px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">{{ $day }}</button>
        @endforeach
      </div>

      <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-forest/10" id="style-filters">
        <span class="text-xs font-bold uppercase tracking-wider text-mutedText mr-2">Style:</span>
        <button onclick="filterScheduleStyle('All')" class="style-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-terracotta text-white transition">All Styles</button>
        @foreach (['Vinyasa', 'Yin & Sound', 'Kundalini', 'Breathwork'] as $style)
          <button onclick="filterScheduleStyle('{{ $style }}')" class="style-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-alabaster border border-forest/15 text-forest hover:border-forest transition">{{ $style }}</button>
        @endforeach
      </div>
    </div>

    <!-- Schedule Cards Grid -->
    <div id="schedule-grid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
  </div>
</section>
