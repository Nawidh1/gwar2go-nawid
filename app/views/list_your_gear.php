<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>List Your Gear - Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: { "display": ["Lexend"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 min-h-screen">
<div class="relative flex h-auto min-h-screen w-full flex-col bg-background-light dark:bg-background-dark overflow-x-hidden">
    <div class="layout-container flex h-full grow flex-col">
        <header class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 py-4 lg:px-40">
            <a href="/" class="flex items-center gap-4">
                <div class="text-primary size-8">
                    <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z" fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                </div>
                <h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight tracking-tight">Gear2Go</h2>
            </a>
            <a href="/search" class="flex items-center justify-center rounded-full h-10 px-4 bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 transition-colors hover:bg-slate-300 dark:hover:bg-slate-700">
                Back to browse
            </a>
        </header>

        <main class="flex flex-1 justify-center py-8 px-6 lg:px-40">
            <div class="layout-content-container flex flex-col max-w-[800px] flex-1">
                <div class="flex flex-col gap-4 mb-10">
                    <div class="flex justify-between items-end">
                        <div>
                            <h1 class="text-slate-900 dark:text-white text-3xl font-extrabold tracking-tight">List Your Gear</h1>
                            <p class="text-slate-500 dark:text-slate-400 mt-1">Step 1 of 3: Gear Details &amp; Media</p>
                        </div>
                        <span class="text-primary font-bold">33%</span>
                    </div>
                    <div class="w-full bg-slate-200 dark:bg-slate-800 h-2.5 rounded-full overflow-hidden">
                        <div class="bg-primary h-full rounded-full w-1/3 transition-all duration-500"></div>
                    </div>
                </div>

                <?php $flash = flash_get(); ?>
                <?php if ($flash): ?>
                    <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                        <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                        <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" method="post" action="/listings/create" enctype="multipart/form-data">
                    <section class="mb-6">
                        <h2 class="text-slate-900 dark:text-white text-xl font-bold mb-4">Photos</h2>
                        <input class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-primary file:text-white file:font-bold hover:file:bg-primary/90" type="file" name="photos[]" accept="image/*" multiple/>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">JPG/PNG/WebP, max 6 images.</p>
                    </section>

                    <section class="space-y-4">
                        <h2 class="text-slate-900 dark:text-white text-xl font-bold">Basics</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Title</label>
                                <input name="title" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" placeholder="e.g. Sony A7IV Camera Body" type="text" required/>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Category</label>
                                <select name="category" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" required>
                                    <option value="">Select…</option>
                                    <option>Watersport</option>
                                    <option>Wintersport</option>
                                    <option>Fiets</option>
                                    <option>Balsport</option>
                                    <option>Overige</option>
                                    <option>Transport &amp; Bagage</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Description</label>
                            <textarea name="description" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" rows="4" required></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Price / day ($)</label>
                                <input name="price_per_day" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" type="number" step="0.01" min="0" required/>
                            </div>
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Location</label>
                                <input name="location_text" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" placeholder="e.g. Amsterdam" type="text" required/>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Latitude (optional)</label>
                                <input name="lat" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" placeholder="52.3702" type="number" step="0.000001"/>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300 ml-1">Longitude (optional)</label>
                                <input name="lng" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" placeholder="4.8952" type="number" step="0.000001"/>
                            </div>
                        </div>
                    </section>

                    <div class="pt-8 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <a href="/search" class="flex items-center gap-2 text-slate-500 dark:text-slate-400 font-semibold hover:text-slate-700 dark:hover:text-slate-200 transition-colors">
                            <span class="material-symbols-outlined">arrow_back</span>
                            Back
                        </a>
                        <button class="bg-primary hover:bg-primary/90 text-white font-bold py-3 px-10 rounded-xl transition-all shadow-lg shadow-primary/20 active:scale-95" type="submit">
                            Create Listing
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>
</body></html>

