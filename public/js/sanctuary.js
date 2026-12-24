// --- CURATED DATA FROM LARAVEL ---
const DATA = window.SANCTUARY_DATA || {};
const ROUTES = window.SANCTUARY_ROUTES || {};

const SERVICES_CATALOG = DATA.services || [];
const SCHEDULE_CLASSES = DATA.scheduleClasses || [];
const STORE_PRODUCTS = DATA.storeProducts || [];
const VIDEO_LIBRARY = DATA.videoLibrary || {};
const JOURNAL_ARTICLES = DATA.journalArticles || [];
const TESTIMONIALS = DATA.testimonials || [];
const FAQS = DATA.faqs || [];

// --- STATE ---
let selectedDay = 'All';
let selectedStyle = 'All';
let cart = [];
let promoApplied = false;
let giftTheme = 'forest';
let giftAmount = 50;
let testimonialOffset = 0;
let breathRunning = false;
let breathTimer = null;
let heroSlideIndex = 0;
let heroSlideTimer = null;
let modalServicePrice = 0;

// --- HELPERS ---
function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

async function postJson(url, payload) {
  if (!url) return null;
  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': getCsrfToken(),
    },
    body: JSON.stringify(payload),
  });

  const data = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(data.message || 'Unable to complete request. Please check your details.');
  }
  return data;
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

const SITE_THEMES = {
  'midnight-teal': {
    label: 'Midnight Teal',
    toast: 'Midnight Teal (#102F35)',
    color: '#102F35',
  },
  'warm-ivory': {
    label: 'Warm Ivory',
    toast: 'Warm Ivory (#F5F0E6)',
    color: '#F5F0E6',
  },
  'champagne-gold': {
    label: 'Champagne Gold',
    toast: 'Champagne Gold (#C6A269)',
    color: '#C6A269',
  },
  'soft-sage': {
    label: 'Soft Sage',
    toast: 'Soft Sage (#B7C5B8)',
    color: '#B7C5B8',
  },
};

// --- INITIALIZATION ---
document.addEventListener('DOMContentLoaded', () => {
  initThemeSwitcher();
  initHeroSlider();
  renderSchedule();
  renderDoshaQuiz();
  renderVideoLibrary('Morning Mobility');
  renderStore('All');
  renderJournal('All');
  renderTestimonials();
  renderFAQs();
  updateCartUI();

  window.addEventListener('scroll', () => {
    const bar = document.getElementById('scroll-progress');
    const h = document.documentElement.scrollHeight - window.innerHeight;
    if (bar && h > 0) bar.style.width = `${(window.scrollY / h) * 100}%`;
  }, { passive: true });
});

// --- THEME SWITCHER ---
function initThemeSwitcher() {
  let current = 'warm-ivory';
  try {
    const saved = localStorage.getItem('prana_theme');
    if (saved && SITE_THEMES[saved]) current = saved;
  } catch (e) {}

  applySiteTheme(current, false);

  document.addEventListener('click', (e) => {
    const wrapper = document.getElementById('theme-switcher-wrapper');
    const menu = document.getElementById('theme-menu');
    const btn = document.getElementById('theme-switcher-btn');
    if (wrapper && menu && !wrapper.contains(e.target)) {
      menu.classList.add('hidden');
      if (btn) btn.setAttribute('aria-expanded', 'false');
    }
  });
}

function toggleThemeMenu() {
  const menu = document.getElementById('theme-menu');
  const btn = document.getElementById('theme-switcher-btn');
  if (!menu) return;
  const isHidden = menu.classList.contains('hidden');
  menu.classList.toggle('hidden');
  if (btn) btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
}

function setSiteTheme(themeId) {
  applySiteTheme(themeId, true);
  const menu = document.getElementById('theme-menu');
  const btn = document.getElementById('theme-switcher-btn');
  if (menu) menu.classList.add('hidden');
  if (btn) btn.setAttribute('aria-expanded', 'false');
}

function applySiteTheme(themeId, notify) {
  const resolvedId = SITE_THEMES[themeId] ? themeId : 'warm-ivory';
  const theme = SITE_THEMES[resolvedId];

  document.documentElement.setAttribute('data-theme', resolvedId);
  try {
    localStorage.setItem('prana_theme', resolvedId);
  } catch (e) {}

  const labelEl = document.getElementById('active-theme-label');
  if (labelEl) labelEl.textContent = theme.label;

  const dotEl = document.getElementById('active-theme-dot');
  if (dotEl) dotEl.style.background = theme.color;

  const mobileSelect = document.getElementById('mobile-theme-select');
  if (mobileSelect) mobileSelect.value = resolvedId;

  document.querySelectorAll('.theme-option-btn').forEach(opt => {
    const active = opt.dataset.themeOption === resolvedId;
    opt.classList.toggle('ring-2', active);
    opt.classList.toggle('ring-gold', active);
    opt.classList.toggle('bg-sand/60', active);
    const check = opt.querySelector('.theme-check');
    if (check) check.classList.toggle('hidden', !active);
  });

  if (notify) {
    showToast(`🎨 Theme changed to ${theme.toast}`);
  }
}

// --- MOBILE MENU ---
function toggleMobileMenu() {
  document.getElementById('mobile-menu').classList.toggle('hidden');
}

// --- HERO HD SLIDER ---
function initHeroSlider() {
  const slides = document.querySelectorAll('.hero-slide');
  if (!slides.length) return;
  showHeroSlide(0);
  startHeroSlider();
}

