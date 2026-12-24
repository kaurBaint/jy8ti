<!DOCTYPE html>
<html lang="en" class="scroll-smooth" data-theme="warm-ivory">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'JT8TI — Movement • Wellness • Longevity')</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/jy8ti-logo.jpg') }}" />

  <script>
    (function () {
      try {
        var savedTheme = localStorage.getItem('prana_theme');
        if (savedTheme && ['midnight-teal', 'warm-ivory', 'champagne-gold', 'soft-sage'].indexOf(savedTheme) !== -1) {
          document.documentElement.setAttribute('data-theme', savedTheme);
        }
      } catch (e) {}
    })();
  </script>

  <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            alabaster: 'rgb(var(--color-alabaster) / <alpha-value>)',
            sand: 'rgb(var(--color-sand) / <alpha-value>)',
            sandDark: 'rgb(var(--color-sand-dark) / <alpha-value>)',
            forest: 'rgb(var(--color-forest) / <alpha-value>)',
            forestLight: 'rgb(var(--color-forest-light) / <alpha-value>)',
            terracotta: 'rgb(var(--color-terracotta) / <alpha-value>)',
            terracottaDark: 'rgb(var(--color-terracotta-dark) / <alpha-value>)',
            gold: 'rgb(var(--color-gold) / <alpha-value>)',
            charcoal: 'rgb(var(--color-charcoal) / <alpha-value>)',
            mutedText: 'rgb(var(--color-muted-text) / <alpha-value>)'
          },
          fontFamily: {
            editorial: ['"Cormorant Garamond"', 'Georgia', 'serif'],
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif']
          }
        }
      }
    };
  </script>

  <link rel="stylesheet" href="{{ asset('css/sanctuary.css') }}" />
  @stack('styles')
</head>
<body class="antialiased selection:bg-forest selection:text-alabaster">

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed top-24 right-4 z-[100] flex flex-col gap-2.5 pointer-events-none"></div>

  @include('partials.banner')
  @include('partials.header')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')
  @include('partials.cart-drawer')
  @include('partials.universal-modal')

  @stack('scripts')
  <script src="{{ asset('js/sanctuary.js') }}"></script>
</body>
</html>
