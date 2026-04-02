<?php
declare(strict_types=1);

$flash = flash_get();
$logged_in = $logged_in ?? false;
$categories = ['Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
$current_page = max(1, (int)($current_page ?? 1));
$total_pages = max(1, (int)($total_pages ?? 1));
$total_items = max(0, (int)($total_items ?? 0));
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Gear2Go | Rent Sports Gear</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        html, body { font-family: 'Lexend', sans-serif; overflow-x: hidden; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }

        .bg-grid {
            background-image:
                linear-gradient(rgba(100,116,139,.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100,116,139,.06) 1px, transparent 1px);
            background-size: 64px 64px;
        }
        .dark .bg-grid {
            background-image:
                linear-gradient(rgba(148,163,184,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,.04) 1px, transparent 1px);
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-18px) scale(1.04); }
        }
        @keyframes float-slower {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(12px) scale(0.97); }
        }
        .animate-float-slow { animation: float-slow 8s ease-in-out infinite; }
        .animate-float-slower { animation: float-slower 11s ease-in-out infinite; }

        /* Hero: scroll reveal + title hover */
        .g2g-reveal {
            opacity: 0;
            transform: translateY(1.35rem);
            transition:
                opacity 0.9s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .g2g-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .g2g-reveal-delay-1 { transition-delay: 0.1s; }
        .g2g-reveal-delay-2 { transition-delay: 0.22s; }
        .g2g-reveal-delay-3 { transition-delay: 0.34s; }
        .g2g-reveal-delay-4 { transition-delay: 0.44s; }
        .g2g-hero-title {
            display: inline-block;
            font-family: 'Lexend', sans-serif;
            font-weight: 900;
            letter-spacing: -0.01em;
            line-height: 1.1;
            transition:
                transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                text-shadow 0.55s ease,
                filter 0.55s ease;
        }
        .g2g-hero-title:hover {
            transform: translateY(-4px) scale(1.02);
            text-shadow: 0 2px 28px rgba(255, 255, 255, 0.45), 0 8px 40px rgba(0, 0, 0, 0.35);
            filter: brightness(1.06);
        }
        @media (prefers-reduced-motion: reduce) {
            .g2g-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .g2g-reveal-delay-1, .g2g-reveal-delay-2, .g2g-reveal-delay-3, .g2g-reveal-delay-4 { transition-delay: 0s !important; }
            .g2g-hero-title { transition: none !important; }
            .g2g-hero-title:hover { transform: none !important; filter: none !important; }
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased overflow-x-hidden w-full">
<?php
$header_title = null;
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = 'home';
require __DIR__ . '/partials/header.php';
?>

<?php if ($flash): ?>
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    </div>
<?php endif; ?>

<main>
    <section class="g2g-hero-section relative pt-24 pb-32 px-6 overflow-hidden">
        <!-- Background photo -->
        <img
            src="https://images.unsplash.com/photo-1530549387789-4c1017266635?auto=format&fit=crop&w=1920&q=80"
            alt=""
            class="absolute inset-0 w-full h-full object-cover pointer-events-none"
        />
        <!-- Dark overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/50 to-black/70 pointer-events-none"></div>
        <!-- Bottom fade into page background -->
        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-background-light dark:from-background-dark to-transparent pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto text-center">
            <div class="g2g-reveal inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm text-white text-xs font-bold mb-6 tracking-wider uppercase ring-1 ring-white/20">
                <span class="material-symbols-outlined text-sm">bolt</span>
                <span data-i18n="hero_badge">Adventure Awaits</span>
            </div>
            <h2 class="g2g-reveal g2g-reveal-delay-1 text-5xl md:text-7xl font-black tracking-tight mb-4 max-w-4xl mx-auto leading-[1.1] text-white drop-shadow-lg">
                <span class="g2g-hero-title" data-i18n="hero_title_full">Rent sports gear before you buy it.</span>
            </h2>
            <p class="g2g-reveal g2g-reveal-delay-2 text-white/70 text-lg mb-8 max-w-xl mx-auto" data-i18n="home_hero_sub">Find quality sports equipment from people in your city. Try before you buy.</p>
            <div class="g2g-reveal g2g-reveal-delay-3 flex flex-col sm:flex-row items-center justify-center gap-4 max-w-lg mx-auto">
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">location_on</span>
                    <input class="w-full bg-white/95 dark:bg-slate-900/90 backdrop-blur-md border border-white/20 dark:border-slate-700 rounded-xl py-4 pl-12 pr-4 focus:ring-2 focus:ring-primary shadow-2xl shadow-black/20 placeholder:text-slate-400" data-i18n-placeholder="hero_placeholder" placeholder="Near Los Angeles, CA" type="text"/>
                </div>
                <a href="search" class="w-full sm:w-auto">
                    <button type="button" class="w-full px-8 py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:scale-105 hover:brightness-110 transition-all" data-i18n="hero_explore">Explore</button>
                </a>
            </div>
        </div>
    </section>

    <section class="px-6 py-12 border-y border-slate-100 dark:border-slate-900 bg-slate-50/50 dark:bg-slate-900/20">
        <div class="max-w-7xl mx-auto">
            <h3 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-6 text-center" data-i18n="home_browse_category">Browse by category</h3>
            <div class="flex gap-6 md:justify-center overflow-x-auto pb-2 custom-scrollbar">
                <?php
                $catIcons = ['Watersport' => 'surfing', 'Wintersport' => 'downhill_skiing', 'Fiets' => 'pedal_bike', 'Balsport' => 'sports_basketball', 'Overige' => 'fitness_center', 'Transport & Bagage' => 'luggage'];
                $catI18n = ['Watersport' => 'cat_watersport', 'Wintersport' => 'cat_wintersport', 'Fiets' => 'cat_cycling', 'Balsport' => 'cat_ballsport', 'Overige' => 'cat_other', 'Transport & Bagage' => 'cat_transport'];
                $catEN = ['Watersport' => 'Water sports', 'Wintersport' => 'Winter sports', 'Fiets' => 'Cycling', 'Balsport' => 'Ball sports', 'Overige' => 'Other', 'Transport & Bagage' => 'Transport & Luggage'];
                foreach ($categories as $cat):
                    $icon = $catIcons[$cat] ?? 'category';
                ?>
                <a href="search?category=<?= urlencode($cat) ?>" class="flex flex-col items-center gap-3 shrink-0 group min-w-[88px]">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center border border-slate-200 dark:border-slate-800 bg-white dark:bg-background-dark group-hover:border-primary group-hover:text-primary transition-all shadow-sm">
                        <span class="material-symbols-outlined text-2xl"><?= htmlspecialchars($icon) ?></span>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest text-slate-500 group-hover:text-primary transition-colors text-center max-w-[100px] leading-tight" data-i18n="<?= $catI18n[$cat] ?? '' ?>"><?= htmlspecialchars($catEN[$cat] ?? $cat) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="home-listings" class="px-6 py-20 max-w-7xl mx-auto relative overflow-hidden" data-current-page="<?= (int)$current_page ?>" data-total-pages="<?= (int)$total_pages ?>">
        <div class="absolute right-0 top-20 w-[300px] h-[300px] rounded-full bg-primary/5 dark:bg-primary/[0.03] blur-[80px] pointer-events-none translate-x-1/2"></div>
        <div class="absolute left-0 bottom-10 w-[250px] h-[250px] rounded-full bg-sky-300/5 dark:bg-sky-500/[0.03] blur-[70px] pointer-events-none -translate-x-1/2"></div>
        <div class="flex items-end justify-between mb-12">
            <div>
                <h3 class="text-3xl font-bold tracking-tight" data-i18n="home_top_rated">Top Rated Equipment</h3>
                <p class="text-slate-500 mt-2" data-i18n="home_top_rated_sub">The most popular gear available for rent today.</p>
            </div>
            <a href="search" class="text-sm font-bold flex items-center gap-2 hover:text-primary transition-colors">
                <span data-i18n="home_view_all">View all</span> <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </a>
        </div>

        <?php if (!empty($listings)): ?>
            <div id="home-listings-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($listings as $l): ?>
                    <?php
                    $photos = [];
                    if (isset($l['photos'])) {
                        $decoded = json_decode((string)$l['photos'], true);
                        if (is_array($decoded)) {
                            $photos = $decoded;
                        }
                    }
                    $img = $photos[0] ?? null;
                    if (is_string($img)) {
                        $img = ltrim($img, '/');
                    }
                    ?>
                    <div class="group border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden hover:shadow-2xl hover:shadow-black/5 transition-all flex flex-col">
                        <div class="aspect-[4/3] relative overflow-hidden bg-slate-100 dark:bg-slate-900">
                            <?php if ($img): ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars((string)$img) ?>" alt=""/>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm" data-i18n="home_no_photo">No photo</div>
                            <?php endif; ?>
                        </div>
                        <div class="p-6 flex flex-col grow">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-lg"><?= htmlspecialchars((string)($l['title'] ?? '')) ?></h4>
                            </div>
                            <p class="text-slate-500 text-sm mb-4 flex items-center gap-1">
                                <span class="material-symbols-outlined text-base">location_on</span>
                                <?= htmlspecialchars((string)($l['location_text'] ?? '')) ?>
                            </p>
                            <div class="mt-auto pt-4 flex items-center justify-between">
                                <div class="text-lg font-black">€<?= htmlspecialchars((string)($l['price_per_day'] ?? '')) ?><span class="text-slate-500 font-normal text-sm" data-i18n="home_per_day">/day</span></div>
                                <a href="listing?id=<?= urlencode((string)($l['id'] ?? '')) ?>">
                                    <button type="button" class="px-4 py-2 bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-lg font-bold text-sm hover:opacity-90 transition-opacity" data-i18n="home_view_details">View Details</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($total_pages > 1): ?>
                <div id="home-listings-controls" class="mt-10 flex items-end justify-between gap-4">
                    <div class="text-sm text-slate-500 dark:text-slate-400">
                        <?= htmlspecialchars((string)$total_items) ?> <span data-i18n="home_available_items">available items</span>
                    </div>
                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?= (int)($current_page + 1) ?>#home-listings" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-primary text-white text-sm font-bold hover:brightness-110 transition-all shadow-lg shadow-primary/25">
                            <span data-i18n="home_show_more">Show more samples</span>
                            <span class="material-symbols-outlined text-base">arrow_forward</span>
                        </a>
                    <?php else: ?>
                        <a href="?page=1#home-listings" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-slate-200 dark:border-slate-800 text-sm font-semibold hover:border-primary transition-colors">
                            <span data-i18n="home_back_to_first">Back to first samples</span>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-6 text-slate-500" data-i18n="home_no_listings">
                No listings yet. Run `sql/001_init.sql` in Supabase, then (optional) run `sql/002_seed.sql` to add demo listings.
            </div>
        <?php endif; ?>
    </section>
    <div class="mt-20"><?php require __DIR__ . '/partials/footer.php'; ?></div>
</main>
<script>
(function () {
    var hero = document.querySelector('.g2g-hero-section');
    if (!hero) return;
    var els = hero.querySelectorAll('.g2g-reveal');
    if (!els.length) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        els.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }
    var io = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                els.forEach(function (el) { el.classList.add('is-visible'); });
                io.disconnect();
            });
        },
        { threshold: 0.06, rootMargin: '0px 0px -8% 0px' }
    );
    io.observe(hero);
})();
</script>
<script>
(function () {
    var section = document.getElementById('home-listings');
    var grid = document.getElementById('home-listings-grid');
    if (!section || !grid) return;

    var controls = document.getElementById('home-listings-controls');
    if (!controls) return;

    var isLoading = false;

    function setControlsLoadingState(loading) {
        var links = controls.querySelectorAll('a');
        links.forEach(function (link) {
            if (loading) {
                link.setAttribute('aria-disabled', 'true');
                link.style.pointerEvents = 'none';
                link.style.opacity = '0.7';
            } else {
                link.removeAttribute('aria-disabled');
                link.style.pointerEvents = '';
                link.style.opacity = '';
            }
        });
    }

    function parseHtml(html) {
        return new DOMParser().parseFromString(html, 'text/html');
    }

    function getPageFromHref(href) {
        try {
            var url = new URL(href, window.location.origin);
            var page = parseInt(url.searchParams.get('page') || '1', 10);
            return Number.isFinite(page) ? page : 1;
        } catch (_) {
            return 1;
        }
    }

    function fetchAndApply(href, mode) {
        if (isLoading) return;
        isLoading = true;
        setControlsLoadingState(true);

        fetch(href, { credentials: 'same-origin' })
            .then(function (resp) { return resp.text(); })
            .then(function (html) {
                var doc = parseHtml(html);
                var incomingGrid = doc.getElementById('home-listings-grid');
                var incomingControls = doc.getElementById('home-listings-controls');
                if (!incomingGrid || !incomingControls) return;

                if (mode === 'append') {
                    Array.prototype.forEach.call(incomingGrid.children, function (node) {
                        grid.appendChild(node.cloneNode(true));
                    });
                } else {
                    grid.innerHTML = incomingGrid.innerHTML;
                }

                controls.outerHTML = incomingControls.outerHTML;
                controls = document.getElementById('home-listings-controls');
                if (!controls) return;

                var page = getPageFromHref(href);
                section.setAttribute('data-current-page', String(page));
                history.replaceState(null, '', '#home-listings');
            })
            .catch(function () {
                window.location.href = href;
            })
            .finally(function () {
                isLoading = false;
                setControlsLoadingState(false);
            });
    }

    section.addEventListener('click', function (e) {
        var target = e.target;
        if (!(target instanceof Element)) return;

        var link = target.closest('#home-listings-controls a');
        if (!link) return;

        var href = link.getAttribute('href');
        if (!href || href.indexOf('?page=') === -1) return;

        e.preventDefault();
        var isBackToFirst = href.indexOf('?page=1') !== -1 && link.textContent.toLowerCase().indexOf('back to first') !== -1;
        fetchAndApply(href, isBackToFirst ? 'replace' : 'append');
    });
})();
</script>
</body>
</html>

