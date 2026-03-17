<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html class="dark" lang="en"><head>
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
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: { "display": ["Lexend", "sans-serif"] },
                    borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>body{font-family:'Lexend',sans-serif}</style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen flex flex-col">
<header class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-6 md:px-20 py-4 bg-background-light dark:bg-background-dark sticky top-0 z-50">
    <a href="/" class="flex items-center gap-3">
        <div class="text-primary">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                <path clip-rule="evenodd" d="M47.2426 24L24 47.2426L0.757355 24L24 0.757355L47.2426 24ZM12.2426 21H35.7574L24 9.24264L12.2426 21Z" fill="currentColor" fill-rule="evenodd"></path>
            </svg>
        </div>
        <h1 class="text-xl font-bold tracking-tight">Gear2Go</h1>
    </a>
    <nav class="hidden md:flex items-center gap-8">
        <a class="text-sm font-medium hover:text-primary transition-colors" href="/">Rent Gear</a>
        <a class="text-sm font-medium hover:text-primary transition-colors" href="/map">About</a>
        <a class="text-sm font-bold text-primary px-4 py-2 bg-primary/10 rounded-lg hover:bg-primary/20 transition-colors" href="/list-your-gear">Become a Lender</a>
    </nav>
</header>

<main class="flex-1 flex items-center justify-center p-6 md:p-12">
    <div class="w-full max-w-md">
        <?php $flash = flash_get(); ?>
        <?php if ($flash): ?>
            <div class="mb-6 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 px-4 py-3 text-sm">
                <span class="font-semibold"><?= htmlspecialchars((string)($flash['type'] ?? 'info')) ?></span>
                <span class="ml-2"><?= htmlspecialchars((string)($flash['message'] ?? '')) ?></span>
            </div>
        <?php endif; ?>

        <div class="mb-8">
            <h2 class="text-3xl font-black mb-2 tracking-tight">Login</h2>
            <p class="text-slate-500 dark:text-slate-400">Use your email & password.</p>
        </div>

        <form class="space-y-4" method="post" action="/auth/login">
            <div class="space-y-2">
                <label class="text-sm font-semibold block px-1">Email</label>
                <input name="email" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="email" required/>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold block px-1">Password</label>
                <input name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="password" required/>
            </div>
            <button class="w-full bg-primary text-white font-bold py-3 rounded-xl shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all" type="submit">Sign In</button>
        </form>

        <div class="my-10 border-t border-slate-200 dark:border-slate-800"></div>

        <div class="mb-4">
            <h3 class="text-xl font-black mb-1 tracking-tight">Register</h3>
            <p class="text-slate-500 dark:text-slate-400 text-sm">Create an account (email confirmation required).</p>
        </div>

        <form class="space-y-4" method="post" action="/auth/register">
            <div class="space-y-2">
                <label class="text-sm font-semibold block px-1">Display name</label>
                <input name="display_name" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="text" placeholder="Your name"/>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold block px-1">Email</label>
                <input name="email" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="email" required/>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-semibold block px-1">Password</label>
                <input name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 focus:ring-2 focus:ring-primary outline-none" type="password" minlength="8" required/>
            </div>
            <button class="w-full bg-slate-900 dark:bg-slate-100 text-white dark:text-black font-bold py-3 rounded-xl hover:opacity-90 transition-all" type="submit">Create Account</button>
        </form>

        <div class="mt-8 flex gap-3">
            <a href="/" class="flex-1 text-center py-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 font-bold">Back Home</a>
            <a href="/search" class="flex-1 text-center py-3 rounded-xl bg-primary text-white font-bold">Browse</a>
        </div>
    </div>
</main>
</body></html>

