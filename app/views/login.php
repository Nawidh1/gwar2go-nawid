<?php
declare(strict_types=1);
$flash = flash_get();
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
    <base href="<?= htmlspecialchars(g2g_base_url()) ?>"/>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login & Register | Gear2Go</title>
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
        .auth-bg {
            background-image:
                linear-gradient(to top, rgba(6, 23, 52, 0.78), rgba(6, 23, 52, 0.25)),
                url('https://images.unsplash.com/photo-1517649763962-0c623066013b?w=1200');
            background-size: cover;
            background-position: center;
        }
        /* Tab switch animation */
        .tab-bar { position: relative; }
        .tab-indicator {
            position: absolute; top: 4px; bottom: 4px;
            width: calc(50% - 4px); left: 4px;
            background: #137fec; border-radius: 0.75rem;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            z-index: 0;
        }
        .tab-indicator.right { transform: translateX(calc(100% + 4px)); }
        .tab-bar button { position: relative; z-index: 1; transition: color .25s ease; }
        .auth-panel {
            transition: opacity .3s ease, transform .3s ease;
        }
        .auth-panel.panel-out {
            opacity: 0; transform: translateX(-16px);
            position: absolute; pointer-events: none;
        }
        .auth-panel.panel-in {
            opacity: 1; transform: translateX(0);
        }
        .auth-panel.panel-out-right {
            opacity: 0; transform: translateX(16px);
            position: absolute; pointer-events: none;
        }
        .auth-panels { position: relative; min-height: 0; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex flex-col">
<?php
$header_title = null;
$header_show_search = true;
$header_search_action = 'search';
$header_search_value = '';
$header_active = '';
require __DIR__ . '/partials/header.php';
?>

<main class="flex-1 p-4 md:p-8">
    <div class="w-full max-w-7xl mx-auto rounded-3xl overflow-hidden border border-slate-200/70 dark:border-slate-800 bg-white/80 dark:bg-slate-950/60 backdrop-blur shadow-2xl shadow-black/10 min-h-[calc(100vh-9rem)]">
        <div class="grid lg:grid-cols-2 min-h-[calc(100vh-9rem)]">
            <section class="auth-bg hidden lg:flex flex-col justify-end p-10">
                <div class="max-w-md">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-white text-xs font-bold tracking-wider uppercase mb-5">
                        <span class="material-symbols-outlined text-[16px]">bolt</span>
                        Gear2Go Marketplace
                    </div>
                    <h1 class="text-5xl leading-tight font-black text-white" data-i18n="auth_hero_title">Access premium gear without the premium price.</h1>
                    <p class="text-white/85 mt-5 text-lg" data-i18n="auth_hero_subtitle">Join thousands of outdoor enthusiasts who share and rent quality equipment.</p>
                    <div class="mt-8 inline-flex items-center gap-3 bg-black/30 border border-white/20 rounded-2xl px-4 py-3 text-white">
                        <span class="material-symbols-outlined">verified</span>
                        <div>
                            <div class="font-bold text-sm" data-i18n="auth_rating_title">4.9/5 Rating</div>
                            <div class="text-xs text-white/75" data-i18n="auth_rating_subtitle">from active Gear2Go users</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="p-6 sm:p-8 md:p-10 flex flex-col justify-center bg-slate-50 dark:bg-slate-900/45">
                <?php if ($flash): ?>
                    <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                        <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                        <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
                    </div>
                <?php endif; ?>

                <div class="mb-7">
                    <h2 class="text-4xl font-black tracking-tight" data-i18n="auth_welcome_back">Welcome back</h2>
                    <p class="text-slate-500 dark:text-slate-400 mt-2" data-i18n="auth_welcome_subtitle">Login or create an account to access your gear locker.</p>
                </div>

                <div class="tab-bar grid grid-cols-2 p-1 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 mb-6">
                    <div id="tab-indicator" class="tab-indicator"></div>
                    <button id="tab-login" type="button" class="rounded-xl py-2.5 text-sm font-bold text-white" data-i18n="nav_login">Login</button>
                    <button id="tab-register" type="button" class="rounded-xl py-2.5 text-sm font-bold text-slate-500 dark:text-slate-300" data-i18n="nav_register">Register</button>
                </div>

                <div class="auth-panels">
                <div id="panel-login" class="auth-panel panel-in">
                    <form class="space-y-4" method="post" action="auth/login">
                        <?= csrf_input() ?>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold block px-1" data-i18n="auth_email">Email address</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">mail</span>
                                <input name="email" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="email" data-i18n-placeholder="auth_email_placeholder" placeholder="name@example.com" required/>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold block px-1" data-i18n="auth_password">Password</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">lock</span>
                                <input name="password" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="password" required/>
                            </div>
                        </div>
                        <button class="w-full bg-primary text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all" type="submit" data-i18n="auth_sign_in">Sign In</button>
                    </form>
                </div>

                <div id="panel-register" class="auth-panel panel-out-right">
                    <form class="space-y-4" method="post" action="auth/register">
                        <?= csrf_input() ?>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold block px-1" data-i18n="auth_display_name">Display name</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">person</span>
                                <input name="display_name" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="text" data-i18n-placeholder="auth_display_name_placeholder" placeholder="Your name"/>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold block px-1" data-i18n="auth_email">Email address</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">mail</span>
                                <input name="email" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="email" data-i18n-placeholder="auth_email_placeholder" placeholder="name@example.com" required/>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-semibold block px-1" data-i18n="auth_password">Password</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">lock</span>
                                <input name="password" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="password" minlength="8" required/>
                            </div>
                        </div>
                        <button class="w-full bg-slate-900 dark:bg-slate-100 text-white dark:text-black font-bold py-3 rounded-xl hover:opacity-90 transition-all" type="submit" data-i18n="auth_create_account">Create Account</button>
                        <p class="text-xs text-slate-500 dark:text-slate-400" data-i18n="auth_email_confirmation_required">Email confirmation is required after registration.</p>
                    </form>
                </div>
                </div>

                <div class="mt-7 grid grid-cols-2 gap-3">
                    <a href="" class="text-center py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 font-bold" data-i18n="auth_back_home">Back home</a>
                    <a href="search" class="text-center py-3 rounded-xl bg-primary text-white font-bold" data-i18n="auth_browse_gear">Browse gear</a>
                </div>
            </section>
        </div>
    </div>
</main>
<script>
(function() {
    var tabLogin = document.getElementById('tab-login');
    var tabRegister = document.getElementById('tab-register');
    var panelLogin = document.getElementById('panel-login');
    var panelRegister = document.getElementById('panel-register');
    var indicator = document.getElementById('tab-indicator');
    if (!tabLogin || !tabRegister || !panelLogin || !panelRegister || !indicator) return;

    var current = 'login';

    function setTab(mode) {
        if (mode === current) return;
        var isLogin = mode === 'login';
        current = mode;

        indicator.classList.toggle('right', !isLogin);

        tabLogin.className = 'rounded-xl py-2.5 text-sm font-bold ' + (isLogin ? 'text-white' : 'text-slate-500 dark:text-slate-300');
        tabRegister.className = 'rounded-xl py-2.5 text-sm font-bold ' + (!isLogin ? 'text-white' : 'text-slate-500 dark:text-slate-300');

        var show = isLogin ? panelLogin : panelRegister;
        var hide = isLogin ? panelRegister : panelLogin;

        hide.className = 'auth-panel ' + (isLogin ? 'panel-out-right' : 'panel-out');
        show.className = 'auth-panel panel-in';
    }

    tabLogin.addEventListener('click', function() { setTab('login'); });
    tabRegister.addEventListener('click', function() { setTab('register'); });
})();
</script>
</body></html>

