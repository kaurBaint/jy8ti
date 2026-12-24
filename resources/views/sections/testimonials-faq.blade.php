<!-- 11. CLIENT TESTIMONIALS CAROUSEL & INTERACTIVE FAQ ACCORDION -->
<section class="py-20 lg:py-28 bg-sand/70 border-y border-forest/10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 space-y-24">
    <!-- Testimonials Carousel -->
    <div>
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
        <div>
          <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Voices From The Mat</span>
          <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-2">Stories of Transformation</h2>
        </div>
        <div class="flex gap-2.5">
          <button onclick="cycleTestimonials(-1)" aria-label="Previous Testimonials" class="w-11 h-11 rounded-full bg-white border border-forest/15 hover:bg-forest hover:text-alabaster text-forest flex items-center justify-center transition">←</button>
          <button onclick="cycleTestimonials(1)" aria-label="Next Testimonials" class="w-11 h-11 rounded-full bg-white border border-forest/15 hover:bg-forest hover:text-alabaster text-forest flex items-center justify-center transition">→</button>
        </div>
      </div>

      <div id="testimonials-grid" class="grid md:grid-cols-3 gap-7"></div>
    </div>

    <!-- Interactive FAQ Accordion -->
    <div class="max-w-3xl mx-auto">
      <div class="text-center mb-10">
        <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Common Questions</span>
        <h2 class="text-3xl sm:text-4xl font-semibold text-forest mt-2">Frequently Asked Questions</h2>
      </div>
      <div id="faq-container" class="space-y-3.5"></div>
    </div>
  </div>
</section>
