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
    $base = 'nav-link relative text-sm font-semibold whitespace-nowrap transition-colors';
    if ($active === $key) {
        return $base . ' text-primary nav-link-active';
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
  /* Nav link hover animation */
  .nav-link::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -4px;
    width: 0;
    height: 2px;
    background: var(--color-primary, #137fec);
    border-radius: 9999px;
    transition: width .25s cubic-bezier(.4,0,.2,1), left .25s cubic-bezier(.4,0,.2,1);
  }
  .nav-link:hover::after,
  .nav-link-active::after {
    width: 100%;
    left: 0;
  }
  .nav-link:hover {
    transform: translateY(-1px);
    transition: color .2s, transform .25s cubic-bezier(.4,0,.2,1);
  }
  /* Mobile drawer: full viewport width — not affected by parent flex or Tailwind JIT */
  #g2g-mobile-menu {
    position: fixed;
    inset: 0;
    z-index: 1000;
    width: 100%;
    height: 100%;
    max-width: none;
    margin: 0;
    box-sizing: border-box;
    overflow: hidden;
    -webkit-overflow-scrolling: touch;
  }
  #g2g-mobile-menu .g2g-mobile-backdrop {
    position: absolute;
    inset: 0;
    z-index: 0;
    width: 100%;
    height: 100%;
    box-sizing: border-box;
  }
  #g2g-mobile-menu .g2g-mobile-sheet {
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    z-index: 10;
    width: 100%;
    max-width: 100%;
    margin: 0;
    box-sizing: border-box;
    padding-left: max(0.75rem, env(safe-area-inset-left, 0px));
    padding-right: max(0.75rem, env(safe-area-inset-right, 0px));
    padding-top: max(0.5rem, env(safe-area-inset-top, 0px));
  }
  #g2g-mobile-menu .g2g-mobile-stack {
    box-sizing: border-box;
    width: 100%;
    max-width: 24rem;
    margin-left: auto;
    margin-right: auto;
  }
</style>

<header class="sticky top-0 z-50 w-full border-b border-slate-200 dark:border-slate-800 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md">
  <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-3 min-w-0">
    <a href="" class="flex items-center gap-3 shrink-0 min-w-0">
      <div class="bg-slate-900 dark:bg-slate-100 p-2 rounded-full shadow-sm">
        <img src="assets/img/logo.png" alt="Gear2Go" class="h-7 w-7 object-contain"/>
      </div>
      <div class="leading-tight min-w-0">
        <div class="text-xl font-extrabold tracking-tight truncate">Gear2Go</div>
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
      <div class="flex-1 max-w-2xl hidden md:block min-w-0">
        <form class="relative group" action="<?= htmlspecialchars($header_search_action) ?>" method="get">
          <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
          <input name="q" value="<?= htmlspecialchars($header_search_value) ?>" class="w-full bg-slate-100 dark:bg-slate-900 border-none rounded-full py-3 pl-12 pr-4 focus:ring-2 focus:ring-primary text-sm transition-all" data-i18n-placeholder="search_placeholder" placeholder="Search for surfboards, bikes, skis..." type="text"/>
        </form>
      </div>
    <?php endif; ?>

    <nav class="hidden lg:flex items-center gap-6 shrink-0" aria-label="Main">
      <a class="<?= header_link_classes($header_active, 'home') ?>" href="" data-i18n="nav_home">Home</a>
      <a class="<?= header_link_classes($header_active, 'search') ?>" href="search" data-i18n="nav_browse">Browse</a>
      <a class="<?= header_link_classes($header_active, 'map') ?>" href="map" data-i18n="nav_map">Map</a>
      <a class="<?= header_link_classes($header_active, 'list') ?>" href="list-your-gear" data-i18n="nav_list_gear">List gear</a>
    </nav>

    <div class="hidden lg:flex items-center gap-3 shrink-0">
      <div class="g2g-lang-toggle flex rounded-full overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 p-0.5 shadow-inner" title="Language / Taal">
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

    <button type="button" id="g2g-nav-toggle" class="lg:hidden inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-900/90 text-slate-900 dark:text-slate-100 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors" aria-expanded="false" aria-controls="g2g-mobile-menu">
      <span class="material-symbols-outlined text-[26px]" id="g2g-nav-toggle-icon" aria-hidden="true">menu</span>
    </button>
  </div>
