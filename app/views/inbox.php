<?php
declare(strict_types=1);

$flash = flash_get();
$messages = $messages ?? [];
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Inbox | Gear2Go</title>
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
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>body{font-family:'Lexend',sans-serif}</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<header class="border-b border-slate-200 dark:border-slate-800 bg-background-light dark:bg-background-dark sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <div class="size-8 bg-primary rounded-lg flex items-center justify-center text-white">
                <span class="material-symbols-outlined text-2xl">grid_view</span>
            </div>
            <h1 class="text-xl font-bold tracking-tight">Gear2Go</h1>
        </a>
        <nav class="flex items-center gap-3 text-sm font-semibold">
            <a href="/search" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800">Browse</a>
            <a href="/profile" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800">Profile</a>
        </nav>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if ($flash): ?>
        <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    <?php endif; ?>

    <header class="mb-8">
        <h2 class="text-3xl font-black tracking-tight">Inbox</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Messages from renters.</p>
    </header>

    <?php if (!$messages): ?>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-6 text-slate-500 dark:text-slate-400">
            No messages yet.
        </div>
    <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($messages as $m): ?>
                <a class="block rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-5 hover:border-primary transition-colors"
                   href="/listing?id=<?= urlencode((string)$m['listing_id']) ?>">
                    <div class="flex items-start justify-between gap-6">
                        <div>
                            <div class="text-sm text-slate-500 dark:text-slate-400">
                                From <span class="font-bold text-slate-900 dark:text-slate-100"><?= htmlspecialchars((string)$m['from_name']) ?></span>
                                • Listing: <span class="font-semibold"><?= htmlspecialchars((string)$m['listing_title']) ?></span>
                            </div>
                            <div class="mt-2 text-slate-900 dark:text-slate-100"><?= htmlspecialchars((string)$m['body']) ?></div>
                        </div>
                        <div class="text-xs text-slate-400 whitespace-nowrap"><?= htmlspecialchars((string)$m['created_at']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body></html>