function showHeroSlide(index) {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  const counter = document.getElementById('hero-slide-counter');
  if (!slides.length) return;

  heroSlideIndex = (index + slides.length) % slides.length;

  slides.forEach((slide, i) => {
    const active = i === heroSlideIndex;
    slide.classList.toggle('opacity-100', active);
    slide.classList.toggle('scale-100', active);
    slide.classList.toggle('z-10', active);
    slide.classList.toggle('opacity-0', !active);
    slide.classList.toggle('scale-105', !active);
    slide.classList.toggle('z-0', !active);
    slide.classList.toggle('pointer-events-none', !active);
  });

  dots.forEach((dot, i) => {
    const active = i === heroSlideIndex;
    dot.className = active
      ? 'hero-dot h-2.5 w-7 rounded-full bg-gold transition-all duration-300'
      : 'hero-dot h-2.5 w-2.5 rounded-full bg-white/50 hover:bg-white transition-all duration-300';
  });

  if (counter) {
    const current = String(heroSlideIndex + 1).padStart(2, '0');
    const total = String(slides.length).padStart(2, '0');
    counter.textContent = `${current} / ${total}`;
  }
}

function nextHeroSlide() {
  showHeroSlide(heroSlideIndex + 1);
  startHeroSlider();
}

function prevHeroSlide() {
  showHeroSlide(heroSlideIndex - 1);
  startHeroSlider();
}

function goToHeroSlide(index) {
  showHeroSlide(index);
  startHeroSlider();
}

function startHeroSlider() {
  clearInterval(heroSlideTimer);
  heroSlideTimer = setInterval(() => {
    showHeroSlide(heroSlideIndex + 1);
  }, 5000);
}

function pauseHeroSlider() {
  clearInterval(heroSlideTimer);
}

function resumeHeroSlider() {
  startHeroSlider();
}

// --- SACRED BREATH PACER ---
function toggleBreathPacer() {
  const btn = document.getElementById('breath-toggle-btn');
  const text = document.getElementById('breath-instruction');
  const ring = document.getElementById('breath-ring');
  const core = document.getElementById('breath-core');

  if (breathRunning) {
    clearTimeout(breathTimer);
    breathRunning = false;
    btn.textContent = 'Start Breath';
    text.textContent = 'Tap start for a calm nervous system reset';
    ring.style.transform = 'scale(0.75)';
    core.style.transform = 'scale(1)';
    return;
  }

  breathRunning = true;
  btn.textContent = 'Pause';

  const cycle = () => {
    if (!breathRunning) return;
    text.textContent = 'Inhale slowly through your nose… (4s)';
    ring.style.transitionDuration = '4s';
    core.style.transitionDuration = '4s';
    ring.style.transform = 'scale(1.35)';
    core.style.transform = 'scale(1.15)';

    breathTimer = setTimeout(() => {
      if (!breathRunning) return;
      text.textContent = 'Hold gently with soft shoulders… (4s)';
      breathTimer = setTimeout(() => {
        if (!breathRunning) return;
        text.textContent = 'Exhale completely & release tension… (6s)';
        ring.style.transitionDuration = '6s';
        core.style.transitionDuration = '6s';
        ring.style.transform = 'scale(0.75)';
        core.style.transform = 'scale(0.95)';
        breathTimer = setTimeout(cycle, 6000);
      }, 4000);
    }, 4000);
  };
  cycle();
}

// --- SCHEDULE RENDERING & FILTERS ---
function filterScheduleDay(day) {
  selectedDay = day;
  document.querySelectorAll('.day-btn').forEach(btn => {
    const isMatch = (day === 'All' && btn.textContent === 'All Days') || btn.textContent === day;
    btn.className = isMatch
      ? 'day-btn px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster transition'
      : 'day-btn px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition';
  });
  renderSchedule();
}

function filterScheduleStyle(style) {
  selectedStyle = style;
  document.querySelectorAll('.style-btn').forEach(btn => {
    const isMatch = (style === 'All' && btn.textContent === 'All Styles') || btn.textContent.replace('&', '&') === style;
    btn.className = isMatch
      ? 'style-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-terracotta text-white transition'
      : 'style-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-alabaster border border-forest/15 text-forest hover:border-forest transition';
  });
  renderSchedule();
}

function renderSchedule() {
  const grid = document.getElementById('schedule-grid');
  if (!grid) return;

  const filtered = SCHEDULE_CLASSES.filter(item => {
    const dayOk = selectedDay === 'All' || item.day === selectedDay;
    const styleOk = selectedStyle === 'All' || item.style === selectedStyle;
    return dayOk && styleOk;
  });

  if (!filtered.length) {
    grid.innerHTML = `<div class="col-span-full text-center py-12 bg-white rounded-3xl border border-forest/10 text-mutedText">No classes match this filter combination. Try selecting "All Styles" or another day.</div>`;
    return;
  }

  grid.innerHTML = filtered.map(c => `
    <div class="luxury-card bg-white rounded-3xl p-6 border border-forest/10 flex flex-col justify-between">
      <div>
        <div class="flex items-center justify-between gap-2 mb-3">
          <span class="px-3 py-1 rounded-full bg-sand text-forest text-xs font-bold">${c.day} &bull; ${c.time}</span>
          <span class="text-xs font-semibold text-terracotta">${c.spots} mats left</span>
        </div>
        <h3 class="text-2xl font-semibold text-forest">${c.title}</h3>
        <p class="text-xs font-medium text-mutedText mt-1.5">With ${c.instructor} &bull; ${c.room}</p>
        <div class="flex gap-2 mt-4">
          <span class="px-2.5 py-1 rounded-full bg-alabaster border border-forest/10 text-[11px] font-semibold text-forest">${c.style}</span>
          <span class="px-2.5 py-1 rounded-full bg-alabaster border border-forest/10 text-[11px] font-semibold text-mutedText">${c.level}</span>
        </div>
      </div>
      <button onclick="openBookingModal('${c.title.replace(/'/g, "\\'")}', '${c.day} at ${c.time} • ${c.room}')" class="mt-6 w-full py-3 rounded-full bg-forest hover:bg-terracotta text-alabaster text-xs font-bold uppercase tracking-wider transition">
        Reserve Mat →
      </button>
    </div>
  `).join('');
}

