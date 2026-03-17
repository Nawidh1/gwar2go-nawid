<?php
declare(strict_types=1);

$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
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
        body { font-family: 'Lexend', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased">
<header class="sticky top-0 z-50 w-full border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-8">
        <a href="/" class="flex items-center gap-2 shrink-0">
            <div class="bg-slate-900 dark:bg-slate-100 text-white dark:text-black p-1.5 rounded-lg">
                <span class="material-symbols-outlined block text-2xl">grid_view</span>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight">Gear2Go</h1>
        </a>
        <div class="flex-1 max-w-2xl hidden md:block">
            <form class="relative group" action="/search" method="get">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                <input name="q" class="w-full bg-slate-100 dark:bg-slate-900 border-none rounded-full py-3 pl-12 pr-4 focus:ring-2 focus:ring-primary text-sm transition-all" placeholder="Search for surfboards, bikes, skis..." type="text"/>
            </form>
        </div>
        <div class="flex items-center gap-4 shrink-0">
            <a href="/list-your-gear" class="hidden lg:block text-sm font-semibold hover:text-primary transition-colors">Become a host</a>
            <a href="/login" class="px-5 py-2.5 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">Login</a>
            <a href="/login" class="px-5 py-2.5 text-sm font-semibold bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-full hover:opacity-90 transition-opacity">Register</a>
        </div>
    </div>
</header>

<?php if ($flash): ?>
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    </div>
<?php endif; ?>

<main>
    <section class="relative pt-16 pb-24 px-6">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold mb-6 tracking-wider uppercase">
                <span class="material-symbols-outlined text-sm">bolt</span>
                Adventure Awaits
            </div>
            <h2 class="text-5xl md:text-7xl font-black tracking-tight mb-8 max-w-4xl mx-auto leading-[1.1]">
                Rent sports gear <span class="text-slate-400 dark:text-slate-600 italic">before</span> you buy it.
            </h2>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 max-w-lg mx-auto">
                <div class="relative w-full">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">location_on</span>
                    <input class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl py-4 pl-12 pr-4 focus:ring-2 focus:ring-primary shadow-xl shadow-black/5" placeholder="Near Los Angeles, CA" type="text"/>
                </div>
                <a href="/search" class="w-full sm:w-auto">
                    <button class="w-full px-8 py-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/25 hover:scale-105 transition-transform">Explore</button>
                </a>
            </div>
        </div>
    </section>

    <section class="px-6 py-20 max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h3 class="text-3xl font-bold tracking-tight">Top Rated Equipment</h3>
                <p class="text-slate-500 mt-2">The most popular gear available for rent today.</p>
            </div>
            <a href="/search" class="text-sm font-bold flex items-center gap-2 hover:text-primary transition-colors">
                View all <span class="material-symbols-outlined text-lg">arrow_forward</span>
            </a>
        </div>

        <?php if (!empty($listings)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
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
                    <div class="group border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden hover:shadow-2xl hover:shadow-black/5 transition-all flex flex-col">
                        <div class="aspect-[4/3] relative overflow-hidden bg-slate-100 dark:bg-slate-900">
                            <?php if ($img): ?>
                                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= htmlspecialchars((string)$img) ?>" alt=""/>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">No photo</div>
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
                                <div class="text-lg font-black">$<?= htmlspecialchars((string)($l['price_per_day'] ?? '')) ?><span class="text-slate-500 font-normal text-sm">/day</span></div>
                                <a href="/listing?id=<?= urlencode((string)($l['id'] ?? '')) ?>">
                                    <button class="px-4 py-2 bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-lg font-bold text-sm hover:opacity-90 transition-opacity">View Details</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-6 text-slate-500">
                No listings yet (or DB not configured). Run the migration in `sql/001_init.sql` and add some listings.
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

