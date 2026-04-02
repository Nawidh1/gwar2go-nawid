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
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { primary: '#137fec', 'background-light': '#ffffff', 'background-dark': '#0a0a0a' } } } };
    </script>
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .edit-hero {
            background: radial-gradient(ellipse 100% 60% at 50% -10%, rgba(19, 127, 236, 0.12), transparent 50%);
        }
        .dark .edit-hero {
            background: radial-gradient(ellipse 100% 60% at 50% -10%, rgba(19, 127, 236, 0.18), transparent 50%);
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen font-[Lexend,sans-serif]">
<?php
$header_title = 'Profile';
$header_title_i18n_key = 'nav_profile';
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = '';
require __DIR__ . '/partials/header.php';
?>
<main class="edit-hero">
    <div class="max-w-5xl mx-auto px-6 py-10">
    <?php if ($flash): ?>
        <div class="mb-6 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-4 py-3 text-sm shadow-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? '')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    <?php endif; ?>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider px-3 py-1 mb-4">
                    <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                    <span data-i18n="edit_account_settings">Account settings</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight" data-i18n="profile_edit">Edit profile</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2 max-w-2xl" data-i18n="edit_subtitle">Update your display name and keep your profile recognizable for renters.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a href="profile" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-5 py-3 font-bold hover:border-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span data-i18n="edit_back_to_profile">Back to profile</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <aside class="lg:col-span-4 space-y-4">
                <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-primary/30 to-slate-900/30 border border-slate-200/60 dark:border-slate-800 flex items-center justify-center text-lg font-black">
                            <?= htmlspecialchars($initials) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xl font-black tracking-tight truncate"><?= htmlspecialchars($displayName !== '' ? $displayName : 'Your profile') ?></div>
                            <div class="text-sm text-slate-500 dark:text-slate-400 truncate"><?= htmlspecialchars($email) ?></div>
                        </div>
                    </div>
                    <div class="mt-6 rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 p-4">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-primary">shield</span>
                            <div>
                                        <div class="font-bold" data-i18n="edit_safety_tip_title">Safety tip</div>
                                        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1" data-i18n="edit_safety_tip_body">Use a real name or consistent nickname so renters can recognize you across listings.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <section class="lg:col-span-8 space-y-4">
                <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="h-11 w-11 rounded-xl bg-primary/15 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-2xl">badge</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-black tracking-tight" data-i18n="edit_profile_section">Profile</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="edit_visible_hint">Visible to other users on your host page.</p>
                        </div>
                    </div>

                    <form method="post" action="profile/update" class="space-y-6">
                        <?= csrf_input() ?>
                        <div>
                            <label class="text-xs font-bold uppercase tracking-widest text-slate-500 block mb-2" data-i18n="edit_display_name">Display name</label>
                            <input name="display_name" value="<?= htmlspecialchars($displayName) ?>" maxlength="120" required
                                   class="w-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 focus:ring-2 focus:ring-primary"/>
                            <div class="text-[11px] text-slate-500 mt-2" data-i18n="edit_max_chars">Max 120 characters.</div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-1">
                            <button type="submit" class="flex-1 bg-primary text-white font-black py-3 rounded-2xl hover:opacity-95 transition-opacity" data-i18n="edit_save">Save changes</button>
                            <a href="profile" class="flex-1 text-center py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors" data-i18n="list_cancel">Cancel</a>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-11 w-11 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center">
                            <span class="material-symbols-outlined text-2xl">mail</span>
                        </div>
                        <div>
                            <h2 class="text-lg font-black tracking-tight" data-i18n="edit_account_section">Account</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="edit_email_readonly_hint">Email is currently read-only.</p>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-bold uppercase tracking-widest text-slate-500 block mb-2" data-i18n="edit_email">Email</label>
                        <input value="<?= htmlspecialchars($email) ?>" readonly
                               class="w-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 px-4 py-3 text-sm text-slate-600 dark:text-slate-300 cursor-not-allowed"/>
                        <div class="text-[11px] text-slate-500 mt-2" data-i18n="edit_email_readonly">Changing email isn’t supported in this proof-of-concept.</div>
                    </div>
                </div>
            </section>
        </div>
    </div>
<?php require __DIR__ . '/partials/footer.php'; ?>
</main>
</body></html>
