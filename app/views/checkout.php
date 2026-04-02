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
                        "background-light": "#ffffff",
                        "background-dark": "#0a0a0a",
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

$listingPhoto = null;
if ($listing && !empty($listing['photos'])) {
    $decoded = json_decode((string)$listing['photos'], true);
    if (is_array($decoded) && !empty($decoded[0])) {
        $listingPhoto = ltrim((string)$decoded[0], '/');
    }
}
$listingCategory = trim((string)($listing['category'] ?? ''));
$pricePerDay = (float)($listing['price_per_day'] ?? 0);
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 mb-8">
        <a class="hover:text-primary" href="search" data-i18n="checkout_breadcrumb_search">Search</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <?php if ($listing): ?>
            <a class="hover:text-primary" href="listing?id=<?= urlencode((string)$listingId) ?>"><?= htmlspecialchars((string)($listing['title'] ?? '')) ?></a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
        <?php endif; ?>
        <span class="text-slate-900 dark:text-slate-100" data-i18n="checkout_title">Checkout</span>
    </nav>

    <header class="mb-10">
        <h2 class="text-4xl font-black tracking-tight mb-2" data-i18n="checkout_title">Checkout</h2>
        <p class="text-slate-500 dark:text-slate-400" data-i18n="checkout_review_sub">Review your gear rental details and complete your booking.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        <div class="lg:col-span-7 space-y-6">

            <?php if ($listing): ?>
            <!-- Listing card -->
            <section class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/80 dark:bg-slate-900/50 backdrop-blur shadow-sm overflow-hidden">
                <div class="flex flex-col sm:flex-row">
                    <div class="sm:w-48 sm:h-auto h-48 bg-slate-100 dark:bg-slate-800 shrink-0 overflow-hidden">
                        <?php if ($listingPhoto): ?>
                            <img src="<?= htmlspecialchars($listingPhoto) ?>" alt="<?= htmlspecialchars((string)($listing['title'] ?? '')) ?>" class="w-full h-full object-cover"/>
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-slate-400"><span class="material-symbols-outlined text-4xl">image</span></div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 p-5 sm:p-6">
                        <?php if ($listingCategory !== ''): ?>
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-primary/10 text-primary text-[10px] font-bold uppercase tracking-wider mb-2"><?= htmlspecialchars($listingCategory) ?></span>
                        <?php endif; ?>
                        <h3 class="text-xl font-black tracking-tight text-slate-900 dark:text-slate-100"><?= htmlspecialchars((string)($listing['title'] ?? '')) ?></h3>
                        <?php if (!empty($listing['location_text'])): ?>
                            <div class="flex items-center gap-1.5 mt-2 text-sm text-slate-500 dark:text-slate-400">
                                <span class="material-symbols-outlined text-[16px]">location_on</span>
                                <?= htmlspecialchars((string)($listing['location_text'] ?? '')) ?>
                            </div>
                        <?php endif; ?>
                        <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-baseline gap-1">
                            <span class="text-3xl font-black text-primary">€<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?></span>
                            <span class="text-sm text-slate-500 font-medium" data-i18n="checkout_per_day">/ day</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- How it works -->
            <section class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/80 dark:bg-slate-900/50 backdrop-blur shadow-sm p-5 sm:p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-xl">info</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm" data-i18n="checkout_how_it_works">How it works</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="checkout_how_it_works_sub">Simple steps to rent gear</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="h-7 w-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-black shrink-0">1</div>
                        <div>
                            <p class="text-sm font-bold" data-i18n="checkout_step1_title">Chat with owner</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" data-i18n="checkout_step1_desc">Discuss dates &amp; price</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="h-7 w-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-black shrink-0">2</div>
                        <div>
                            <p class="text-sm font-bold" data-i18n="checkout_step2_title">Send request</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" data-i18n="checkout_step2_desc">Owner approves or declines</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="h-7 w-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-black shrink-0">3</div>
                        <div>
                            <p class="text-sm font-bold" data-i18n="checkout_step3_title">Pick up gear</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" data-i18n="checkout_step3_desc">Coordinate via chat</p>
                        </div>
                    </div>
                </div>
            </section>
            <?php else: ?>
            <!-- Listing not found -->
            <section class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/80 dark:bg-slate-900/50 backdrop-blur shadow-sm p-6">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-xl bg-amber-500/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-amber-500 text-2xl">warning</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg" data-i18n="checkout_not_found">Listing not found</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400" data-i18n="checkout_not_available">This listing is not available for checkout.</p>
                    </div>
                </div>
                <a href="search" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-bold">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    <span data-i18n="checkout_browse_listings">Browse listings</span>
                </a>
            </section>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-5">
            <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/80 dark:bg-slate-900/50 backdrop-blur shadow-xl shadow-black/5 p-6 sticky top-24">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-10 w-10 rounded-xl bg-primary/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-xl">shopping_cart</span>
                    </div>
                    <h3 class="text-xl font-black" data-i18n="checkout_order_summary">Order Summary</h3>
                </div>

                <?php if ($listingId && $listing): ?>
                    <?php if ($listing): ?>
                        <div class="space-y-3 mb-5 pb-5 border-b border-slate-200/70 dark:border-slate-800">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 dark:text-slate-400" data-i18n="checkout_item">Item</span>
                                <span class="font-bold"><?= htmlspecialchars((string)($listing['title'] ?? '')) ?></span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500 dark:text-slate-400" data-i18n="checkout_price">Price</span>
                                <span class="font-bold text-primary">€<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?> <span data-i18n="checkout_per_day">/ day</span></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-5">
                        <?php if ($loggedIn): ?>
                            <a href="inbox?listing=<?= urlencode((string)$listingId) ?>"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-primary text-[20px]">chat</span>
                                <span data-i18n="checkout_chat_owner">Chat with owner</span>
                            </a>
                        <?php else: ?>
                            <a href="login"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-bold text-slate-700 dark:text-slate-200 hover:border-primary transition-colors">
                                <span class="material-symbols-outlined text-primary text-[20px]">login</span>
                                <span data-i18n="checkout_login_to_chat">Login to chat</span>
                            </a>
                        <?php endif; ?>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 text-center" data-i18n="checkout_chat_first">Discuss price and availability with the owner first.</p>
                    </div>
                <?php endif; ?>

                <?php if ($hasPendingBooking): ?>
                    <div class="w-full rounded-xl border border-amber-500/30 bg-amber-50/80 dark:bg-amber-500/10 dark:border-amber-500/20 p-4">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-[20px]">hourglass_top</span>
                            <span class="text-sm font-bold text-amber-800 dark:text-amber-200" data-i18n="checkout_booking_pending">Booking request pending</span>
                        </div>
                        <p class="text-xs text-amber-700 dark:text-amber-300/80 leading-relaxed" data-i18n="checkout_booking_pending_desc">You already sent a booking request. Wait for the owner to approve or reject before booking again.</p>
                        <a href="inbox?listing=<?= urlencode((string)$listingId) ?>" class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[16px]">chat</span>
                            <span data-i18n="checkout_view_conversation">View conversation</span>
                        </a>
                    </div>
                <?php else: ?>
                    <form id="checkout-form" method="post" action="checkout/confirm">
                        <?= csrf_input() ?>
                        <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)$listingId) ?>"/>
                        <?php if ($listingId && $listing): ?>
                            <div class="mb-4 rounded-xl border border-slate-200/70 dark:border-slate-800 p-4 space-y-3">
                                <div>
                                    <label for="rental_days" class="text-xs font-bold uppercase tracking-wider text-slate-500">How long (days)</label>
                                    <input id="rental_days" name="rental_days" type="number" min="1" step="1" value="1"
                                           class="mt-1 w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"/>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-500 dark:text-slate-400">Total amount</span>
                                    <span id="checkout-total-amount" class="font-black text-primary">€<?= number_format($pricePerDay, 2, '.', '') ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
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
                        var daysInput = document.getElementById('rental_days');
                        var totalNode = document.getElementById('checkout-total-amount');
                        var pricePerDay = <?= json_encode($pricePerDay) ?>;
                        function updateTotal() {
                            if (!daysInput || !totalNode) return;
                            var days = parseInt(daysInput.value || '1', 10);
                            if (!Number.isFinite(days) || days < 1) days = 1;
                            daysInput.value = String(days);
                            var total = Math.max(0, pricePerDay * days);
                            totalNode.textContent = '€' + total.toFixed(2);
                        }
                        if (daysInput) {
                            daysInput.addEventListener('input', updateTotal);
                            daysInput.addEventListener('change', updateTotal);
                            updateTotal();
                        }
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
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-3 text-center" data-i18n="checkout_redirect_notice">After confirming you'll be redirected to chat with the owner.</p>
                    <?php elseif ($listing): ?>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-3 text-center" data-i18n="checkout_login_notice">Please log in to confirm checkout.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>
<div class="mt-20"><?php require __DIR__ . '/partials/footer.php'; ?></div>
</body></html>
