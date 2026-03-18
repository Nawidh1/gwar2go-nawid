<?php
/**
 * Sends visitors to the real app (PHP + database).
 * The root index.html file is only a static Stitch design reference.
 */
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
header('Location: ' . ($base === '' ? '' : $base) . '/public/', true, 302);
exit;
