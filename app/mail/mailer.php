<?php

declare(strict_types=1);

function mail_send(array $config, string $toEmail, string $subject, string $htmlBody): bool
{
    $from = $config['mail']['from'] ?? 'hello@gear2go.local';
    $fromName = $config['mail']['from_name'] ?? 'Gear2Go';

    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: ' . sprintf('%s <%s>', $fromName, $from);

    $env = (string)($config['env'] ?? 'dev');
    // In dev, skip calling PHP's mail() (can be slow/unreliable) and just log.
    $ok = $env === 'dev' ? false : @mail($toEmail, $subject, $htmlBody, implode("\r\n", $headers));

    // Debugging aid: always log confirmation/mailer in dev.
    $shouldLog = $env === 'dev' || str_contains(strtolower($subject), 'confirm your gear2go');
    if ($shouldLog) {
        $storage = $config['paths']['storage'] ?? __DIR__ . '/../../storage';
        if (!is_dir($storage)) {
            @mkdir($storage, 0777, true);
        }
        $line = sprintf("[%s] TO=%s SUBJECT=%s\n%s\n\n", date('c'), $toEmail, $subject, $htmlBody);
        @file_put_contents(rtrim($storage, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'mail.log', $line, FILE_APPEND);
    }

    return $ok;
}

