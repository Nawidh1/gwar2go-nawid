<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Checkout | Gear2Go</title>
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
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<?php
$header_title = 'Checkout';
$header_title_i18n_key = 'checkout_title';
$header_show_search = false;
$header_active = '';
require __DIR__ . '/partials/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 mb-8">
        <a class="hover:text-primary" href="search" data-i18n="checkout_breadcrumb_search">Search</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-slate-900 dark:text-slate-100" data-i18n="checkout_title">Checkout</span>
    </nav>

    <header class="mb-10">
        <h2 class="text-4xl font-black tracking-tight mb-2" data-i18n="checkout_title">Checkout</h2>
        <p class="text-slate-500 dark:text-slate-400" data-i18n="checkout_review_sub">Review your gear rental details and complete your booking.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <div class="lg:col-span-7 space-y-10">
            <section>
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-primary">calendar_today</span>
                    <h3 class="text-xl font-bold" data-i18n="checkout_booking_details">Booking Details</h3>
                </div>
                <div class="bg-slate-100 dark:bg-slate-800/50 p-6 rounded-xl border border-slate-200 dark:border-slate-800">
                    <p class="text-sm text-slate-500 dark:text-slate-400" data-i18n="checkout_mvp_notice">MVP: checkout UI only. Later we’ll calculate totals from DB + selected dates.</p>
                </div>
            </section>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sticky top-24 shadow-sm">
                <h3 class="text-xl font-bold mb-6" data-i18n="checkout_order_summary">Order Summary</h3>
                <button class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    <span data-i18n="checkout_confirm_pay">Confirm & Pay Securely</span>
                    <span class="material-symbols-outlined">lock</span>
                </button>
            </div>
        </div>
    </div>
</main>
</body></html>

