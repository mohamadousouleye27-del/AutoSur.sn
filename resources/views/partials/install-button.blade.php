<div class="{{ $class ?? '' }}">
  <button type="button" data-install-button
          class="hidden w-full items-center justify-center gap-2 rounded-2xl border border-brand-700/20 px-4 py-3 text-sm font-semibold text-brand-700 transition hover:bg-brand-200/60 [&:not(.hidden)]:flex">
    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 3v12m0 0l-4-4m4 4l4-4M5 21h14"/></svg>
    Installer l'application
  </button>
  <p data-install-hint class="mt-2 hidden rounded-2xl bg-brand-200/60 px-4 py-3 text-xs text-brand-900/80">
    Sur iPhone : appuyez sur le bouton <strong>Partager</strong> de Safari, puis sur <strong>« Sur l'écran d'accueil »</strong>.
  </p>
</div>