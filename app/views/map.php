<?php
declare(strict_types=1);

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
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Gear2Go | Interactive Map</title>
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
                    fontFamily: { "display": ["Lexend"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #283039; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 overflow-hidden">
<div class="relative flex h-screen w-full flex-col overflow-hidden">
    <header class="z-50 flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md px-6 py-3">
        <a href="/" class="flex items-center gap-4">
            <div class="size-8 text-primary">
                <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd" d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z" fill="currentColor" fill-rule="evenodd"></path>
                </svg>
            </div>
            <h2 class="text-xl font-bold tracking-tight">Gear2Go</h2>
        </a>
        <nav class="hidden md:flex items-center gap-6">
            <a class="text-sm font-medium text-primary flex items-center gap-2" href="/search">
                <span class="material-symbols-outlined text-[20px]">explore</span> Explore
            </a>
            <a class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100 flex items-center gap-2" href="/profile">
                <span class="material-symbols-outlined text-[20px]">shopping_bag</span> My Rentals
            </a>
            <a class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-100 flex items-center gap-2" href="/login">
                <span class="material-symbols-outlined text-[20px]">chat</span> Messages
            </a>
        </nav>
    </header>

    <main class="relative flex flex-1 overflow-hidden">
        <aside class="z-40 w-full md:w-[400px] flex flex-col border-r border-slate-200 dark:border-slate-800 bg-background-light dark:bg-background-dark shadow-xl transition-all duration-300">
            <div class="p-4 border-b border-slate-200 dark:border-slate-800 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">Gear Near You</h3>
                    <span class="text-xs font-semibold bg-primary/10 text-primary px-2 py-1 rounded-full"><?= count($points) ?> Results</span>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto custom-scrollbar p-4 space-y-4">
                <?php if (!$points): ?>
                    <div class="text-sm text-slate-500 dark:text-slate-400">No geo-tagged listings yet.</div>
                <?php else: ?>
                    <?php foreach ($points as $p): ?>
                        <a href="/listing?id=<?= urlencode($p['id']) ?>" class="block rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3 hover:border-primary transition-colors">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-sm"><?= htmlspecialchars($p['title']) ?></h4>
                                <p class="text-primary font-bold text-sm">$<?= htmlspecialchars($p['price_per_day']) ?><span class="text-slate-500 dark:text-slate-400 font-normal">/day</span></p>
                            </div>
                            <div class="flex items-center gap-1 text-slate-500 dark:text-slate-400 text-xs mt-1">
                                <span class="material-symbols-outlined text-[14px]">location_on</span>
                                <span><?= htmlspecialchars($p['location_text']) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </aside>

        <section class="relative flex-1 bg-slate-200 dark:bg-slate-800">
            <div class="absolute inset-0 flex items-center justify-center opacity-40">
                <div class="text-center">
                    <div class="text-6xl font-black text-slate-600 dark:text-slate-300">MAP</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">MVP placeholder (later Leaflet/Mapbox)</div>
                </div>
            </div>
        </section>
    </main>
</div>
</body></html>

