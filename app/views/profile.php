<?php
declare(strict_types=1);

$flash = flash_get();
$user = $user ?? null;
$user_listings = $user_listings ?? [];
$reviews = $reviews ?? [];
$is_self = $is_self ?? false;
$can_review = $can_review ?? false;
$is_admin = $is_admin ?? false;
$pending_listings = $pending_listings ?? [];
$pending_reviews = $pending_reviews ?? [];

$listingCount = is_array($user_listings) ? count($user_listings) : 0;
$reviewCount = is_array($reviews) ? count($reviews) : 0;
$emailVerified = $user && !empty($user['email_verified_at']);
$locationText = '';
if (!empty($user_listings) && is_array($user_listings)) {
    $locationText = (string) ($user_listings[0]['location_text'] ?? '');
}
$initials = '';
if ($user && !empty($user['display_name'])) {
    $parts = preg_split('/\s+/', trim((string) $user['display_name'])) ?: [];
    $initials = strtoupper(substr((string)($parts[0] ?? ''), 0, 1) . substr((string)($parts[1] ?? ''), 0, 1));
    $initials = trim($initials) !== '' ? $initials : strtoupper(substr((string) $user['display_name'], 0, 2));
}
// Keep tab links on this page: <base> makes href="#x" resolve to app root, so use current path + hash
$profile_uri = preg_replace('/#.*/', '', (string)($_SERVER['REQUEST_URI'] ?? ''));
$profile_uri = $profile_uri !== '' ? $profile_uri : 'profile';

