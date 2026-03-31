<?php
declare(strict_types=1);

// Configurable inputs:
// - $header_title (string|null)
// - $header_show_search (bool)
// - $header_search_action (string)
// - $header_search_value (string)
// - $header_active (string) one of: '', 'home','search','map','list'

$header_title = $header_title ?? null;
$header_title_i18n_key = (string)($header_title_i18n_key ?? '');
$header_show_search = (bool)($header_show_search ?? false);
$header_search_action = (string)($header_search_action ?? 'search');
$header_search_value = (string)($header_search_value ?? '');
$header_active = (string)($header_active ?? '');

$logged_in = function_exists('auth_user_id') && auth_user_id() !== null;
$can_use_profile = $logged_in;

function header_link_classes(string $active, string $key): string
{
    // Keep translated labels on one line to avoid sticky header layout shift.
    $base = 'text-sm font-semibold transition-colors whitespace-nowrap';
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
      <div class="bg-slate-900 dark:bg-slate-100 p-2 rounded-full shadow-sm">
        <img src="logo.php" alt="Gear2Go" class="h-7 w-7 object-contain"/>
      </div>
      <div class="leading-tight">
        <div class="text-xl font-extrabold tracking-tight">Gear2Go</div>
        <?php if ($header_title): ?>
          <div class="text-xs font-semibold text-slate-500 dark:text-slate-400">
            <?php if ($header_title_i18n_key !== ''): ?>
              <span data-i18n="<?= htmlspecialchars($header_title_i18n_key) ?>"><?= htmlspecialchars($header_title) ?></span>
            <?php else: ?>
              <?= htmlspecialchars($header_title) ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </a>

    <?php if ($header_show_search): ?>
      <div class="flex-1 max-w-2xl hidden md:block">
        <form class="relative group" action="<?= htmlspecialchars($header_search_action) ?>" method="get">
          <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
          <input name="q" value="<?= htmlspecialchars($header_search_value) ?>" class="w-full bg-slate-100 dark:bg-slate-900 border-none rounded-full py-3 pl-12 pr-4 focus:ring-2 focus:ring-primary text-sm transition-all" data-i18n-placeholder="search_placeholder" placeholder="Search for surfboards, bikes, skis..." type="text"/>
        </form>
      </div>
    <?php endif; ?>

    <nav class="hidden lg:flex items-center gap-6">
      <a class="<?= header_link_classes($header_active, 'home') ?>" href="" data-i18n="nav_home">Home</a>
      <a class="<?= header_link_classes($header_active, 'search') ?>" href="search" data-i18n="nav_browse">Browse</a>
      <a class="<?= header_link_classes($header_active, 'map') ?>" href="map" data-i18n="nav_map">Map</a>
      <a class="<?= header_link_classes($header_active, 'list') ?>" href="list-your-gear" data-i18n="nav_list_gear">List gear</a>
    </nav>

    <div class="flex items-center gap-3 shrink-0">
      <div id="g2g-lang-toggle" class="flex rounded-full overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 p-0.5 shadow-inner" title="Language / Taal">
        <button type="button" data-lang-option="en" class="px-3 py-1.5 text-xs font-bold rounded-full transition-colors bg-primary text-white dark:bg-primary dark:text-white">EN</button>
        <button type="button" data-lang-option="nl" class="px-3 py-1.5 text-xs font-bold rounded-full transition-colors bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300 hover:opacity-90">NL</button>
      </div>
      <?php if ($logged_in): ?>
        <a href="profile" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors whitespace-nowrap" data-i18n="nav_profile">Profile</a>
        <a href="inbox" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors whitespace-nowrap" data-i18n="nav_inbox">Inbox</a>
        <a href="logout" class="px-4 py-2 text-sm font-semibold bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-full hover:opacity-90 transition-opacity whitespace-nowrap" data-i18n="nav_logout">Logout</a>
      <?php else: ?>
        <a href="login" class="px-4 py-2 text-sm font-semibold border border-slate-200 dark:border-slate-800 rounded-full hover:bg-slate-100 dark:hover:bg-slate-900 transition-colors whitespace-nowrap" data-i18n="nav_login">Login</a>
        <a href="login" class="px-4 py-2 text-sm font-semibold bg-slate-900 dark:bg-slate-100 text-white dark:text-black rounded-full hover:opacity-90 transition-opacity whitespace-nowrap" data-i18n="nav_register">Register</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<?php
// Dev-only connection badge (bottom-left) to quickly spot Supabase/DB issues.
// Intentionally avoids printing secrets (passwords / full DSNs).
$g2gEnv = (string)($config['env'] ?? 'prod');
if ($g2gEnv === 'dev') {
    $g2gDbOk = false;
    $g2gDbErr = '';
    try {
        if (function_exists('db_connect')) {
            $g2gPdo = db_connect($config);
            $g2gPdo->query('select 1');
            $g2gDbOk = true;
        } else {
            $g2gDbErr = 'db_connect() not available';
        }
    } catch (Throwable $e) {
        $g2gDbErr = $e->getMessage();
    }

    $g2gHost = (string)($config['db']['host'] ?? '');
    $g2gDb = (string)($config['db']['name'] ?? '');
    $g2gUser = (string)($config['db']['user'] ?? '');
    $g2gEnvPath = (string)($config['debug']['env_path'] ?? '');

    $g2gTitle = $g2gDbOk
        ? ("DB connected\nhost={$g2gHost}\ndb={$g2gDb}\nuser={$g2gUser}\n.env={$g2gEnvPath}")
        : ("DB error\n{$g2gDbErr}\n\nhost={$g2gHost}\ndb={$g2gDb}\nuser={$g2gUser}\n.env={$g2gEnvPath}");
    ?>
    <div
      id="g2g-dev-db-badge"
      title="<?= htmlspecialchars($g2gTitle) ?>"
      style="
        position: fixed;
        left: 12px;
        bottom: 12px;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        border-radius: 9999px;
        border: 1px solid rgba(148,163,184,.35);
        background: rgba(2,6,23,.65);
        color: #e2e8f0;
        font: 600 12px/1.2 system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        box-shadow: 0 10px 20px rgba(0,0,0,.22);
        backdrop-filter: blur(10px);
      "
    >
      <span
        aria-hidden="true"
        style="
          width: 10px;
          height: 10px;
          border-radius: 9999px;
          background: <?= $g2gDbOk ? '#22c55e' : '#ef4444' ?>;
          box-shadow: 0 0 0 3px rgba(255,255,255,.08);
        "
      ></span>
      <span><?= $g2gDbOk ? 'DB ok' : 'DB error' ?></span>
    </div>
<?php } ?>
<?php
$g2gI18nPath = __DIR__ . '/../../../public/assets/js/i18n.js';
$g2gI18nV = is_file($g2gI18nPath) ? (string) filemtime($g2gI18nPath) : '1';
?>
<script src="assets/js/i18n.js?v=<?= htmlspecialchars($g2gI18nV, ENT_QUOTES) ?>"></script>

