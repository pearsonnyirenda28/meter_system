// sync.js
window.addEventListener('load', () => {
    if (navigator.onLine) syncAll();
    window.addEventListener('online', () => syncAll());
});