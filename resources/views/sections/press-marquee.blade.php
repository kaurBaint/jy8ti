<!-- 2. INFINITE PRESS & MEDIA MARQUEE -->
<section class="border-y border-forest/10 bg-sand/75 py-8 overflow-hidden">
  <p class="text-center text-[11px] uppercase tracking-[0.26em] text-mutedText font-bold mb-5">As Featured In Leading Wellness Publications</p>
  <div class="relative w-full overflow-hidden">
    <div class="marquee-track items-center gap-14 px-8">
      @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
        <span class="font-editorial text-2xl sm:text-3xl font-bold tracking-tight text-forest/85">YOGA JOURNAL</span>
        <span class="text-gold text-sm">✦</span>
        <span class="font-editorial italic text-2xl sm:text-3xl font-semibold text-forest/85">Vogue Wellness</span>
        <span class="text-gold text-sm">✦</span>
        <span class="font-sans text-lg sm:text-xl font-extrabold tracking-[0.18em] text-forest/85">MINDBODYGREEN</span>
        <span class="text-gold text-sm">✦</span>
        <span class="font-editorial text-2xl sm:text-3xl font-semibold tracking-wider text-forest/85">goop</span>
        <span class="text-gold text-sm">✦</span>
        <span class="font-sans text-lg sm:text-xl font-bold tracking-widest text-forest/85">WELL+GOOD</span>
        <span class="text-gold text-sm">✦</span>
      @endfor
    </div>
  </div>
</section>
