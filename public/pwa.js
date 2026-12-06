(function () {
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js').catch(function () {});
    });
  }

  var standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
  if (standalone) return; // déjà installée

  var isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
  var deferredPrompt = null;

  function buttons() { return document.querySelectorAll('[data-install-button]'); }
  function showButtons() { buttons().forEach(function (b) { b.classList.remove('hidden'); }); }
  function hideButtons() { buttons().forEach(function (b) { b.classList.add('hidden'); }); }

  // Android et ordinateur (Chrome, Edge) : le navigateur propose l'installation
  window.addEventListener('beforeinstallprompt', function (event) {
    event.preventDefault();
    deferredPrompt = event;
    showButtons();
  });

  window.addEventListener('appinstalled', function () {
    deferredPrompt = null;
    hideButtons();
  });

  // iPhone : pas d'invite automatique, on affiche les étapes à suivre
  if (isIos) showButtons();

  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-install-button]');
    if (!button) return;

    if (deferredPrompt) {
      deferredPrompt.prompt();
      deferredPrompt.userChoice.then(function () { deferredPrompt = null; hideButtons(); });
    } else if (isIos) {
      document.querySelectorAll('[data-install-hint]').forEach(function (hint) { hint.classList.toggle('hidden'); });
    }
  });
})();