</header>

<div id="g2g-mobile-menu" class="lg:hidden hidden" aria-hidden="true">
  <div class="g2g-mobile-backdrop bg-slate-900/55 backdrop-blur-md transition-opacity" data-g2g-close-menu tabindex="-1"></div>
  <div class="g2g-mobile-sheet flex min-h-0 flex-col overflow-hidden rounded-b-[1.75rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.35)] border-b border-slate-200/80 dark:border-slate-700/80 bg-gradient-to-b from-white via-white to-slate-50/95 dark:from-background-dark dark:via-background-dark dark:to-slate-950/90 max-h-[min(100vh,100dvh)]" dir="ltr">
    <div class="flex w-full min-w-0 shrink-0 items-center py-4 border-b border-slate-100/90 dark:border-slate-800/80">
      <div class="h-11 w-11 shrink-0" aria-hidden="true"></div>
      <div class="flex min-w-0 flex-1 items-center justify-center px-1">
        <span class="text-center text-xl font-black tracking-tight text-slate-900 dark:text-white" data-i18n="nav_menu_title">Menu</span>
      </div>
      <div class="flex h-11 w-11 shrink-0 items-center justify-center">
        <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full text-slate-500 transition-all hover:bg-slate-100 hover:text-slate-900 active:scale-95 dark:text-slate-400 dark:hover:bg-slate-800/90 dark:hover:text-white" data-g2g-close-menu data-i18n-aria-label="nav_close_menu" aria-label="Close menu">
          <span class="material-symbols-outlined text-[26px]" aria-hidden="true">close</span>
        </button>
      </div>
    </div>
    <div class="min-h-0 w-full flex-1 overflow-y-auto overscroll-contain">
      <div class="g2g-mobile-stack flex flex-col items-center py-6 text-center">
      <?php if ($header_show_search): ?>
        <form class="mb-6 w-full shrink-0" action="<?= htmlspecialchars($header_search_action) ?>" method="get">
          <input name="q" value="<?= htmlspecialchars($header_search_value) ?>" class="w-full max-w-full bg-slate-100/90 dark:bg-slate-900/90 border border-slate-200/80 dark:border-slate-700/80 shadow-inner rounded-2xl py-3.5 px-4 focus:ring-2 focus:ring-primary/40 focus:border-primary/50 text-sm text-center placeholder:text-slate-400 placeholder:text-center transition-all" data-i18n-placeholder="search_placeholder" placeholder="Search for surfboards, bikes, skis..." type="search" autocomplete="off"/>
        </form>
      <?php endif; ?>
      <nav class="flex w-full min-w-0 flex-col gap-2 items-stretch" aria-label="Mobile">
        <a class="w-full py-3.5 px-5 text-center text-[15px] font-semibold rounded-2xl transition-all active:scale-[0.98] border border-transparent <?= $header_active === 'home' ? 'text-primary bg-primary/10 border-primary/20 shadow-sm' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100/90 dark:hover:bg-slate-800/80' ?>" href="" data-i18n="nav_home">Home</a>
        <a class="w-full py-3.5 px-5 text-center text-[15px] font-semibold rounded-2xl transition-all active:scale-[0.98] border border-transparent <?= $header_active === 'search' ? 'text-primary bg-primary/10 border-primary/20 shadow-sm' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100/90 dark:hover:bg-slate-800/80' ?>" href="search" data-i18n="nav_browse">Browse</a>
        <a class="w-full py-3.5 px-5 text-center text-[15px] font-semibold rounded-2xl transition-all active:scale-[0.98] border border-transparent <?= $header_active === 'map' ? 'text-primary bg-primary/10 border-primary/20 shadow-sm' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100/90 dark:hover:bg-slate-800/80' ?>" href="map" data-i18n="nav_map">Map</a>
        <a class="w-full py-3.5 px-5 text-center text-[15px] font-semibold rounded-2xl transition-all active:scale-[0.98] border border-transparent <?= $header_active === 'list' ? 'text-primary bg-primary/10 border-primary/20 shadow-sm' : 'text-slate-800 dark:text-slate-100 hover:bg-slate-100/90 dark:hover:bg-slate-800/80' ?>" href="list-your-gear" data-i18n="nav_list_gear">List gear</a>
      </nav>
      </div>
    </div>
    <div class="w-full shrink-0 border-t border-slate-200/80 dark:border-slate-800/90 bg-slate-50/70 dark:bg-slate-900/40 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
      <div class="g2g-mobile-stack flex flex-col items-center pt-2 pb-6 text-center">
      <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 dark:text-slate-500" data-i18n="footer_lang">Language</p>
      <div class="g2g-lang-toggle flex rounded-full overflow-hidden border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800/90 p-1 shadow-sm w-fit shrink-0" title="Language / Taal">
        <button type="button" data-lang-option="en" class="min-w-[3.25rem] px-4 py-2.5 text-xs font-bold rounded-full transition-colors bg-primary text-white dark:bg-primary dark:text-white">EN</button>
        <button type="button" data-lang-option="nl" class="min-w-[3.25rem] px-4 py-2.5 text-xs font-bold rounded-full transition-colors bg-transparent text-slate-600 dark:text-slate-300">NL</button>
      </div>
      <div class="mt-5 w-full flex flex-col gap-2.5">
        <?php if ($logged_in): ?>
          <a href="profile" class="block w-full text-center py-3.5 text-sm font-bold border border-slate-200 dark:border-slate-700 rounded-2xl bg-white/80 dark:bg-slate-800/50 text-slate-900 dark:text-slate-100 hover:border-primary/40 hover:bg-primary/5 transition-all active:scale-[0.99]" data-i18n="nav_profile">Profile</a>
          <a href="inbox" class="block w-full text-center py-3.5 text-sm font-bold border border-slate-200 dark:border-slate-700 rounded-2xl bg-white/80 dark:bg-slate-800/50 text-slate-900 dark:text-slate-100 hover:border-primary/40 hover:bg-primary/5 transition-all active:scale-[0.99]" data-i18n="nav_inbox">Inbox</a>
          <a href="logout" class="block w-full text-center py-3.5 text-sm font-bold rounded-2xl bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 shadow-md hover:opacity-95 transition-all active:scale-[0.99]" data-i18n="nav_logout">Logout</a>
        <?php else: ?>
          <a href="login" class="block w-full text-center py-3.5 text-sm font-bold border border-slate-200 dark:border-slate-700 rounded-2xl bg-white/80 dark:bg-slate-800/50 text-slate-900 dark:text-slate-100 hover:border-primary/40 hover:bg-primary/5 transition-all active:scale-[0.99]" data-i18n="nav_login">Login</a>
          <a href="login" class="block w-full text-center py-3.5 text-sm font-bold rounded-2xl bg-primary text-white shadow-lg shadow-primary/25 hover:brightness-110 transition-all active:scale-[0.99]" data-i18n="nav_register">Register</a>
        <?php endif; ?>
      </div>
      </div>
    </div>
  </div>
