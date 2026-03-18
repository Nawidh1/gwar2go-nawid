<?php
declare(strict_types=1);
$flash = flash_get();
$user = $user ?? [];
$displayName = (string)($user['display_name'] ?? '');
$email = (string)($user['email'] ?? '');
$parts = preg_split('/\s+/', trim($displayName)) ?: [];
$initials = strtoupper(substr((string)($parts[0] ?? ''), 0, 1) . substr((string)($parts[1] ?? ''), 0, 1));
$initials = trim($initials) !== '' ? $initials : 'G2';
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit profile | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#137fec', 'background-light': '#f6f7f8', 'background-dark': '#101922' } } } } };
    </script>
</head>
<body class="bg-background-light dark:bg-[#0b1220] text-slate-900 dark:text-slate-100 min-h-screen font-[Lexend,sans-serif]">
<?php
$header_title = 'Edit profile';
$header_show_search = false;
$header_active = '';
require __DIR__ . '/partials/header.php';
?>
<main class="max-w-2xl mx-auto px-6 py-10">
    <?php if ($flash): ?>
    <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-4 py-3 text-sm">
        <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? '')) ?></span>
        <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <aside class="lg:col-span-4">
            <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-primary/30 to-slate-900/30 border border-slate-200/60 dark:border-slate-800 flex items-center justify-center text-lg font-black">
                    <?= htmlspecialchars($initials) ?>
                </div>
                <div class="mt-4">
                    <div class="text-xl font-black tracking-tight"><?= htmlspecialchars($displayName !== '' ? $displayName : 'Your profile') ?></div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= htmlspecialchars($email) ?></div>
                </div>
                <a href="profile" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 py-3 font-bold hover:border-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Back to profile
                </a>
            </div>
        </aside>

        <section class="lg:col-span-8">
            <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                <h1 class="text-2xl font-black tracking-tight">Edit profile</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm mt-2">Keep your profile clean and recognizable for renters.</p>

                <form method="post" action="profile/update" class="mt-6 space-y-5">
                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-500 block mb-2">Display name</label>
                        <input name="display_name" value="<?= htmlspecialchars($displayName) ?>" maxlength="120" required
                               class="w-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 focus:ring-2 focus:ring-primary"/>
                        <div class="text-[11px] text-slate-500 mt-2">Max 120 characters.</div>
                    </div>

                    <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 p-4">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">info</span>
                            <div>
                                <div class="font-bold">Email</div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">Email cannot be changed in this POC.</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <button type="submit" class="flex-1 bg-primary text-white font-black py-3 rounded-2xl hover:opacity-95 transition-opacity">Save changes</button>
                        <a href="profile" class="flex-1 text-center py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors">Cancel</a>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>
</body></html>
