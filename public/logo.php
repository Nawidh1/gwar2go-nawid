<?php

declare(strict_types=1);

$logoPath = realpath(__DIR__ . '/assets/img/uploads/image.png');
if ($logoPath === false || !is_file($logoPath)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Logo not found.';
    exit;
}

header('Content-Type: image/png');
header('Cache-Control: public, max-age=3600');
readfile($logoPath);

