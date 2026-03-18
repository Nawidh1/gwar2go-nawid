<?php
declare(strict_types=1);
$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@600;800&display=swap" rel="stylesheet"/>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-[Lexend,sans-serif] p-8">
    <div class="max-w-2xl mx-auto">
        <?php
        $header_title = 'Admin';
        $header_show_search = false;
        $header_active = '';
        require __DIR__ . '/partials/header.php';
        ?>
        <div class="mt-8"></div>
        <h1 class="text-3xl font-black mb-2">Admin</h1>
        <p class="text-slate-400 text-sm mb-8">Moderation dashboard</p>
        <?php if ($flash): ?>
        <div class="mb-6 rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 text-sm"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></div>
        <?php endif; ?>
        <div class="grid gap-4">
            <a href="admin/listings" class="block rounded-2xl border border-slate-700 bg-slate-900 p-6 hover:border-primary transition-colors">
                <div class="text-2xl font-black text-primary"><?= (int) ($pending_listings ?? 0) ?></div>
                <div class="font-bold mt-1">Pending listings</div>
                <div class="text-slate-500 text-sm mt-1">Approve or reject new adverts</div>
            </a>
            <a href="admin/reviews" class="block rounded-2xl border border-slate-700 bg-slate-900 p-6 hover:border-primary transition-colors">
                <div class="text-2xl font-black text-primary"><?= (int) ($pending_reviews ?? 0) ?></div>
                <div class="font-bold mt-1">Pending reviews</div>
                <div class="text-slate-500 text-sm mt-1">Approve to show on host profiles</div>
            </a>
        </div>
    </div>
</body></html>
