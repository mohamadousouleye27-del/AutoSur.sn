<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'AutoSur')</title>
  <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"> -->
  @include('partials.pwa-head')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">

  <header class="sticky top-0 z-30 border-b border-brand-700/5 bg-white/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">

      <div class="flex min-w-0 items-center gap-8">
        <x-logo />
        <nav class="hidden items-center gap-7 text-sm font-semibold md:flex">
          <a href="{{ route('home') }}#services" class="transition hover:text-brand-700">Services</a>
          <a href="{{ route('home') }}#apropos" class="transition hover:text-brand-700">À propos</a>
          <a href="{{ route('home') }}#partenaires" class="transition hover:text-brand-700">Partenaires</a>
        </nav>
      </div>

      <div class="flex shrink-0 items-center gap-2 sm:gap-3">
        @auth
          <a href="{{ route(auth()->user()->homeRoute()) }}"
             class="hidden rounded-full px-5 py-2 text-sm font-semibold transition duration-200 hover:bg-brand-200 hover:text-brand-700 sm:inline-flex">Mon espace</a>
          <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
            @csrf
            <button class="btn-primary !px-5 !py-2 text-sm">Déconnexion</button>
          </form>
        @else
          <a href="{{ route('login') }}"
             class="hidden rounded-full px-5 py-2 text-sm font-semibold transition duration-200 hover:bg-brand-200 hover:text-brand-700 active:scale-95 sm:inline-flex">Connexion</a>
          <a href="{{ route('register') }}" class="btn-primary !px-4 !py-2 text-sm sm:!px-5">Inscription</a>
        @endauth

        <button id="menu-btn" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mobile-menu"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full text-brand-700 transition hover:bg-brand-200/60 md:hidden">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>

    {{-- Menu mobile --}}
    <div id="mobile-menu" class="hidden border-t border-brand-700/10 bg-white md:hidden">
      <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-3 text-sm font-semibold sm:px-6">
        <a href="{{ route('home') }}#services" class="rounded-xl px-3 py-3 hover:bg-brand-200/60">Services</a>
        <a href="{{ route('home') }}#apropos" class="rounded-xl px-3 py-3 hover:bg-brand-200/60">À propos</a>
        <a href="{{ route('home') }}#partenaires" class="rounded-xl px-3 py-3 hover:bg-brand-200/60">Partenaires</a>

        <div class="mt-2 border-t border-brand-700/10 pt-3">
          @auth
            <a href="{{ route(auth()->user()->homeRoute()) }}" class="block rounded-xl px-3 py-3 hover:bg-brand-200/60">Mon espace</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1 px-3">
              @csrf
              <button class="btn-primary w-full !py-2.5 text-sm">Déconnexion</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="block rounded-xl px-3 py-3 hover:bg-brand-200/60">Connexion</a>
          @endauth
        </div>
        @include('partials.install-button', ['class' => 'px-3 pb-2'])
      </nav>
    </div>
  </header>

  <main>@yield('content')</main>

  <script>
    (function () {
      const btn = document.getElementById('menu-btn');
      const menu = document.getElementById('mobile-menu');
      if (!btn || !menu) return;

      btn.addEventListener('click', function () {
        const hidden = menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!hidden));
      });

      menu.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
          menu.classList.add('hidden');
          btn.setAttribute('aria-expanded', 'false');
        });
      });
    })();
  </script>

  <script src="{{ asset('pwa.js') }}" defer></script>

</body>
</html>