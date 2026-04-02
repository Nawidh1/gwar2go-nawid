<?php
declare(strict_types=1);

$categories = ['Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
$catIcons = [
    'Watersport' => 'surfing',
    'Wintersport' => 'downhill_skiing',
    'Fiets' => 'pedal_bike',
    'Balsport' => 'sports_soccer',
    'Overige' => 'fitness_center',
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
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>List Your Gear - Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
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
        .list-gear-hero {
            background: radial-gradient(ellipse 100% 60% at 50% -10%, rgba(19, 127, 236, 0.08), transparent 50%);
        }
        .dark .list-gear-hero {
            background: radial-gradient(ellipse 100% 60% at 50% -10%, rgba(19, 127, 236, 0.15), transparent 50%);
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased min-h-screen">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <?php
    $header_title = 'List gear';
    $header_show_search = true;
    $header_search_action = 'search';
    $header_search_value = '';
    $header_active = 'list';
    require __DIR__ . '/partials/header.php';
    ?>

    <main class="flex-1 list-gear-hero">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                <a href="" class="hover:text-primary font-medium" data-i18n="nav_home">Home</a>
                <span class="mx-2 opacity-50">/</span>
                <span class="text-slate-700 dark:text-slate-300 font-medium" data-i18n="nav_list_gear">List gear</span>
            </p>

            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1 mb-4">
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span data-i18n="list_new_listing">New listing</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900 dark:text-white" data-i18n="list_title">List your gear</h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-2 max-w-xl" data-i18n="list_subtitle">Add photos, set a fair daily price, and help renters find you on search and the map.</p>
                </div>
                <div class="flex gap-2 sm:gap-3 shrink-0">
                    <div class="flex items-center gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/60 px-3 py-2">
                        <span class="material-symbols-outlined text-primary text-xl">photo_library</span>
                        <div class="text-left">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500" data-i18n="list_step_1">Step 1</div>
                            <div class="text-xs font-bold" data-i18n="list_photos">Photos</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/60 px-3 py-2 opacity-80">
                        <span class="material-symbols-outlined text-slate-400 text-xl">edit_note</span>
                        <div class="text-left">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500" data-i18n="list_step_2">Step 2</div>
                            <div class="text-xs font-bold" data-i18n="list_details">Details</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/80 dark:bg-slate-900/60 px-3 py-2 opacity-80">
                        <span class="material-symbols-outlined text-slate-400 text-xl">pin_drop</span>
                        <div class="text-left">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500" data-i18n="list_step_3">Step 3</div>
                            <div class="text-xs font-bold" data-i18n="list_location">Location</div>
                        </div>
                    </div>
                </div>
            </div>

            <?php $flash = flash_get(); ?>
            <?php if ($flash): ?>
                <div class="mb-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-900/70 px-4 py-3 text-sm shadow-sm">
                    <span class="font-semibold text-primary"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                    <span class="ml-2 text-slate-700 dark:text-slate-300"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 lg:gap-10">
                <div class="xl:col-span-8 space-y-8">
                    <form id="list-gear-form" class="space-y-8" method="post" action="listings/create" enctype="multipart/form-data">
                        <?= csrf_input() ?>
                        <section class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 backdrop-blur-sm p-6 sm:p-8 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="h-11 w-11 rounded-xl bg-primary/15 text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-2xl">photo_camera</span>
                                </div>
                                <div>
                                    <h2 class="text-lg font-black tracking-tight" data-i18n="list_photos">Photos</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="list_photos_hint">Clear, well-lit shots get more requests.</p>
                                </div>
                            </div>
                            <label class="flex flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/40 px-6 py-10 cursor-pointer hover:border-primary/50 hover:bg-primary/[0.03] transition-colors">
                                <span class="material-symbols-outlined text-4xl text-slate-400">cloud_upload</span>
                                <div class="text-center">
                                    <span class="text-sm font-bold text-slate-900 dark:text-white" data-i18n="list_click_to_upload">Click to upload</span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400 mt-1" data-i18n="list_upload_hint">JPG, PNG or WebP — up to 6 images</span>
                                </div>
                                <input class="sr-only" type="file" name="photos[]" accept="image/*" multiple/>
                            </label>
                            <p id="list-gear-file-hint" class="text-xs text-slate-500 dark:text-slate-400 mt-3 text-center" data-i18n="list_no_files_selected">No files selected</p>
                        </section>

                        <section class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 backdrop-blur-sm p-6 sm:p-8 shadow-sm space-y-6">
                            <div class="flex items-center gap-3">
                                <div class="h-11 w-11 rounded-xl bg-primary/15 text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-2xl">tune</span>
                                </div>
                                <div>
                                    <h2 class="text-lg font-black tracking-tight" data-i18n="list_basics">Basics</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="list_basics_sub">Title, category, and what renters should know.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_title">Title</label>
                                    <input name="title" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" data-i18n-placeholder="list_title_placeholder" placeholder="e.g. City gravel bike" type="text" required/>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_category">Category</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xl">category</span>
                                        <select name="category" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-11 pr-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none appearance-none" required>
                                            <option value="" data-i18n="list_select">Select…</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= htmlspecialchars($cat) ?>" data-i18n="<?= $catI18n[$cat] ?? '' ?>"><?= htmlspecialchars($catEN[$cat] ?? $cat) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_description">Description</label>
                                <textarea name="description" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none min-h-[120px]" rows="4" data-i18n-placeholder="list_description_placeholder" placeholder="Condition, what's included, pickup rules…" required></textarea>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div id="price-col" class="flex flex-col gap-2 sm:col-span-1 relative">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_price_per_day">Price / day</label>
                                    <div id="price-wrapper" class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-primary font-extrabold text-lg pointer-events-none z-10">€</span>
                                        <input id="price-input" name="price_per_day" autocomplete="off" class="w-full rounded-xl border-2 border-primary/30 dark:border-primary/20 bg-primary/[0.03] dark:bg-primary/[0.06] pl-10 pr-4 py-3.5 text-lg font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-colors" type="number" step="0.01" min="0" placeholder="0.00" required/>
                                        <div id="price-dropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 z-[1200] rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-xl shadow-black/10 overflow-hidden">
                                            <div class="px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500" data-i18n="list_suggested_prices">Suggested prices</div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="5">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€5</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_small">Small accessories</span>
                                            </div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="10">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€10</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_basic">Balls, basic gear</span>
                                            </div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="15">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€15</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_helmets">Helmets, pads</span>
                                            </div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="25">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€25</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_bikes">Bikes, surfboards</span>
                                            </div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="35">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€35</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_premium">Premium equipment</span>
                                            </div>
                                            <div class="price-option flex items-center justify-between px-3 py-2.5 cursor-pointer hover:bg-primary/5 transition-colors" data-price="50">
                                                <span class="text-sm font-bold text-slate-800 dark:text-slate-100">€50</span>
                                                <span class="text-[11px] text-slate-400" data-i18n="list_price_highend">High-end / bundles</span>
                                            </div>
                                            <div class="px-3 py-2 border-t border-slate-100 dark:border-slate-800 text-[10px] text-slate-400 text-center" data-i18n="list_custom_amount">Or type a custom amount</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2 sm:col-span-2">
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-500 ml-0.5" data-i18n="list_field_location">Location</label>
                                    <div class="relative">
                                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">location_on</span>
                                        <input name="location_text" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-11 pr-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none" data-i18n-placeholder="list_location_placeholder" placeholder="e.g. Amsterdam, Centrum" type="text" required/>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 backdrop-blur-sm p-6 sm:p-8 shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="h-11 w-11 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-2xl">map</span>
                                </div>
                                <div>
                                    <h2 class="text-lg font-black tracking-tight"><span data-i18n="list_map_pin">Map pin</span> <span class="text-slate-400 font-semibold text-sm" data-i18n="list_optional">(optional)</span></h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="list_map_pin_hint">Choose the pin on the map, or use your place name to auto-fill coordinates.</p>
                                </div>
                            </div>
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

                                <!-- lat/lng are filled by the map -->
                                <input type="hidden" name="lat" value=""/>
                                <input type="hidden" name="lng" value=""/>
                            </div>
                        </section>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
                            <a href="search" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 dark:border-slate-800 px-5 py-3 text-sm font-bold text-slate-600 dark:text-slate-300 hover:border-primary hover:text-primary transition-colors">
                                <span class="material-symbols-outlined text-lg">arrow_back</span>
                                <span data-i18n="list_cancel">Cancel</span>
                            </a>
                            <button class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary/92 text-white font-black py-3.5 px-10 rounded-2xl transition-all shadow-lg shadow-primary/20 text-sm sm:text-base" type="submit">
                                <span class="material-symbols-outlined text-xl">rocket_launch</span>
                                <span data-i18n="list_publish">Publish listing</span>
                            </button>
                        </div>
                    </form>
                </div>

                <aside class="xl:col-span-4 space-y-4">
                    <div class="xl:sticky xl:top-28 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-900/50 p-6 shadow-sm">
                        <h3 class="text-sm font-black uppercase tracking-wider text-slate-500 mb-4" data-i18n="list_quick_tips">Quick tips</h3>
                        <ul class="space-y-4 text-sm text-slate-600 dark:text-slate-400">
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary shrink-0 text-xl">check_circle</span>
                                <span data-i18n="list_tip_1">Use natural light and show wear honestly — trust wins rentals.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary shrink-0 text-xl">euro</span>
                                <span data-i18n="list_tip_2">Price per day should match similar gear in your area.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary shrink-0 text-xl">map</span>
                                <span data-i18n="list_tip_3">Map pin is optional but helps you appear on the map.</span>
                            </li>
                        </ul>
                    </div>
                    <div class="rounded-2xl border border-primary/20 bg-primary/[0.06] dark:bg-primary/10 p-5 text-sm">
                        <div class="flex items-center gap-2 font-bold text-slate-900 dark:text-white mb-2">
                            <span class="material-symbols-outlined text-primary">inventory_2</span>
                            <span data-i18n="list_categories">Categories</span>
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 text-xs leading-relaxed mb-3" data-i18n="list_categories_hint">Pick the category that best matches your gear. Same labels are used in search filters.</p>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($categories as $cat): ?>
                                <span class="inline-flex items-center gap-1 rounded-full bg-white/80 dark:bg-slate-900/80 border border-slate-200/80 dark:border-slate-700 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-300">
                                    <span class="material-symbols-outlined text-[14px] text-primary"><?= htmlspecialchars($catIcons[$cat] ?? 'category') ?></span>
                                    <span data-i18n="<?= $catI18n[$cat] ?? '' ?>"><?= htmlspecialchars($catEN[$cat] ?? $cat) ?></span>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <script>
    (function() {
        var priceInput = document.getElementById('price-input');
        var dropdown = document.getElementById('price-dropdown');
        var wrapper = document.getElementById('price-wrapper');
        var col = document.getElementById('price-col');
        var card = priceInput ? priceInput.closest('section') : null;
        if (!priceInput || !dropdown || !wrapper) return;

        var options = dropdown.querySelectorAll('.price-option');

        function show() {
            dropdown.classList.remove('hidden');
            if (col) col.style.zIndex = '1100';
            if (card) {
                card.style.position = 'relative';
                card.style.zIndex = '1100';
            }
        }
        function hide() {
            dropdown.classList.add('hidden');
            if (col) col.style.zIndex = '';
            if (card) {
                card.style.zIndex = '';
            }
        }

        priceInput.addEventListener('focus', show);

        options.forEach(function(opt) {
            opt.addEventListener('mousedown', function(e) {
                e.preventDefault();
                priceInput.value = opt.getAttribute('data-price');
                priceInput.dispatchEvent(new Event('input'));
                hide();
                priceInput.blur();
            });
        });

        document.addEventListener('mousedown', function(e) {
            if (!wrapper.contains(e.target)) hide();
        });

        priceInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { hide(); priceInput.blur(); }
        });
    })();
    </script>

    <script>
    (function() {
        var form = document.getElementById('list-gear-form');
        var input = form && form.querySelector('input[type="file"][name="photos[]"]');
        var hint = document.getElementById('list-gear-file-hint');
        if (!input || !hint) return;
        function setHintText(n) {
            if (typeof window.g2gGetLang !== 'function') {
                hint.textContent = n === 0 ? 'No files selected' : (n === 1 ? '1 image selected' : n + ' images selected');
                return;
            }
            var lang = window.g2gGetLang();
            var none = (window.g2gT && window.g2gT('list_no_files_selected')) || 'No files selected';
            var one = (window.g2gT && window.g2gT('list_images_selected_one')) || '1 image selected';
            var manySuffix = (window.g2gT && window.g2gT('list_images_selected_many_suffix')) || 'images selected';
            hint.textContent = n === 0 ? none : (n === 1 ? one : (n + ' ' + manySuffix));
        }
        input.addEventListener('change', function() {
            var n = input.files ? input.files.length : 0;
            setHintText(n);
        });
        // Re-apply hint when language toggles.
        var prevApply = window.g2gApplyLang;
        if (typeof prevApply === 'function') {
            window.g2gApplyLang = function(lang) {
                prevApply(lang);
                var n = input.files ? input.files.length : 0;
                setHintText(n);
            };
        }
    })();
    </script>

    <script>
        (function() {
            var form = document.getElementById('list-gear-form');
            if (!form || typeof L === 'undefined') return;

            var mapEl = document.getElementById('list-gear-map');
            if (!mapEl) return;

            var latInput = form.querySelector('input[name="lat"]');
            var lngInput = form.querySelector('input[name="lng"]');
            var placeNameInput = form.querySelector('input[name="place_name"]');
            var statusEl = document.getElementById('list-place-status');
            var searchBtn = document.getElementById('list-place-search');

            var defaultCenter = [52.3702, 4.8952]; // Default to NL-ish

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

                if (shouldPan) {
                    map.setView(latLng, 15, { animate: true });
                }
            }

            map.setView(defaultCenter, 6);

            map.on('click', function(e) {
                setLatLng(e.latlng.lat, e.latlng.lng, true);
            });

            // If lat/lng are already filled, show the pin.
            var initialLat = latInput ? parseFloat(latInput.value) : NaN;
            var initialLng = lngInput ? parseFloat(lngInput.value) : NaN;
            if (!Number.isNaN(initialLat) && !Number.isNaN(initialLng)) {
                setLatLng(initialLat, initialLng, true);
            }

            function setStatus(msg) {
                if (statusEl) statusEl.textContent = msg || '';
            }

            var T = window.g2gT || function(k,f){return f;};
            function geocode(query) {
                setStatus(T('list_searching_place','Searching place name...'));
                return fetch('geocode?q=' + encodeURIComponent(query), { credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (!data || typeof data.lat !== 'number' || typeof data.lng !== 'number') {
                            return null;
                        }
                        return data;
                    });
            }

            function applyPlaceName() {
                if (!placeNameInput) return;
                var q = (placeNameInput.value || '').trim();
                if (q === '') {
                    setStatus('');
                    return;
                }

                geocode(q)
                    .then(function(data) {
                        if (!data) {
                            setStatus(T('list_place_not_found','Place name not found.'));
                            return;
                        }
                        setStatus('');
                        setLatLng(data.lat, data.lng, true);
                    })
                    .catch(function() {
                        setStatus(T('list_place_error','Could not search place name.'));
                    });
            }

            if (searchBtn) {
                searchBtn.addEventListener('click', applyPlaceName);
            }

            placeNameInput && placeNameInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applyPlaceName();
                }
            });
        })();
    </script>

    <div class="mt-20"><?php require __DIR__ . '/partials/footer.php'; ?></div>
</div>
</body></html>
