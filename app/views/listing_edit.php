<?php
declare(strict_types=1);

$listing = $listing ?? null;
if (!$listing) {
    http_response_code(404);
    echo 'Listing not found.';
    exit;
}

$categories = ['Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
$catI18n = ['Watersport' => 'cat_watersport', 'Wintersport' => 'cat_wintersport', 'Fiets' => 'cat_cycling', 'Balsport' => 'cat_ballsport', 'Overige' => 'cat_other', 'Transport & Bagage' => 'cat_transport'];
$catEN = ['Watersport' => 'Water sports', 'Wintersport' => 'Winter sports', 'Fiets' => 'Cycling', 'Balsport' => 'Ball sports', 'Overige' => 'Other', 'Transport & Bagage' => 'Transport & Luggage'];
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Edit Listing - Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#ffffff",
                        "background-dark": "#0a0a0a",
                    },
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>body { font-family: 'Lexend', sans-serif; }</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased min-h-screen">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <?php
    $header_title = 'Edit listing';
    $header_show_search = true;
    $header_search_action = 'search';
    $header_search_value = '';
    $header_active = 'profile';
    require __DIR__ . '/partials/header.php';
    ?>

    <main class="flex-1">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <?php $flash = flash_get(); ?>
            <?php if ($flash): ?>
                <div class="mb-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-900/70 px-4 py-3 text-sm shadow-sm">
                    <span class="font-semibold text-primary"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                    <span class="ml-2 text-slate-700 dark:text-slate-300"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
                </div>
            <?php endif; ?>

            <div class="mb-6">
                <h1 class="text-3xl font-black tracking-tight" data-i18n="profile_edit_listing">Edit listing</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2" data-i18n="edit_listing_subtitle">Update your own listing details and map pin.</p>
            </div>

            <form method="post" action="listings/update" class="space-y-6">
                <?= csrf_input() ?>
                <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)$listing['id']) ?>"/>

                <section class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 p-6 shadow-sm space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_title">Title</label>
                            <input name="title" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" type="text" required value="<?= htmlspecialchars((string)($listing['title'] ?? '')) ?>"/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_category">Category</label>
                            <select name="category" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= ((string)($listing['category'] ?? '') === $cat) ? 'selected' : '' ?> data-i18n="<?= $catI18n[$cat] ?? '' ?>"><?= htmlspecialchars($catEN[$cat] ?? $cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_description">Description</label>
                        <textarea name="description" rows="5" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none min-h-[140px]" required><?= htmlspecialchars((string)($listing['description'] ?? '')) ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_price_per_day">Price / day</label>
                            <input name="price_per_day" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" type="number" step="0.01" min="0" required value="<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?>"/>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_location">Location</label>
                            <input name="location_text" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" type="text" required value="<?= htmlspecialchars((string)($listing['location_text'] ?? '')) ?>"/>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 p-6 shadow-sm">
                    <h2 class="text-lg font-black tracking-tight mb-4"><span data-i18n="list_map_pin">Map pin</span></h2>
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_place_name">Place name</label>
                                <input name="place_name" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none font-mono text-xs" placeholder="e.g. Amsterdam, Centrum" type="text" inputmode="text"/>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400" data-i18n="list_place_name_hint"></p>
                            </div>
                            <div class="flex justify-start md:justify-end">
                                <button id="list-place-search" type="button" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-900/50 px-4 py-3 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-primary hover:text-primary transition-colors" data-i18n="list_place_name_search_btn">Find on map</button>
                            </div>
                        </div>
                        <p id="list-place-status" class="text-xs text-slate-500 dark:text-slate-400"></p>
                        <div id="list-gear-map" class="w-full h-72 rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden"></div>
                        <input type="hidden" name="lat" value="<?= htmlspecialchars((string)($listing['lat'] ?? '')) ?>"/>
                        <input type="hidden" name="lng" value="<?= htmlspecialchars((string)($listing['lng'] ?? '')) ?>"/>
                    </div>
                </section>

                <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-between">
                    <a href="profile" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 px-5 py-3 text-sm font-bold text-slate-600 dark:text-slate-300 hover:border-primary hover:text-primary transition-colors" data-i18n="edit_listing_back">Back</a>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary/92 text-white font-black py-3 px-8 rounded-2xl transition-all shadow-lg shadow-primary/20 text-sm" data-i18n="edit_listing_save">Save changes</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        (function() {
            var form = document.querySelector('form[action="listings/update"]');
            if (!form || typeof L === 'undefined') return;

            var latInput = form.querySelector('input[name="lat"]');
            var lngInput = form.querySelector('input[name="lng"]');
            var placeNameInput = form.querySelector('input[name="place_name"]');
            var statusEl = document.getElementById('list-place-status');
            var searchBtn = document.getElementById('list-place-search');
            var mapEl = document.getElementById('list-gear-map');
            if (!mapEl) return;

            var defaultCenter = [52.3702, 4.8952];
            var map = L.map('list-gear-map', { scrollWheelZoom: false });
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            }).addTo(map);

            var marker = null;
            function setLatLng(lat, lng, shouldPan) {
                if (latInput) latInput.value = String(lat);
                if (lngInput) lngInput.value = String(lng);
                var latLng = [lat, lng];
                if (!marker) {
                    marker = L.marker(latLng, { draggable: true }).addTo(map);
                    marker.on('dragend', function() {
                        var pos = marker.getLatLng();
                        if (latInput) latInput.value = String(pos.lat);
                        if (lngInput) lngInput.value = String(pos.lng);
                    });
                } else {
                    marker.setLatLng(latLng);
                }
                if (shouldPan) map.setView(latLng, 15, { animate: true });
            }

            map.setView(defaultCenter, 6);
            map.on('click', function(e) { setLatLng(e.latlng.lat, e.latlng.lng, true); });

            var initialLat = latInput ? parseFloat(latInput.value) : NaN;
            var initialLng = lngInput ? parseFloat(lngInput.value) : NaN;
            if (!Number.isNaN(initialLat) && !Number.isNaN(initialLng)) {
                setLatLng(initialLat, initialLng, true);
            }

            function setStatus(msg) { if (statusEl) statusEl.textContent = msg || ''; }
            function geocode(query) {
                setStatus('Searching place name...');
                return fetch('geocode?q=' + encodeURIComponent(query), { credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (!data || typeof data.lat !== 'number' || typeof data.lng !== 'number') return null;
                        return data;
                    });
            }
            function applyPlaceName() {
                if (!placeNameInput) return;
                var q = (placeNameInput.value || '').trim();
                if (q === '') { setStatus(''); return; }
                geocode(q).then(function(data) {
                    if (!data) { setStatus('Place name not found.'); return; }
                    setStatus('');
                    setLatLng(data.lat, data.lng, true);
                }).catch(function() {
                    setStatus('Could not search place name.');
                });
            }
            if (searchBtn) searchBtn.addEventListener('click', applyPlaceName);
            if (placeNameInput) {
                placeNameInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        applyPlaceName();
                    }
                });
            }
        })();
    </script>

    <div class="mt-20"><?php require __DIR__ . '/partials/footer.php'; ?></div>
</div>
</body></html>