</div>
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
<script>
(function () {
    var panel = document.getElementById('g2g-mobile-menu');
    var btn = document.getElementById('g2g-nav-toggle');
    var icon = document.getElementById('g2g-nav-toggle-icon');
    if (!panel || !btn) return;

    function setAriaOpen(open) {
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
        if (typeof window.g2gT === 'function') {
            btn.setAttribute('aria-label', open ? window.g2gT('nav_close_menu') : window.g2gT('nav_open_menu'));
        }
    }

    function openMenu() {
        panel.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (icon) icon.textContent = 'close';
        setAriaOpen(true);
    }

    function closeMenu() {
        panel.classList.add('hidden');
        panel.classList.remove('flex', 'flex-col');
        document.body.style.overflow = '';
        if (icon) icon.textContent = 'menu';
        setAriaOpen(false);
    }

    function toggleMenu() {
        if (panel.classList.contains('hidden')) openMenu();
        else closeMenu();
    }

    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        toggleMenu();
    });
    panel.querySelectorAll('[data-g2g-close-menu]').forEach(function (el) {
        el.addEventListener('click', closeMenu);
    });
    panel.querySelectorAll('a[href]').forEach(function (a) {
        a.addEventListener('click', function () {
            closeMenu();
        });
    });
    panel.querySelectorAll('.g2g-lang-toggle [data-lang-option]').forEach(function (b) {
        b.addEventListener('click', function () {
            closeMenu();
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) closeMenu();
    });

    setAriaOpen(false);
})();
</script>

