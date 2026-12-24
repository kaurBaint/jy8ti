<!-- 8. STUDIO MEMBERSHIPS (MONTHLY / ANNUAL TOGGLE) -->
<section id="memberships" class="py-20 lg:py-28">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10">
    <div class="text-center max-w-3xl mx-auto mb-14">
      <span class="text-xs font-bold uppercase tracking-[0.22em] text-terracotta">Unlimited Online Sanctuary</span>
      <h2 class="text-3xl sm:text-5xl font-semibold text-forest mt-3">A Space for Clarity &amp; Consistency</h2>
      <p class="text-mutedText mt-4 text-base sm:text-lg">
        Practice with structure, live monthly coaching, and an uplifting global community—without overwhelm.
      </p>

      <!-- Billing Cycle Toggle -->
      <div class="inline-flex items-center p-1.5 rounded-full bg-sand border border-forest/10 mt-8">
        <button id="bill-annual" onclick="setBillingCycle('annual')" class="px-6 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition">
          Annual (Save 30%)
        </button>
        <button id="bill-monthly" onclick="setBillingCycle('monthly')" class="px-6 py-2.5 rounded-full text-xs font-bold text-forest hover:text-terracotta transition">
          Monthly Flexible
        </button>
      </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8 max-w-5xl mx-auto">
      <!-- Tier 1: Basic Sanctuary -->
      <div class="luxury-card bg-white rounded-3xl p-8 sm:p-10 border border-forest/10 flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-2 mb-4">
            <span class="px-3.5 py-1 rounded-full bg-sand text-forest text-xs font-bold uppercase tracking-wider">7-Day Free Trial</span>
            <span class="text-xs text-mutedText">Cancel anytime</span>
          </div>
          <h3 class="text-3xl font-semibold text-forest">Basic Sanctuary</h3>
          <div class="mt-4 flex items-baseline gap-1.5">
            <span id="basic-price" class="text-4xl sm:text-5xl font-bold text-forest">$14</span>
            <span id="basic-period" class="text-sm text-mutedText">/ month (billed $168/yr)</span>
          </div>
          <p class="text-sm text-mutedText mt-4 leading-relaxed">
            Ideal if you want fresh weekly classes, community accountability, and gentle mobility routines that fit into a busy week.
          </p>
          <ul class="mt-7 space-y-3.5 text-sm text-charcoal">
            <li class="flex items-center gap-3"><span class="text-terracotta font-bold">✓</span> 60+ Curated Beginner &amp; Mobility Classes</li>
            <li class="flex items-center gap-3"><span class="text-terracotta font-bold">✓</span> Weekly Guided Breathwork &amp; Meditation Audios</li>
            <li class="flex items-center gap-3"><span class="text-terracotta font-bold">✓</span> Private Student Community &amp; Monthly Challenges</li>
            <li class="flex items-center gap-3"><span class="text-terracotta font-bold">✓</span> 10% Off In-Studio Workshops &amp; Retreats</li>
          </ul>
        </div>
        <button onclick="openAuthModal('trial')" class="mt-9 w-full py-4 rounded-full border-2 border-forest text-forest hover:bg-forest hover:text-alabaster font-semibold text-sm transition">
          Start 7-Day Free Trial
        </button>
      </div>

      <!-- Tier 2: Inner Circle All-Access -->
      <div class="luxury-card bg-gradient-to-br from-forest via-forestLight to-charcoal text-alabaster rounded-3xl p-8 sm:p-10 border-2 border-gold/60 shadow-2xl relative flex flex-col justify-between">
        <span class="absolute top-6 right-6 px-3.5 py-1 rounded-full bg-gold text-forest text-xs font-extrabold uppercase tracking-wider">Most Popular</span>
        <div>
          <span class="px-3.5 py-1 rounded-full bg-white/15 text-gold text-xs font-bold uppercase tracking-wider">All-Access Pass</span>
          <h3 class="text-3xl font-semibold text-white mt-4">Inner Circle All-Access</h3>
          <div class="mt-4 flex items-baseline gap-1.5">
            <span id="inner-price" class="text-4xl sm:text-5xl font-bold text-gold">$19</span>
            <span id="inner-period" class="text-sm text-alabaster/75">/ month (billed $228/yr)</span>
          </div>
          <p class="text-sm text-alabaster/85 mt-4 leading-relaxed">
            Complete access to every course, e-book, live monthly Q&amp;A practice, and our entire 250+ class library.
          </p>
          <ul class="mt-7 space-y-3.5 text-sm text-alabaster/95">
            <li class="flex items-center gap-3"><span class="text-gold font-bold">✓</span> <strong>Unlimited Access</strong> to 250+ On-Demand Classes</li>
            <li class="flex items-center gap-3"><span class="text-gold font-bold">✓</span> <strong>All 6 Signature Courses &amp; E-Books Included</strong> ($240+ Value)</li>
            <li class="flex items-center gap-3"><span class="text-gold font-bold">✓</span> <strong>Monthly Live Practice &amp; Q&amp;A</strong> with Johanna &amp; Ania</li>
            <li class="flex items-center gap-3"><span class="text-gold font-bold">✓</span> Priority Retreat Booking &amp; 1-on-1 Coaching Credits</li>
          </ul>
        </div>
        <button id="inner-enroll-btn" onclick="addToCart('mem-inner-yr', 'Inner Circle Annual All-Access Membership', 228, 'Membership')" class="mt-9 w-full py-4 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition shadow-lg">
          Join Inner Circle — $228/yr
        </button>
      </div>
    </div>
  </div>
</section>
