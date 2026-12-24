<!-- 10. EDITORIAL JOURNAL: RECIPES, REFLECTIONS & TIPS -->
<section id="journal" class="py-20 lg:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div>
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Mindful Living Library</span>
        <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-2">Recipes, Reflections &amp; Tips</h2>
      </div>

      <div class="flex flex-wrap gap-2" id="journal-tabs">
        <button onclick="renderJournal('All')" class="journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition">All Articles</button>
        <button onclick="renderJournal('Recipes')" class="journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">Ayurvedic Recipes</button>
        <button onclick="renderJournal('Reflections')" class="journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">Reflections</button>
        <button onclick="renderJournal('Tips')" class="journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition">Movement Tips</button>
      </div>
    </div>

    <div id="journal-grid" class="grid md:grid-cols-3 gap-8"></div>
  </div>
</section>
