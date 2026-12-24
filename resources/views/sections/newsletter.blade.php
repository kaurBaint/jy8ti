<!-- 12. MULTI-FIELD NEWSLETTER SIGNUP -->
<section class="py-20 lg:py-24">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="rounded-[2.25rem] bg-gradient-to-br from-forest via-forestLight to-charcoal text-alabaster p-8 sm:p-14 text-center shadow-2xl relative overflow-hidden">
      <span class="text-xs font-bold uppercase tracking-[0.24em] text-gold">Weekly Sunday Letters</span>
      <h2 class="text-3xl sm:text-5xl font-semibold mt-3">Receive Mindful Notes, Seasonal Recipes &amp; Retreat Invites</h2>
      <p class="text-alabaster/80 text-sm sm:text-base max-w-xl mx-auto mt-3">
        One thoughtful letter each Sunday morning. No clutter—just grounded inspiration for your body and nervous system.
      </p>

      <form action="{{ route('newsletter.store') }}" method="POST" onsubmit="handleNewsletterSubmit(event)" class="mt-8 max-w-2xl mx-auto space-y-4">
        @csrf
        <div class="grid sm:grid-cols-3 gap-3">
          <input type="text" name="first_name" required placeholder="First Name" class="px-4 py-3.5 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-alabaster/60 text-sm focus:outline-none focus:border-gold" />
          <input type="email" name="email" required placeholder="Email Address" class="px-4 py-3.5 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-alabaster/60 text-sm focus:outline-none focus:border-gold" />
          <select name="interest" class="px-4 py-3.5 rounded-2xl bg-forestLight border border-white/20 text-alabaster text-sm focus:outline-none focus:border-gold">
            <option value="all">Interest: All Practices</option>
            <option value="studio">In-Studio Classes</option>
            <option value="online">Online Courses &amp; Mobility</option>
            <option value="ayurveda">Ayurveda &amp; Retreats</option>
          </select>
        </div>
        <button type="submit" class="w-full sm:w-auto px-10 py-4 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition shadow-lg">
          Subscribe to Sunday Letters →
        </button>
      </form>
    </div>
  </div>
</section>
