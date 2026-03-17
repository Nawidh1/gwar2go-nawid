<?php
declare(strict_types=1);

if (!$listing) {
    http_response_code(404);
}
$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= htmlspecialchars((string)($listing['title'] ?? 'Listing')) ?> | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet"/>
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
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <header class="sticky top-0 z-50 w-full border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md px-4 md:px-20 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="text-primary">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z" fill="currentColor" fill-rule="evenodd"></path>
                    </svg>
                </div>
                <h2 class="text-slate-900 dark:text-slate-100 text-xl font-bold tracking-tight">Gear2Go</h2>
            </a>
            <div class="hidden md:flex flex-1 justify-center gap-8">
                <a class="text-sm font-medium hover:text-primary transition-colors" href="/search">Explore</a>
                <a class="text-sm font-medium hover:text-primary transition-colors" href="/profile">Rentals</a>
                <a class="text-sm font-medium hover:text-primary transition-colors" href="/map">How it works</a>
            </div>
            <div class="flex items-center gap-4">
                <a class="p-2 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors" href="/login" title="Account">
                    <span class="material-symbols-outlined text-xl">person</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 md:px-20 py-8 w-full">
        <?php if ($flash): ?>
            <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        <?php endif; ?>
        <?php if (!$listing): ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-6">
                <h1 class="text-2xl font-bold">Listing not found</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2">Go back to <a class="text-primary font-bold" href="/search">search</a>.</p>
            </div>
        <?php else: ?>
            <?php
            $photos = [];
            if (isset($listing['photos'])) {
                $decoded = json_decode((string)$listing['photos'], true);
                if (is_array($decoded)) {
                    $photos = $decoded;
                }
            }
            $hero = $photos[0] ?? null;
            ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2 space-y-8">
                    <div class="aspect-[16/9] w-full rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800">
                        <?php if ($hero): ?>
                            <img class="w-full h-full object-cover" src="<?= htmlspecialchars((string)$hero) ?>" alt=""/>
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-slate-400">No photo</div>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-2">
                        <h1 class="text-4xl font-black tracking-tight"><?= htmlspecialchars((string)$listing['title']) ?></h1>
                        <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400">
                            <span class="material-symbols-outlined text-sm">location_on</span>
                            <span class="text-sm"><?= htmlspecialchars((string)($listing['location_text'] ?? '')) ?></span>
                            <span>•</span>
                            <span class="text-sm">Hosted by <?= htmlspecialchars((string)($listing['display_name'] ?? '')) ?></span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h3 class="text-xl font-bold">Description</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed"><?= nl2br(htmlspecialchars((string)($listing['description'] ?? ''))) ?></p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-6">
                        <h3 class="text-xl font-bold mb-3">Message the owner</h3>
                        <form method="post" action="/messages/send" class="space-y-3">
                            <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)$listing['id']) ?>"/>
                            <textarea name="body" class="w-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-4 py-3 focus:ring-2 focus:ring-primary outline-none transition-all text-slate-900 dark:text-white" rows="3" placeholder="Hi! Is this available next weekend?" required></textarea>
                            <button class="bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-lg shadow-primary/20" type="submit">Send message</button>
                            <p class="text-xs text-slate-500 dark:text-slate-400">You need to be logged in to send messages.</p>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-28 space-y-6">
                        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xl">
                            <div class="flex items-baseline justify-between mb-6">
                                <span class="text-3xl font-black text-slate-900 dark:text-slate-100">$<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?> <span class="text-sm font-normal text-slate-500">/ day</span></span>
                            </div>
                            <a href="/checkout" class="block">
                                <button class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-primary/20">Rent Now</button>
                            </a>
                            <p class="text-center text-[10px] text-slate-500 mt-2">You won't be charged yet</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>
</body></html>

