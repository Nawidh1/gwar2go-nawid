<?php
declare(strict_types=1);

// Configurable inputs:
// - $header_title (string|null)
// - $header_show_search (bool)
// - $header_search_action (string)
// - $header_search_value (string)
// - $header_active (string) one of: '', 'home','search','map','list'

$header_title = $header_title ?? null;
$header_show_search = (bool)($header_show_search ?? false);
$header_search_action = (string)($header_search_action ?? 'search');
$header_search_value = (string)($header_search_value ?? '');
$header_active = (string)($header_active ?? '');

$logged_in = function_exists('auth_user_id') && auth_user_id() !== null;

function header_link_classes(string $active, string $key): string
{
    $base = 'text-sm font-semibold transition-colors';
    if ($active === $key) {
        return $base . ' text-primary';
    }
    return $base . ' text-slate-600 hover:text-primary dark:text-slate-300';
}
?>

<!-- Ensure Material Symbols load on every page that uses the header -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"/>
<style>
  .material-symbols-outlined{
    font-family: "Material Symbols Outlined";
    font-weight: 400;
    font-style: normal;
    font-size: 24px;
    line-height: 1;
    letter-spacing: normal;
    text-transform: none;
    display: inline-block;
    white-space: nowrap;
    word-wrap: normal;
    direction: ltr;
    -webkit-font-feature-settings: "liga";
    -webkit-font-smoothing: antialiased;
    font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
  }
</style>

<header class="sticky top-0 z-50 w-full border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md">
  <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-6">
    <a href="" class="flex items-center gap-3 shrink-0">
      <div class="bg-slate-900 dark:bg-slate-100 p-2 rounded-xl shadow-sm">
        <img src="assets/img/uploads/image.png" alt="Gear2Go" class="h-7 w-7 object-contain"/>
      </div>
      <div class="leading-tight">
        <div class="text-xl font-extrabold tracking-tight">Gear2Go</div>
        <?php if ($header_title): ?>
          <div class="text-xs font-semibold text-slate-500 dark:text-slate-400"><?= htmlspecialchars($header_title) ?></div>
        <?php endif; ?>
      </div>
    </a>

    <?php if ($header_show_search): ?>
      <div class="flex-1 max-w-2xl hidden md:block">
        <form class="relative group" action="<?= htmlspecialchars($header_search_action) ?>" method="get">
          <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
          <input name="q" value="<?= htmlspecialchars($header_search_value) ?>" class="w-full bg-slate-100 dark:bg-slate-900 border-none rounded-full py-3 pl-12 pr-4 focus:ring-2 focus:ring-primary text-sm transition-all" placeholder="Search for surfboards, bikes, skis..." type="text"/>
        </form>
      </div>
    <?php endif; ?>

    <nav class="hidden lg:flex items-center gap-6">
      <a class="<?= header_link_classes($header_active, 'home') ?>" href="">Home</a>
      <a class="<?= header_link_classes($header_active, 'search') ?>" href="search">Browse</a>
      <a class="<?= header_link_classes($header_active, 'map') ?>" href="map">Map</a>
      <a class="<?= header_link_classes($header_active, 'list') ?>" href="list-your-gear">List gear</a>
    </nav>

    <div class="flex items-center gap-3 shrink-0">
      <?php if ($logged_in): ?>
        <a href="profile" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">Profile</a>
        <a href="inbox" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">Inbox</a>
        <a href="logout" class="px-4 py-2 text-sm font-semibold bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-full hover:opacity-90 transition-opacity">Logout</a>
      <?php else: ?>
        <a href="login" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors">Login</a>
        <a href="login" class="px-4 py-2 text-sm font-semibold bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-full hover:opacity-90 transition-opacity">Register</a>
      <?php endif; ?>
    </div>
  </div>
</header>

