<?php
declare(strict_types=1);

$flash = flash_get();
$messages = $messages ?? [];
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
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
                        "background-light": "#ffffff",
                        "background-dark": "#0a0a0a",
                    },
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>body{font-family:'Lexend',sans-serif}</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased min-h-screen">
<?php
$header_title = 'Inbox';
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = '';
require __DIR__ . '/partials/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if ($flash): ?>
        <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-4 py-3 text-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    <?php endif; ?>

    <header class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black tracking-tight">Inbox</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1">All messages sent to you as a host.</p>
        </div>
        <a href="profile" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/70 dark:bg-slate-900/50 backdrop-blur border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors">
            <span class="material-symbols-outlined text-[20px]">person</span>
            Profile
        </a>
    </header>

    <?php if (!$messages): ?>
        <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-8">
            <div class="flex items-start gap-4">
                <div class="h-12 w-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">mark_email_unread</span>
                </div>
                <div>
                    <h3 class="text-xl font-black">No messages yet</h3>
                    <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Once renters message you from a listing, youâ€™ll see it here.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="list-your-gear" class="px-5 py-3 rounded-2xl bg-primary text-white font-black">List gear</a>
                        <a href="search" class="px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors">Browse marketplace</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <?php foreach ($messages as $m): ?>
                <a class="group block rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-5 hover:border-primary hover:shadow-2xl hover:shadow-black/10 transition-all"
                   href="listing?id=<?= urlencode((string)$m['listing_id']) ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">person</span>
                                    <span class="font-bold text-slate-900 dark:text-slate-100"><?= htmlspecialchars((string)$m['from_name']) ?></span>
                                </span>
                                <span class="text-slate-300 dark:text-slate-700">â€¢</span>
                                <span class="inline-flex items-center gap-1 min-w-0">
                                    <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                                    <span class="font-semibold truncate"><?= htmlspecialchars((string)$m['listing_title']) ?></span>
                                </span>
                            </div>
                            <div class="mt-3 text-slate-900 dark:text-slate-100 font-semibold leading-snug">
                                <?= htmlspecialchars((string)$m['body']) ?>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs text-slate-400 whitespace-nowrap"><?= htmlspecialchars((string)$m['created_at']) ?></div>
                            <div class="mt-3 inline-flex items-center gap-1 text-primary font-bold text-sm">
                                Open
                                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body></html>

