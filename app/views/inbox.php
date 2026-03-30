<?php
declare(strict_types=1);

$flash = flash_get();
$conversations = $conversations ?? [];
$conversation_listing = $conversation_listing ?? null;
$thread = $thread ?? null;
$other_user_id = $other_user_id ?? null;
$other_user_name = $other_user_name ?? '';
$my_id = function_exists('auth_user_id') ? (string) auth_user_id() : '';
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
        <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur px-4 py-3 text-sm">
            <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
            <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
        </div>
    <?php endif; ?>

    <header class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-black tracking-tight"><?= $conversation_listing ? '<span data-i18n="inbox_conversation">Conversation</span>' : '<span data-i18n="inbox_inbox">Inbox</span>' ?></h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1">
                <?php if ($conversation_listing): ?>
                    <span data-i18n="inbox_about_prefix">About</span> <strong><?= htmlspecialchars((string)($conversation_listing['title'] ?? '')) ?></strong>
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
                        <div
                            class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?>"
                            data-message-created-at="<?= htmlspecialchars((string)($m['created_at'] ?? '')) ?>"
                            data-message-id="<?= htmlspecialchars((string)($m['id'] ?? '')) ?>"
                        >
                            <div class="max-w-[85%] sm:max-w-[75%] rounded-2xl px-4 py-3 <?= $isMe ? 'bg-primary text-white rounded-br-md' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-bl-md' ?>">
                                <?php if (!$isMe): ?>
                                    <div class="text-xs font-bold text-slate-500 dark:text-slate-400 mb-1"><?= htmlspecialchars((string)$m['from_name']) ?></div>
                                <?php endif; ?>
                                <div class="text-sm whitespace-pre-wrap break-words"><?= nl2br(htmlspecialchars((string)$m['body'])) ?></div>
                                <div class="text-[10px] <?= $isMe ? 'text-white/80' : 'text-slate-400' ?> mt-2"><?= htmlspecialchars((string)($m['created_at'] ?? '')) ?></div>
                            </div>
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
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <?php foreach ($conversations as $c): ?>
                <a class="group block rounded-3xl border border-slate-200/70 dark:border-slate-800 bg-white/70 dark:bg-slate-900/50 backdrop-blur p-5 hover:border-primary hover:shadow-2xl hover:shadow-black/10 transition-all"
                   href="inbox?listing=<?= urlencode((string)$c['listing_id']) ?>">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[16px]">person</span>
                                    <span class="font-bold text-slate-900 dark:text-slate-100"><?= htmlspecialchars((string)($c['other_user_name'] ?? '')) ?></span>
                                </span>
                                <span class="text-slate-300 dark:text-slate-700">·</span>
                                <span class="inline-flex items-center gap-1 min-w-0">
                                    <span class="material-symbols-outlined text-[16px]">inventory_2</span>
                                    <span class="font-semibold truncate"><?= htmlspecialchars((string)($c['listing_title'] ?? '')) ?></span>
                                </span>
                            </div>
                            <div class="mt-3 text-slate-900 dark:text-slate-100 font-semibold leading-snug line-clamp-2">
                                <?= htmlspecialchars((string)($c['last_body'] ?? '')) ?>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <div class="text-xs text-slate-400 whitespace-nowrap"><?= htmlspecialchars((string)($c['last_at'] ?? '')) ?></div>
                            <div class="mt-3 inline-flex items-center gap-1 text-primary font-bold text-sm">
                                <span data-i18n="inbox_open_chat">Open chat</span>
                                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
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

                        var bubble = document.createElement('div');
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
                        body.innerHTML = formatBody(m.body || '');
                        bubble.appendChild(body);

                        var time = document.createElement('div');
                        time.className = 'text-[10px] ' + (isMe ? 'text-white/80' : 'text-slate-400') + ' mt-2';
                        time.textContent = m.created_at || '';
                        bubble.appendChild(time);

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
