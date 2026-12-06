<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>@yield('title', 'AutoSur') · AutoSur</title>
  @include('partials.pwa-head')
  
  <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"> -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-brand-400/10">
@php
  $user    = auth()->user();
  $menu    = collect(config('menus.' . $user->role, []));
  $unread  = $user->unreadNotifications()->count();

  $flagged = $menu->where('bottom', true);
  $bottom  = ($flagged->isNotEmpty() ? $flagged : $menu->filter(fn ($i) => ! empty($i['route'])))->take(4);

  $isActive = fn ($item) => ! empty($item['route']) && request()->routeIs($item['match'] ?? $item['route']);
@endphp

<div class="min-h-screen md:flex">

  {{-- ============ Menu latéral (ordinateur) ============ --}}
  <aside class="hidden w-64 shrink-0 flex-col border-r border-brand-700/10 bg-white p-5 md:sticky md:top-0 md:flex md:h-screen md:overflow-y-auto">
    <x-logo />

    <nav class="mt-8 flex-1 space-y-1">
      @foreach ($menu as $item)
        @if ($item['route'])
          <a href="{{ route($item['route']) }}"
             class="flex items-center gap-3 rounded-full px-4 py-3 text-sm font-semibold transition {{ $isActive($item) ? 'bg-brand-200 text-brand-700' : 'text-brand-900/80 hover:bg-brand-200/60' }}">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
            {{ $item['label'] }}
            @if (! empty($item['badge']) && $unread)
              <span class="ml-auto rounded-full bg-brand-700 px-2 py-0.5 text-[10px] font-bold text-white">{{ $unread }}</span>
            @endif
          </a>
        @else
          <span class="flex cursor-not-allowed items-center gap-3 rounded-full px-4 py-3 text-sm font-semibold text-brand-900/40">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
            {{ $item['label'] }}
            <span class="ml-auto rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase">Bientôt</span>
          </span>
        @endif
      @endforeach
    </nav>

    @include('partials.install-button', ['class' => 'mb-4'])

    <div class="rounded-2xl bg-brand-400/15 p-4">
      <p class="truncate text-sm font-bold text-brand-900">{{ $user->name }}</p>
      <p class="truncate text-xs text-brand-900/60">{{ $user->phone }}</p>

      <a href="{{ route('security.edit') }}" class="mt-3 block text-center text-xs font-semibold text-brand-700 underline">Sécurité du compte</a>

      <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <button class="btn-primary w-full !py-2 text-sm">Déconnexion</button>
      </form>
    </div>
  </aside>

  <div class="min-w-0 flex-1">

    {{-- ============ Barre du haut (téléphone) ============ --}}
    <header class="sticky top-0 z-20 border-b border-brand-700/10 bg-white/95 backdrop-blur md:hidden" style="padding-top: env(safe-area-inset-top)">
      <div class="flex items-center justify-between px-4 py-3">
        <x-logo />
        <span class="max-w-[8rem] truncate text-sm font-semibold text-brand-900/70">{{ \Illuminate\Support\Str::before($user->name, ' ') }}</span>
      </div>
    </header>

    <main class="p-5 pb-32 md:p-10 md:pb-10">
      @if (session('success'))
        <div class="mb-6 rounded-2xl bg-brand-200 px-5 py-3 text-sm font-semibold text-brand-700">{{ session('success') }}</div>
      @endif
      @yield('content')
    </main>
  </div>
</div>

