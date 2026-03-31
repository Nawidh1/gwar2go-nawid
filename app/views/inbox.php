<?php
declare(strict_types=1);

$flash = flash_get();
$conversations = $conversations ?? [];
$conversation_listing = $conversation_listing ?? null;
$thread = $thread ?? null;
$other_user_id = $other_user_id ?? null;
$other_user_name = $other_user_name ?? '';
$my_id = function_exists('auth_user_id') ? (string) auth_user_id() : '';
$is_admin = $is_admin ?? false;
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $conversation_listing ? 'Chat' : 'Inbox' ?> | Gear2Go</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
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
    <style>body{font-family:'Lexend',sans-serif}</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 antialiased min-h-screen">
<?php
$header_title = $conversation_listing ? 'Chat' : 'Inbox';
$header_title_i18n_key = $conversation_listing ? 'inbox_chat' : 'inbox_inbox';
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = '';
require __DIR__ . '/partials/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <?php if ($flash): ?>
        <?php
        $ft = strtolower((string)($flash['type'] ?? 'info'));
        $isOk = in_array($ft, ['success', 'ok'], true);
        $isErr = in_array($ft, ['error', 'danger'], true);
        $toastIcon = $isOk ? 'check_circle' : ($isErr ? 'error' : 'info');
        $toastRing = $isOk ? 'ring-emerald-500/30' : ($isErr ? 'ring-rose-500/30' : 'ring-slate-500/25');
        $toastBg = $isOk ? 'bg-emerald-500/10' : ($isErr ? 'bg-rose-500/10' : 'bg-slate-500/10');
        $toastIconColor = $isOk ? 'text-emerald-400' : ($isErr ? 'text-rose-400' : 'text-slate-300');
        ?>
        <div id="g2g-toast" class="fixed top-24 right-6 z-[60] w-[min(420px,calc(100vw-2rem))] rounded-2xl ring-1 <?= $toastRing ?> bg-white/80 dark:bg-slate-950/70 backdrop-blur shadow-2xl shadow-black/20 overflow-hidden">
            <div class="flex gap-3 p-4">
                <div class="h-10 w-10 rounded-xl flex items-center justify-center <?= $toastBg ?>">
                    <span class="material-symbols-outlined <?= $toastIconColor ?>"><?= htmlspecialchars($toastIcon) ?></span>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?>
                    </div>
                    <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100 break-words">
                        <?= htmlspecialchars((string)($flash['message'] ?? '')) ?>
                    </div>
                </div>
                <button type="button" id="g2g-toast-close" class="h-9 w-9 rounded-xl border border-slate-200/70 dark:border-slate-800 bg-white/60 dark:bg-slate-900/40 hover:border-primary transition-colors shrink-0">
                    <span class="material-symbols-outlined text-slate-500 dark:text-slate-300 text-[20px]">close</span>
                </button>
            </div>
            <div class="h-1 w-full bg-slate-200/60 dark:bg-slate-800/60">
                <div id="g2g-toast-bar" class="h-full w-full bg-primary origin-left"></div>
            </div>
        </div>
        <script>
        (function() {
            var toast = document.getElementById('g2g-toast');
            var btn = document.getElementById('g2g-toast-close');
            var bar = document.getElementById('g2g-toast-bar');
            if (!toast) return;
            var ms = 4500;
            var start = performance.now();
            function tick(now) {
                var t = Math.min(1, (now - start) / ms);
                if (bar) bar.style.transform = 'scaleX(' + (1 - t) + ')';
                if (t < 1) requestAnimationFrame(tick);
                else toast.remove();
            }
            requestAnimationFrame(tick);
            if (btn) btn.addEventListener('click', function() { toast.remove(); });
        })();
        </script>
    <?php endif; ?>

    <header class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black tracking-tight">
                <?php if ($conversation_listing): ?>
                    <span data-i18n="inbox_conversation">Conversation</span>
                <?php else: ?>
                    <span data-i18n="inbox_inbox">Inbox</span>
                    <?php if ($is_admin && !$conversation_listing): ?>
                        <span class="ml-2 align-middle inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400 text-xs font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[14px]">shield</span> Admin
                        </span>
                    <?php endif; ?>
                <?php endif; ?>
            </h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1">
                <?php if ($conversation_listing): ?>
                    <span data-i18n="inbox_about_prefix">About</span> <strong><?= htmlspecialchars((string)($conversation_listing['title'] ?? '')) ?></strong>
                <?php elseif ($is_admin): ?>
                    All conversations across all users. Click to review.
                <?php else: ?>
                    <span data-i18n="inbox_open_hint">Open a conversation to chat and respond.</span>
                <?php endif; ?>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <?php if ($conversation_listing): ?>
                <a href="inbox" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/70 dark:bg-slate-900/50 backdrop-blur border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    <span data-i18n="inbox_back_to_inbox">Back to inbox</span>
                </a>
            <?php endif; ?>
            <a href="profile" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/70 dark:bg-slate-900/50 backdrop-blur border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span data-i18n="nav_profile">Profile</span>
            </a>
        </div>
    </header>

    <?php if ($conversation_listing): ?>
        <?php
        $listingId = (string)($conversation_listing['id'] ?? '');
        $listingTitle = (string)($conversation_listing['title'] ?? '');
        $isListingOwner = ($my_id !== '' && (string)($conversation_listing['owner_user_id'] ?? '') === $my_id);
        $bookingDecisionsByReq = [];
        if (!empty($thread)) {
            foreach ($thread as $tm) {
                $b = (string)($tm['body'] ?? '');
                if (preg_match('/\\[req:([0-9a-f\\-]{16,})\\]/i', $b, $mm)) {
                    $bookingDecisionsByReq[strtolower($mm[1])] = true;
                }
            }
        }
        ?>
        <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur shadow-xl overflow-hidden">
            <div class="border-b border-slate-200/70 dark:border-slate-800 px-5 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <a href="listing?id=<?= htmlspecialchars($listingId) ?>" class="text-primary font-bold hover:underline truncate"><?= htmlspecialchars($listingTitle) ?></a>
                    <span class="text-slate-400 dark:text-slate-500">·</span>
                    <span class="text-slate-600 dark:text-slate-300 font-semibold truncate"><?= htmlspecialchars($other_user_name) ?></span>
                </div>
                <a href="listing?id=<?= htmlspecialchars($listingId) ?>" class="shrink-0 text-sm font-bold text-primary hover:underline" data-i18n="inbox_view_listing">View listing</a>
            </div>

            <?php
            $listingThreadLastCreatedAt = '';
            if (!empty($thread)) {
                $last = end($thread);
                $listingThreadLastCreatedAt = (string)($last['created_at'] ?? '');
            }
            ?>
            <div
                id="inbox-thread"
                class="min-h-[280px] max-h-[55vh] overflow-y-auto p-5 space-y-4 bg-slate-50/50 dark:bg-slate-900/30"
                data-listing-id="<?= htmlspecialchars($listingId) ?>"
                data-last-created-at="<?= htmlspecialchars($listingThreadLastCreatedAt) ?>"
            >
                <?php if (!$thread): ?>
                    <p class="text-slate-500 dark:text-slate-400 text-sm py-4" data-i18n="inbox_no_messages">No messages in this conversation yet.</p>
                <?php else: ?>
                    <?php foreach ($thread as $m): ?>
                        <?php $isMe = ($my_id !== '' && (string)$m['from_user_id'] === $my_id); ?>
                        <?php
                        $rawBody = (string)($m['body'] ?? '');
                        $isBookingRequest = str_starts_with($rawBody, 'Booking request:');
                        $isBookingApproved = str_starts_with($rawBody, 'Booking approved');
                        $isBookingRejected = str_starts_with($rawBody, 'Booking rejected');
                        $bookingText = $isBookingRequest ? trim(substr($rawBody, strlen('Booking request:'))) : '';
                        $approvedTitle = '';
                        if ($isBookingApproved && preg_match('/Booking approved for "(.+?)"/', $rawBody, $_am)) {
                            $approvedTitle = $_am[1];
                        }
                        $rejectedTitle = '';
                        if ($isBookingRejected && preg_match('/Booking rejected for "(.+?)"/', $rawBody, $_rm)) {
                            $rejectedTitle = $_rm[1];
                        }
                        $reqId = strtolower((string)($m['id'] ?? ''));
                        $hasDecision = $reqId !== '' && isset($bookingDecisionsByReq[$reqId]);
                        $rawCreatedAt = (string)($m['created_at'] ?? '');
                        $prettyCreatedAt = $rawCreatedAt;
                        try {
                            if ($rawCreatedAt !== '') {
                                $prettyCreatedAt = (new DateTimeImmutable($rawCreatedAt))->format('Y-m-d H:i');
                            }
                        } catch (Throwable $e) {
                            $prettyCreatedAt = $rawCreatedAt;
                        }
                        ?>
                        <div
                            class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?>"
                            data-message-created-at="<?= htmlspecialchars((string)($m['created_at'] ?? '')) ?>"
                            data-message-id="<?= htmlspecialchars((string)($m['id'] ?? '')) ?>"
                        >
                            <?php if ($isBookingRequest): ?>
                            <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-primary/25 dark:border-primary/20 bg-white dark:bg-slate-800/90">
                                <div class="bg-gradient-to-r from-primary to-blue-500 px-4 py-3 flex items-center gap-2.5">
                                    <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-white text-[18px]">event_available</span>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-white/70">New</div>
                                        <div class="text-sm font-extrabold text-white">Booking Request</div>
                                    </div>
                                </div>
                                <div class="px-4 py-3">
                                    <?php if (!$isMe): ?>
                                        <div class="flex items-center gap-1.5 mb-2">
                                            <span class="material-symbols-outlined text-[14px] text-slate-400">person</span>
                                            <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500"><?= htmlspecialchars((string)$m['from_name']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="text-[13px] font-medium leading-relaxed whitespace-pre-wrap break-words text-slate-700 dark:text-slate-200">
                                        <?= nl2br(htmlspecialchars($bookingText)) ?>
                                    </div>
                                    <?php if ($isListingOwner && !$isMe && !$hasDecision): ?>
                                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/50 flex items-center gap-2">
                                            <form method="post" action="booking/respond" class="flex-1">
                                                <input type="hidden" name="message_id" value="<?= htmlspecialchars((string)($m['id'] ?? '')) ?>"/>
                                                <input type="hidden" name="action" value="approve"/>
                                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-sm transition-all active:scale-[0.97]">
                                                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="post" action="booking/respond" class="flex-1">
                                                <input type="hidden" name="message_id" value="<?= htmlspecialchars((string)($m['id'] ?? '')) ?>"/>
                                                <input type="hidden" name="action" value="reject"/>
                                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-700/60 hover:bg-rose-50 dark:hover:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-xs font-bold border border-slate-200 dark:border-slate-600 hover:border-rose-300 dark:hover:border-rose-700 transition-all active:scale-[0.97]">
                                                    <span class="material-symbols-outlined text-[16px]">cancel</span>
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    <?php elseif ($isListingOwner && !$isMe && $hasDecision): ?>
                                        <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/50 flex items-center gap-1.5 text-xs font-semibold text-slate-400 dark:text-slate-500">
                                            <span class="material-symbols-outlined text-[14px]">task_alt</span>
                                            Decision sent
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="px-4 pb-2.5 flex justify-end">
                                    <span class="text-[10px] text-slate-400 dark:text-slate-500"><?= htmlspecialchars($prettyCreatedAt) ?></span>
                                </div>
                            </div>

                            <?php elseif ($isBookingApproved): ?>
                            <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-emerald-500/25 dark:border-emerald-500/20 bg-white dark:bg-slate-800/90">
                                <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 px-4 py-3 flex items-center gap-2.5">
                                    <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-white text-[18px]">check_circle</span>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-white/70">Decision</div>
                                        <div class="text-sm font-extrabold text-white">Booking Approved</div>
                                    </div>
                                </div>
                                <div class="px-4 py-3">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-symbols-outlined text-emerald-500 text-[20px]">verified</span>
                                        <span class="text-sm font-bold text-emerald-700 dark:text-emerald-400">Confirmed</span>
                                    </div>
                                    <?php if ($approvedTitle !== ''): ?>
                                        <div class="text-[13px] font-medium text-slate-700 dark:text-slate-200">"<?= htmlspecialchars($approvedTitle) ?>" has been approved for rental.</div>
                                    <?php endif; ?>
                                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px]">info</span>
                                        Coordinate pickup details in this chat.
                                    </div>
                                </div>
                                <div class="px-4 pb-2.5 flex justify-end">
                                    <span class="text-[10px] text-slate-400 dark:text-slate-500"><?= htmlspecialchars($prettyCreatedAt) ?></span>
                                </div>
                            </div>

                            <?php elseif ($isBookingRejected): ?>
                            <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-rose-500/25 dark:border-rose-500/20 bg-white dark:bg-slate-800/90">
                                <div class="bg-gradient-to-r from-rose-500 to-rose-400 px-4 py-3 flex items-center gap-2.5">
                                    <div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-white text-[18px]">cancel</span>
                                    </div>
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-white/70">Decision</div>
                                        <div class="text-sm font-extrabold text-white">Booking Rejected</div>
                                    </div>
                                </div>
                                <div class="px-4 py-3">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-symbols-outlined text-rose-500 text-[20px]">block</span>
                                        <span class="text-sm font-bold text-rose-700 dark:text-rose-400">Not Available</span>
                                    </div>
                                    <?php if ($rejectedTitle !== ''): ?>
                                        <div class="text-[13px] font-medium text-slate-700 dark:text-slate-200">"<?= htmlspecialchars($rejectedTitle) ?>" was not approved this time.</div>
                                    <?php endif; ?>
                                    <div class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[14px]">info</span>
                                        You can browse other listings or message the owner.
                                    </div>
                                </div>
                                <div class="px-4 pb-2.5 flex justify-end">
                                    <span class="text-[10px] text-slate-400 dark:text-slate-500"><?= htmlspecialchars($prettyCreatedAt) ?></span>
                                </div>
                            </div>

                            <?php else: ?>
                            <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 <?= $isMe ? 'bg-primary text-white rounded-br-md' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-bl-md' ?>">
                                <?php if (!$isMe): ?>
                                    <div class="text-xs font-bold text-slate-500 dark:text-slate-400 mb-1"><?= htmlspecialchars((string)$m['from_name']) ?></div>
                                <?php endif; ?>
                                <div class="text-sm whitespace-pre-wrap break-words"><?= nl2br(htmlspecialchars($rawBody)) ?></div>
                                <div class="text-[10px] <?= $isMe ? 'text-white/80' : 'text-slate-400' ?> mt-2"><?= htmlspecialchars($prettyCreatedAt) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($other_user_id): ?>
                <div class="border-t border-slate-200/70 dark:border-slate-800 p-4 bg-white dark:bg-slate-900/50">
                    <form id="inbox-send-form" method="post" action="messages/send" class="flex gap-3">
                        <input type="hidden" name="listing_id" value="<?= htmlspecialchars($listingId) ?>"/>
                        <input type="hidden" name="to_user_id" value="<?= htmlspecialchars($other_user_id) ?>"/>
                        <textarea name="body" rows="2" required data-i18n-placeholder="inbox_type_message" placeholder="Type your message…" class="flex-1 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-4 py-3 text-sm resize-none focus:ring-2 focus:ring-primary focus:border-primary"></textarea>
                        <button type="submit" class="shrink-0 px-6 py-3 rounded-2xl bg-primary text-white font-bold hover:opacity-95 transition-opacity flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px]">send</span>
                            <span data-i18n="inbox_send">Send</span>
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php elseif (!$conversations): ?>
        <div class="rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-8">
            <div class="flex items-start gap-4">
                <div class="h-12 w-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined">mark_email_unread</span>
                </div>
                <div>
                    <h3 class="text-xl font-black" data-i18n="inbox_no_conversations">No conversations yet</h3>
                    <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm" data-i18n="inbox_no_conversations_body">When someone messages you from a listing (or you message a host), you’ll see the chat here.</p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="list-your-gear" class="px-5 py-3 rounded-2xl bg-primary text-white font-black" data-i18n="nav_list_gear">List gear</a>
                        <a href="search" class="px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 font-bold hover:border-primary transition-colors" data-i18n="inbox_browse_marketplace">Browse marketplace</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php
        $statusConfig = [
            'approved' => ['icon' => 'check_circle', 'label' => 'Approved', 'bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-500/20'],
            'rejected' => ['icon' => 'cancel', 'label' => 'Rejected', 'bg' => 'bg-rose-500/10', 'text' => 'text-rose-600 dark:text-rose-400', 'border' => 'border-rose-500/20'],
            'pending'  => ['icon' => 'schedule', 'label' => 'Pending', 'bg' => 'bg-amber-500/10', 'text' => 'text-amber-600 dark:text-amber-400', 'border' => 'border-amber-500/20'],
            'chat'     => ['icon' => 'chat_bubble', 'label' => 'Chat', 'bg' => 'bg-slate-500/10', 'text' => 'text-slate-500 dark:text-slate-400', 'border' => 'border-slate-500/15'],
        ];
        ?>
        <div class="space-y-3">
            <?php foreach ($conversations as $c):
                $bookingStatus = (string)($c['booking_status'] ?? 'chat');
                $sc = $statusConfig[$bookingStatus] ?? $statusConfig['chat'];
                $msgCount = (int)($c['msg_count'] ?? 0);
                $rawLastAt = (string)($c['last_at'] ?? '');
                $prettyLastAt = $rawLastAt;
                try {
                    if ($rawLastAt !== '') {
                        $dt = new DateTimeImmutable($rawLastAt);
                        $today = (new DateTimeImmutable('now'))->format('Y-m-d');
                        $prettyLastAt = $dt->format('Y-m-d') === $today
                            ? $dt->format('H:i')
                            : $dt->format('d M, H:i');
                    }
                } catch (Throwable $e) {}

                $lastBody = (string)($c['last_body'] ?? '');
                $lastBodyDisplay = str_starts_with($lastBody, 'Booking request:')
                    ? 'Booking request sent'
                    : (str_starts_with($lastBody, 'Booking approved') ? 'Booking approved'
                    : (str_starts_with($lastBody, 'Booking rejected') ? 'Booking rejected'
                    : $lastBody));
            ?>
                <a class="group block rounded-2xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur hover:border-primary hover:shadow-xl hover:shadow-black/5 transition-all overflow-hidden"
                   href="inbox?listing=<?= urlencode((string)$c['listing_id']) ?>">
                    <div class="flex items-stretch">
                        <div class="w-1.5 shrink-0 <?= $sc['bg'] ?>"></div>
                        <div class="flex-1 p-4 sm:p-5 flex items-start gap-4 min-w-0">
                            <div class="h-10 w-10 rounded-xl <?= $sc['bg'] ?> <?= $sc['text'] ?> flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-xl"><?= $sc['icon'] ?></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-bold text-sm text-slate-900 dark:text-slate-100 truncate"><?= htmlspecialchars((string)($c['listing_title'] ?? '')) ?></span>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $sc['bg'] ?> <?= $sc['text'] ?> border <?= $sc['border'] ?>">
                                        <?= $sc['label'] ?>
                                    </span>
                                </div>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                    <?php if ($is_admin && isset($c['renter_name']) && isset($c['owner_name'])): ?>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">shopping_bag</span>
                                            <?= htmlspecialchars((string)$c['renter_name']) ?>
                                        </span>
                                        <span class="material-symbols-outlined text-[12px] text-slate-300 dark:text-slate-600">arrow_forward</span>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">storefront</span>
                                            <?= htmlspecialchars((string)$c['owner_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">person</span>
                                            <?= htmlspecialchars((string)($c['other_user_name'] ?? '')) ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-slate-300 dark:text-slate-700">·</span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">forum</span>
                                        <?= $msgCount ?> msg<?= $msgCount !== 1 ? 's' : '' ?>
                                    </span>
                                </div>
                                <div class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-snug line-clamp-1">
                                    <?= htmlspecialchars($lastBodyDisplay) ?>
                                </div>
                            </div>
                            <div class="shrink-0 text-right flex flex-col items-end gap-2">
                                <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500 whitespace-nowrap"><?= htmlspecialchars($prettyLastAt) ?></span>
                                <span class="inline-flex items-center gap-1 text-primary font-bold text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                    Open <span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
    <script>
        (function() {
            var threadEl = document.getElementById('inbox-thread');
            var sendForm = document.getElementById('inbox-send-form');
            if (!threadEl || !sendForm) return;

            var myId = <?= json_encode($my_id) ?>;
            var listingId = threadEl.getAttribute('data-listing-id') || '';

            function escapeHtml(s) {
                return String(s)
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            function formatBody(body) {
                // Keep newlines as <br>, like nl2br() in PHP.
                return escapeHtml(body).replaceAll(/\r?\n/g, '<br />');
            }

            function isBookingRequest(body) {
                return String(body || '').startsWith('Booking request:');
            }
            function isBookingApproved(body) {
                return String(body || '').startsWith('Booking approved');
            }
            function isBookingRejected(body) {
                return String(body || '').startsWith('Booking rejected');
            }

            function bookingRequestText(body) {
                var s = String(body || '');
                if (!s.startsWith('Booking request:')) return s;
                return s.slice('Booking request:'.length).trim();
            }

            function extractTitle(body, prefix) {
                var m = String(body || '').match(new RegExp(prefix + ' for "(.+?)"'));
                return m ? m[1] : '';
            }

            function formatTime(ts) {
                var s = String(ts || '');
                var m = s.match(/^(\d{4}-\d{2}-\d{2})[ T](\d{2}:\d{2})/);
                if (m) return m[1] + ' ' + m[2];
                return s;
            }

            function scrollToBottom() {
                threadEl.scrollTop = threadEl.scrollHeight;
            }

            function isUserNearBottom() {
                // If the user is reading older messages, don't yank the scroll position.
                var distanceFromBottom = threadEl.scrollHeight - (threadEl.scrollTop + threadEl.clientHeight);
                return distanceFromBottom < 120;
            }

            var lastCreatedAt = threadEl.getAttribute('data-last-created-at') || '';

            function updateLastCreatedAt(newVal) {
                lastCreatedAt = newVal;
                threadEl.setAttribute('data-last-created-at', newVal);
            }

            // Used to avoid duplicates when polling uses timestamp >= since_at.
            var existingMessageIds = new Set();
            threadEl.querySelectorAll('[data-message-id]').forEach(function(el) {
                var id = el.getAttribute('data-message-id');
                if (id) existingMessageIds.add(String(id));
            });

            var pollInFlight = false;
            async function pollOnce() {
                if (!listingId) return;
                if (pollInFlight) return;
                pollInFlight = true;

                try {
                    var url = 'inbox/poll?listing=' + encodeURIComponent(listingId);
                    if (lastCreatedAt) {
                        url += '&since_at=' + encodeURIComponent(lastCreatedAt);
                    }

                    var res = await fetch(url, {
                        method: 'GET',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;

                    var data = await res.json();
                    if (!data || !data.success) return;
                    if (!data.messages || data.messages.length === 0) return;

                    var noMessages = threadEl.querySelector('[data-i18n="inbox_no_messages"]');
                    if (noMessages) noMessages.remove();

                    data.messages.forEach(function(m) {
                        if (m.id && existingMessageIds.has(String(m.id))) {
                            return;
                        }
                        var isMe = myId && String(m.from_user_id) === String(myId);

                        var wrapper = document.createElement('div');
                        wrapper.className = 'flex ' + (isMe ? 'justify-end' : 'justify-start');
                        wrapper.setAttribute('data-message-created-at', m.created_at || '');
                        if (m.id) {
                            wrapper.setAttribute('data-message-id', String(m.id));
                        }

                        var rawBody = m.body || '';
                        var _isBookingReq = isBookingRequest(rawBody);
                        var _isApproved = isBookingApproved(rawBody);
                        var _isRejected = isBookingRejected(rawBody);
                        var bubble = document.createElement('div');
                        var timeStr = escapeHtml(formatTime(m.created_at || ''));

                        if (_isBookingReq) {
                            bubble.className = 'max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-primary/25 dark:border-primary/20 bg-white dark:bg-slate-800/90';
                            bubble.innerHTML =
                                '<div class="bg-gradient-to-r from-primary to-blue-500 px-4 py-3 flex items-center gap-2.5">' +
                                    '<div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[18px]">event_available</span></div>' +
                                    '<div><div class="text-[10px] font-bold uppercase tracking-widest text-white/70">New</div><div class="text-sm font-extrabold text-white">Booking Request</div></div>' +
                                '</div>' +
                                '<div class="px-4 py-3">' +
                                    (!isMe ? '<div class="flex items-center gap-1.5 mb-2"><span class="material-symbols-outlined text-[14px] text-slate-400">person</span><span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500">' + escapeHtml(m.from_name || '') + '</span></div>' : '') +
                                    '<div class="text-[13px] font-medium leading-relaxed whitespace-pre-wrap break-words text-slate-700 dark:text-slate-200">' + formatBody(bookingRequestText(rawBody)) + '</div>' +
                                '</div>' +
                                '<div class="px-4 pb-2.5 flex justify-end"><span class="text-[10px] text-slate-400 dark:text-slate-500">' + timeStr + '</span></div>';

                        } else if (_isApproved) {
                            var aTitle = extractTitle(rawBody, 'Booking approved');
                            bubble.className = 'max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-emerald-500/25 dark:border-emerald-500/20 bg-white dark:bg-slate-800/90';
                            bubble.innerHTML =
                                '<div class="bg-gradient-to-r from-emerald-500 to-emerald-400 px-4 py-3 flex items-center gap-2.5">' +
                                    '<div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[18px]">check_circle</span></div>' +
                                    '<div><div class="text-[10px] font-bold uppercase tracking-widest text-white/70">Decision</div><div class="text-sm font-extrabold text-white">Booking Approved</div></div>' +
                                '</div>' +
                                '<div class="px-4 py-3">' +
                                    '<div class="flex items-center gap-2 mb-2"><span class="material-symbols-outlined text-emerald-500 text-[20px]">verified</span><span class="text-sm font-bold text-emerald-700 dark:text-emerald-400">Confirmed</span></div>' +
                                    (aTitle ? '<div class="text-[13px] font-medium text-slate-700 dark:text-slate-200">&ldquo;' + escapeHtml(aTitle) + '&rdquo; has been approved for rental.</div>' : '') +
                                    '<div class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">info</span>Coordinate pickup details in this chat.</div>' +
                                '</div>' +
                                '<div class="px-4 pb-2.5 flex justify-end"><span class="text-[10px] text-slate-400 dark:text-slate-500">' + timeStr + '</span></div>';

                        } else if (_isRejected) {
                            var rTitle = extractTitle(rawBody, 'Booking rejected');
                            bubble.className = 'max-w-[85%] sm:max-w-[75%] rounded-2xl overflow-hidden shadow-md border border-rose-500/25 dark:border-rose-500/20 bg-white dark:bg-slate-800/90';
                            bubble.innerHTML =
                                '<div class="bg-gradient-to-r from-rose-500 to-rose-400 px-4 py-3 flex items-center gap-2.5">' +
                                    '<div class="h-8 w-8 rounded-full bg-white/20 flex items-center justify-center"><span class="material-symbols-outlined text-white text-[18px]">cancel</span></div>' +
                                    '<div><div class="text-[10px] font-bold uppercase tracking-widest text-white/70">Decision</div><div class="text-sm font-extrabold text-white">Booking Rejected</div></div>' +
                                '</div>' +
                                '<div class="px-4 py-3">' +
                                    '<div class="flex items-center gap-2 mb-2"><span class="material-symbols-outlined text-rose-500 text-[20px]">block</span><span class="text-sm font-bold text-rose-700 dark:text-rose-400">Not Available</span></div>' +
                                    (rTitle ? '<div class="text-[13px] font-medium text-slate-700 dark:text-slate-200">&ldquo;' + escapeHtml(rTitle) + '&rdquo; was not approved this time.</div>' : '') +
                                    '<div class="mt-2 text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">info</span>You can browse other listings or message the owner.</div>' +
                                '</div>' +
                                '<div class="px-4 pb-2.5 flex justify-end"><span class="text-[10px] text-slate-400 dark:text-slate-500">' + timeStr + '</span></div>';

                        } else {
                            bubble.className = 'max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 ' +
                                (isMe
                                    ? 'bg-primary text-white rounded-br-md'
                                    : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-bl-md');

                            if (!isMe) {
                                var fromName = document.createElement('div');
                                fromName.className = 'text-xs font-bold text-slate-500 dark:text-slate-400 mb-1';
                                fromName.textContent = m.from_name || '';
                                bubble.appendChild(fromName);
                            }

                            var body = document.createElement('div');
                            body.className = 'text-sm whitespace-pre-wrap break-words';
                            body.innerHTML = formatBody(rawBody);
                            bubble.appendChild(body);

                            var time = document.createElement('div');
                            time.className = 'text-[10px] ' + (isMe ? 'text-white/80' : 'text-slate-400') + ' mt-2';
                            time.textContent = formatTime(m.created_at || '');
                            bubble.appendChild(time);
                        }

                        wrapper.appendChild(bubble);
                        threadEl.appendChild(wrapper);

                        if (m.id) {
                            existingMessageIds.add(String(m.id));
                        }
                    });

                    var last = data.messages[data.messages.length - 1];
                    if (last && last.created_at) {
                        updateLastCreatedAt(last.created_at);
                    }
                    if (isUserNearBottom()) {
                        scrollToBottom();
                    }
                } finally {
                    pollInFlight = false;
                }
            }

            // Send message without page reload.
            sendForm.addEventListener('submit', function(ev) {
                ev.preventDefault();

                var button = sendForm.querySelector('button[type="submit"]');
                if (button) button.disabled = true;

                var formData = new FormData(sendForm);
                fetch(sendForm.getAttribute('action'), {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                })
                    .then(function(r) { return r.json().catch(function() { return null; }); })
                    .then(function() {
                        var textarea = sendForm.querySelector('textarea[name="body"]');
                        if (textarea) textarea.value = '';
                        // Poll in background: don't block UI re-enable.
                        pollOnce();
                    })
                    .catch(function() {
                        // Keep UX simple.
                    })
                    .finally(function() {
                        if (button) button.disabled = false;
                    });
            });

            // Always open the chat at the latest message.
            // Double call (immediate + next frame) avoids layout timing edge-cases.
            scrollToBottom();
            requestAnimationFrame(scrollToBottom);

            // Initial load + then poll every 1 second.
            pollOnce();
            setInterval(pollOnce, 1000);
        })();
    </script>
</body></html>
