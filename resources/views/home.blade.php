@extends('layouts.public')
@section('title', 'AutoSur : Gérez votre voiture en toute sérénité')

@section('content')

{{-- ============ 1. ACCUEIL ============ --}}
<section id="accueil" class="scroll-mt-20">
  <div class="mx-auto max-w-6xl px-4 pb-4 pt-6 sm:px-6 md:pt-12">

    <div class="grid items-center gap-8 md:grid-cols-2 md:gap-12">
      <div>
        <h1 class="text-[2rem] font-extrabold leading-[1.1] tracking-tight text-brand-900 sm:text-5xl md:text-6xl">
          Gérez votre voiture en toute sérénité
        </h1>
        <p class="mt-4 max-w-md text-base text-brand-900/70 md:mt-5 md:text-lg">
          Documents, rappels, assurance, visite technique et dépannage SOS réunis au même endroit.
        </p>
        <span class="mt-6 inline-flex rounded-full bg-brand-200 px-5 py-2.5 text-sm font-bold text-brand-900 md:px-6 md:py-3 md:text-base">
          Disponible partout au Sénégal
        </span>
      </div>

      <div class="relative h-60 overflow-hidden rounded-[1.75rem] bg-brand-400 sm:h-72 md:h-[22rem] md:rounded-[2rem]">
        <img src="{{ asset('images/hero-car.png') }}" alt="Voiture"
             class="absolute inset-0 h-full w-full object-contain object-center" />
      </div>
    </div>

    {{-- Barre de recherche --}}
    <form action="#" class="mt-8 rounded-3xl bg-brand-700 p-2.5 shadow-xl shadow-brand-700/20 md:mt-14 md:rounded-full">
      <div class="flex flex-col gap-2 md:flex-row md:items-center">

        <div class="flex flex-1 flex-col gap-2 md:flex-row md:gap-0 md:divide-x md:divide-brand-700/10 md:overflow-hidden md:rounded-full md:bg-white">

          {{-- Lieu --}}
          <label class="flex items-center gap-3 rounded-2xl bg-white px-5 py-3.5 md:flex-1 md:rounded-none md:px-6 md:py-4">
            <svg class="h-5 w-5 shrink-0 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <input type="text" name="lieu" placeholder="Lieu (ex : Dakar, Pikine)"
                   class="w-full min-w-0 bg-transparent text-sm outline-none placeholder:text-brand-900/50">
          </label>

          {{-- Date : l'icône du navigateur est masquée, tout le champ ouvre le calendrier --}}
          <label class="relative flex items-center gap-3 rounded-2xl bg-white px-5 py-3.5 md:flex-1 md:rounded-none md:px-6 md:py-4">
            <svg class="h-5 w-5 shrink-0 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
            <input type="date" name="date" aria-label="Date"
                   class="w-full min-w-0 bg-transparent text-sm text-brand-900/70 outline-none [&::-webkit-calendar-picker-indicator]:absolute [&::-webkit-calendar-picker-indicator]:inset-0 [&::-webkit-calendar-picker-indicator]:h-full [&::-webkit-calendar-picker-indicator]:w-full [&::-webkit-calendar-picker-indicator]:cursor-pointer [&::-webkit-calendar-picker-indicator]:opacity-0">
          </label>

          {{-- Type de partenaire --}}
          <label class="relative flex items-center gap-3 rounded-2xl bg-white px-5 py-3.5 md:flex-1 md:rounded-none md:px-6 md:py-4">
            <svg class="h-5 w-5 shrink-0 text-brand-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg>
            <select name="type" aria-label="Type de partenaire"
                    class="w-full min-w-0 cursor-pointer appearance-none bg-transparent pr-7 text-sm text-brand-900/70 outline-none">
              <option value="">Type de partenaire</option>
              <option value="garage">Garage</option>
              <option value="depanneur">Dépanneur</option>
              <option value="assurance">Assurance</option>
              <option value="visite">Visite technique</option>
            </select>
            <svg class="pointer-events-none absolute right-5 h-4 w-4 text-brand-700 md:right-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
          </label>
        </div>

        <button type="button" class="btn-accent w-full md:w-auto md:px-10 md:py-4">Rechercher</button>
      </div>
    </form>

  </div>
</section>

{{-- ============ 2. SERVICES ============ --}}
<section id="services" class="scroll-mt-20 py-16 md:py-24">
  <div class="mx-auto max-w-6xl px-4 sm:px-6">

    <div class="max-w-2xl">
      <p class="text-sm font-bold uppercase tracking-wider text-brand-700/60">Nos services</p>
      <h2 class="mt-2 text-3xl font-extrabold text-brand-700 md:text-4xl">Tout ce dont vous avez besoin</h2>
      <p class="mt-3 text-brand-900/70">Six services réunis dans une seule plateforme.</p>
    </div>

    @php
      $services = [
        [asset('images/vehicules.png'),              'Mes véhicules',         'Une fiche par véhicule : immatriculation, châssis, assurance, historique.'],
        [asset('images/coffreFort-numerique.png'),   'Coffre-fort numérique', 'Carte grise, attestation, factures : tout est rangé et accessible.'],
        [asset('images/alertes.png'),                'Alertes intelligentes', "Notifications dans l'application et e-mail avant chaque échéance."],
        [asset('images/assurance.png'),              'Assurance auto',        'Demandez un devis et comparez les offres de nos partenaires.'],
        [asset('images/vistieTechnique.png'),       'Visite technique',      'Prenez rendez-vous et suivez le statut de votre contrôle.'],
        [asset('images/sosPanne.png'),               'SOS Panne',             'Un dépanneur proche de vous, localisé en temps réel.'],
      ];
    @endphp

    <div class="mt-10 grid gap-5 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
      @foreach ($services as [$image, $title, $text])
        <article class="flex h-full flex-col rounded-3xl border border-brand-700/10 bg-white p-2.5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
          <div class="relative overflow-hidden rounded-2xl bg-white">
            <img src="{{ $image }}" alt="{{ $title }}"
                 class="h-40 w-full object-contain sm:h-44"
                 loading="lazy" decoding="async">
            <span class="absolute right-3 top-3 rounded-full bg-brand-200 px-3 py-1 text-xs font-bold text-brand-900">Disponible</span>
          </div>
          <div class="flex-1 px-3 pb-3 pt-4">
            <h3 class="text-lg font-extrabold text-brand-900">{{ $title }}</h3>
            <p class="mt-1 text-sm text-brand-900/70">{{ $text }}</p>
          </div>
        </article>
      @endforeach
    </div>

  </div>
</section>

{{-- ============ 3. À PROPOS ============ --}}
<section id="apropos" class="scroll-mt-20 bg-brand-400/10 py-16 md:py-24">
  <div class="mx-auto max-w-6xl px-4 sm:px-6">

    <div class="grid gap-10 md:grid-cols-2 md:gap-14">
      <div>
        <p class="text-sm font-bold uppercase tracking-wider text-brand-700/60">À propos</p>
        <h2 class="mt-2 text-3xl font-extrabold text-brand-700 md:text-4xl">Votre voiture, enfin simple à gérer</h2>
        <p class="mt-4 text-brand-900/75">
          AutoSur est une plateforme numérique pensée pour l'automobiliste sénégalais. Elle réunit au même endroit vos véhicules, vos documents, vos échéances et les professionnels dont vous avez besoin : garages, dépanneurs et assureurs.
        </p>
        <p class="mt-3 text-brand-900/75">
          Notre objectif : vous éviter les oublis, les files d'attente et les recherches de dernière minute.
        </p>
      </div>

      @php
        $pillars = [
          ['Simple',    'Une interface claire, utilisable en quelques clics depuis votre téléphone.'],
          ['Rapide',    'Pensée pour rester fluide, même avec une connexion mobile moyenne.'],
          ['Sécurisée', 'Vos documents sont stockés de façon privée et ne sont visibles que par vous.'],
          ['Locale',    'Conçue pour les usages sénégalais, avec des partenaires validés par notre équipe.'],
        ];
      @endphp

      <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($pillars as [$name, $text])
          <div class="rounded-3xl bg-white p-5 shadow-sm">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-200 text-brand-700">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <h3 class="mt-3 font-extrabold text-brand-900">{{ $name }}</h3>
            <p class="mt-1 text-sm text-brand-900/70">{{ $text }}</p>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Comment ça marche --}}
    <div class="mt-12 rounded-[1.75rem] bg-brand-700 p-6 text-white sm:p-8 md:mt-16 md:rounded-[2rem] md:p-12">
      <h3 class="text-2xl font-extrabold md:text-3xl">Comment ça marche ?</h3>

      <div class="mt-8 grid gap-8 md:grid-cols-3">
        @foreach ([
          ['1', 'Inscrivez-vous',        'Avec votre e-mail et votre téléphone, puis un code de vérification reçu par e-mail.'],
          ['2', 'Ajoutez vos véhicules', 'Renseignez vos véhicules et importez vos documents.'],
          ['3', 'Laissez-nous gérer',    'Recevez vos rappels et accédez aux services en un clic.'],
        ] as [$n, $t, $d])
          <div class="flex gap-4 md:block">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-200 text-lg font-extrabold text-brand-700">{{ $n }}</span>
            <div class="md:mt-4">
              <h4 class="text-lg font-bold">{{ $t }}</h4>
              <p class="mt-1 text-sm text-white/75 md:text-base">{{ $d }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>

  </div>
</section>

{{-- ============ 4. PARTENAIRES ============ --}}
<section id="partenaires" class="scroll-mt-20 py-16 md:py-24">
  <div class="mx-auto max-w-6xl px-4 sm:px-6">

    <div class="max-w-2xl">
      <p class="text-sm font-bold uppercase tracking-wider text-brand-700/60">Partenaires</p>
      <h2 class="mt-2 text-3xl font-extrabold text-brand-700 md:text-4xl">Garage, dépanneur ou assureur ?</h2>
      <p class="mt-3 text-brand-900/70">Rejoignez AutoSur pour recevoir de nouveaux clients et gérer vos interventions depuis votre espace dédié.</p>
    </div>

    <div class="mt-10 grid gap-5 md:grid-cols-3 md:gap-6">
      @foreach ([
        ['Garages',    'Recevez les demandes de visite technique et gérez vos rendez-vous.'],
        ['Dépanneurs', 'Recevez les alertes SOS géolocalisées et acceptez vos interventions.'],
        ['Assureurs',  'Recevez des demandes de devis et suivez vos souscriptions.'],
      ] as [$name, $text])
        <article class="rounded-3xl border border-brand-700/10 bg-white p-6 shadow-sm">
          <span class="badge">{{ $name }}</span>
          <p class="mt-4 text-brand-900/80">{{ $text }}</p>
        </article>
      @endforeach
    </div>

    <div class="mt-8 rounded-[1.75rem] bg-brand-200 p-8 text-center md:mt-10 md:rounded-[2rem] md:p-12">
      <p class="mx-auto max-w-xl text-brand-900/75">Chaque partenaire est validé par l'équipe AutoSur avant de recevoir des demandes.</p>
      <a href="{{ route('register') }}" class="btn-primary mt-6">Devenir partenaire</a>
    </div>

  </div>
</section>

{{-- ============ PIED DE PAGE ============ --}}
<footer id="contact" class="border-t border-brand-700/10 py-10">
  <div class="mx-auto flex max-w-6xl flex-col items-center gap-4 px-4 text-center text-sm text-brand-900/60 sm:px-6">
    <x-logo />
    <nav class="flex flex-wrap justify-center gap-x-6 gap-y-2 font-semibold">
      <a href="#services" class="hover:text-brand-700">Services</a>
      <a href="#apropos" class="hover:text-brand-700">À propos</a>
      <a href="#partenaires" class="hover:text-brand-700">Partenaires</a>
    </nav>
    <p>Dakar, Sénégal · contact@autosur.sn</p>
    <p>© {{ date('Y') }} AutoSur. Tous droits réservés.</p>
  </div>
</footer>

@endsection