{{-- ============ Barre de navigation du bas (téléphone) ============ --}}
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-brand-700/10 bg-white shadow-[0_-6px_24px_rgba(54,76,132,0.10)] md:hidden"
     style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Navigation principale">
  <div class="flex items-center justify-between gap-1 px-2 py-2">

    <div class="flex flex-1 items-center justify-around">
      @foreach ($bottom as $item)
        <a href="{{ route($item['route']) }}"
           class="relative flex min-w-0 flex-1 flex-col items-center gap-1 rounded-2xl px-1 py-1.5 {{ $isActive($item) ? 'text-brand-700' : 'text-brand-900/45' }}">
          <span class="relative flex h-7 w-12 items-center justify-center rounded-full transition {{ $isActive($item) ? 'bg-brand-200' : '' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
            @if (! empty($item['badge']) && $unread)
              <span class="absolute -right-0.5 -top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-bold leading-none text-white">{{ $unread > 9 ? '9+' : $unread }}</span>
            @endif
          </span>
          <span class="max-w-full truncate text-[10.5px] font-semibold leading-none">{{ \Illuminate\Support\Str::of($item['label'])->replace('Tableau de bord', 'Accueil') }}</span>
        </a>
      @endforeach
    </div>

    {{-- Bouton rond « Menu » --}}
    <button id="sheet-open" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="sheet"
            class="relative ml-1 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-700 text-white shadow-lg shadow-brand-700/30 transition active:scale-95">
      <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      @if ($unread && ! $bottom->contains(fn ($i) => ! empty($i['badge'])))
        <span class="absolute -right-0.5 -top-0.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-red-600"></span>
      @endif
    </button>
  </div>
</nav>

{{-- ============ Panneau du menu complet (téléphone) ============ --}}
<div id="sheet" class="fixed inset-0 z-50 hidden md:hidden" role="dialog" aria-modal="true" aria-label="Menu">
  <div id="sheet-backdrop" class="absolute inset-0 bg-brand-900/40"></div>

  <div class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-[2rem] bg-white px-5 pb-6 pt-3 shadow-2xl"
       style="padding-bottom: calc(1.5rem + env(safe-area-inset-bottom))">
    <div class="mx-auto h-1.5 w-12 rounded-full bg-brand-700/15"></div>

    <div class="mt-4 flex items-center justify-between gap-3">
      <div class="min-w-0">
        <p class="truncate font-extrabold text-brand-900">{{ $user->name }}</p>
        <p class="truncate text-xs text-brand-900/60">{{ \App\Models\User::ROLE_LABELS[$user->role] ?? '' }} · {{ $user->phone }}</p>
      </div>
      <button id="sheet-close" type="button" aria-label="Fermer" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-400/15 text-brand-700">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>

    <div class="mt-5 grid grid-cols-3 gap-3">
      @foreach ($menu as $item)
        @if ($item['route'])
          <a href="{{ route($item['route']) }}"
             class="relative flex flex-col items-center gap-2 rounded-2xl px-2 py-4 text-center {{ $isActive($item) ? 'bg-brand-200 text-brand-700' : 'bg-brand-400/10 text-brand-900/80' }}">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
            <span class="text-xs font-semibold leading-tight">{{ $item['label'] }}</span>
            @if (! empty($item['badge']) && $unread)
              <span class="absolute right-2 top-2 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-red-600 px-1 text-[9px] font-bold text-white">{{ $unread > 9 ? '9+' : $unread }}</span>
            @endif
          </a>
        @else
          <span class="flex flex-col items-center gap-2 rounded-2xl bg-slate-50 px-2 py-4 text-center text-slate-400">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
            <span class="text-xs font-semibold leading-tight">{{ $item['label'] }}</span>
            <span class="text-[9px] font-bold uppercase">Bientôt</span>
          </span>
        @endif
      @endforeach
    </div>

    <div class="mt-5 space-y-3">
      @include('partials.install-button')

      <a href="{{ route('security.edit') }}" class="flex items-center justify-center gap-2 rounded-2xl border border-brand-700/15 px-4 py-3 text-sm font-semibold text-brand-700">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg>
        Sécurité du compte
      </a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-primary w-full !py-3 text-sm">Déconnexion</button>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    var sheet = document.getElementById('sheet');
    var openBtn = document.getElementById('sheet-open');
    if (!sheet || !openBtn) return;

    function open() {
      sheet.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      openBtn.setAttribute('aria-expanded', 'true');
    }
    function close() {
      sheet.classList.add('hidden');
      document.body.classList.remove('overflow-hidden');
      openBtn.setAttribute('aria-expanded', 'false');
    }

    openBtn.addEventListener('click', open);
    document.getElementById('sheet-close').addEventListener('click', close);
    document.getElementById('sheet-backdrop').addEventListener('click', close);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
    sheet.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', close); });
  })();
</script>
<script src="{{ asset('pwa.js') }}" defer></script>
</body>
</html>