// --- EMBEDDED 3-QUESTION AYURVEDA DOSHA QUIZ ---
function renderDoshaQuiz() {
  const container = document.getElementById('dosha-quiz-container');
  if (!container) return;

  const questions = [
    {
      q: '1. How does your body typically feel first thing in the morning?',
      opts: [
        { label: 'Light, restless mind, or dry/cracking joints', dosha: 'Vata' },
        { label: 'Warm, alert, and ready to dive into tasks quickly', dosha: 'Pitta' },
        { label: 'Heavy, slow to wake up, or slightly stiff', dosha: 'Kapha' }
      ]
    },
    {
      q: '2. When stressed, how does tension show up in your body?',
      opts: [
        { label: 'Scattered thoughts, shallow breath, or cold hands', dosha: 'Vata' },
        { label: 'Tight jaw, neck/shoulder heat, or impatience', dosha: 'Pitta' },
        { label: 'Low motivation, sluggishness, or holding weight', dosha: 'Kapha' }
      ]
    },
    {
      q: '3. What does your nervous system crave most today?',
      opts: [
        { label: 'Grounding, warmth, and steady rhythmic support', dosha: 'Vata' },
        { label: 'Cooling breathwork, softness, and non-striving flow', dosha: 'Pitta' },
        { label: 'Invigorating movement, circulation, and joyful energy', dosha: 'Kapha' }
      ]
    }
  ];

  const results = {
    Vata: {
      title: 'Dominant Vata (Air & Ether)',
      desc: 'Your system thrives on grounding Hatha, warm sesame oil self-massage (Abhyanga), and slow joint lubrication.',
      rec: 'Recommended: Spine & Hip Mobility Flow + Golden Moon Milk'
    },
    Pitta: {
      title: 'Dominant Pitta (Fire & Water)',
      desc: 'You benefit most from cooling Yin yoga, extended-exhale breathwork, and releasing shoulder/jaw intensity.',
      rec: 'Recommended: Candlelight Yin & Crystal Bowls'
    },
    Kapha: {
      title: 'Dominant Kapha (Earth & Water)',
      desc: 'Your body awakens with invigorating morning Vinyasa, lymphatic tapping, and warming spices.',
      rec: 'Recommended: Solar Vinyasa Awakening + 10-Min Morning Ritual'
    }
  };

  let step = 0;
  const scores = { Vata: 0, Pitta: 0, Kapha: 0 };

  const draw = () => {
    if (step < questions.length) {
      const item = questions[step];
      container.innerHTML = `
        <div>
          <div class="flex items-center justify-between gap-2 mb-4">
            <span class="text-xs font-bold uppercase tracking-widest text-gold">Interactive Dosha Assessment</span>
            <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-semibold">Question ${step + 1} of 3</span>
          </div>
          <h3 class="text-2xl sm:text-3xl font-semibold text-white leading-snug">${item.q}</h3>
          <div class="mt-6 space-y-3">
            ${item.opts.map((o, i) => `
              <button data-idx="${i}" class="dosha-choice w-full text-left p-4 rounded-2xl bg-white/10 hover:bg-gold hover:text-forest border border-white/15 text-sm font-medium transition">
                ${o.label}
              </button>
            `).join('')}
          </div>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-alabaster/70">
          <span>Takes 30 seconds &bull; Instant personalized blueprint</span>
          ${step > 0 ? `<button id="dosha-reset-btn" class="underline text-gold">Restart</button>` : ''}
        </div>
      `;
      container.querySelectorAll('.dosha-choice').forEach(btn => {
        btn.onclick = () => {
          const choice = item.opts[Number(btn.dataset.idx)];
          scores[choice.dosha]++;
          step++;
          draw();
        };
      });
      const resetBtn = document.getElementById('dosha-reset-btn');
      if (resetBtn) resetBtn.onclick = () => { step = 0; scores.Vata = scores.Pitta = scores.Kapha = 0; draw(); };
    } else {
      const topDosha = Object.keys(scores).reduce((a, b) => scores[a] >= scores[b] ? a : b);
      const res = results[topDosha];
      container.innerHTML = `
        <div>
          <span class="inline-block px-3 py-1 rounded-full bg-gold text-forest text-xs font-extrabold uppercase tracking-wider">Your Ayurvedic Constitution</span>
          <h3 class="text-3xl sm:text-4xl font-semibold text-white mt-3">${res.title}</h3>
          <p class="text-sm sm:text-base text-alabaster/90 mt-3 leading-relaxed">${res.desc}</p>
          <div class="mt-5 p-4 rounded-2xl bg-white/10 border border-gold/30">
            <p class="text-xs font-bold uppercase tracking-wider text-gold">Tailored Sanctuary Prescription</p>
            <p class="text-sm font-semibold text-white mt-1">${res.rec}</p>
          </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
          <button onclick="openFreebieModal('${topDosha} Dosha Balancing Guide PDF')" class="px-6 py-3 rounded-full bg-terracotta hover:bg-terracottaDark text-white text-xs font-bold uppercase tracking-wider transition">
            Download Free ${topDosha} Guide
          </button>
          <button id="dosha-retake" class="px-5 py-3 rounded-full bg-white/10 hover:bg-white/20 text-alabaster text-xs font-semibold transition">
            Retake Quiz
          </button>
        </div>
      `;
      document.getElementById('dosha-retake').onclick = () => { step = 0; scores.Vata = scores.Pitta = scores.Kapha = 0; draw(); };
    }
  };

  draw();
}

