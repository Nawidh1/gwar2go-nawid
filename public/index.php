<?php

declare(strict_types=1);

$config = require __DIR__ . '/../app/config/config.php';

require_once __DIR__ . '/../app/db/pdo.php';
require_once __DIR__ . '/../app/auth/session.php';
require_once __DIR__ . '/../app/auth/password.php';
require_once __DIR__ . '/../app/auth/tokens.php';
require_once __DIR__ . '/../app/views/render.php';
require_once __DIR__ . '/../app/views/partials/flash.php';
require_once __DIR__ . '/../app/mail/mailer.php';

session_start_once($config);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

function route_is(string $path, string $expected): bool
{
    return rtrim($path, '/') === rtrim($expected, '/');
}

function db_try(array $config): ?PDO
{
    try {
        return db_connect($config);
    } catch (Throwable $e) {
        return null;
    }
}

// Routes
if (route_is($path, '/')) {
    $pdo = db_try($config);
    $listings = [];
    if ($pdo) {
        $stmt = $pdo->query("select id, title, price_per_day, location_text, photos from listings where status = 'available' order by created_at desc limit 12");
        $listings = $stmt->fetchAll();
    }
    view_render(__DIR__ . '/../app/views/home.php', ['config' => $config, 'listings' => $listings]);
    exit;
}

if (route_is($path, '/search')) {
    $pdo = db_try($config);
    $q = trim((string) ($_GET['q'] ?? ''));
    $category = trim((string) ($_GET['category'] ?? ''));
    $listings = [];
    if ($pdo) {
        $sql = "select id, title, price_per_day, location_text, photos, category from listings where status = 'available'";
        $params = [];
        if ($q !== '') {
            $sql .= " and (title ilike :q or description ilike :q)";
            $params[':q'] = '%' . $q . '%';
        }
        if ($category !== '') {
            $sql .= " and category = :category";
            $params[':category'] = $category;
        }
        $sql .= " order by created_at desc limit 200";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $listings = $stmt->fetchAll();
    }
    view_render(__DIR__ . '/../app/views/search.php', ['config' => $config, 'listings' => $listings, 'q' => $q, 'category' => $category]);
    exit;
}

if (route_is($path, '/listing')) {
    $pdo = db_try($config);
    $id = (string) ($_GET['id'] ?? '');
    $listing = null;
    if ($pdo && $id !== '') {
        $stmt = $pdo->prepare("select l.*, u.display_name from listings l join users u on u.id = l.owner_user_id where l.id = :id");
        $stmt->execute([':id' => $id]);
        $listing = $stmt->fetch() ?: null;
    }
    view_render(__DIR__ . '/../app/views/listing.php', ['config' => $config, 'listing' => $listing]);
    exit;
}

