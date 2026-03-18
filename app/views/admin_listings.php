<?php
declare(strict_types=1);
$flash = flash_get();
$rows = $rows ?? [];
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin listings | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;800&display=swap" rel="stylesheet"/>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen font-[Lexend,sans-serif] p-6 md:p-10">
    <div class="max-w-3xl mx-auto">
        <a href="admin" class="text-primary text-sm font-semibold mb-6 inline-block">← Admin</a>
        <h1 class="text-2xl font-black mb-6">Pending listings</h1>
        <?php if ($flash): ?>
        <div class="mb-6 rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 text-sm"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></div>
        <?php endif; ?>
        <?php if (!$rows): ?>
        <p class="text-slate-500">Nothing pending.</p>
        <?php else: ?>
        <ul class="space-y-4">
            <?php foreach ($rows as $r): ?>
            <li class="rounded-2xl border border-slate-700 bg-slate-900 p-5">
                <div class="font-bold text-lg"><?= htmlspecialchars((string)($r['title'] ?? '')) ?></div>
                <div class="text-slate-400 text-sm mt-1"><?= htmlspecialchars((string)($r['category'] ?? '')) ?> · <?= htmlspecialchars((string)($r['display_name'] ?? '')) ?> (<?= htmlspecialchars((string)($r['email'] ?? '')) ?>)</div>
                <div class="text-slate-500 text-xs mt-2"><?= htmlspecialchars((string)($r['created_at'] ?? '')) ?></div>
                <div class="flex gap-3 mt-4">
                    <form method="post" action="admin/listings/approve">
                        <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                        <input type="hidden" name="action" value="approve"/>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Approve</button>
                    </form>
                    <form method="post" action="admin/listings/approve" onsubmit="return confirm('Reject this listing?');">
                        <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                        <input type="hidden" name="action" value="reject"/>
                        <button type="submit" class="px-4 py-2 rounded-xl border border-slate-600 font-bold text-sm">Reject</button>
                    </form>
                    <a href="listing?id=<?= urlencode((string)($r['id'] ?? '')) ?>" class="px-4 py-2 rounded-xl border border-slate-600 font-bold text-sm inline-flex items-center">Preview</a>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>
</body></html>