// --- VIDEO LIBRARY PREVIEW ---
function renderVideoLibrary(category) {
  document.querySelectorAll('.lib-tab').forEach(btn => {
    btn.className = btn.textContent === category
      ? 'lib-tab px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster transition'
      : 'lib-tab px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition';
  });

  const grid = document.getElementById('video-library-grid');
  if (!grid) return;
  const list = VIDEO_LIBRARY[category] || [];
  grid.innerHTML = list.map(v => `
    <div onclick="openVideoModal('${v.title.replace(/'/g, "\\'")}', '${v.duration} • ${v.level}')" class="luxury-card bg-white rounded-3xl overflow-hidden border border-forest/10 cursor-pointer group">
      <div class="aspect-[16/10] bg-forest relative overflow-hidden">
        <img src="${v.img}" onerror="this.style.display='none'" alt="${v.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
        <div class="absolute inset-0 bg-forest/30 flex items-center justify-center">
          <div class="w-12 h-12 rounded-full bg-alabaster/95 text-forest flex items-center justify-center shadow-lg group-hover:scale-110 transition">▶</div>
        </div>
        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-forest/90 text-alabaster text-[11px] font-semibold">${v.duration}</span>
      </div>
      <div class="p-5">
        <span class="text-[11px] font-bold uppercase tracking-wider text-terracotta">${v.level}</span>
        <h4 class="text-xl font-semibold text-forest mt-1">${v.title}</h4>
      </div>
    </div>
  `).join('');
}

// --- STOREFRONT ---
function renderStore(tab) {
  document.querySelectorAll('.store-tab').forEach(btn => {
    const match = btn.textContent.startsWith(tab);
    btn.className = match
      ? 'store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition'
      : 'store-tab px-5 py-2.5 rounded-full text-xs font-bold bg-white text-forest border border-forest/15 hover:border-forest transition';
  });

  const grid = document.getElementById('store-grid');
  if (!grid) return;
  const items = tab === 'All' ? STORE_PRODUCTS : STORE_PRODUCTS.filter(p => p.category === tab);
  grid.innerHTML = items.map(p => `
    <div class="luxury-card bg-white rounded-3xl overflow-hidden border border-forest/10 flex flex-col justify-between">
      <div>
        <div class="aspect-[16/10] bg-sand relative overflow-hidden">
          <img src="${p.img}" onerror="this.style.display='none'" alt="${p.title}" class="w-full h-full object-cover" />
          <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-alabaster/95 text-forest text-xs font-bold">${p.badge}</span>
        </div>
        <div class="p-6">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-bold uppercase tracking-wider text-terracotta">${p.category}</span>
            <span class="text-xl font-bold text-forest">$${p.price}</span>
          </div>
          <h3 class="text-2xl font-semibold text-forest mt-1.5">${p.title}</h3>
          <p class="text-sm text-mutedText mt-2 leading-relaxed">${p.desc}</p>
        </div>
      </div>
      <div class="px-6 pb-6">
        <button onclick="addToCart('${p.id}', '${p.title.replace(/'/g, "\\'")}', ${p.price}, '${p.category}')" class="w-full py-3.5 rounded-full bg-forest hover:bg-terracotta text-alabaster text-xs font-bold uppercase tracking-wider transition">
          Add to Sanctuary Bag — $${p.price}
        </button>
      </div>
    </div>
  `).join('');
}

// --- MEMBERSHIP BILLING TOGGLE ---
function setBillingCycle(cycle) {
  const ann = document.getElementById('bill-annual');
  const mon = document.getElementById('bill-monthly');
  const bPrice = document.getElementById('basic-price');
  const bPer = document.getElementById('basic-period');
  const iPrice = document.getElementById('inner-price');
  const iPer = document.getElementById('inner-period');
  const iBtn = document.getElementById('inner-enroll-btn');

  if (cycle === 'annual') {
    ann.className = 'px-6 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition';
    mon.className = 'px-6 py-2.5 rounded-full text-xs font-bold text-forest hover:text-terracotta transition';
    bPrice.textContent = '$14';
    bPer.textContent = '/ month (billed $168/yr)';
    iPrice.textContent = '$19';
    iPer.textContent = '/ month (billed $228/yr)';
    iBtn.textContent = 'Join Inner Circle — $228/yr';
    iBtn.setAttribute('onclick', "addToCart('mem-inner-yr', 'Inner Circle Annual All-Access Membership', 228, 'Membership')");
  } else {
    mon.className = 'px-6 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition';
    ann.className = 'px-6 py-2.5 rounded-full text-xs font-bold text-forest hover:text-terracotta transition';
    bPrice.textContent = '$19';
    bPer.textContent = '/ month after 7-day trial';
    iPrice.textContent = '$27';
    iPer.textContent = '/ month (cancel anytime)';
    iBtn.textContent = 'Join Inner Circle — $27/mo';
    iBtn.setAttribute('onclick', "addToCart('mem-inner-mo', 'Inner Circle Monthly All-Access Membership', 27, 'Membership')");
  }
}

// --- DIGITAL GIFT CARD STUDIO ---
function setGiftTheme(theme) {
  giftTheme = theme;
  const card = document.getElementById('gift-card-preview');
  if (theme === 'forest') {
    card.className = 'max-w-md mx-auto rounded-3xl bg-gradient-to-br from-forest via-forestLight to-charcoal text-alabaster p-8 sm:p-9 shadow-2xl border border-gold/40 transition-all duration-300';
  } else if (theme === 'terracotta') {
    card.className = 'max-w-md mx-auto rounded-3xl bg-gradient-to-br from-terracotta via-terracottaDark to-forest text-alabaster p-8 sm:p-9 shadow-2xl border border-gold/40 transition-all duration-300';
  } else {
    card.className = 'max-w-md mx-auto rounded-3xl bg-gradient-to-br from-alabaster via-sand to-white text-forest p-8 sm:p-9 shadow-2xl border-2 border-gold transition-all duration-300';
  }
}

