<?php
declare(strict_types=1);

$flash = flash_get();
$user = $user ?? null;
$user_listings = $user_listings ?? [];
$reviews = $reviews ?? [];
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>User Profile | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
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
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .fill-icon { font-variation-settings: 'FILL' 1; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <header class="sticky top-0 z-50 w-full border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md px-4 md:px-10 py-3">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2 text-primary">
                <span class="material-symbols-outlined text-3xl font-bold">handyman</span>
                <h2 class="text-slate-900 dark:text-white text-xl font-bold leading-tight tracking-tight">Gear2Go</h2>
            </a>
            <div class="flex items-center gap-3">
                <a href="/search" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-sm font-semibold">Browse</a>
                <a href="/map" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-sm font-semibold">Map</a>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 md:px-10 py-8">
        <?php if ($flash): ?>
            <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!$user): ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-6">
                <h1 class="text-2xl font-bold mb-2">Profile</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm">No user loaded.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-4">
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h1 class="text-2xl font-bold"><?= htmlspecialchars((string)$user['display_name']) ?></h1>
                        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1"><?= htmlspecialchars((string)$user['email']) ?></p>
                        <div class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                            Verified: <?= empty($user['email_verified_at']) ? 'no' : 'yes' ?>
                        </div>
                        <div class="mt-6 flex gap-3">
                            <a href="/list-your-gear" class="flex-1 text-center py-3 rounded-xl bg-primary text-white font-bold">List Gear</a>
                            <a href="/inbox" class="flex-1 text-center py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 font-bold">Inbox</a>
                        </div>
                        <a href="/logout" class="mt-3 block w-full text-center py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 font-bold">Logout</a>
                    </div>
                </aside>

                <section class="lg:col-span-8 space-y-8">
                    <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h2 class="text-xl font-bold mb-4">My Listings</h2>
                        <?php if (!$user_listings): ?>
                            <p class="text-sm text-slate-500 dark:text-slate-400">No listings yet.</p>
                        <?php else: ?>
                            <div class="space-y-3">
                                <?php foreach ($user_listings as $l): ?>
                                    <a class="block rounded-xl border border-slate-200 dark:border-slate-800 p-4 hover:border-primary transition-colors" href="/listing?id=<?= urlencode((string)$l['id']) ?>">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="font-bold"><?= htmlspecialchars((string)$l['title']) ?></div>
                                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-1"><?= htmlspecialchars((string)$l['location_text']) ?></div>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-black">$<?= htmlspecialchars((string)$l['price_per_day']) ?><span class="text-xs text-slate-500 font-normal">/day</span></div>
                                                <div class="text-[10px] uppercase tracking-widest text-slate-400 mt-1"><?= htmlspecialchars((string)$l['status']) ?></div>
                                            </div>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-slate-200 dark:border-slate-800 shadow-sm">
                        <h2 class="text-xl font-bold mb-4">Reviews</h2>
                        <?php if (!$reviews): ?>
                            <p class="text-sm text-slate-500 dark:text-slate-400">No approved reviews yet.</p>
                        <?php else: ?>
                            <div class="space-y-3">
                                <?php foreach ($reviews as $r): ?>
                                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4">
                                        <div class="font-bold">Rating: <?= htmlspecialchars((string)$r['rating']) ?>/5</div>
                                        <div class="text-sm text-slate-600 dark:text-slate-400 mt-1"><?= htmlspecialchars((string)$r['comment']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </main>
</div>
</body></html>

