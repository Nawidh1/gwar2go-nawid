<?php
declare(strict_types=1);

$pageTitle = 'Listing';
if ($listing) {
    $pageTitle = (string) ($listing['title'] ?? 'Listing');
}
if (!$listing) {
    http_response_code(404);
}
$flash = flash_get();
$isAvailable = $listing && (($listing['status'] ?? '') === 'available');
$loggedIn = function_exists('auth_user_id') && auth_user_id() !== null;
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= htmlspecialchars($pageTitle) ?> | Gear2Go</title>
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
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <?php
    $header_title = null;
    $header_show_search = true;
    $header_search_action = 'search';
    $header_search_value = '';
    $header_active = 'search';
    require __DIR__ . '/partials/header.php';
    ?>

    <main class="max-w-7xl mx-auto px-6 w-full flex-1 py-8">
        <?php if ($flash): ?>
            <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!$listing): ?>
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-8 max-w-lg">
                <h1 class="text-2xl font-bold tracking-tight" data-i18n="listing_not_found">Listing not found</h1>
                <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm"><span data-i18n="listing_not_found_hint">Go back to</span> <a class="text-primary font-semibold hover:underline" href="search" data-i18n="listing_breadcrumb_browse">browse</a>.</p>
            </div>
        <?php else: ?>
            <?php
            $photos = [];
            if (isset($listing['photos'])) {
                $decoded = json_decode((string)$listing['photos'], true);
                if (is_array($decoded)) {
                    $photos = $decoded;
                }
            }
            $hero = $photos[0] ?? null;
            if (is_string($hero)) {
                $hero = ltrim($hero, '/');
            }
            $category = trim((string)($listing['category'] ?? ''));
            $listingId = (string)($listing['id'] ?? '');
            $ownerId = (string)($listing['owner_user_id'] ?? '');
            $ownerName = (string)($listing['display_name'] ?? 'Host');
            $myId = $loggedIn ? (string)auth_user_id() : '';
            $isOwner = $loggedIn && $myId !== '' && $ownerId === $myId;
            ?>

            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                <a href="" class="hover:text-primary" data-i18n="nav_home">Home</a>
                <span class="mx-2">/</span>
                <a href="search" class="hover:text-primary" data-i18n="listing_breadcrumb_browse">Browse</a>
                <span class="mx-2">/</span>
                <span class="text-slate-700 dark:text-slate-300"><?= htmlspecialchars($pageTitle) ?></span>
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-12">
                <div class="lg:col-span-2 space-y-8">
                    <div id="listing-gallery">
                        <div class="aspect-[4/3] w-full rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                            <?php if ($hero): ?>
                                <img id="listing-main-img" class="w-full h-full object-cover" src="<?= htmlspecialchars((string)$hero) ?>" alt="<?= htmlspecialchars($pageTitle) ?>"/>
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm" data-i18n="search_no_photo">No photo</div>
                            <?php endif; ?>
                        </div>
                        <?php if (count($photos) > 1): ?>
                            <div class="flex gap-2 mt-3 overflow-x-auto pb-1" id="listing-thumbs">
                                <?php foreach ($photos as $i => $url): ?>
                                    <?php $url = is_string($url) ? ltrim($url, '/') : $url; ?>
                                    <button type="button"
                                            class="listing-thumb shrink-0 w-16 h-16 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary <?= $i === 0 ? 'ring-2 ring-primary' : 'opacity-60 hover:opacity-100' ?>"
                                            data-src="<?= htmlspecialchars((string)$url) ?>"
                                            data-i18n-aria-label="listing_photo_aria"
                                            aria-label="Photo <?= (int)($i + 1) ?>">
                                        <img src="<?= htmlspecialchars((string)$url) ?>" alt="" class="w-full h-full object-cover"/>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold tracking-tight"><?= htmlspecialchars((string)$listing['title']) ?></h1>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1">
                                <span class="material-symbols-outlined text-base">location_on</span>
                                <?= htmlspecialchars((string)($listing['location_text'] ?? '')) ?>
                            </span>
                            <?php if ($category !== ''): ?>
                                <span><?= htmlspecialchars($category) ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-4 text-sm">
                            <a href="profile?user=<?= urlencode($ownerId) ?>" class="text-primary font-semibold hover:underline"><span data-i18n="listing_hosted_by">Hosted by</span> <?= htmlspecialchars($ownerName) ?></a>
                        </p>
                    </div>

                    <?php if (!$isAvailable): ?>
                    <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-900 dark:text-amber-200">
                        <?php if (($listing['status'] ?? '') === 'pending'): ?>
                            <strong data-i18n="listing_pending_title">Pending approval.</strong> <span data-i18n="listing_pending_body">This listing is visible only to you until an admin publishes it.</span>
                        <?php elseif (($listing['status'] ?? '') === 'rejected'): ?>
                            <strong data-i18n="listing_rejected_title">Not published.</strong> <span data-i18n="listing_rejected_body">This listing was not approved.</span>
                        <?php else: ?>
                            <strong data-i18n="listing_unavailable">Unavailable.</strong>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="border-t border-slate-200 dark:border-slate-800 pt-8">
                        <h2 class="text-lg font-bold mb-3" data-i18n="listing_description">Description</h2>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed"><?= nl2br(htmlspecialchars((string)($listing['description'] ?? ''))) ?></p>
                    </div>

                    <?php if ($isAvailable): ?>
                    <div class="border-t border-slate-200 dark:border-slate-800 pt-8">
                        <h2 class="text-lg font-bold mb-3" data-i18n="listing_message_owner">Message the owner</h2>
                        <?php if ($loggedIn): ?>
                            <form method="post" action="messages/send" class="space-y-3 max-w-xl">
                                <input type="hidden" name="listing_id" value="<?= htmlspecialchars($listingId) ?>"/>
                                <textarea name="body" rows="3" required data-i18n-placeholder="listing_message_placeholder" placeholder="Hi! Is this available next weekend?"
                                    class="w-full rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 text-sm focus:ring-2 focus:ring-primary outline-none"></textarea>
                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 text-sm font-bold hover:opacity-90 transition-opacity" data-i18n="listing_send_message">Send message</button>
                            </form>
                        <?php else: ?>
                            <div class="rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/40 p-4 text-sm">
                                <p class="text-slate-600 dark:text-slate-300 mb-3" data-i18n="listing_login_required_msg">Log in required. You will see a confirmation after sending.</p>
                                <a href="login" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white font-semibold hover:opacity-90 transition-opacity">
                                    <span class="material-symbols-outlined text-base">login</span>
                                    <span data-i18n="listing_login_to_message">Login to message</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <aside class="lg:col-span-1">
                    <div class="lg:sticky lg:top-28 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden">
                        <div class="p-6 bg-white dark:bg-background-dark">
                            <p class="text-sm text-slate-500 dark:text-slate-400 mb-1" data-i18n="listing_price_per_day">Price per day</p>
                            <p class="text-3xl font-black">€<?= htmlspecialchars((string)($listing['price_per_day'] ?? '')) ?> <span class="text-base font-normal text-slate-500" data-i18n="listing_per_day">/ day</span></p>
                            <?php if ($isAvailable): ?>
                                <?php if ($loggedIn): ?>
                                    <?php if ($isOwner): ?>
                                        <button type="button" disabled class="mt-6 w-full py-3 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-500 text-sm font-bold cursor-not-allowed">
                                            This is your listing
                                        </button>
                                        <p class="text-center text-xs text-slate-500 mt-2">You can’t rent it.</p>
                                    <?php else: ?>
                                        <a href="checkout?listing=<?= urlencode((string)$listingId) ?>" class="mt-6 block w-full text-center py-3 rounded-xl bg-primary text-white font-bold text-sm hover:opacity-90 transition-opacity" data-i18n="listing_rent_now">Rent now</a>
                                        <p class="text-center text-xs text-slate-500 mt-2" data-i18n="listing_not_charged">You won&apos;t be charged yet</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="login" class="mt-6 block w-full text-center py-3 rounded-xl bg-primary text-white font-bold text-sm hover:opacity-90 transition-opacity" data-i18n="listing_login_to_rent">Login to rent</a>
                                    <p class="text-center text-xs text-slate-500 mt-2" data-i18n="listing_login_before_checkout">Please sign in before checkout.</p>
                                <?php endif; ?>
                            <?php else: ?>
                            <button type="button" disabled class="mt-6 w-full py-3 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-500 text-sm font-bold cursor-not-allowed" data-i18n="listing_not_bookable">Not bookable yet</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            </div>
        <?php endif; ?>
    </main>

    <?php if ($listing && count($photos) > 1): ?>
    <script>
    (function() {
        var main = document.getElementById('listing-main-img');
        var root = document.getElementById('listing-gallery');
        if (!main || !root) return;
        root.querySelectorAll('.listing-thumb').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var src = btn.getAttribute('data-src');
                if (src) main.src = src;
                root.querySelectorAll('.listing-thumb').forEach(function(b) {
                    b.classList.remove('ring-2', 'ring-primary');
                    b.classList.add('opacity-60', 'hover:opacity-100');
                });
                btn.classList.remove('opacity-60', 'hover:opacity-100');
                btn.classList.add('ring-2', 'ring-primary');
            });
        });
    })();
    </script>
    <?php endif; ?>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</div>
</body></html>
