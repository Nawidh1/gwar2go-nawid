<?php
declare(strict_types=1);

$location_query = (string)($location_query ?? '');
$category_query = (string)($category_query ?? '');
$categories = $categories ?? ['Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
$category_icons = [
    'Watersport' => 'surfing',
    'Wintersport' => 'downhill_skiing',
    'Fiets' => 'pedal_bike',
    'Balsport' => 'sports_soccer',
    'Overige' => 'category',
    'Transport & Bagage' => 'luggage',
];
$catI18n = [
    'Watersport' => 'cat_watersport',
    'Wintersport' => 'cat_wintersport',
    'Fiets' => 'cat_cycling',
    'Balsport' => 'cat_ballsport',
    'Overige' => 'cat_other',
    'Transport & Bagage' => 'cat_transport',
];
$catEN = [
    'Watersport' => 'Water sports',
    'Wintersport' => 'Winter sports',
    'Fiets' => 'Cycling',
    'Balsport' => 'Ball sports',
    'Overige' => 'Other',
    'Transport & Bagage' => 'Transport & Luggage',
];
$points = [];
foreach ($listings as $l) {
    if (!isset($l['lat'], $l['lng'])) {
        continue;
    }
    $points[] = [
        'id' => (string)($l['id'] ?? ''),
        'title' => (string)($l['title'] ?? ''),
        'category' => (string)($l['category'] ?? ''),
        'category_icon' => (string)($category_icons[(string)($l['category'] ?? '')] ?? 'category'),
        'price_per_day' => (string)($l['price_per_day'] ?? ''),
        'location_text' => (string)($l['location_text'] ?? ''),
        'lat' => (float)$l['lat'],
        'lng' => (float)$l['lng'],
    ];
}
$pointsJson = json_encode($points, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Gear2Go | Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: { primary: "#137fec", "background-light": "#ffffff", "background-dark": "#0a0a0a" },
                    fontFamily: { display: ["Lexend"] },
                },
            },
        };
    </script>
    <style>
        html, body { font-family: 'Lexend', sans-serif; overflow-x: hidden; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #283039; border-radius: 10px; }
        .leaflet-popup-content-wrapper { border-radius: 12px; }
        #g2g-mobile-menu { z-index: 1000 !important; }

        /* Custom map markers */
        .g2g-marker {
            display: flex; align-items: center; justify-content: center;
            width: 40px; height: 40px;
            border-radius: 50% 50% 50% 4px;
            transform: rotate(-45deg);
            box-shadow: 0 3px 10px rgba(0,0,0,.35);
            border: 2.5px solid #fff;
            animation: g2g-drop .4s cubic-bezier(.34,1.56,.64,1) both;
        }
        .g2g-marker .marker-icon {
            transform: rotate(45deg);
            font-size: 18px; line-height: 1;
            color: #fff;
            font-family: 'Material Symbols Outlined';
            font-weight: 400; font-style: normal;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        .g2g-marker:hover { transform: rotate(-45deg) scale(1.15); transition: transform .2s ease; z-index: 999 !important; }
        @keyframes g2g-drop {
            0%   { opacity: 0; transform: rotate(-45deg) translateY(-30px) scale(.6); }
            100% { opacity: 1; transform: rotate(-45deg) translateY(0) scale(1); }
        }

        /* Mobile map layout */
        .map-wrap { display: flex; flex-direction: column; height: calc(100vh - 5rem); height: calc(100dvh - 5rem); overflow: hidden; }
        .map-panel { flex-shrink: 0; max-height: 52dvh; transition: max-height .35s cubic-bezier(.4,0,.2,1); overflow: hidden; }
        .map-panel.collapsed { max-height: 56px; }
        .map-panel.collapsed .panel-body { display: none; }
        .map-section { flex: 1; min-height: 0; position: relative; }
        #map { width: 100%; height: 100%; }
        .panel-toggle { transition: transform .25s ease; }
        .map-panel.collapsed .panel-toggle { transform: rotate(180deg); }

        @media (min-width: 768px) {
            .map-wrap { flex-direction: row; }
            .map-panel { max-height: none !important; width: 380px; height: 100%; overflow: hidden; flex-shrink: 0; }
            .map-panel.collapsed { max-height: none !important; }
            .map-panel.collapsed .panel-body { display: block; }
            .panel-toggle-btn { display: none !important; }
            .map-section { flex: 1; min-height: 0; }
        }
        @media (min-width: 1024px) { .map-panel { width: 420px; } }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100">
<?php
$header_title = 'Map';
$header_title_i18n_key = 'nav_map';
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = 'map';
require __DIR__ . '/partials/header.php';
?>

<div class="map-wrap">
    <!-- Listing panel (collapsible on mobile) -->
    <aside class="map-panel z-[10] flex flex-col border-b md:border-b-0 md:border-r border-slate-200 dark:border-slate-800 bg-background-light dark:bg-background-dark shadow-xl">

        <!-- Toggle bar (mobile only) -->
        <button type="button" id="panel-toggle-btn" class="panel-toggle-btn md:hidden flex items-center justify-between w-full px-4 py-3 bg-background-light dark:bg-background-dark border-b border-slate-200/60 dark:border-slate-800/60" aria-expanded="true" aria-controls="map-panel-body">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">list</span>
                <span class="text-sm font-bold" data-i18n="map_gear_near_you">Gear near you</span>
                <span class="text-[11px] font-semibold bg-primary/10 text-primary px-2 py-0.5 rounded-full"><?= count($points) ?></span>
            </div>
            <span class="material-symbols-outlined text-slate-400 text-[20px] panel-toggle">expand_less</span>
        </button>

        <!-- Panel content -->
        <div id="map-panel-body" class="panel-body flex flex-col flex-1 min-h-0">
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 shrink-0 space-y-3">
                <form id="map-filters-form" action="map" method="get" class="space-y-2">
                    <div class="flex gap-2">
                        <div class="relative flex-1 min-w-0">
                            <span class="material-symbols-outlined text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-[20px] pointer-events-none">location_on</span>
                            <input type="text" name="location" value="<?= htmlspecialchars($location_query) ?>" data-i18n-placeholder="map_search_by_location" placeholder="Search by location..." class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-10 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary" data-i18n-aria-label="map_search_by_location_aria" aria-label="Search by location"/>
                        </div>
                        <button type="submit" class="shrink-0 px-4 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:opacity-90 transition-opacity flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px]">search</span>
                            <span class="hidden sm:inline" data-i18n="map_search">Search</span>
                        </button>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-[18px] pointer-events-none">sports_soccer</span>
                        <select id="map-category-filter" name="category" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-10 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary" data-i18n-aria-label="map_filter_category_aria" aria-label="Filter by sport category">
                            <option value="" data-i18n="map_all_categories">All categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars((string)$cat) ?>" <?= $category_query === (string)$cat ? 'selected' : '' ?> data-i18n="<?= $catI18n[$cat] ?? '' ?>"><?= htmlspecialchars($catEN[$cat] ?? $cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
                <?php if ($location_query !== '' || $category_query !== ''): ?>
                    <div class="flex items-center gap-2 flex-wrap">
                        <?php if ($location_query !== ''): ?>
                        <span class="text-xs text-slate-500 dark:text-slate-400" data-i18n="map_location_label">Location:</span>
                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100"><?= htmlspecialchars($location_query) ?></span>
                        <?php endif; ?>
                        <?php if ($category_query !== ''): ?>
                        <span class="text-xs text-slate-500 dark:text-slate-400" data-i18n="map_category_label">Category:</span>
                        <span class="text-sm font-semibold text-slate-900 dark:text-slate-100"><?= htmlspecialchars($category_query) ?></span>
                        <?php endif; ?>
                        <a href="map" class="text-xs font-bold text-primary hover:underline" data-i18n="map_clear">Clear</a>
                    </div>
                <?php endif; ?>
                <!-- Desktop-only title row (mobile has it in the toggle bar) -->
                <div class="hidden md:flex items-center justify-between gap-2">
                    <h3 class="text-lg font-bold" data-i18n="map_gear_near_you">Gear near you</h3>
                    <span class="text-xs font-semibold bg-primary/10 text-primary px-2 py-1 rounded-full"><?= count($points) ?> <span data-i18n="map_on_map_suffix">on map</span></span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2">
                <?php if (!$points): ?>
                    <p class="text-sm text-slate-500 dark:text-slate-400 p-2" data-i18n="map_no_coords">No listings with coordinates. Add lat/lng when listing gear, or run seed data.</p>
                <?php else: ?>
                    <?php foreach ($points as $p): ?>
                    <button type="button" data-lat="<?= htmlspecialchars((string)$p['lat']) ?>" data-lng="<?= htmlspecialchars((string)$p['lng']) ?>" data-id="<?= htmlspecialchars($p['id']) ?>"
                       class="listing-card w-full text-left block rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3 hover:border-primary transition-colors">
                        <div class="flex justify-between items-start gap-2">
                            <h4 class="font-bold text-sm leading-tight"><?= htmlspecialchars($p['title']) ?></h4>
                            <span class="text-primary font-bold text-sm shrink-0">€<?= htmlspecialchars($p['price_per_day']) ?><span class="text-slate-500 font-normal text-xs" data-i18n="home_per_day">/day</span></span>
                        </div>
                        <?php if (!empty($p['category'])): ?>
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 text-primary px-2 py-0.5 text-[11px] font-semibold">
                                <span class="material-symbols-outlined text-[12px] leading-none"><?= htmlspecialchars((string)$p['category_icon']) ?></span>
                                <?= htmlspecialchars((string)$p['category']) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400 text-xs mt-1">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            <?= htmlspecialchars($p['location_text']) ?>
                        </div>
                    </button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </aside>

    <!-- Map -->
    <section class="map-section">
        <div id="map"></div>
    </section>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(function() {
    var points = <?= $pointsJson ?: '[]' ?>;
    var defaultCenter = [52.1326, 5.2913];
    var map = L.map('map', { scrollWheelZoom: true, tap: true });

    // Satellite basemap (Esri WorldImagery)
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution:
            'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, ' +
            'Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community',
        maxZoom: 19
    }).addTo(map);

    var bounds = [];
    var markers = {};

    var catColors = {
        'Watersport': '#0ea5e9',
        'Wintersport': '#6366f1',
        'Fiets': '#10b981',
        'Balsport': '#f59e0b',
        'Overige': '#8b5cf6',
        'Transport & Bagage': '#ec4899'
    };

    function makeMarkerIcon(p, idx) {
        var bg = catColors[p.category] || '#137fec';
        var html = '<div class="g2g-marker" style="background:' + bg + ';animation-delay:' + (idx * 60) + 'ms;">'
                 + '<span class="marker-icon">' + (p.category_icon || 'location_on') + '</span>'
                 + '</div>';
        return L.divIcon({
            html: html,
            className: '',
            iconSize: [40, 40],
            iconAnchor: [4, 40],
            popupAnchor: [16, -36]
        });
    }

    points.forEach(function(p, idx) {
        var m = L.marker([p.lat, p.lng], { icon: makeMarkerIcon(p, idx) }).addTo(map);
        var t = window.g2gT || function(k){ return k; };
        var categoryHtml = p.category
            ? '<br/><span style="display:inline-flex;align-items:center;gap:4px;background:#e6f2ff;color:#137fec;font-size:11px;font-weight:700;padding:2px 8px;border-radius:999px;">'
                + '<span class="material-symbols-outlined" style="font-size:12px;line-height:1;">' + escapeHtml(p.category_icon || 'category') + '</span>'
                + escapeHtml(p.category)
                + '</span>'
            : '';
        var html = '<div class="text-slate-900" style="min-width:160px"><strong>' + escapeHtml(p.title) + '</strong>' + categoryHtml + '<br/>€' + escapeHtml(p.price_per_day) + ' ' + escapeHtml(t('home_per_day')) + '<br/><a href="listing?id=' + encodeURIComponent(p.id) + '" style="color:#137fec;font-weight:700">' + escapeHtml(t('common_view')) + '</a></div>';
        m.bindPopup(html);
        markers[p.id] = m;
        bounds.push([p.lat, p.lng]);
        m.on('click', function() { highlightCard(p.id); });
    });

    if (bounds.length) {
        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 14 });
    } else {
        map.setView(defaultCenter, 10);
    }

    function escapeHtml(s) {
        var d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function highlightCard(id) {
        document.querySelectorAll('.listing-card').forEach(function(el) {
            el.classList.toggle('ring-2', el.getAttribute('data-id') === id);
            el.classList.toggle('ring-primary', el.getAttribute('data-id') === id);
        });
    }

    document.querySelectorAll('.listing-card').forEach(function(el) {
        el.addEventListener('click', function(e) {
            var id = el.getAttribute('data-id');
            if (markers[id]) {
                markers[id].openPopup();
                map.setView([parseFloat(el.getAttribute('data-lat')), parseFloat(el.getAttribute('data-lng'))], Math.max(map.getZoom(), 13), { animate: true });
            }
        });
    });

    var filtersForm = document.getElementById('map-filters-form');
    var categoryFilter = document.getElementById('map-category-filter');
    if (filtersForm && categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            filtersForm.submit();
        });
    }

    /* Mobile panel toggle */
    var panel = document.querySelector('.map-panel');
    var toggleBtn = document.getElementById('panel-toggle-btn');
    if (panel && toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            panel.classList.toggle('collapsed');
            var expanded = !panel.classList.contains('collapsed');
            toggleBtn.setAttribute('aria-expanded', String(expanded));
            setTimeout(function() { map.invalidateSize({ animate: true }); }, 360);
        });
    }

    var t = window.g2gT || function(k){ return k; };
    document.querySelectorAll('[data-i18n-aria-label]').forEach(function(el) {
        var key = el.getAttribute('data-i18n-aria-label');
        if (key) el.setAttribute('aria-label', t(key));
    });
})();
</script>
</body></html>
