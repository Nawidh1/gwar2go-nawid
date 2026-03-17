<?php
declare(strict_types=1);

$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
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
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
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
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <header class="sticky top-0 z-50 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md px-6 md:px-16 py-4">
        <div class="flex items-center gap-8">
            <a href="/" class="flex items-center gap-3">
                <div class="size-8 bg-primary rounded-lg flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-2xl">grid_view</span>
                </div>
                <h2 class="text-xl font-bold tracking-tight">Gear2Go</h2>
            </a>
            <div class="hidden lg:flex items-center gap-2">
                <form class="relative group" action="/search" method="get">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                    <input name="q" class="w-80 bg-slate-100 dark:bg-slate-800 border-none rounded-xl pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary outline-none transition-all" placeholder="Search gear nearby..." type="text" value="<?= htmlspecialchars((string)$q) ?>"/>
                    <?php if (!empty($category)): ?>
                        <input type="hidden" name="category" value="<?= htmlspecialchars((string)$category) ?>"/>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a class="hover:text-primary transition-colors" href="/">Browse</a>
                <a class="hover:text-primary transition-colors text-slate-500 dark:text-slate-400" href="/profile">Rentals</a>
                <a class="hover:text-primary transition-colors text-slate-500 dark:text-slate-400" href="/list-your-gear">List Gear</a>
                <a class="hover:text-primary transition-colors text-slate-500 dark:text-slate-400" href="/map">Map</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="/login" class="p-2 bg-slate-100 dark:bg-slate-800 rounded-xl hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors" title="Account">
                    <span class="material-symbols-outlined">person</span>
                </a>
            </div>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="px-6 md:px-16 mt-6">
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <main class="flex flex-1">
        <aside class="hidden lg:flex flex-col w-72 border-r border-slate-200 dark:border-slate-800 p-6 gap-8 overflow-y-auto max-h-[calc(100vh-80px)] sticky top-20">
            <div>
                <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">tune</span> Filters
                </h3>

                <div class="mb-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Category</p>
                    <form action="/search" method="get" class="space-y-2">
                        <input type="hidden" name="q" value="<?= htmlspecialchars((string)$q) ?>"/>
                        <?php foreach (['Watersport','Wintersport','Fiets','Balsport','Overige','Transport & Bagage'] as $cat): ?>
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input class="rounded text-primary focus:ring-primary bg-slate-200 dark:bg-slate-700 border-none" type="radio" name="category" value="<?= htmlspecialchars($cat) ?>" <?= $category === $cat ? 'checked' : '' ?>/>
                                <span class="text-sm group-hover:text-primary transition-colors <?= $category !== '' && $category !== $cat ? 'text-slate-500 dark:text-slate-400' : '' ?>"><?= htmlspecialchars($cat) ?></span>
                            </label>
                        <?php endforeach; ?>
                        <button class="mt-4 w-full py-3 bg-primary text-white font-bold rounded-xl hover:opacity-90 transition-opacity">Apply</button>
                    </form>
                </div>
            </div>
        </aside>

        <section class="flex-1 p-6 md:p-10 bg-slate-50 dark:bg-slate-900/50">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-2 text-slate-400 text-sm mb-2">
                        <a class="hover:text-primary" href="/">Home</a>
                        <span class="material-symbols-outlined text-xs">chevron_right</span>
                        <span class="text-slate-900 dark:text-slate-100 font-medium">Search Results</span>
                    </div>
                    <h1 class="text-3xl font-bold">Results</h1>
                    <p class="text-slate-500 dark:text-slate-400 mt-1"><?= count($listings) ?> items available</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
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
                    ?>
                    <div class="bg-white dark:bg-slate-800 rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all group">
                        <div class="relative h-64 overflow-hidden">
                            <?php if ($img): ?>
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="<?= htmlspecialchars((string)$img) ?>" alt=""/>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm bg-slate-100 dark:bg-slate-700">No photo</div>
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
                                    <span class="text-xl font-bold">$<?= htmlspecialchars((string)($l['price_per_day'] ?? '')) ?></span>
                                    <span class="text-slate-400 text-sm">/ day</span>
                                </div>
                                <a href="/listing?id=<?= urlencode((string)($l['id'] ?? '')) ?>">
                                    <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-bold hover:brightness-110">View</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</div>
</body></html>

