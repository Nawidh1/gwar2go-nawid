<!DOCTYPE html>
<html lang="nl"><head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Databasefout | Gear2Go</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 48px auto; padding: 0 24px; line-height: 1.6; }
        pre { background: #fef2f2; border: 1px solid #fecaca; padding: 16px; border-radius: 8px; overflow: auto; font-size: 0.85rem; white-space: pre-wrap; word-break: break-word; }
        a { color: #137fec; }
    </style>
</head>
<body>
    <h1>Geen verbinding met de database</h1>
    <p>De instellingen in <code>.env</code> lijken ingevuld, maar de verbinding mislukt. Controleer host, wachtwoord, SSL en of <code>pdo_pgsql</code> aan staat.</p>
    <p>Onze technische dienst is op de hoogte gebracht.</p>
    <?php if (!empty($errorRef)): ?>
        <p><strong>Referentie:</strong> <code><?= htmlspecialchars((string)$errorRef) ?></code></p>
    <?php endif; ?>
    <p><a href="javascript:history.back()">← Terug</a></p>
</body></html>