function setGiftAmount(amt) {
  giftAmount = amt;
  document.getElementById('gift-cta-amt').textContent = `$${amt}`;
  document.getElementById('gift-preview-amt').textContent = `$${amt}`;
  document.querySelectorAll('.gift-amt-btn').forEach(btn => {
    btn.className = btn.textContent === `$${amt}`
      ? 'gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-forest text-alabaster transition'
      : 'gift-amt-btn px-5 py-2.5 rounded-full text-sm font-bold bg-sand text-forest hover:bg-sandDark transition';
  });
}

function updateGiftPreview() {
  const name = document.getElementById('gift-name-input').value.trim();
  const msg = document.getElementById('gift-msg-input').value.trim();
  document.getElementById('gift-preview-name').textContent = name ? `Prepared For: ${name}` : 'Prepared For: Someone Special';
  document.getElementById('gift-preview-msg').textContent = msg ? `“${msg}”` : '“A sanctuary for body, breath & stillness.”';
}

function addCustomizedGiftCard() {
  const name = document.getElementById('gift-name-input').value.trim();
  const title = name ? `Wellness Gift Card ($${giftAmount}) for ${name}` : `Wellness Gift Card ($${giftAmount})`;
  addToCart(`gift-${giftAmount}-${Date.now()}`, title, giftAmount, 'Digital Gift Card');
}

// --- JOURNAL ARTICLES ---
function renderJournal(cat) {
  document.querySelectorAll('.journal-tab').forEach(btn => {
    const match = (cat === 'All' && btn.textContent === 'All Articles') || btn.textContent.includes(cat);
    btn.className = match
      ? 'journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-forest text-alabaster transition'
      : 'journal-tab px-5 py-2.5 rounded-full text-xs font-bold bg-sand text-forest hover:bg-sandDark transition';
  });

  const grid = document.getElementById('journal-grid');
  if (!grid) return;
  const list = cat === 'All' ? JOURNAL_ARTICLES : JOURNAL_ARTICLES.filter(a => a.category === cat);
  grid.innerHTML = list.map(a => `
    <article class="luxury-card bg-white rounded-3xl overflow-hidden border border-forest/10 flex flex-col justify-between">
      <div>
        <div class="aspect-[16/10] bg-sand overflow-hidden">
          <img src="${a.img}" onerror="this.style.display='none'" alt="${a.title}" class="w-full h-full object-cover" />
        </div>
        <div class="p-6">
          <div class="flex items-center justify-between text-xs mb-2">
            <span class="font-bold uppercase tracking-wider text-terracotta">${a.category}</span>
            <span class="text-mutedText">${a.readTime}</span>
          </div>
          <h3 class="text-2xl font-semibold text-forest leading-snug">${a.title}</h3>
          <p class="text-sm text-mutedText mt-2.5 leading-relaxed">${a.excerpt}</p>
        </div>
      </div>
      <div class="px-6 pb-6">
        <button onclick="openArticleModal('${a.id}')" class="text-xs font-bold uppercase tracking-wider text-forest hover:text-terracotta transition">
          Read Full Article →
        </button>
      </div>
    </article>
  `).join('');
}

