// offline-db.js – complete offline storage and sync
const DB_NAME = 'MeterOfflineDB';
const DB_VERSION = 5;
let dbReady = null;

function openDB() {
    if (dbReady) return dbReady;
    dbReady = new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, DB_VERSION);
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains('offline_readings')) {
                db.createObjectStore('offline_readings', { keyPath: 'localId', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('offline_damages')) {
                db.createObjectStore('offline_damages', { keyPath: 'localId', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('offline_houses')) {
                db.createObjectStore('offline_houses', { keyPath: 'localId', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('offline_requests')) {
                db.createObjectStore('offline_requests', { keyPath: 'localId', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('sync_log')) {
                db.createObjectStore('sync_log', { keyPath: 'batchId' });
            }
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
    return dbReady;
}

// ---------- SAFE CSRF TOKEN HELPER ----------
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// ---------- GENERIC OFFLINE REQUESTS ----------
async function addOfflineRequest(method, url, body) {
    const db = await openDB();
    const tx = db.transaction('offline_requests', 'readwrite');
    tx.objectStore('offline_requests').add({ method, url, body, synced: false });
    return tx.complete;
}

async function getOfflineRequests() {
    const db = await openDB();
    const tx = db.transaction('offline_requests', 'readonly');
    const store = tx.objectStore('offline_requests');
    return new Promise((resolve) => {
        const request = store.getAll();
        request.onsuccess = () => resolve(request.result);
    });
}

async function deleteOfflineRequests(ids) {
    const db = await openDB();
    const tx = db.transaction('offline_requests', 'readwrite');
    const store = tx.objectStore('offline_requests');
    ids.forEach(id => store.delete(id));
    return tx.complete;
}

// ---------- READINGS ----------
async function addOfflineReading(data) {
    const db = await openDB();
    const tx = db.transaction('offline_readings', 'readwrite');
    tx.objectStore('offline_readings').add({ ...data, synced: false, type: 'reading' });
    return tx.complete;
}

async function getOfflineReadings() {
    const db = await openDB();
    const tx = db.transaction('offline_readings', 'readonly');
    const store = tx.objectStore('offline_readings');
    return new Promise((resolve) => {
        const request = store.getAll();
        request.onsuccess = () => resolve(request.result);
    });
}

async function deleteOfflineReadings(ids) {
    const db = await openDB();
    const tx = db.transaction('offline_readings', 'readwrite');
    const store = tx.objectStore('offline_readings');
    ids.forEach(id => store.delete(id));
    return tx.complete;
}

// ---------- DAMAGED METERS ----------
async function addOfflineDamage(data) {
    const db = await openDB();
    const tx = db.transaction('offline_damages', 'readwrite');
    tx.objectStore('offline_damages').add({ ...data, synced: false, type: 'damage' });
    return tx.complete;
}

async function getOfflineDamages() {
    const db = await openDB();
    const tx = db.transaction('offline_damages', 'readonly');
    const store = tx.objectStore('offline_damages');
    return new Promise((resolve) => {
        const request = store.getAll();
        request.onsuccess = () => resolve(request.result);
    });
}

async function deleteOfflineDamages(ids) {
    const db = await openDB();
    const tx = db.transaction('offline_damages', 'readwrite');
    const store = tx.objectStore('offline_damages');
    ids.forEach(id => store.delete(id));
    return tx.complete;
}

// ---------- HOUSES ----------
async function addOfflineHouse(data) {
    const db = await openDB();
    const tx = db.transaction('offline_houses', 'readwrite');
    tx.objectStore('offline_houses').add({ ...data, synced: false, type: 'house' });
    return tx.complete;
}

async function getOfflineHouses() {
    const db = await openDB();
    const tx = db.transaction('offline_houses', 'readonly');
    const store = tx.objectStore('offline_houses');
    return new Promise((resolve) => {
        const request = store.getAll();
        request.onsuccess = () => resolve(request.result);
    });
}

async function deleteOfflineHouses(ids) {
    const db = await openDB();
    const tx = db.transaction('offline_houses', 'readwrite');
    const store = tx.objectStore('offline_houses');
    ids.forEach(id => store.delete(id));
    return tx.complete;
}

// ---------- SYNC ALL ----------
async function syncAll() {
    // 1. Generic queued requests
    const requests = await getOfflineRequests();
    const toDelete = [];
    for (const req of requests) {
        try {
            const response = await fetch(req.url, {
                method: req.method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify(req.body)
            });
            if (response.status === 419) {
                console.warn('Session expired. Generic request queued for later.');
                break; // stop processing more generic requests – they'll stay in IndexedDB
            }
            if (response.ok) toDelete.push(req.localId);
        } catch (e) { console.error('Replay failed', req, e); }
    }
    if (toDelete.length) await deleteOfflineRequests(toDelete);

    // 2. Specific stores
    const token = getCsrfToken();
    const readings = await getOfflineReadings();
    const damages = await getOfflineDamages();
    const houses = await getOfflineHouses();

    if (readings.length === 0 && damages.length === 0 && houses.length === 0) return;

    // ---------- READINGS SYNC ----------
    if (readings.length > 0) {
        try {
            const response = await fetch('/sync/offline-readings', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ readings })
            });
            if (response.status === 419) {
                console.error('Session expired. Readings will be kept for later sync.');
                return; // stop the whole sync – nothing will be deleted
            }
            if (response.ok) {
                const result = await response.json();
                await deleteOfflineReadings(readings.map(r => r.localId));
                console.log(`Synced ${result.synced} readings.`);
            }
        } catch (e) { console.error('Readings sync failed', e); }
    }

    // ---------- DAMAGED METERS SYNC ----------
    if (damages.length > 0) {
        try {
            const response = await fetch('/sync/offline-damages', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ damages })
            });
            if (response.status === 419) {
                console.error('Session expired. Damages will be kept for later sync.');
                return;
            }
            if (response.ok) {
                const result = await response.json();
                await deleteOfflineDamages(damages.map(d => d.localId));
                console.log(`Synced ${result.synced} damaged meter reports.`);
            }
        } catch (e) { console.error('Damages sync failed', e); }
    }

    // ---------- HOUSES SYNC ----------
    if (houses.length > 0) {
        try {
            const response = await fetch('/sync/offline-houses', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ houses })
            });
            if (response.status === 419) {
                console.error('Session expired. Houses will be kept for later sync.');
                return;
            }
            if (response.ok) {
                const result = await response.json();
                await deleteOfflineHouses(houses.map(h => h.localId));
                console.log(`Synced ${result.synced} houses.`);
            }
        } catch (e) { console.error('Houses sync failed', e); }
    }
}