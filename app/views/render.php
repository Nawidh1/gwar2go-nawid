<?php

declare(strict_types=1);

function view_render(string $viewPath, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require $viewPath;
}

