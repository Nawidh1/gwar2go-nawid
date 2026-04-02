<?php
declare(strict_types=1);

$section = (string)($section ?? 'about');
$tabs = [
    'about' => 'About',
    'contact' => 'Contact',
    'terms' => 'Terms',
    'privacy' => 'Privacy',
];
$title = $tabs[$section] ?? 'Info';
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= htmlspecialchars($title) ?> | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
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
    <style>body { font-family: 'Lexend', sans-serif; }</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased min-h-screen">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
<?php
$header_title = $title;
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = '';
require __DIR__ . '/partials/header.php';
?>

<main class="flex-1 max-w-5xl mx-auto w-full px-6 py-10">
    <a href="" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors mb-6">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        <span data-i18n="info_back_home">Back to Home</span>
    </a>
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-black tracking-tight"><?= htmlspecialchars($title) ?></h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2" data-i18n="info_subtitle">Information page linked from the footer.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-8">
        <?php foreach ($tabs as $key => $label): ?>
            <?php
            $labelKey = match ($key) {
                'about' => 'footer_about',
                'contact' => 'footer_contact',
                'terms' => 'footer_terms',
                'privacy' => 'footer_privacy',
                default => null,
            };
            ?>
            <a href="info?section=<?= urlencode($key) ?>"
               class="px-4 py-2 rounded-full text-sm font-bold transition-colors <?= $section === $key ? 'bg-primary text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:text-primary' ?>">
                <?php if ($labelKey): ?>
                    <span data-i18n="<?= htmlspecialchars($labelKey) ?>"><?= htmlspecialchars($label) ?></span>
                <?php else: ?>
                    <?= htmlspecialchars($label) ?>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-6 sm:p-8 space-y-4">
        <?php if ($section === 'about'): ?>
            <h2 class="text-xl font-bold" data-i18n="info_about_gear2go">About Gear2Go</h2>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_about_p1">Gear2Go is a community marketplace where people can rent sports equipment from each other. We aim to make quality gear more accessible while reducing waste.</p>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_about_p2">List your gear in minutes, set your own daily price, and connect with renters near you through secure in-app messaging.</p>
        <?php elseif ($section === 'contact'): ?>
            <h2 class="text-xl font-bold" data-i18n="info_contact">Contact</h2>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_contact_p">Need help with a listing, account, or booking question? Reach us by email and we will get back to you as soon as possible.</p>
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 px-4 py-3">
                <p class="text-sm"><strong data-i18n="info_email_label">Email:</strong> support@gear2go.local</p>
                <p class="text-sm mt-1"><strong data-i18n="info_response_time_label">Response time:</strong> <span data-i18n="info_response_time_value">Within 1-2 business days</span></p>
            </div>
        <?php elseif ($section === 'terms'): ?>
            <h2 class="text-xl font-bold" data-i18n="info_terms">Terms of Service</h2>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_terms_p1">Users are responsible for accurate listing details, respectful communication, and lawful use of rented equipment.</p>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_terms_p2">Gear2Go may remove listings that violate platform rules and may suspend accounts in cases of abuse, fraud, or repeated policy violations.</p>
        <?php else: ?>
            <h2 class="text-xl font-bold" data-i18n="info_privacy">Privacy</h2>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_privacy_p1">We store account and listing data needed to operate the platform. We do not sell personal data to third parties.</p>
            <p class="text-slate-600 dark:text-slate-300 leading-relaxed" data-i18n="info_privacy_p2">You can request account deletion or data updates by contacting support@gear2go.local.</p>
        <?php endif; ?>
    </section>
</main>

<div class="mt-20"><?php require __DIR__ . '/partials/footer.php'; ?></div>
</div>
</body></html>
