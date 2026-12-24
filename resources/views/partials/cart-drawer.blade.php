<!-- SLIDE-OVER SHOPPING CART DRAWER -->
<div id="cart-overlay" onclick="toggleCartDrawer(false)" class="hidden fixed inset-0 bg-charcoal/50 backdrop-blur-xs z-50 transition-opacity"></div>
<aside id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-alabaster z-50 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
  <div class="p-6 border-b border-forest/10 flex items-center justify-between bg-white">
    <div>
      <h3 class="font-editorial text-2xl font-bold text-forest">Your Sanctuary Bag</h3>
      <p class="text-xs text-mutedText">Instant digital delivery &amp; studio passes</p>
    </div>
    <button onclick="toggleCartDrawer(false)" class="w-9 h-9 rounded-full bg-sand hover:bg-forest hover:text-alabaster text-forest flex items-center justify-center transition">✕</button>
  </div>

  <div id="cart-items-container" class="flex-1 overflow-y-auto p-6 space-y-4"></div>

  <div class="p-6 bg-white border-t border-forest/10 space-y-4">
    <!-- Promo Code Input -->
    <div class="flex gap-2">
      <input id="promo-input" type="text" placeholder="Promo code (try PRANA10)" class="flex-1 px-4 py-2.5 rounded-xl bg-alabaster border border-forest/15 text-xs focus:outline-none focus:border-forest uppercase" />
      <button onclick="applyPromoCode()" class="px-4 py-2.5 rounded-xl bg-sand hover:bg-forest hover:text-alabaster text-forest text-xs font-bold transition">Apply</button>
    </div>
    <div id="promo-status" class="hidden text-xs font-semibold text-terracotta">✓ 10% Sanctuary Discount Applied (PRANA10)</div>

    <div class="space-y-1.5 text-sm">
      <div class="flex justify-between text-mutedText"><span>Subtotal</span><span id="cart-subtotal">$0</span></div>
      <div id="cart-discount-row" class="hidden flex justify-between text-terracotta font-medium"><span>Promo (10%)</span><span id="cart-discount">-$0</span></div>
      <div class="flex justify-between text-lg font-bold text-forest pt-2 border-t border-forest/10"><span>Total</span><span id="cart-total">$0</span></div>
    </div>

    <button onclick="checkoutCart()" class="w-full py-4 rounded-full bg-forest hover:bg-terracotta text-alabaster font-semibold text-sm transition shadow-lg">
      Complete Order →
    </button>
  </div>
</aside>
