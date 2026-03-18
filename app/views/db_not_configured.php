<!DOCTYPE html>
<html lang="nl"><head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Database niet geconfigureerd | Gear2Go</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 640px; margin: 48px auto; padding: 0 24px; line-height: 1.6; color: #1a1a1a; }
        h1 { font-size: 1.5rem; }
        code, .path { background: #f4f4f5; padding: 2px 8px; border-radius: 6px; font-size: 0.9rem; word-break: break-all; }
        ol { padding-left: 1.25rem; }
        a { color: #137fec; }
        .box { border: 1px solid #e4e4e7; border-radius: 12px; padding: 20px; margin-top: 24px; background: #fafafa; }
    </style>
</head>
<body>
    <h1>Database nog niet ingesteld</h1>
    <p>Deze actie heeft een verbinding met <strong>Supabase (PostgreSQL)</strong> nodig. Er ontbreekt nog een <code>.env</code> bestand of de databasevelden zijn leeg.</p>

    <div class="box">
        <p><strong>Stappen:</strong></p>
        <ol>
            <li>Kopieer <code>.env.example</code> naar <code>.env</code> in de map <span class="path">gear2go</span></li>
            <li>Vul in Supabase (Project Settings → Database) <strong>host, database, user, password</strong> in bij <code>DB_HOST</code>, <code>DB_NAME</code>, <code>DB_USER</code>, <code>DB_PASS</code></li>
            <li>Run in Supabase SQL Editor: <code>sql/001_init.sql</code> (en optioneel <code>002_seed.sql</code>)</li>
            <li>Zet in XAMPP <code>php.ini</code> aan: <code>extension=pdo_pgsql</code> en <code>extension=pgsql</code>, Apache herstarten</li>
        </ol>
        <p>Zie ook <a href="https://github.com/botuserss-bot/gear2go/blob/main/docs/SETUP.md">docs/SETUP.md</a> in het project.</p>
    </div>

    <p class="path" style="margin-top:24px">Verwacht pad .env: <?= htmlspecialchars($envPath) ?></p>
    <p><a href="javascript:history.back()">← Terug</a> · <a href=".">Home (read-only zonder DB)</a></p>
</body></html>
