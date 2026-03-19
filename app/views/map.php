<?php
declare(strict_types=1);

$location_query = (string)($location_query ?? '');
$points = [];
foreach ($listings as $l) {
    if (!isset($l['lat'], $l['lng'])) {
        continue;
    }
    $points[] = [
        'id' => (string)($l['id'] ?? ''),
        'title' => (string)($l['title'] ?? ''),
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
        body { font-family: 'Lexend', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #283039; border-radius: 10px; }
        #map { min-height: 280px; }
        @media (min-width: 768px) { #map { min-height: 0; } }
        .leaflet-popup-content-wrapper { border-radius: 12px; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100">
<?php
$header_title = 'Map';
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = 'map';
require __DIR__ . '/partials/header.php';
?>

<div class="relative w-full flex flex-col md:flex-row md:h-[calc(100vh-5rem)] md:overflow-hidden">
    <aside class="z-[10] flex w-full md:w-[380px] lg:w-[420px] flex-col border-b md:border-b-0 md:border-r border-slate-200 dark:border-slate-800 bg-background-light dark:bg-background-dark shadow-xl max-h-[42vh] md:max-h-none md:h-full">
        <div class="p-4 border-b border-slate-200 dark:border-slate-800 shrink-0 space-y-3">
            <form action="map" method="get" class="flex gap-2">
                <div class="relative flex-1 min-w-0">
                    <span class="material-symbols-outlined text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-[20px] pointer-events-none">location_on</span>
                    <input type="text" name="location" value="<?= htmlspecialchars($location_query) ?>" placeholder="Search by location..." class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-10 pr-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary" aria-label="Search by location"/>
                </div>
                <button type="submit" class="shrink-0 px-4 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:opacity-90 transition-opacity flex items-center gap-1">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    Search
                </button>
            </form>
            <?php if ($location_query !== ''): ?>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs text-slate-500 dark:text-slate-400">Location:</span>
                    <span class="text-sm font-semibold text-slate-900 dark:text-slate-100"><?= htmlspecialchars($location_query) ?></span>
                    <a href="map" class="text-xs font-bold text-primary hover:underline">Clear</a>
                </div>
            <?php endif; ?>
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-lg font-bold">Gear near you</h3>
                <span class="text-xs font-semibold bg-primary/10 text-primary px-2 py-1 rounded-full"><?= count($points) ?> on map</span>
            </div>
        </div>
        <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2">
            <?php if (!$points): ?>
                <p class="text-sm text-slate-500 dark:text-slate-400 p-2">No listings with coordinates. Add lat/lng when listing gear, or run seed data.</p>
            <?php else: ?>
                <?php foreach ($points as $p): ?>
                <a href="listing?id=<?= urlencode($p['id']) ?>" data-lat="<?= htmlspecialchars((string)$p['lat']) ?>" data-lng="<?= htmlspecialchars((string)$p['lng']) ?>" data-id="<?= htmlspecialchars($p['id']) ?>"
                   class="listing-card block rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3 hover:border-primary transition-colors">
                    <div class="flex justify-between items-start gap-2">
                        <h4 class="font-bold text-sm leading-tight"><?= htmlspecialchars($p['title']) ?></h4>
                        <span class="text-primary font-bold text-sm shrink-0">€<?= htmlspecialchars($p['price_per_day']) ?><span class="text-slate-500 font-normal text-xs">/dag</span></span>
                    </div>
                    <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400 text-xs mt-1">
                        <span class="material-symbols-outlined text-[14px]">location_on</span>
                        <?= htmlspecialchars($p['location_text']) ?>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>

    <section class="relative flex-1 flex flex-col min-h-[45vh] md:min-h-0 md:h-full">
        <div id="map" class="flex-1 w-full h-full"></div>
    </section>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(function() {
    var points = <?= $pointsJson ?: '[]' ?>;
    var defaultCenter = [52.1326, 5.2913];
    var map = L.map('map', { scrollWheelZoom: true, tap: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);

    var bounds = [];
    var markers = {};

    points.forEach(function(p) {
        var m = L.marker([p.lat, p.lng]).addTo(map);
        var html = '<div class="text-slate-900" style="min-width:160px"><strong>' + escapeHtml(p.title) + '</strong><br/>€' + escapeHtml(p.price_per_day) + '/dag<br/><a href="listing?id=' + encodeURIComponent(p.id) + '" style="color:#137fec;font-weight:700">View</a></div>';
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
})();
</script>
</body></html>