// Map points from user's listings (with lat/lng)
$map_points = [];
foreach ($user_listings as $l) {
    if (isset($l['lat'], $l['lng']) && $l['lat'] !== null && $l['lng'] !== null && (string)$l['lat'] !== '' && (string)$l['lng'] !== '') {
        $map_points[] = [
            'id' => (string)($l['id'] ?? ''),
            'title' => (string)($l['title'] ?? ''),
            'location_text' => (string)($l['location_text'] ?? ''),
            'lat' => (float)$l['lat'],
            'lng' => (float)$l['lng'],
        ];
    }
}
$map_points_json = json_encode($map_points, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>User Profile | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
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
                    fontFamily: { "display": ["Lexend"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        body { font-family: 'Lexend', sans-serif; }
        .material-symbols-outlined{
            font-family: "Material Symbols Outlined";
            font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
            -webkit-font-feature-settings: "liga";
        }
        .fill-icon { font-variation-settings: 'FILL' 1; }
        #profile-map { height: 100%; min-height: 200px; }
        .leaflet-popup-content-wrapper { border-radius: 12px; }
    </style>
</head>
<body class="bg-background-light dark:bg-[#0b1220] text-slate-900 dark:text-slate-100 antialiased">
<div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
    <?php
    $header_title = 'Profile';
    $header_show_search = true;
    $header_search_action = 'search';
    $header_search_value = '';
    $header_active = '';
    require __DIR__ . '/partials/header.php';
    ?>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 md:px-10 py-8">
        <?php if ($flash): ?>
            <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!$user): ?>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-6">
                <h1 class="text-2xl font-bold mb-2" data-i18n="nav_profile">Profile</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm" data-i18n="profile_no_user_loaded">No user loaded.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <aside class="lg:col-span-4 space-y-6">
                    <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-primary/30 to-slate-900/30 border border-slate-200/60 dark:border-slate-800 flex items-center justify-center text-lg font-black">
                                <?= htmlspecialchars($initials !== '' ? $initials : 'G2') ?>
                            </div>
                            <div class="min-w-0">
                                <div class="text-2xl font-black tracking-tight truncate"><?= htmlspecialchars((string)$user['display_name']) ?></div>
                                <div class="text-sm text-slate-500 dark:text-slate-400">
                                    <?= $is_self ? '<span data-i18n="profile_your_account">Your account</span>' : '<span data-i18n="profile_gear_host">Gear host</span>' ?>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-3 gap-3 text-center">
                            <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800 p-3">
                                <div class="text-lg font-black"><?= (int)$listingCount ?></div>
                                <div class="text-[10px] uppercase tracking-widest text-slate-500" data-i18n="profile_items">Items</div>
                            </div>
                            <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800 p-3">
                                <div class="text-lg font-black"><?= (int)$reviewCount ?></div>
                                <div class="text-[10px] uppercase tracking-widest text-slate-500" data-i18n="profile_reviews">Reviews</div>
                            </div>
                            <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-800 p-3">
                                <div class="text-lg font-black"><?= $emailVerified ? '✓' : '—' ?></div>
                                <div class="text-[10px] uppercase tracking-widest text-slate-500" data-i18n="profile_verified">Verified</div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            <?php if ($is_self): ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <a href="profile/edit" class="w-full text-center py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 font-bold hover:border-primary transition-colors" data-i18n="profile_edit">Edit profile</a>
                                    <a href="inbox" class="w-full text-center py-3 rounded-2xl bg-primary text-white font-bold hover:opacity-95 transition-opacity" data-i18n="nav_inbox">Inbox</a>
                                </div>
                                <a href="list-your-gear" class="block w-full text-center py-3 rounded-2xl bg-slate-900 dark:bg-slate-100 text-white dark:text-black font-bold hover:opacity-95 transition-opacity" data-i18n="profile_list_gear">List gear</a>
                                <a href="logout" class="block w-full text-center py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors" data-i18n="nav_logout">Logout</a>
                            <?php else: ?>
                                <a href="<?= htmlspecialchars($profile_uri) ?>#gear" class="block w-full text-center py-3 rounded-2xl bg-primary text-white font-bold hover:opacity-95 transition-opacity">
                                    <span data-i18n="profile_browse_user_prefix">Browse</span>
                                    <?= htmlspecialchars((string)$user['display_name']) ?>
                                    <span data-i18n="profile_browse_user_suffix">’s gear</span>
                                </a>
                                <a href="search" class="block w-full text-center py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors" data-i18n="profile_browse_all">Browse all gear</a>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    <span data-i18n="profile_contact_hint">To contact this host, open an item and use</span> <strong data-i18n="profile_message_owner">Message the owner</strong>.
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mt-8">
                            <div class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-3" data-i18n="profile_verifications">Verifications</div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 px-4 py-3">
                                    <div class="flex items-center gap-2 text-sm font-semibold"><span class="material-symbols-outlined text-base">mail</span> <span data-i18n="profile_email_verified">Email verified</span></div>
                                    <span class="text-sm font-bold <?= $emailVerified ? 'text-emerald-500' : 'text-slate-500' ?>"><?= $emailVerified ? '<span data-i18n="profile_yes">Yes</span>' : '<span data-i18n="profile_no">No</span>' ?></span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 px-4 py-3">
                                    <div class="flex items-center gap-2 text-sm font-semibold"><span class="material-symbols-outlined text-base">badge</span> <span data-i18n="profile_id_verified">ID verified</span></div>
                                    <span class="text-sm font-bold text-slate-500">—</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 px-4 py-3">
                                    <div class="flex items-center gap-2 text-sm font-semibold"><span class="material-symbols-outlined text-base">call</span> <span data-i18n="profile_phone_verified">Phone verified</span></div>
                                    <span class="text-sm font-bold text-slate-500">—</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-6 shadow-xl shadow-black/5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="text-xs font-bold uppercase tracking-widest text-slate-500" data-i18n="profile_location">Location</div>
                            <div class="text-xs text-slate-500 truncate max-w-[180px]" title="<?= htmlspecialchars($locationText !== '' ? $locationText : '—') ?>"><?= htmlspecialchars($locationText !== '' ? $locationText : '—') ?></div>
                        </div>
                        <div class="aspect-[16/10] rounded-2xl border border-slate-200/70 dark:border-slate-800 overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <div id="profile-map" class="w-full h-full rounded-2xl"></div>
                        </div>
                    </div>
                </aside>

                <section class="lg:col-span-8 space-y-6">
                    <?php if ($is_admin): ?>
                        <div class="rounded-3xl border border-primary/30 bg-primary/[0.06] dark:bg-primary/10 backdrop-blur p-4 md:p-6 shadow-xl shadow-black/5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <div class="text-xs font-bold uppercase tracking-widest text-primary/80" data-i18n="mod_title">Moderation</div>
                                    <h2 class="text-2xl font-black tracking-tight mt-1" data-i18n="mod_headline">Approve adverts & reviews</h2>
                                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-1" data-i18n="mod_subtitle">This panel is only visible when you logged in as admin.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-5">
                                <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/40 p-5">
                                    <div class="font-black mb-3"><span data-i18n="mod_pending_listings">Pending listings</span> (<?= (int)count($pending_listings) ?>)</div>
                                    <?php if (!$pending_listings): ?>
                                        <div class="text-sm text-slate-500 dark:text-slate-400" data-i18n="mod_nothing_pending">Nothing pending.</div>
                                    <?php else: ?>
                                        <div class="space-y-3 max-h-[320px] overflow-auto pr-1">
                                            <?php foreach ($pending_listings as $r): ?>
                                                <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 p-4">
                                                    <div class="font-bold"><?= htmlspecialchars((string)($r['title'] ?? '')) ?></div>
                                                    <div class="text-xs text-slate-500 mt-1"><?= htmlspecialchars((string)($r['category'] ?? '')) ?> · <?= htmlspecialchars((string)($r['display_name'] ?? '')) ?> (<?= htmlspecialchars((string)($r['email'] ?? '')) ?>)</div>
                                                    <div class="flex gap-2 mt-3">
                                                        <form method="post" action="moderation/listings/approve">
                                                            <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                                                            <input type="hidden" name="action" value="approve"/>
                                                            <button type="submit" class="px-3 py-2 rounded-xl bg-primary text-white font-bold text-xs" data-i18n="mod_approve">Approve</button>
                                                        </form>
                                                        <form method="post" action="moderation/listings/approve" onsubmit="return confirm('Reject this listing?');">
                                                            <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                                                            <input type="hidden" name="action" value="reject"/>
                                                            <button type="submit" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-bold text-xs" data-i18n="mod_reject">Reject</button>
                                                        </form>
                                                        <a href="listing?id=<?= urlencode((string)($r['id'] ?? '')) ?>" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-bold text-xs inline-flex items-center" data-i18n="mod_preview">Preview</a>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/40 p-5">
                                    <div class="font-black mb-3"><span data-i18n="mod_pending_reviews">Pending reviews</span> (<?= (int)count($pending_reviews) ?>)</div>
                                    <?php if (!$pending_reviews): ?>
                                        <div class="text-sm text-slate-500 dark:text-slate-400" data-i18n="mod_nothing_pending">Nothing pending.</div>
                                    <?php else: ?>
                                        <div class="space-y-3 max-h-[320px] overflow-auto pr-1">
                                            <?php foreach ($pending_reviews as $r): ?>
                                                <div class="rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 p-4">
                                                    <div class="font-bold"><?= (int)($r['rating'] ?? 0) ?>/5 — <?= htmlspecialchars((string)($r['reviewer_name'] ?? '')) ?> → <?= htmlspecialchars((string)($r['reviewed_name'] ?? '')) ?></div>
                                                    <div class="text-sm text-slate-700 dark:text-slate-300 mt-2"><?= htmlspecialchars((string)($r['comment'] ?? '')) ?></div>
                                                    <div class="flex gap-2 mt-3">
                                                        <form method="post" action="moderation/reviews/approve">
                                                            <input type="hidden" name="review_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                                                            <input type="hidden" name="action" value="approve"/>
                                                            <button type="submit" class="px-3 py-2 rounded-xl bg-primary text-white font-bold text-xs" data-i18n="mod_approve">Approve</button>
                                                        </form>
                                                        <form method="post" action="moderation/reviews/approve" onsubmit="return confirm('Reject this review?');">
                                                            <input type="hidden" name="review_id" value="<?= htmlspecialchars((string)($r['id'] ?? '')) ?>"/>
                                                            <input type="hidden" name="action" value="reject"/>
                                                            <button type="submit" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-bold text-xs" data-i18n="mod_reject">Reject</button>
                                                        </form>
                                                        <a href="profile?user=<?= urlencode((string)($r['reviewed_user_id'] ?? '')) ?>" class="px-3 py-2 rounded-xl border border-slate-300 dark:border-slate-700 font-bold text-xs inline-flex items-center" data-i18n="mod_host_profile">Host profile</a>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-4 md:p-6 shadow-xl shadow-black/5">
                        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200/70 dark:border-slate-800 pb-4">
                            <a href="<?= htmlspecialchars($profile_uri) ?>#gear" class="px-4 py-2 rounded-full text-sm font-bold bg-primary/10 text-primary hover:bg-primary/15 transition-colors"><span data-i18n="profile_gear_listed">Gear listed</span> (<?= (int)$listingCount ?>)</a>
                            <a href="<?= htmlspecialchars($profile_uri) ?>#reviews" class="px-4 py-2 rounded-full text-sm font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-primary transition-colors"><span data-i18n="profile_reviews">Reviews</span> (<?= (int)$reviewCount ?>)</a>
                            <a href="<?= htmlspecialchars($profile_uri) ?>#about" class="px-4 py-2 rounded-full text-sm font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-primary transition-colors" data-i18n="footer_about">About</a>
                        </div>

                        <div id="gear" class="pt-6">
                            <div class="flex items-end justify-between gap-4 mb-6">
                                <div>
                                    <h2 class="text-2xl font-black tracking-tight"><?= $is_self ? '<span data-i18n="profile_your_gear">Your gear</span>' : '<span data-i18n="profile_gear_listed_title">Gear listed</span>' ?></h2>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1" data-i18n="profile_only_available_hint">Only available items are visible to others.</p>
                                </div>
                                <a class="text-sm font-bold text-primary hover:underline" href="search" data-i18n="inbox_browse_marketplace">Browse marketplace</a>
                            </div>

                            <?php if (!$user_listings): ?>
                                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 p-6 text-slate-500 dark:text-slate-400">
                                    <span data-i18n="profile_no_listings">No listings yet.</span>
                                </div>
                            <?php else: ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <?php foreach ($user_listings as $l): ?>
                                        <?php
                                        $photos = [];
                                        if (isset($l['photos'])) {
                                            $decoded = json_decode((string)$l['photos'], true);
                                            if (is_array($decoded)) {
                                                $photos = $decoded;
                                            }
                                        }
                                        $img = $photos[0] ?? null;
                                        if (is_string($img)) {
                                            $img = ltrim($img, '/');
                                        }
                                        ?>
                                        <div class="group rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white dark:bg-slate-900/40 overflow-hidden hover:shadow-2xl hover:shadow-black/10 transition-all">
                                            <div class="aspect-[16/10] bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                                <?php if ($img): ?>
                                                    <img src="<?= htmlspecialchars((string)$img) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"/>
                                                <?php else: ?>
                                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm" data-i18n="search_no_photo">No photo</div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="p-5">
                                                <div class="flex items-start justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <a href="listing?id=<?= urlencode((string)$l['id']) ?>" class="font-black truncate hover:text-primary transition-colors block">
                                                            <?= htmlspecialchars((string)($l['title'] ?? '')) ?>
                                                        </a>
                                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-1">
                                                            <span class="material-symbols-outlined text-[16px]">location_on</span>
                                                            <span class="truncate"><?= htmlspecialchars((string)($l['location_text'] ?? '')) ?></span>
                                                        </div>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <div class="font-black text-primary">€<?= htmlspecialchars((string)($l['price_per_day'] ?? '')) ?><span class="text-xs font-normal text-slate-500">/dag</span></div>
                                                        <div class="text-[10px] uppercase tracking-widest text-slate-400 mt-1"><?= htmlspecialchars((string)($l['status'] ?? '')) ?></div>
                                                    </div>
                                                </div>

                                                <?php if ($is_self): ?>
                                                    <div class="mt-4 flex items-center justify-between gap-3">
                                                        <div class="flex items-center gap-3">
                                                            <a href="listing?id=<?= urlencode((string)$l['id']) ?>" class="text-xs font-bold text-primary hover:underline" data-i18n="profile_open_listing">Open</a>
                                                            <a href="listings/edit?id=<?= urlencode((string)$l['id']) ?>" class="text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-primary" data-i18n="profile_edit_listing">Edit</a>
                                                        </div>
                                                        <form method="post" action="listings/delete" onsubmit="return confirm(window.g2gT ? window.g2gT('profile_confirm_delete_listing') : 'Delete this listing?');">
                                                            <input type="hidden" name="listing_id" value="<?= htmlspecialchars((string)($l['id'] ?? '')) ?>"/>
                                                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-500" data-i18n="profile_delete_listing">Delete</button>
                                                        </form>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div id="reviews" class="pt-10">
                            <div class="flex items-end justify-between gap-4 mb-6">
                                <div>
                                    <h2 class="text-2xl font-black tracking-tight" data-i18n="profile_reviews">Reviews</h2>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1" data-i18n="profile_reviews_approved_hint">Approved reviews show here.</p>
                                </div>
                            </div>

                            <?php if ($can_review && $user): ?>
                                <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 p-5 mb-6">
                                    <h3 class="font-black mb-3" data-i18n="profile_leave_review">Leave a review</h3>
                                    <form method="post" action="reviews/create" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                                        <input type="hidden" name="reviewed_user_id" value="<?= htmlspecialchars((string)$user['id']) ?>"/>
                                        <div class="md:col-span-3">
                                            <label class="text-xs font-bold uppercase tracking-widest text-slate-500 block mb-2" data-i18n="profile_rating">Rating</label>
                                            <select name="rating" class="w-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3" required>
                                                <option value="" data-i18n="list_select">Select…</option>
                                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                                    <option value="<?= $i ?>"><?= $i ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                        <div class="md:col-span-7">
                                            <label class="text-xs font-bold uppercase tracking-widest text-slate-500 block mb-2" data-i18n="profile_comment">Comment</label>
                                            <textarea name="comment" rows="2" class="w-full rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3" required data-i18n-placeholder="profile_comment_placeholder" placeholder="Quick experience summary…"></textarea>
                                            <div class="text-[11px] text-slate-500 mt-2" data-i18n="profile_review_after_approval">Appears after admin approval.</div>
                                        </div>
                                        <div class="md:col-span-2 md:pt-7">
                                            <button type="submit" class="w-full bg-primary text-white font-black py-3 rounded-2xl hover:opacity-95 transition-opacity" data-i18n="profile_submit">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php if (!$reviews): ?>
                                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 p-6 text-slate-500 dark:text-slate-400">
                                    <span data-i18n="profile_no_approved_reviews">No approved reviews yet.</span>
                                </div>
                            <?php else: ?>
                                <div class="space-y-4">
                                    <?php foreach ($reviews as $r): ?>
                                        <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white dark:bg-slate-900/40 p-5">
                                            <div class="flex items-center justify-between gap-4">
                                                <div class="font-black">Rating <?= htmlspecialchars((string)$r['rating']) ?>/5</div>
                                                <div class="text-xs text-slate-500"><?= htmlspecialchars((string)($r['created_at'] ?? '')) ?></div>
                                            </div>
                                            <div class="text-sm text-slate-700 dark:text-slate-300 mt-2"><?= htmlspecialchars((string)$r['comment']) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div id="about" class="pt-10">
                            <h2 class="text-2xl font-black tracking-tight mb-3">About</h2>
                            <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 p-6 text-slate-600 dark:text-slate-300">
                                <p>This is a proof-of-concept profile page. In a next iteration we can add a bio, response rate, and verified badges from real checks.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </main>
</div>
<?php if (!empty($user)): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(function() {
    var points = <?= $map_points_json ?? '[]' ?>;
    var defaultCenter = [52.1326, 5.2913];
    var mapEl = document.getElementById('profile-map');
    if (!mapEl) return;
    var map = L.map('profile-map', { scrollWheelZoom: true, tap: true });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
        maxZoom: 19,
    }).addTo(map);
    var bounds = [];
    points.forEach(function(p) {
        var m = L.marker([p.lat, p.lng]).addTo(map);
        var title = (function(s){ var d=document.createElement('div'); d.textContent=s; return d.innerHTML; })(p.title);
        var loc = (function(s){ var d=document.createElement('div'); d.textContent=s; return d.innerHTML; })(p.location_text || '');
        m.bindPopup('<div style="min-width:140px"><strong>' + title + '</strong><br/><span style="color:#64748b;font-size:12px">' + loc + '</span><br/><a href="listing?id=' + encodeURIComponent(p.id) + '" style="color:#137fec;font-weight:700">View listing</a></div>');
        bounds.push([p.lat, p.lng]);
    });
    if (bounds.length) {
        map.fitBounds(bounds, { padding: [24, 24], maxZoom: 13 });
    } else {
        map.setView(defaultCenter, 10);
    }
})();
</script>
<?php endif; ?>
</body></html>