function openArticleModal(id) {
  const art = JOURNAL_ARTICLES.find(a => a.id === id);
  if (!art) return;
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-terracotta">${art.category} &bull; ${art.readTime}</span>
    <h3 class="text-3xl font-semibold text-forest mt-2 leading-tight">${art.title}</h3>
    <div class="aspect-[16/9] rounded-2xl overflow-hidden my-5 bg-sand">
      <img src="${art.img}" onerror="this.style.display='none'" alt="${art.title}" class="w-full h-full object-cover" />
    </div>
    <p class="text-sm sm:text-base text-charcoal/85 leading-relaxed">${art.content}</p>
  `);
}

// --- TESTIMONIALS & FAQS ---
function renderTestimonials() {
  const grid = document.getElementById('testimonials-grid');
  if (!grid || !TESTIMONIALS.length) return;
  const visible = [0, 1, 2].map(i => TESTIMONIALS[(testimonialOffset + i) % TESTIMONIALS.length]);
  grid.innerHTML = visible.map(t => `
    <div class="bg-white rounded-3xl p-7 border border-forest/10 shadow-xs flex flex-col justify-between">
      <div>
        <div class="text-gold text-sm mb-3">★★★★★</div>
        <p class="font-editorial italic text-xl text-forest leading-relaxed">${t.text}</p>
      </div>
      <div class="mt-6 pt-4 border-t border-forest/10">
        <p class="text-sm font-bold text-forest">${t.name}</p>
        <p class="text-xs text-mutedText">${t.role}</p>
      </div>
    </div>
  `).join('');
}

function cycleTestimonials(dir) {
  if (!TESTIMONIALS.length) return;
  testimonialOffset = (testimonialOffset + dir + TESTIMONIALS.length) % TESTIMONIALS.length;
  renderTestimonials();
}

function renderFAQs() {
  const container = document.getElementById('faq-container');
  if (!container) return;
  container.innerHTML = FAQS.map((f, idx) => `
    <div class="bg-white rounded-2xl border border-forest/10 overflow-hidden">
      <button onclick="toggleFAQ(${idx})" class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-semibold text-forest text-sm sm:text-base">
        <span>${f.q}</span>
        <span id="faq-icon-${idx}" class="text-terracotta text-xl font-bold">+</span>
      </button>
      <div id="faq-body-${idx}" class="hidden px-6 pb-5 text-sm text-mutedText leading-relaxed border-t border-forest/5 pt-3">
        ${f.a}
      </div>
    </div>
  `).join('');
}

function toggleFAQ(idx) {
  const body = document.getElementById(`faq-body-${idx}`);
  const icon = document.getElementById(`faq-icon-${idx}`);
  const isHidden = body.classList.contains('hidden');
  body.classList.toggle('hidden');
  icon.textContent = isHidden ? '−' : '+';
}

// --- SHOPPING CART DRAWER ---
function toggleCartDrawer(open) {
  const overlay = document.getElementById('cart-overlay');
  const drawer = document.getElementById('cart-drawer');
  if (open) {
    overlay.classList.remove('hidden');
    drawer.classList.remove('translate-x-full');
  } else {
    overlay.classList.add('hidden');
    drawer.classList.add('translate-x-full');
  }
}

function addToCart(id, title, price, type) {
  const existing = cart.find(item => item.id === id);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ id, title, price, type, qty: 1 });
  }
  updateCartUI();
  showToast(`Added "${title}" to your Sanctuary Bag`);
  toggleCartDrawer(true);
}

function updateCartQty(idx, delta) {
  cart[idx].qty += delta;
  if (cart[idx].qty <= 0) cart.splice(idx, 1);
  updateCartUI();
}

function applyPromoCode() {
  const code = document.getElementById('promo-input').value.trim().toUpperCase();
  if (code === 'PRANA10') {
    promoApplied = true;
    document.getElementById('promo-status').classList.remove('hidden');
    showToast('✨ Promo code PRANA10 applied (10% off)');
    updateCartUI();
  } else {
    showToast('Try promo code PRANA10 for 10% off');
  }
}

function updateCartUI() {
  const badge = document.getElementById('cart-badge');
  const container = document.getElementById('cart-items-container');
  const totalQty = cart.reduce((sum, i) => sum + i.qty, 0);

  if (totalQty > 0) {
    badge.textContent = totalQty;
    badge.classList.remove('hidden');
  } else {
    badge.classList.add('hidden');
  }

  if (!cart.length) {
    container.innerHTML = `
      <div class="text-center py-16 space-y-3">
        <span class="text-4xl block">🪷</span>
        <p class="font-editorial text-2xl text-forest">Your Sanctuary Bag is empty</p>
        <p class="text-xs text-mutedText">Explore courses, e-books, memberships, or digital gift cards.</p>
      </div>
    `;
  } else {
    container.innerHTML = cart.map((item, idx) => `
      <div class="bg-white p-4 rounded-2xl border border-forest/10 flex items-center justify-between gap-3">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-terracotta">${escapeHtml(item.type)}</span>
          <h4 class="text-sm font-bold text-forest leading-snug">${escapeHtml(item.title)}</h4>
          <p class="text-xs font-semibold text-mutedText mt-1">$${item.price} each</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <button onclick="updateCartQty(${idx}, -1)" class="w-7 h-7 rounded-full bg-sand text-forest font-bold text-xs">−</button>
          <span class="text-xs font-bold w-4 text-center">${item.qty}</span>
          <button onclick="updateCartQty(${idx}, 1)" class="w-7 h-7 rounded-full bg-sand text-forest font-bold text-xs">+</button>
        </div>
      </div>
    `).join('');
  }

  const subtotal = cart.reduce((sum, i) => sum + i.price * i.qty, 0);
  const discount = promoApplied ? Math.round(subtotal * 0.1) : 0;
  const total = subtotal - discount;

  document.getElementById('cart-subtotal').textContent = `$${subtotal}`;
  document.getElementById('cart-total').textContent = `$${total}`;
  if (promoApplied && subtotal > 0) {
    document.getElementById('cart-discount-row').classList.remove('hidden');
    document.getElementById('cart-discount').textContent = `-$${discount}`;
  } else {
    document.getElementById('cart-discount-row').classList.add('hidden');
  }
}

async function checkoutCart() {
  if (!cart.length) {
    showToast('Add a course, membership, or gift card first.');
    return;
  }

  try {
    await postJson(ROUTES.checkout, {
      items: cart,
      promo_code: promoApplied ? 'PRANA10' : null,
    });
  } catch (err) {
    showToast(err.message);
    return;
  }

  cart = [];
  promoApplied = false;
  document.getElementById('promo-status').classList.add('hidden');
  updateCartUI();
  toggleCartDrawer(false);
  openUniversalModal(`
    <div class="text-center py-4 space-y-4">
      <div class="w-14 h-14 rounded-full bg-forest text-gold flex items-center justify-center text-2xl mx-auto">✓</div>
      <h3 class="text-3xl font-semibold text-forest">Thank You for Practicing With Us</h3>
      <p class="text-sm text-mutedText leading-relaxed">
        Your sanctuary confirmation, access links, and digital vouchers have been sent to your inbox.
      </p>
      <button onclick="closeUniversalModal()" class="px-8 py-3 rounded-full bg-forest text-alabaster text-xs font-bold uppercase tracking-wider">
        Return to Sanctuary
      </button>
    </div>
  `);
}

// --- MODALS & FORMS ---
function openUniversalModal(html) {
  document.getElementById('universal-modal-body').innerHTML = html;
  document.getElementById('universal-modal').classList.remove('hidden');
}

function closeUniversalModal() {
  document.getElementById('universal-modal').classList.add('hidden');
}

function openServiceModal(slug) {
  const srv = SERVICES_CATALOG.find(s => s.slug === slug);
  if (!srv) return;

  modalServicePrice = Number(srv.price || 0);
  const highlightsHtml = (srv.highlights || [])
    .map(item => `<li class="flex items-start gap-2"><span class="text-terracotta font-bold">✓</span><span>${escapeHtml(item)}</span></li>`)
    .join('');

  const selectorHtml = srv.is_donation
    ? `
      <div class="pt-2">
        <label class="block text-xs font-bold uppercase tracking-wider text-forest mb-2">Choose Contribution Amount</label>
        <div class="flex flex-wrap gap-2">
          ${[25, 50, 100, 250].map(amt => `
            <button type="button" onclick="selectModalDonation(${amt})" data-amt="${amt}" class="modal-donation-btn px-4 py-2 rounded-full text-xs font-bold transition ${amt === modalServicePrice ? 'bg-forest text-alabaster' : 'bg-sand text-forest'}">
              $${amt}
            </button>
          `).join('')}
        </div>
      </div>
    `
    : `
      <div class="pt-2">
        <label for="modal-service-location" class="block text-xs font-bold uppercase tracking-wider text-forest mb-1.5">Preferred Format / Location</label>
        <select id="modal-service-location" class="w-full px-4 py-2.5 rounded-xl bg-white border border-forest/15 text-sm text-forest">
          <option value="Global Online (Live Zoom)">Global Online (Live Zoom)</option>
          <option value="New Delhi Studio, India">New Delhi Studio, India</option>
          <option value="Dubai Studio, UAE">Dubai Studio, UAE</option>
        </select>
      </div>
    `;

  openUniversalModal(`
    <div class="space-y-4">
      <div class="flex items-center justify-between gap-2 pr-8">
        <span class="text-xs font-bold uppercase tracking-widest text-terracotta">${escapeHtml(srv.category)} &bull; ${escapeHtml(srv.duration)}</span>
        <span id="modal-service-price" class="text-xl font-bold text-forest">$${modalServicePrice}</span>
      </div>
      <h3 class="text-2xl sm:text-3xl font-semibold text-forest leading-tight">${escapeHtml(srv.title)}</h3>
      <div class="aspect-[16/9] rounded-2xl overflow-hidden bg-sand">
        <img src="${escapeHtml(srv.img)}" onerror="this.style.display='none'" alt="${escapeHtml(srv.title)}" class="w-full h-full object-cover" />
      </div>
      <p class="text-sm text-mutedText leading-relaxed">${escapeHtml(srv.full_desc)}</p>
      <ul class="space-y-1.5 text-xs sm:text-sm text-forest">${highlightsHtml}</ul>
      ${selectorHtml}
      <div class="pt-3 flex flex-col sm:flex-row gap-2.5">
        <button type="button" onclick="purchaseModalService('${escapeHtml(srv.slug)}')" class="flex-1 py-3.5 px-5 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition shadow-md">
          ${srv.is_donation ? 'Add Contribution to Bag' : 'Purchase & Add to Bag'} — <span id="modal-cta-price">$${modalServicePrice}</span> →
        </button>
        <button type="button" onclick="openBookingModal('${escapeHtml(srv.title).replace(/'/g, "\\'")}', '${escapeHtml(srv.duration + ' • ' + srv.format).replace(/'/g, "\\'")}')" class="px-5 py-3.5 rounded-full border border-forest/25 hover:border-forest text-forest font-semibold text-sm transition">
          Book / Inquire
        </button>
      </div>
      <div class="text-center pt-1">
        <a href="/services/${encodeURIComponent(srv.slug)}" class="text-xs font-bold text-terracotta hover:underline">
          Open Full Service Page →
        </a>
      </div>
    </div>
  `);
}

function selectModalDonation(amount) {
  modalServicePrice = amount;
  const p = document.getElementById('modal-service-price');
  const c = document.getElementById('modal-cta-price');
  if (p) p.textContent = `$${amount}`;
  if (c) c.textContent = `$${amount}`;
  document.querySelectorAll('.modal-donation-btn').forEach(btn => {
    const active = Number(btn.dataset.amt) === amount;
    btn.className = active
      ? 'modal-donation-btn px-4 py-2 rounded-full text-xs font-bold bg-forest text-alabaster transition'
      : 'modal-donation-btn px-4 py-2 rounded-full text-xs font-bold bg-sand text-forest transition';
  });
}

function purchaseModalService(slug) {
  const srv = SERVICES_CATALOG.find(s => s.slug === slug);
  if (!srv) return;

  const locEl = document.getElementById('modal-service-location');
  const suffix = locEl ? ` (${locEl.value})` : ` ($${modalServicePrice})`;
  const cartId = srv.is_donation ? `${srv.id}-${modalServicePrice}` : srv.id;
  const title = srv.is_donation ? `${srv.title} ($${modalServicePrice})` : `${srv.title}${suffix}`;

  closeUniversalModal();
  addToCart(cartId, title, modalServicePrice, srv.category);
}

function openBookingModal(title, subtitle) {
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-terracotta">Instant Reservation</span>
    <h3 class="text-3xl font-semibold text-forest mt-1">${escapeHtml(title)}</h3>
    <p class="text-xs font-semibold text-mutedText mt-1">${escapeHtml(subtitle)}</p>
    <form onsubmit="submitBookingForm(event, '${escapeHtml(title).replace(/'/g, "\\'")}', '${escapeHtml(subtitle).replace(/'/g, "\\'")}')" class="mt-6 space-y-3.5">
      <input type="text" name="full_name" required placeholder="Your Full Name" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <input type="tel" name="phone" placeholder="WhatsApp / Phone (Optional)" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <button type="submit" class="w-full py-3.5 rounded-full bg-forest hover:bg-terracotta text-alabaster font-semibold text-sm transition">
        Confirm Reservation →
      </button>
    </form>
  `);
}

