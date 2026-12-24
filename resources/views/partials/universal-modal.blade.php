<!-- FLOATING WHATSAPP CONCIERGE BUTTON -->
<button onclick="openWhatsAppConcierge()" aria-label="Chat with Studio Concierge" class="fixed bottom-6 right-6 z-40 flex items-center gap-2.5 px-5 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1EBE5D] text-white font-semibold text-sm shadow-2xl transition transform hover:scale-105">
  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
  <span class="hidden sm:inline">Studio Concierge</span>
</button>

<!-- UNIVERSAL MODAL (BOOKING, ARTICLE READER, VIDEO PLAYER, FREEBIES) -->
<div id="universal-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/60 backdrop-blur-xs">
  <div class="bg-alabaster rounded-3xl max-w-xl w-full max-h-[90vh] overflow-y-auto p-7 sm:p-9 shadow-2xl border border-forest/15 relative">
    <button onclick="closeUniversalModal()" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-sand hover:bg-forest hover:text-alabaster text-forest flex items-center justify-center transition">✕</button>
    <div id="universal-modal-body"></div>
  </div>
</div>
