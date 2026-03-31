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

$listing = $listing ?? null;
$listingId = $listing_id ?? ($listing['id'] ?? '');
$loggedIn = $logged_in ?? false;
$hasPendingBooking = $has_pending_booking ?? false;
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

                    <?php if ($listing): ?>
                        <div class="mt-4">
                            <div class="text-sm font-bold text-slate-900 dark:text-slate-100">
                                <?= htmlspecialchars((string)($listing['title'] ?? '')) ?>
                            </div>
                            <div class="text-sm text-slate-600 dark:text-slate-300 mt-1">
                                €<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?> <span class="text-slate-500" data-i18n="listing_per_day">/ day</span>
                            </div>
                            <?php if (!empty($listing['location_text'])): ?>
                                <div class="text-sm text-slate-600 dark:text-slate-300 mt-2">
                                    <?= htmlspecialchars((string)($listing['location_text'] ?? '')) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="mt-4 rounded-lg border border-amber-500/25 bg-amber-50/80 dark:bg-amber-500/10 dark:border-amber-500/20 px-4 py-3 text-sm text-amber-950 dark:text-amber-100/90">
                            Listing not found or not available for checkout.
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <div class="lg:col-span-5">
            <div class="bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sticky top-24 shadow-sm">
                <h3 class="text-xl font-bold mb-6" data-i18n="checkout_order_summary">Order Summary</h3>
                <?php if ($listingId && $listing): ?>
                    <div class="mb-4">
                        <?php if ($loggedIn): ?>
                            <a href="inbox?listing=<?= urlencode((string)$listingId) ?>"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-primary">chat</span>
                                <span>Chat met eigenaar</span>
                            </a>
                        <?php else: ?>
                            <a href="login"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-primary">login</span>
                                <span>Login om te chatten</span>
                            </a>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 mb-4">Praat eerst met de eigenaar over prijs en beschikbaarheid, en beslis daarna.</p>
                <?php endif; ?>

                <?php if ($hasPendingBooking): ?>
                    <div class="w-full rounded-xl border border-amber-500/30 bg-amber-50/80 dark:bg-amber-500/10 dark:border-amber-500/20 p-4">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-[20px]">hourglass_top</span>
                            <span class="text-sm font-bold text-amber-800 dark:text-amber-200">Booking request pending</span>
                        </div>
                        <p class="text-xs text-amber-700 dark:text-amber-300/80 leading-relaxed">You already sent a booking request for this item. Wait for the owner to approve or reject before booking again.</p>
                        <a href="inbox?listing=<?= urlencode((string)$listingId) ?>" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]">chat</span>
                            View conversation
                        </a>
                    </div>
                <?php else: ?>
                    <form id="checkout-form" method="post" action="checkout/confirm">
                        <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)$listingId) ?>"/>
                        <?php if (!$listingId || !$listing): ?>
                            <button type="button" disabled class="w-full bg-slate-200 dark:bg-slate-900/50 text-slate-500 font-bold py-4 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 cursor-not-allowed">
                                <span data-i18n="checkout_confirm_pay">Confirm & Pay Securely</span>
                                <span class="material-symbols-outlined">lock</span>
                            </button>
                        <?php else: ?>
                            <button id="checkout-btn" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2" type="submit">
                                <span data-i18n="checkout_confirm_pay">Confirm & Pay Securely</span>
                                <span class="material-symbols-outlined">lock</span>
                            </button>
                        <?php endif; ?>
                    </form>
                    <script>
                    (function(){
                        var form = document.getElementById('checkout-form');
                        if (!form) return;
                        form.addEventListener('submit', function() {
                            var btn = document.getElementById('checkout-btn');
                            if (btn) {
                                btn.disabled = true;
                                btn.classList.add('opacity-60', 'cursor-not-allowed');
                                btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">progress_activity</span> Processing…';
                            }
                        });
                    })();
                    </script>

                    <?php if ($listing && $loggedIn): ?>
                        <p class="text-xs text-slate-500 mt-3">After confirming: you&apos;ll be redirected to chat with the owner.</p>
                    <?php elseif ($listing): ?>
                        <p class="text-xs text-slate-500 mt-3">Please log in to confirm checkout.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
</body></html>