if (route_is($path, '/messages/send') && $method === 'POST') {
    auth_require_login();
    $pdo = db_connect($config);
    $listingId = (string)($_POST['listing_id'] ?? '');
    $body = trim((string)($_POST['body'] ?? ''));
    if ($listingId === '' || $body === '') {
        flash_set('error', 'Message cannot be empty.');
        header('Location: /listing?id=' . urlencode($listingId));
        exit;
    }
    $stmt = $pdo->prepare('select owner_user_id from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $ownerId = $stmt->fetchColumn();
    if (!$ownerId) {
        flash_set('error', 'Listing not found.');
        header('Location: /search');
        exit;
    }
    $fromId = (string)auth_user_id();
    $toId = (string)$ownerId;
    $pdo->prepare('insert into messages (listing_id, from_user_id, to_user_id, body) values (:lid, :from, :to, :body)')
        ->execute([':lid' => $listingId, ':from' => $fromId, ':to' => $toId, ':body' => $body]);
    flash_set('success', 'Message sent.');
    header('Location: /listing?id=' . urlencode($listingId));
    exit;
}

if (route_is($path, '/checkout')) {
    view_render(__DIR__ . '/../app/views/checkout.php', ['config' => $config]);
    exit;
}

if (route_is($path, '/map')) {
    $pdo = db_try($config);
    $listings = [];
    if ($pdo) {
        $stmt = $pdo->query("select id, title, price_per_day, location_text, lat, lng, photos from listings where status = 'available' and lat is not null and lng is not null limit 500");
        $listings = $stmt->fetchAll();
    }
    view_render(__DIR__ . '/../app/views/map.php', ['config' => $config, 'listings' => $listings]);
    exit;
}

if (route_is($path, '/login')) {
    view_render(__DIR__ . '/../app/views/login.php', ['config' => $config]);
    exit;
}

if (route_is($path, '/inbox')) {
    auth_require_login();
    $pdo = db_connect($config);
    $uid = (string)auth_user_id();
    $stmt = $pdo->prepare("
        select m.id, m.body, m.created_at,
               u.display_name as from_name,
               l.title as listing_title,
               l.id as listing_id
        from messages m
        join users u on u.id = m.from_user_id
        join listings l on l.id = m.listing_id
        where m.to_user_id = :uid
        order by m.created_at desc
        limit 200
    ");
    $stmt->execute([':uid' => $uid]);
    $messages = $stmt->fetchAll();
    view_render(__DIR__ . '/../app/views/inbox.php', ['config' => $config, 'messages' => $messages]);
    exit;
}

if (route_is($path, '/auth/register') && $method === 'POST') {
    $pdo = db_connect($config);
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $displayName = trim((string)($_POST['display_name'] ?? ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('error', 'Invalid email address.');
        header('Location: /login');
        exit;
    }
    if (strlen($password) < 8) {
        flash_set('error', 'Password must be at least 8 characters.');
        header('Location: /login');
        exit;
    }
    if ($displayName === '') {
        $displayName = strtok($email, '@') ?: 'User';
    }

    $hash = password_hash_bcrypt($password);
    try {
        $stmt = $pdo->prepare('insert into users (email, password_hash, display_name) values (:email, :hash, :name) returning id');
        $stmt->execute([':email' => $email, ':hash' => $hash, ':name' => $displayName]);
        $userId = (string)$stmt->fetchColumn();
    } catch (Throwable $e) {
        flash_set('error', 'Account already exists or DB error.');
        header('Location: /login');
        exit;
    }

    $token = token_generate();
    $tokenHash = token_hash($token);
    $expiresAt = (new DateTimeImmutable('+1 day'))->format('c');
    $pdo->prepare('insert into email_verifications (user_id, token_hash, expires_at) values (:uid, :th, :exp)')
        ->execute([':uid' => $userId, ':th' => $tokenHash, ':exp' => $expiresAt]);

    $confirmUrl = $config['app_url'] . '/auth/confirm?token=' . urlencode($token);
    $subject = 'Confirm your Gear2Go account';
    $body = '<p>Confirm your account by clicking this link:</p><p><a href="' . htmlspecialchars($confirmUrl) . '">' . htmlspecialchars($confirmUrl) . '</a></p>';
    mail_send($config, $email, $subject, $body);

    flash_set('success', 'Registration successful. Check your email (or storage/mail.log) for the confirmation link.');
    header('Location: /login');
    exit;
}

if (route_is($path, '/auth/confirm')) {
    $pdo = db_connect($config);
    $token = (string)($_GET['token'] ?? '');
    if ($token === '') {
        flash_set('error', 'Missing token.');
        header('Location: /login');
        exit;
    }
    $th = token_hash($token);
    $stmt = $pdo->prepare('select user_id, expires_at from email_verifications where token_hash = :th');
    $stmt->execute([':th' => $th]);
    $row = $stmt->fetch();
    if (!$row) {
        flash_set('error', 'Invalid token.');
        header('Location: /login');
        exit;
    }
    $expiresAt = new DateTimeImmutable((string)$row['expires_at']);
    if ($expiresAt < new DateTimeImmutable()) {
        flash_set('error', 'Token expired.');
        header('Location: /login');
        exit;
    }
    $uid = (string)$row['user_id'];
    $pdo->prepare('update users set email_verified_at = now() where id = :uid')->execute([':uid' => $uid]);
    $pdo->prepare('delete from email_verifications where user_id = :uid')->execute([':uid' => $uid]);

    flash_set('success', 'Email confirmed. You can now log in.');
    header('Location: /login');
    exit;
}

if (route_is($path, '/auth/login') && $method === 'POST') {
    $pdo = db_connect($config);
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    $stmt = $pdo->prepare('select id, password_hash, email_verified_at from users where email = :email');
    $stmt->execute([':email' => $email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify_bcrypt($password, (string)$u['password_hash'])) {
        flash_set('error', 'Invalid credentials.');
        header('Location: /login');
        exit;
    }
    if (empty($u['email_verified_at'])) {
        flash_set('error', 'Please confirm your email before logging in.');
        header('Location: /login');
        exit;
    }

    $_SESSION['user_id'] = (string)$u['id'];
    flash_set('success', 'Logged in.');
    header('Location: /');
    exit;
}

if (route_is($path, '/logout')) {
    session_destroy();
    header('Location: /');
    exit;
}

if (route_is($path, '/profile')) {
    auth_require_login();
    $pdo = db_connect($config);
    $userId = (string)($_GET['user'] ?? '');
    if ($userId === '') {
        $userId = (string)auth_user_id();
    }

    $stmt = $pdo->prepare('select id, email, display_name, email_verified_at, created_at from users where id = :id');
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch();
    if (!$user) {
        http_response_code(404);
        echo 'User not found';
        exit;
    }

    $stmt = $pdo->prepare("select id, title, price_per_day, location_text, photos, status, created_at from listings where owner_user_id = :id order by created_at desc limit 100");
    $stmt->execute([':id' => $userId]);
    $userListings = $stmt->fetchAll();

    $stmt = $pdo->prepare("select rating, comment, created_at from reviews where reviewed_user_id = :id and status = 'approved' order by created_at desc limit 200");
    $stmt->execute([':id' => $userId]);
    $reviews = $stmt->fetchAll();

    view_render(__DIR__ . '/../app/views/profile.php', ['config' => $config, 'user' => $user, 'user_listings' => $userListings, 'reviews' => $reviews]);
    exit;
}

if (route_is($path, '/list-your-gear')) {
    auth_require_login();
    view_render(__DIR__ . '/../app/views/list_your_gear.php', ['config' => $config]);
    exit;
}

if (route_is($path, '/listings/create') && $method === 'POST') {
    auth_require_login();
    $pdo = db_connect($config);

    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $category = trim((string)($_POST['category'] ?? ''));
    $price = (string)($_POST['price_per_day'] ?? '');
    $location = trim((string)($_POST['location_text'] ?? ''));
    $lat = trim((string)($_POST['lat'] ?? ''));
    $lng = trim((string)($_POST['lng'] ?? ''));

    if ($title === '' || $description === '' || $category === '' || $price === '' || $location === '') {
        flash_set('error', 'Please fill all required fields.');
        header('Location: /list-your-gear');
        exit;
    }

    $photos = [];
    if (!empty($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
        $uploadDir = $config['paths']['uploads_public'];
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }
        $count = min(count($_FILES['photos']['name']), 6);
        for ($i = 0; $i < $count; $i++) {
            $tmp = $_FILES['photos']['tmp_name'][$i] ?? '';
            if (!is_uploaded_file($tmp)) {
                continue;
            }
            $orig = (string)($_FILES['photos']['name'][$i] ?? '');
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }
            $fname = token_generate(12) . '.' . $ext;
            $dest = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $fname;
            if (@move_uploaded_file($tmp, $dest)) {
                $photos[] = '/assets/img/uploads/' . $fname;
            }
        }
    }

    $ownerId = (string)auth_user_id();
    $stmt = $pdo->prepare("insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
                           values (:uid, :t, :d, :c, :p, :loc, :lat, :lng, :photos::jsonb, 'available')
                           returning id");
    $stmt->execute([
        ':uid' => $ownerId,
        ':t' => $title,
        ':d' => $description,
        ':c' => $category,
        ':p' => $price,
        ':loc' => $location,
        ':lat' => ($lat === '' ? null : (float)$lat),
        ':lng' => ($lng === '' ? null : (float)$lng),
        ':photos' => json_encode($photos, JSON_UNESCAPED_SLASHES),
    ]);
    $id = (string)$stmt->fetchColumn();

    flash_set('success', 'Listing created.');
    header('Location: /listing?id=' . urlencode($id));
    exit;
}

if (route_is($path, '/_health/db')) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $pdo = db_connect($config);
        $row = $pdo->query('select 1 as ok')->fetch();
        echo json_encode(['ok' => true, 'db' => $row], JSON_PRETTY_PRINT);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_PRETTY_PRINT);
    }
    exit;
}

http_response_code(404);
echo '404 Not Found';

