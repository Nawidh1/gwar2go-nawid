<?php

declare(strict_types=1);

require_once __DIR__ . '/../helpers/url.php';

/** Safe href for HTML (subfolder-aware). */
function g2g_href(string $path): string
{
    return htmlspecialchars(g2g_u($path));
}

function view_render(string $viewPath, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require $viewPath;
}