function openAuthModal() {
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-terracotta">7-Day Free Trial</span>
    <h3 class="text-3xl font-semibold text-forest mt-1">Begin Your Online Sanctuary</h3>
    <p class="text-sm text-mutedText mt-2">Enjoy 7 days of unlimited access to our mobility library, guided breathwork, and community at $0.</p>
    <form onsubmit="submitTrialForm(event)" class="mt-6 space-y-3.5">
      <input type="text" name="name" required placeholder="First Name" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <button type="submit" class="w-full py-3.5 rounded-full bg-terracotta hover:bg-terracottaDark text-white font-semibold text-sm transition">
        Activate 7-Day Free Trial →
      </button>
    </form>
  `);
}

function openFreebieModal(title) {
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-terracotta">Complimentary Sanctuary Gift</span>
    <h3 class="text-3xl font-semibold text-forest mt-1">${escapeHtml(title)}</h3>
    <p class="text-sm text-mutedText mt-2">Enter your email below and we will send your downloadable PDF &amp; audio/video link right away.</p>
    <form onsubmit="submitFreebieForm(event, '${escapeHtml(title).replace(/'/g, "\\'")}')" class="mt-6 space-y-3.5">
      <input type="text" name="name" required placeholder="First Name" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <input type="email" name="email" required placeholder="Email Address" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <button type="submit" class="w-full py-3.5 rounded-full bg-forest hover:bg-terracotta text-alabaster font-semibold text-sm transition">
        Send Me My Free Gift →
      </button>
    </form>
  `);
}

