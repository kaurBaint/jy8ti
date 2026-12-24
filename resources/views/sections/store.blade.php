<!-- 7. ONLINE COURSES & E-BOOKS STOREFRONT -->
<section id="store" class="py-20 lg:py-28 bg-sand/70 border-y border-forest/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div>
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Self-Paced Academy &amp; Guides</span>
        <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-2">Online Courses &amp; E-Books</h2>
      </div>

      <!-- Store Category Filter Tabs -->
      <div class="flex flex-wrap gap-2" id="store-tabs">
        <button onclick="renderStore('All')" class="store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition">All ({{ count($storeProducts) }})</button>
        <button onclick="renderStore('Courses')" class="store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-white text-forest border border-forest/15 hover:border-forest transition">Courses</button>
        <button onclick="renderStore('E-Books')" class="store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-white text-forest border border-forest/15 hover:border-forest transition">E-Books</button>
        <button onclick="renderStore('Bundles')" class="store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-white text-forest border border-forest/15 hover:border-forest transition">Bundles</button>
      </div>
    </div>

    <div id="store-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7"></div>
  </div>
</section>
