<?php
declare(strict_types=1);

$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Gear2Go | Browse Gear</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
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
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #283039; border-radius: 10px; }

        .chip-strip { display:flex; gap:8px; overflow-x:auto; padding-bottom:4px; scroll-behavior:smooth; -webkit-overflow-scrolling:touch; }
        .chip-strip::-webkit-scrollbar { display:none; }
        .chip-strip { -ms-overflow-style:none; scrollbar-width:none; }
        .chip-btn {
            display:flex; align-items:center; gap:6px;
            padding:8px 14px; border-radius:9999px;
            font-size:13px; font-weight:600;
            white-space:nowrap; cursor:pointer;
            border:1.5px solid transparent;
            transition:all .25s cubic-bezier(.4,0,.2,1);
            background:rgba(100,116,139,.08);
            color:#94a3b8; flex-shrink:0;
        }
        .chip-btn .material-symbols-outlined { font-size:18px; transition:transform .3s cubic-bezier(.34,1.56,.64,1); }
        .chip-btn:hover { background:rgba(19,127,236,.08); color:#137fec; border-color:rgba(19,127,236,.15); }
        .chip-btn:hover .material-symbols-outlined { transform:scale(1.18) rotate(-6deg); }
        .chip-btn:active { transform:scale(.95); }
        .chip-btn.active {
            background:#137fec; color:#fff;
            border-color:#137fec;
            box-shadow:0 2px 12px rgba(19,127,236,.3);
        }
        .chip-btn.active .material-symbols-outlined { color:#fff; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="relative flex min-h-screen w-full flex-col">
    <?php
    $header_title = 'Browse';
    $header_title_i18n_key = 'nav_browse';
    $header_show_search = true;
    $header_search_action = 'search';
    $header_search_value = (string)($q ?? '');
    $header_active = 'search';
    require __DIR__ . '/partials/header.php';
    ?>

    <?php if ($flash): ?>
        <div class="px-6 md:px-16 mt-6">
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <main class="flex flex-1 items-start">
        <?php
        $g2gCatIcons = [
            '' => 'apps',
            'Watersport' => 'surfing',
            'Wintersport' => 'downhill_skiing',
            'Fiets' => 'pedal_bike',
            'Balsport' => 'sports_soccer',
            'Overige' => 'interests',
            'Transport & Bagage' => 'luggage',
        ];
        $g2gCats = ['', 'Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
        $g2gCatLabels = [
            '' => 'All categories',
            'Watersport' => 'Water sports',
            'Wintersport' => 'Winter sports',
            'Fiets' => 'Cycling',
            'Balsport' => 'Ball sports',
            'Overige' => 'Other',
            'Transport & Bagage' => 'Transport & Luggage',
        ];
        $g2gCatI18n = [
            '' => 'search_all_categories',
            'Watersport' => 'cat_watersport',
            'Wintersport' => 'cat_wintersport',
            'Fiets' => 'cat_cycling',
            'Balsport' => 'cat_ballsport',
            'Overige' => 'cat_other',
            'Transport & Bagage' => 'cat_transport',
        ];
        ?>
        <aside class="hidden lg:block w-72 shrink-0 self-stretch border-r border-slate-200 dark:border-slate-800">
          <div class="sticky top-20 overflow-y-auto max-h-[calc(100vh-80px)] custom-scrollbar flex flex-col">
            <div class="p-6 pb-4">
                <div class="flex items-center gap-3 mb-1">
                    <div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-xl">tune</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base" data-i18n="search_filters">Filters</h3>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400" data-i18n="search_narrow">Narrow your search</p>
                    </div>
                </div>
            </div>

            <div class="px-6 pb-6">
                <p class="text-[10px] font-black uppercase tracking-[0.15em] text-slate-400 dark:text-slate-500 mb-3" data-i18n="search_category">Category</p>
                <form id="search-filters-form" action="search" method="get" class="space-y-1.5">
                    <input type="hidden" name="q" value="<?= htmlspecialchars((string)$q) ?>"/>
                    <?php foreach ($g2gCats as $cat):
                        $isActive = ($category ?? '') === $cat;
                        $icon = $g2gCatIcons[$cat] ?? 'interests';
                        $label = $g2gCatLabels[$cat] ?? $cat;
                    ?>
                        <label class="flex items-center gap-3 px-3 py-2.5 rounded-xl cursor-pointer transition-all
                            <?= $isActive
                                ? 'bg-primary/10 border border-primary/20 shadow-sm'
                                : 'border border-transparent hover:bg-slate-100 dark:hover:bg-slate-800/60' ?>">
                            <input class="sr-only" type="radio" name="category" value="<?= htmlspecialchars($cat) ?>" <?= $isActive ? 'checked' : '' ?>/>
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center shrink-0 transition-colors
                                <?= $isActive
                                    ? 'bg-primary text-white shadow-sm'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' ?>">
                                <span class="material-symbols-outlined text-[18px]"><?= $icon ?></span>
                            </div>
                            <span class="text-sm font-semibold transition-colors
                                <?= $isActive
                                    ? 'text-primary'
                                    : 'text-slate-700 dark:text-slate-300' ?>"
                                data-i18n="<?= $g2gCatI18n[$cat] ?? '' ?>"><?= htmlspecialchars($label) ?></span>
                            <?php if ($isActive): ?>
                                <span class="ml-auto material-symbols-outlined text-primary text-[16px]">check_circle</span>
                            <?php endif; ?>
                        </label>
                    <?php endforeach; ?>
                </form>
            </div>

            <div class="mx-6 border-t border-slate-200/70 dark:border-slate-800 pt-5 pb-6">
                <p class="text-[10px] font-black uppercase tracking-[0.15em] text-slate-400 dark:text-slate-500 mb-3" data-i18n="search_quick_links">Quick links</p>
                <div class="space-y-1">
                    <a href="map" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-primary transition-all">
                        <div class="h-8 w-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] text-slate-500 dark:text-slate-400">map</span>
                        </div>
                        <span data-i18n="nav_map">Map view</span>
                    </a>
                    <a href="list-your-gear" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-primary transition-all">
                        <div class="h-8 w-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px] text-slate-500 dark:text-slate-400">add_circle</span>
                        </div>
                        <span data-i18n="nav_list_gear">List your gear</span>
                    </a>
                </div>
            </div>
          </div>
        </aside>

        <section class="flex-1 min-w-0 p-6 md:p-10 bg-slate-50 dark:bg-slate-900/50">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 text-slate-400 text-sm mb-2">
                        <a class="hover:text-primary" href="" data-i18n="nav_home">Home</a>
                        <span class="material-symbols-outlined text-xs">chevron_right</span>
                        <span class="text-slate-900 dark:text-slate-100 font-medium" data-i18n="search_results_breadcrumb">Search Results</span>
                    </div>
                    <h1 class="text-3xl font-bold" data-i18n="search_results_title">Results</h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-1">
                        <span id="search-results-count"><?= count($listings) ?></span> <span data-i18n="search_items_available_suffix">items available</span>
                    </p>
                </div>
            </div>

            <!-- Mobile / tablet category chips (hidden on lg+) -->
            <div id="mobile-chip-strip" class="lg:hidden mb-6 overflow-hidden" style="max-width:100%;">
                <div class="chip-strip" style="max-width:100%;overflow-x:auto;">
                    <?php foreach ($g2gCats as $cat):
                        $isActive = ($category ?? '') === $cat;
                        $icon = $g2gCatIcons[$cat] ?? 'interests';
                        $label = $g2gCatLabels[$cat] ?? $cat;
                    ?>
                        <button type="button"
                            class="chip-btn<?= $isActive ? ' active' : '' ?>"
                            data-chip-category="<?= htmlspecialchars($cat) ?>">
                            <span class="material-symbols-outlined"><?= $icon ?></span>
                            <span data-i18n="<?= $g2gCatI18n[$cat] ?? '' ?>"><?= htmlspecialchars($label) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="search-results-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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
                    <div class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all group" data-category="<?= htmlspecialchars((string)($l['category'] ?? '')) ?>">
                        <div class="relative h-64 overflow-hidden">
                            <?php if ($img): ?>
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="<?= htmlspecialchars((string)$img) ?>" alt=""/>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm bg-slate-100 dark:bg-slate-700" data-i18n="search_no_photo">No photo</div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-bold text-lg"><?= htmlspecialchars((string)($l['title'] ?? '')) ?></h3>
                            </div>
                            <p class="text-slate-500 text-sm mb-4"><?= htmlspecialchars((string)($l['category'] ?? '')) ?></p>
                            <div class="flex items-center gap-2 mb-4">
                                <span class="material-symbols-outlined text-slate-400 text-sm">location_on</span>
                                <span class="text-xs text-slate-400"><?= htmlspecialchars((string)($l['location_text'] ?? '')) ?></span>
                            </div>
                            <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700 pt-4">
                                <div>
                                    <span class="text-xl font-bold">€<?= htmlspecialchars((string)($l['price_per_day'] ?? '')) ?></span>
                                    <span class="text-slate-400 text-sm" data-i18n="search_per_day_short">/ day</span>
                                </div>
                                <a href="listing?id=<?= urlencode((string)($l['id'] ?? '')) ?>">
                                    <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold hover:brightness-110" data-i18n="common_view">View</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div id="search-no-results" class="hidden mt-6 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-3 text-sm text-slate-500 dark:text-slate-400" data-i18n="search_no_items_category">
                No items found for this category.
            </div>
        </section>
    </main>
    <?php require __DIR__ . '/partials/footer.php'; ?>
</div>
<script>
(function() {
    var form = document.getElementById('search-filters-form');
    var grid = document.getElementById('search-results-grid');
    var countNode = document.getElementById('search-results-count');
    var emptyNode = document.getElementById('search-no-results');
    var chips = document.querySelectorAll('#mobile-chip-strip .chip-btn');

    /* ── Shared: pick a category from any source ── */
    function selectCategory(value) {
        applyCategoryFilter(value);
        updateUrlCategory(value);
        updateSidebarStyles(value);
        updateChipStyles(value);
        syncSidebarRadio(value);
    }

    /* ── Card filtering ── */
    function applyCategoryFilter(sel) {
        if (!grid) return;
        var cards = grid.querySelectorAll('[data-category]');
        var vis = 0, idx = 0;
        cards.forEach(function(card) {
            var cat = (card.getAttribute('data-category') || '').trim();
            var show = sel === '' || cat === sel;
            if (show) {
                vis++;
                card.style.transition = 'opacity .3s ease, transform .3s ease';
                card.style.transitionDelay = (idx * 40) + 'ms';
                idx++;
                card.classList.remove('hidden');
                card.style.opacity = '0';
                card.style.transform = 'scale(.95) translateY(8px)';
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1) translateY(0)';
                    });
                });
            } else {
                card.style.transitionDelay = '0ms';
                card.style.opacity = '0';
                card.style.transform = 'scale(.95) translateY(8px)';
                setTimeout(function() { card.classList.add('hidden'); }, 300);
            }
        });
        if (countNode) countNode.textContent = String(vis);
        if (emptyNode) emptyNode.classList.toggle('hidden', vis !== 0);
    }

    function updateUrlCategory(sel) {
        var url = new URL(window.location.href);
        if (sel === '') url.searchParams.delete('category');
        else url.searchParams.set('category', sel);
        window.history.replaceState({}, '', url.toString());
    }

    /* ── Mobile chips ── */
    function updateChipStyles(sel) {
        chips.forEach(function(btn) {
            var val = btn.getAttribute('data-chip-category') || '';
            if (val === sel) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        var activeChip = document.querySelector('#mobile-chip-strip .chip-btn.active');
        if (activeChip) {
            activeChip.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    }

    chips.forEach(function(btn) {
        btn.addEventListener('click', function() {
            selectCategory(btn.getAttribute('data-chip-category') || '');
        });
    });

    /* ── Desktop sidebar ── */
    function syncSidebarRadio(val) {
        if (!form) return;
        var radio = form.querySelector('input[name="category"][value="' + CSS.escape(val) + '"]');
        if (radio) radio.checked = true;
    }

    function updateSidebarStyles(selectedValue) {
        if (!form) return;
        form.querySelectorAll('label').forEach(function(lbl) {
            var radio = lbl.querySelector('input[name="category"]');
            if (!radio) return;
            var active = radio.value === selectedValue;
            var iconWrap = lbl.querySelector('div');
            var textSpan = lbl.querySelector('span:not(.material-symbols-outlined)');
            var checkIcon = lbl.querySelector('.ml-auto');

            lbl.classList.remove('bg-primary/10', 'border-primary/20', 'shadow-sm', 'hover:bg-slate-100', 'dark:hover:bg-slate-800/60');
            if (active) {
                lbl.classList.add('bg-primary/10', 'border-primary/20', 'shadow-sm');
                lbl.style.borderColor = 'rgba(19,127,236,0.2)';
                lbl.style.background = 'rgba(19,127,236,0.1)';
            } else {
                lbl.classList.add('hover:bg-slate-100', 'dark:hover:bg-slate-800/60');
                lbl.style.borderColor = 'transparent';
                lbl.style.background = '';
            }
            if (iconWrap) {
                iconWrap.classList.remove('bg-primary', 'text-white', 'shadow-sm', 'bg-slate-100', 'dark:bg-slate-800', 'text-slate-500', 'dark:text-slate-400');
                if (active) {
                    iconWrap.classList.add('bg-primary', 'text-white', 'shadow-sm');
                } else {
                    iconWrap.classList.add('bg-slate-100', 'dark:bg-slate-800', 'text-slate-500', 'dark:text-slate-400');
                }
            }
            if (textSpan) {
                textSpan.classList.remove('text-primary', 'text-slate-700', 'dark:text-slate-300');
                textSpan.classList.add(active ? 'text-primary' : 'text-slate-700');
                if (!active) textSpan.classList.add('dark:text-slate-300');
            }
            if (checkIcon) checkIcon.remove();
            if (active) {
                var ck = document.createElement('span');
                ck.className = 'ml-auto material-symbols-outlined text-primary text-[16px]';
                ck.textContent = 'check_circle';
                lbl.appendChild(ck);
            }
        });
    }

    /* Desktop sidebar hover animations */
    if (form) {
        form.querySelectorAll('label').forEach(function(lbl) {
            var iw = lbl.querySelector('div');
            lbl.style.transition = 'transform .25s cubic-bezier(.4,0,.2,1), box-shadow .25s ease, background .2s ease';
            if (iw) iw.style.transition = 'transform .3s cubic-bezier(.34,1.56,.64,1), background .2s ease, color .2s ease';

            lbl.addEventListener('mouseenter', function() {
                lbl.style.transform = 'translateX(5px) scale(1.02)';
                lbl.style.boxShadow = '-3px 0 0 0 #137fec';
                if (iw) iw.style.transform = 'scale(1.18) rotate(-6deg)';
            });
            lbl.addEventListener('mouseleave', function() {
                lbl.style.transform = '';
                lbl.style.boxShadow = '';
                if (iw) iw.style.transform = '';
            });
            lbl.addEventListener('mousedown', function() {
                lbl.style.transform = 'translateX(5px) scale(.96)';
            });
            lbl.addEventListener('mouseup', function() {
                lbl.style.transform = 'translateX(5px) scale(1.02)';
            });
        });

        form.querySelectorAll('input[name="category"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                selectCategory(this.value || '');
            });
        });
    }

    /* ── Init ── */
    var initial = form ? form.querySelector('input[name="category"]:checked') : null;
    var initVal = initial ? (initial.value || '') : '';
    applyCategoryFilter(initVal);
    updateChipStyles(initVal);
})();
</script>
</body></html>