function openVideoModal(title, meta) {
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-terracotta">Sanctuary Preview Player</span>
    <h3 class="text-2xl sm:text-3xl font-semibold text-forest mt-1">${escapeHtml(title)}</h3>
    <p class="text-xs text-mutedText mt-1">${escapeHtml(meta)}</p>
    <div class="mt-5 aspect-video rounded-2xl bg-forest text-alabaster flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
      <div class="w-16 h-16 rounded-full bg-terracotta text-white flex items-center justify-center text-2xl mb-3 animate-pulse">🪷</div>
      <p class="font-editorial italic text-2xl">“Settle into your breath, soften your shoulders, and begin…”</p>
      <p class="text-xs text-alabaster/70 mt-2">HD Guided Practice Stream Ready</p>
    </div>
    <div class="mt-5 flex justify-end">
      <button onclick="closeUniversalModal(); openAuthModal()" class="px-6 py-3 rounded-full bg-terracotta text-white text-xs font-bold uppercase tracking-wider">
        Unlock Full 250+ Video Library
      </button>
    </div>
  `);
}

function openWhatsAppConcierge() {
  openUniversalModal(`
    <span class="text-xs font-bold uppercase tracking-widest text-[#1EBE5D]">Direct Studio Concierge</span>
    <h3 class="text-3xl font-semibold text-forest mt-1">Ask Our Teachers Anything</h3>
    <p class="text-sm text-mutedText mt-2">Questions about Global Online sessions, New Delhi or Dubai studios, 1-on-1 recovery, or corporate programs? Call/WhatsApp <a href="tel:+971585482911" class="font-bold text-forest underline">+971 58 548 2911</a> or send a quick note below.</p>
    <form onsubmit="submitConciergeForm(event)" class="mt-5 space-y-3.5">
      <input type="text" name="name" required placeholder="Your Name" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm" />
      <textarea rows="3" name="message" required placeholder="How can we support your practice?" class="w-full px-4 py-3 rounded-xl bg-white border border-forest/15 text-sm"></textarea>
      <div class="flex flex-col sm:flex-row gap-2.5">
        <button type="submit" class="flex-1 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1EBE5D] text-white font-semibold text-sm transition">
          Send Concierge Message →
        </button>
        <a href="https://wa.me/971585482911" target="_blank" rel="noopener noreferrer" class="px-5 py-3.5 rounded-full border border-forest/20 hover:border-forest text-forest font-semibold text-sm text-center transition">
          Chat on WhatsApp
        </a>
      </div>
    </form>
  `);
}

async function submitBookingForm(e, title, subtitle) {
  e.preventDefault();
  const form = e.target;
  try {
    const res = await postJson(ROUTES.bookings, {
      title,
      subtitle,
      full_name: form.full_name.value,
      email: form.email.value,
      phone: form.phone.value,
    });
    closeUniversalModal();
    showToast(res?.message || '🌿 Spot Reserved! Check your inbox for your sanctuary pass.');
  } catch (err) {
    showToast(err.message);
  }
}

async function submitTrialForm(e) {
  e.preventDefault();
  const form = e.target;
  try {
    const res = await postJson(ROUTES.trials, {
      name: form.name.value,
      email: form.email.value,
    });
    closeUniversalModal();
    showToast(res?.message || '✨ Welcome! Your 7-Day Free Trial is now active.');
  } catch (err) {
    showToast(err.message);
  }
}

async function submitFreebieForm(e, subject) {
  e.preventDefault();
  const form = e.target;
  try {
    const res = await postJson(ROUTES.freebies, {
      subject,
      name: form.name.value,
      email: form.email.value,
    });
    closeUniversalModal();
    showToast(res?.message || '📩 Sent! Your free resource is waiting in your inbox.');
  } catch (err) {
    showToast(err.message);
  }
}

async function submitConciergeForm(e) {
  e.preventDefault();
  const form = e.target;
  try {
    const res = await postJson(ROUTES.concierge, {
      name: form.name.value,
      message: form.message.value,
    });
    closeUniversalModal();
    showToast(res?.message || '💬 Message received! Our studio concierge will reply shortly.');
  } catch (err) {
    showToast(err.message);
  }
}

async function handleNewsletterSubmit(e) {
  e.preventDefault();
  const form = e.target;
  try {
    const res = await postJson(ROUTES.newsletter, {
      first_name: form.first_name.value,
      email: form.email.value,
      interest: form.interest.value,
    });
    form.reset();
    showToast(res?.message || '🌿 Welcome to Sunday Letters! Check your inbox for your welcome note.');
  } catch (err) {
    showToast(err.message);
  }
}

function showToast(message) {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.className = 'pointer-events-auto bg-forest text-alabaster px-5 py-3.5 rounded-2xl shadow-xl border border-gold/30 text-xs sm:text-sm font-medium transition-all duration-300';
  toast.textContent = message;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    setTimeout(() => toast.remove(), 300);
  }, 3600);
}
