<?php

declare(strict_types=1);

$config = require __DIR__ . '/../app/config/config.php';

require_once __DIR__ . '/../app/db/pdo.php';
require_once __DIR__ . '/../app/auth/session.php';
require_once __DIR__ . '/../app/auth/admin.php';
require_once __DIR__ . '/../app/auth/password.php';
require_once __DIR__ . '/../app/auth/tokens.php';
require_once __DIR__ . '/../app/views/render.php';
require_once __DIR__ . '/../app/views/partials/flash.php';
require_once __DIR__ . '/../app/mail/mailer.php';

session_start_once($config);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
require_once __DIR__ . '/../app/helpers/url.php';
$path = g2g_route_path();

function route_is(string $path, string $expected): bool
{
    return rtrim($path, '/') === rtrim($expected, '/');
}

function g2g_geocode_nominatim(string $query): ?array
{
    $query = trim($query);
    if ($query === '') {
        return null;
    }

    // OpenStreetMap Nominatim (proof-of-concept). Consider caching/rate-limiting in production.
    $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&addressdetails=0&q=' . rawurlencode($query);
    $context = stream_context_create([
        'http' => [
            'timeout' => 5,
            'header' => "User-Agent: Gear2Go/1.0\r\n",
        ],
    ]);

    $raw = @file_get_contents($url, false, $context);
    if (!is_string($raw) || $raw === '') {
        return null;
    }

    $data = json_decode($raw, true);
    if (!is_array($data) || empty($data)) {
        return null;
    }

    $row = $data[0];
    if (!is_array($row) || !isset($row['lat'], $row['lon'])) {
        return null;
    }

    return [
        'lat' => (float)$row['lat'],
        'lng' => (float)$row['lon'],
        'display_name' => (string)($row['display_name'] ?? ''),
    ];
}

function admin_moderation_is_unlocked(): bool
{
    $flag = $_SESSION['admin_moderator_ok'] ?? null;
    if (!is_array($flag)) {
        return false;
    }

    $flagType = (string)($flag['type'] ?? '');
    $expiresAt = (int)($flag['expires_at'] ?? 0);
    if ($flagType !== 'admin_console' || $expiresAt <= 0) {
        return false;
    }

    // Simple admin console unlock: not tied to a normal user account.
    return $expiresAt > time();
}

function db_try(array $config): ?PDO
{
    try {
        return db_connect($config);
    } catch (Throwable $e) {
        return null;
    }
}

function g2g_csrf_reject(): void
{
    flash_set('error', 'Your session expired. Please try again.');
    $fallback = g2g_u('/');
    $referer = (string)($_SERVER['HTTP_REFERER'] ?? '');
    $baseUrl = rtrim(g2g_base_url(), '/');
    if ($referer !== '' && str_starts_with($referer, $baseUrl)) {
        header('Location: ' . $referer);
        exit;
    }
    header('Location: ' . $fallback);
    exit;
}

if ($method === 'POST' && !route_is($path, '/dev/login-as-demo') && !csrf_validate_from_request()) {
    g2g_csrf_reject();
}

// Routes
if (route_is($path, '/')) {
    $pdo = db_try($config);
    $listings = [];
    $currentPage = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 6;
    $totalItems = 0;
    $totalPages = 1;
    if ($pdo) {
        $totalItems = (int)$pdo->query("select count(*) from listings where status = 'available'")->fetchColumn();
        $totalPages = max(1, (int)ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;
        $stmt = $pdo->prepare("select id, title, price_per_day, location_text, photos from listings where status = 'available' order by created_at desc limit :limit offset :offset");
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $listings = $stmt->fetchAll();
    }
    $loggedIn = auth_user_id() !== null;
    view_render(__DIR__ . '/../app/views/home.php', [
        'config' => $config,
        'listings' => $listings,
        'logged_in' => $loggedIn,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'total_items' => $totalItems,
    ]);
    exit;
}

if (route_is($path, '/geocode') && $method === 'GET') {
    $q = trim((string)($_GET['q'] ?? ''));
    $result = $q !== '' ? g2g_geocode_nominatim($q) : null;
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result ?? new stdClass(), JSON_UNESCAPED_SLASHES);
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
        $stmt = $pdo->prepare("select l.*, u.display_name, u.id as owner_id from listings l join users u on u.id = l.owner_user_id where l.id = :id");
        $stmt->execute([':id' => $id]);
        $listing = $stmt->fetch() ?: null;
        if ($listing && ($listing['status'] ?? '') !== 'available') {
            $uid = auth_user_id();
            $isOwner = $uid && (string) $listing['owner_user_id'] === (string) $uid;
            $canModerate = admin_moderation_is_unlocked();
            if (!$isOwner && !$canModerate) {
                $listing = null;
            }
        }
    }
    $hasPendingBooking = false;
    $uid = (string)(auth_user_id() ?? '');
    if ($pdo && $listing && $uid !== '') {
        $s1 = $pdo->prepare("select count(*) from messages where listing_id = :lid and from_user_id = :uid and body like 'Booking request:%'");
        $s1->execute([':lid' => $id, ':uid' => $uid]);
        $s2 = $pdo->prepare("select count(*) from messages where listing_id = :lid and (body like 'Booking approved%' or body like 'Booking rejected%')");
        $s2->execute([':lid' => $id]);
        $hasPendingBooking = (int)$s1->fetchColumn() > (int)$s2->fetchColumn();
    }

    $isAdmin = false;
    if ($pdo && auth_user_id()) {
        $isAdmin = auth_is_admin($pdo, $config);
    }

    view_render(__DIR__ . '/../app/views/listing.php', ['config' => $config, 'listing' => $listing, 'has_pending_booking' => $hasPendingBooking, 'is_admin' => $isAdmin]);
    exit;
}

if (route_is($path, '/messages/delete') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $messageId = trim((string)($_POST['message_id'] ?? ''));
    $uid = (string)auth_user_id();
    $isAdmin = auth_is_admin($pdo, $config);

    $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
    $isAjax = str_contains(strtolower($accept), 'application/json');

    if ($messageId === '') {
        if ($isAjax) { http_response_code(400); echo json_encode(['error' => 'Missing message']); exit; }
        flash_set('error', 'Missing message.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $stmt = $pdo->prepare('select id, listing_id, from_user_id from messages where id = :id');
    $stmt->execute([':id' => $messageId]);
    $msg = $stmt->fetch();

    if (!$msg) {
        if ($isAjax) { http_response_code(404); echo json_encode(['error' => 'Not found']); exit; }
        flash_set('error', 'Message not found.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $isSender = (string)($msg['from_user_id'] ?? '') === $uid;
    if (!$isSender && !$isAdmin) {
        if ($isAjax) { http_response_code(403); echo json_encode(['error' => 'Forbidden']); exit; }
        flash_set('error', 'You can only delete your own messages.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode((string)($msg['listing_id'] ?? ''))));
        exit;
    }

    if ($isAdmin) {
        $pdo->prepare('DELETE FROM messages WHERE id = :id')->execute([':id' => $messageId]);
    } else {
        $pdo->prepare("UPDATE messages SET hidden_for = array_append(hidden_for, :uid) WHERE id = :id AND NOT (:uid2 = ANY(hidden_for))")
            ->execute([':uid' => $uid, ':uid2' => $uid, ':id' => $messageId]);
    }

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true]);
        exit;
    }
    flash_set('success', 'Message deleted.');
    header('Location: ' . g2g_u('/inbox?listing=' . urlencode((string)($msg['listing_id'] ?? ''))));
    exit;
}

if (route_is($path, '/messages/delete-conversation') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $listingId = trim((string)($_POST['listing_id'] ?? ''));
    $uid = (string)auth_user_id();
    $isAdmin = auth_is_admin($pdo, $config);

    $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
    $isAjax = str_contains(strtolower($accept), 'application/json');

    if ($listingId === '') {
        if ($isAjax) { http_response_code(400); header('Content-Type: application/json'); echo json_encode(['error' => 'Missing listing']); exit; }
        flash_set('error', 'Missing listing.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $stmt = $pdo->prepare('select owner_user_id from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $listing = $stmt->fetch();

    $isOwner = $listing && (string)($listing['owner_user_id'] ?? '') === $uid;
    $isParticipant = false;
    if (!$isOwner && !$isAdmin) {
        $pStmt = $pdo->prepare("select count(*) from messages where listing_id = :lid and (from_user_id = :uid or to_user_id = :uid2)");
        $pStmt->execute([':lid' => $listingId, ':uid' => $uid, ':uid2' => $uid]);
        $isParticipant = (int)$pStmt->fetchColumn() > 0;
    }

    if (!$isOwner && !$isAdmin && !$isParticipant) {
        if ($isAjax) { http_response_code(403); header('Content-Type: application/json'); echo json_encode(['error' => 'Forbidden']); exit; }
        flash_set('error', 'You do not have permission to delete this conversation.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    if ($isAdmin) {
        $pdo->prepare('DELETE FROM messages WHERE listing_id = :lid')->execute([':lid' => $listingId]);
    } else {
        $pdo->prepare("UPDATE messages SET hidden_for = array_append(hidden_for, :uid) WHERE listing_id = :lid AND NOT (:uid2 = ANY(hidden_for))")
            ->execute([':uid' => $uid, ':uid2' => $uid, ':lid' => $listingId]);
    }

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true]);
        exit;
    }
    flash_set('success', 'Conversation hidden.');
    header('Location: ' . g2g_u('/inbox'));
    exit;
}

if (route_is($path, '/messages/send') && $method === 'POST') {
    $accept = (string)($_SERVER['HTTP_ACCEPT'] ?? '');
    $isAjax = str_contains(strtolower($accept), 'application/json') || strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';

    auth_require_login();
    $pdo = db_require($config);
    $listingId = (string)($_POST['listing_id'] ?? '');
    $body = trim((string)($_POST['body'] ?? ''));
    $replyToUserId = trim((string)($_POST['to_user_id'] ?? ''));
    if ($listingId === '' || $body === '') {
        if ($isAjax) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Message cannot be empty.']);
            exit;
        }
        flash_set('error', 'Message cannot be empty.');
        header('Location: ' . g2g_u($replyToUserId !== '' ? '/inbox?listing=' . urlencode($listingId) : '/listing?id=' . urlencode($listingId)));
        exit;
    }
    $stmt = $pdo->prepare("select l.owner_user_id, l.status, l.title, u.email as owner_email, u.display_name as owner_name from listings l join users u on u.id = l.owner_user_id where l.id = :id");
    $stmt->execute([':id' => $listingId]);
    $row = $stmt->fetch();
    if (!$row) {
        if ($isAjax) {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Listing not found.']);
            exit;
        }
        flash_set('error', 'Listing not found.');
        header('Location: ' . g2g_u('/search'));
        exit;
    }
    if ((string) ($row['status'] ?? '') !== 'available') {
        if ($isAjax) {
            http_response_code(409);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'This listing is not available for messages yet.']);
            exit;
        }
        flash_set('error', 'This listing is not available for messages yet.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
        exit;
    }
    $ownerId = (string) $row['owner_user_id'];
    $fromId = (string) auth_user_id();
    $toId = $ownerId;
    if ($fromId === $ownerId && $replyToUserId !== '') {
        $toId = $replyToUserId;
    }
    if ($fromId === $toId) {
        flash_set('error', 'You cannot message yourself.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
        exit;
    }
    $pdo->prepare('insert into messages (listing_id, from_user_id, to_user_id, body) values (:lid, :from, :to, :body)')
        ->execute([':lid' => $listingId, ':from' => $fromId, ':to' => $toId, ':body' => $body]);

    $recipientEmail = null;
    if ($toId === $ownerId) {
        $recipientEmail = (string) ($row['owner_email'] ?? '');
    } else {
        $stmt = $pdo->prepare('select email from users where id = :id');
        $stmt->execute([':id' => $toId]);
        $recipientEmail = (string) ($stmt->fetchColumn() ?: '');
    }
    if ($recipientEmail !== '') {
        $fromStmt = $pdo->prepare('select display_name from users where id = :id');
        $fromStmt->execute([':id' => $fromId]);
        $fromName = (string) ($fromStmt->fetchColumn() ?: 'A user');
        $listingTitle = htmlspecialchars((string) ($row['title'] ?? 'Your listing'));
        $snippet = htmlspecialchars(function_exists('mb_substr') ? mb_substr($body, 0, 200) : substr($body, 0, 200));
        $inboxUrl = rtrim(g2g_base_url(), '/') . '/inbox?listing=' . urlencode($listingId);
        $subject = 'Gear2Go: new message about ' . (string) ($row['title'] ?? 'listing');
        $html = '<p><strong>' . htmlspecialchars($fromName) . '</strong> sent a message about <strong>' . $listingTitle . '</strong>:</p>'
            . '<blockquote style="border-left:4px solid #137fec;padding-left:12px;margin:16px 0;">' . nl2br($snippet) . '</blockquote>'
            . '<p><a href="' . htmlspecialchars($inboxUrl) . '">Reply in your inbox</a></p>';
        mail_send($config, $recipientEmail, $subject, $html);
    }
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true, 'listing_id' => $listingId, 'to_user_id' => $toId]);
        exit;
    }
    flash_set('success', 'Message sent.');
    header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
    exit;
}

if (route_is($path, '/inbox/poll') && $method === 'GET') {
    auth_require_login();
    $pdo = db_require($config);
    $uid = (string)auth_user_id();
    $isAdmin = auth_is_admin($pdo, $config);
    $listingId = trim((string)($_GET['listing'] ?? ''));
    $sinceAt = trim((string)($_GET['since_at'] ?? ''));

    if ($listingId === '') {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Missing listing id.']);
        exit;
    }

    if ($isAdmin) {
        $sql = "
            select m.id, m.body, m.created_at, m.from_user_id,
                   fu.display_name as from_name
            from messages m
            join users fu on fu.id = m.from_user_id
            where m.listing_id = :lid
        ";
        $params = [':lid' => $listingId];
    } else {
        $sql = "
            select m.id, m.body, m.created_at, m.from_user_id,
                   fu.display_name as from_name
            from messages m
            join users fu on fu.id = m.from_user_id
            where m.listing_id = :lid
              and (m.from_user_id = :uid or m.to_user_id = :uid)
              and not (:uid_hf = any(m.hidden_for))
        ";
        $params = [':lid' => $listingId, ':uid' => $uid, ':uid_hf' => $uid];
    }
    if ($sinceAt !== '') {
        $sql .= " and m.created_at >= :since_at ";
        $params[':since_at'] = $sinceAt;
    }
    $sql .= " order by m.created_at asc limit 50";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $messages = $stmt->fetchAll();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => true, 'messages' => $messages]);
    exit;
}

if (route_is($path, '/checkout')) {
    $listing = null;
    $listingId = trim((string)($_GET['listing'] ?? ''));
    $loggedIn = auth_user_id() !== null;
    $hasPendingBooking = false;

    if ($listingId !== '') {
        $pdo = db_try($config);
        if ($pdo) {
            $stmt = $pdo->prepare('select id, title, price_per_day, category, location_text, photos, status from listings where id = :id');
            $stmt->execute([':id' => $listingId]);
            $row = $stmt->fetch();
            if ($row && (string)($row['status'] ?? '') === 'available') {
                $listing = $row;
            }

            $uid = (string)(auth_user_id() ?? '');
            if ($uid !== '' && $listing) {
                $s1 = $pdo->prepare("select count(*) from messages where listing_id = :lid and from_user_id = :uid and body like 'Booking request:%'");
                $s1->execute([':lid' => $listingId, ':uid' => $uid]);
                $s2 = $pdo->prepare("select count(*) from messages where listing_id = :lid and (body like 'Booking approved%' or body like 'Booking rejected%')");
                $s2->execute([':lid' => $listingId]);
                $hasPendingBooking = (int)$s1->fetchColumn() > (int)$s2->fetchColumn();
            }
        }
    }

    view_render(__DIR__ . '/../app/views/checkout.php', [
        'config' => $config,
        'listing' => $listing,
        'listing_id' => $listingId,
        'logged_in' => $loggedIn,
        'has_pending_booking' => $hasPendingBooking,
    ]);
    exit;
}

if (route_is($path, '/checkout/confirm') && $method === 'POST') {
    auth_require_login();
    $listingId = trim((string)($_POST['listing_id'] ?? $_GET['listing'] ?? ''));
    $rentalDays = max(1, (int)($_POST['rental_days'] ?? 1));
    if ($listingId === '') {
        flash_set('error', 'Missing listing.');
        header('Location: ' . g2g_u('/search'));
        exit;
    }

    $pdo = db_require($config);
    $renterId = (string)auth_user_id();

    $stmt = $pdo->prepare("
        select l.id, l.title, l.owner_user_id, l.status,
               u.email as owner_email,
               u.display_name as owner_name
        from listings l
        join users u on u.id = l.owner_user_id
        where l.id = :id
    ");
    $stmt->execute([':id' => $listingId]);
    $listingRow = $stmt->fetch();

    if (!$listingRow || (string)($listingRow['status'] ?? '') !== 'available') {
        flash_set('error', 'Listing not available for checkout.');
        header('Location: ' . g2g_u('/search'));
        exit;
    }

    $ownerId = (string)($listingRow['owner_user_id'] ?? '');
    if ($ownerId === '' || $ownerId === $renterId) {
        flash_set('error', 'Invalid checkout request.');
        header('Location: ' . g2g_u('/listing?id=' . urlencode($listingId)));
        exit;
    }

    $stmtReq = $pdo->prepare("select count(*) from messages where listing_id = :lid and from_user_id = :uid and body like 'Booking request:%'");
    $stmtReq->execute([':lid' => $listingId, ':uid' => $renterId]);
    $reqCount = (int)$stmtReq->fetchColumn();

    $stmtDec = $pdo->prepare("select count(*) from messages where listing_id = :lid and (body like 'Booking approved%' or body like 'Booking rejected%')");
    $stmtDec->execute([':lid' => $listingId]);
    $decCount = (int)$stmtDec->fetchColumn();

    if ($reqCount > $decCount) {
        flash_set('error', 'You already have a pending booking request for this listing. Wait for the owner to respond.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
        exit;
    }

    $title = (string)($listingRow['title'] ?? 'listing');
    $pricePerDay = (float)($listingRow['price_per_day'] ?? 0);
    $totalAmount = round($pricePerDay * $rentalDays, 2);
    $body = 'Booking request: I want to rent "' . $title . '" for ' . $rentalDays . ' day(s).'
        . ' Total: €' . number_format($totalAmount, 2, '.', '') . '.'
        . ' Can we coordinate pickup/return dates?'
        . ' [days:' . $rentalDays . '][total:' . number_format($totalAmount, 2, '.', '') . ']';

    $pdo->prepare("
        insert into messages (listing_id, from_user_id, to_user_id, body)
        values (:lid, :from, :to, :body)
    ")->execute([
        ':lid' => $listingId,
        ':from' => $renterId,
        ':to' => $ownerId,
        ':body' => $body,
    ]);

    // Notify owner by email (dev: logged to storage).
    $ownerEmail = (string)($listingRow['owner_email'] ?? '');
    if ($ownerEmail !== '') {
        $fromStmt = $pdo->prepare('select display_name from users where id = :id');
        $fromStmt->execute([':id' => $renterId]);
        $renterName = (string)($fromStmt->fetchColumn() ?: 'A user');

        $inboxUrl = rtrim(g2g_base_url(), '/') . '/inbox?listing=' . urlencode($listingId);
        $subject = 'Gear2Go: booking request about ' . $title;
        $html = '<p><strong>' . htmlspecialchars($renterName) . '</strong> sent a booking request about <strong>' . htmlspecialchars($title) . '</strong>.</p>'
            . '<p><strong>Duration:</strong> ' . (int)$rentalDays . ' day(s)<br/>'
            . '<strong>Total:</strong> €' . htmlspecialchars(number_format($totalAmount, 2, '.', '')) . '</p>'
            . '<p><a href="' . htmlspecialchars($inboxUrl) . '">Open chat</a></p>';
        mail_send($config, $ownerEmail, $subject, $html);
    }

    flash_set('success', 'Booking request sent. Opening chat...');
    header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
    exit;
}

if (route_is($path, '/map')) {
    $pdo = db_try($config);
    $listings = [];
    $locationQuery = trim((string)($_GET['location'] ?? ''));
    $categoryQuery = trim((string)($_GET['category'] ?? ''));
    $allowedCategories = ['Watersport', 'Wintersport', 'Fiets', 'Balsport', 'Overige', 'Transport & Bagage'];
    if ($categoryQuery !== '' && !in_array($categoryQuery, $allowedCategories, true)) {
        $categoryQuery = '';
    }
    if ($pdo) {
        $sql = "select id, title, category, price_per_day, location_text, lat, lng, photos from listings where status = 'available' and lat is not null and lng is not null";
        $params = [];
        if ($locationQuery !== '') {
            $sql .= " and (location_text ilike :loc or title ilike :loc2)";
            $params[':loc'] = '%' . $locationQuery . '%';
            $params[':loc2'] = '%' . $locationQuery . '%';
        }
        if ($categoryQuery !== '') {
            $sql .= " and category = :category";
            $params[':category'] = $categoryQuery;
        }
        $sql .= " order by created_at desc limit 500";
        if ($params) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            $stmt = $pdo->query($sql);
        }
        $listings = $stmt->fetchAll();
    }
    view_render(__DIR__ . '/../app/views/map.php', ['config' => $config, 'listings' => $listings, 'location_query' => $locationQuery, 'category_query' => $categoryQuery, 'categories' => $allowedCategories]);
    exit;
}

if (route_is($path, '/info')) {
    $section = trim((string)($_GET['section'] ?? 'about'));
    $allowedSections = ['about', 'contact', 'terms', 'privacy'];
    if (!in_array($section, $allowedSections, true)) {
        $section = 'about';
    }
    view_render(__DIR__ . '/../app/views/info.php', [
        'config' => $config,
        'section' => $section,
    ]);
    exit;
}

if (route_is($path, '/login')) {
    view_render(__DIR__ . '/../app/views/login.php', ['config' => $config]);
    exit;
}

// Dev-only helper: quick login after running seed SQL.
if (route_is($path, '/dev/login-as-demo') && $method === 'POST') {
    if (($config['env'] ?? '') !== 'dev') {
        http_response_code(404);
        echo 'Not found';
        exit;
    }
    $pdo = db_require($config);
    $stmt = $pdo->prepare('select id from users where email = :e limit 1');
    $stmt->execute([':e' => 'demo@gear2go.local']);
    $demoId = (string)($stmt->fetchColumn() ?: '');
    if ($demoId === '') {
        flash_set('error', 'Demo user not found. Run sql/002_seed.sql first.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    unset($_SESSION['admin_moderator_ok']);
    $_SESSION['user_id'] = $demoId;
    flash_set('success', 'Logged in as demo.');
    header('Location: ' . g2g_u('/profile'));
    exit;
}

if (route_is($path, '/inbox')) {
    auth_require_login();
    $pdo = db_require($config);
    $uid = (string) auth_user_id();
    $isAdmin = auth_is_admin($pdo, $config);
    $listingParam = trim((string)($_GET['listing'] ?? ''));
    $renterParam = trim((string)($_GET['renter'] ?? ''));

    if ($listingParam !== '') {
        $stmt = $pdo->prepare("
            select l.id, l.title, l.owner_user_id, l.status,
                   u.display_name as owner_name
            from listings l
            join users u on u.id = l.owner_user_id
            where l.id = :id
        ");
        $stmt->execute([':id' => $listingParam]);
        $listing = $stmt->fetch();
        if (!$listing) {
            flash_set('error', 'Listing not found.');
            header('Location: ' . g2g_u('/inbox'));
            exit;
        }

        if ($isAdmin) {
            $ownerId = (string)($listing['owner_user_id'] ?? '');
            if ($ownerId === '') {
                flash_set('error', 'Listing owner not found.');
                header('Location: ' . g2g_u('/inbox'));
                exit;
            }
            if ($renterParam === '') {
                $pickStmt = $pdo->prepare("
                    select case when m.from_user_id = :owner then m.to_user_id else m.from_user_id end as renter_id
                    from messages m
                    where m.listing_id = :lid
                      and ((m.from_user_id = :owner and m.to_user_id <> :owner2) or (m.to_user_id = :owner3 and m.from_user_id <> :owner4))
                      and (m.body like 'Booking request:%' or m.body like 'Booking approved%' or m.body like 'Booking rejected%')
                    group by case when m.from_user_id = :owner5 then m.to_user_id else m.from_user_id end
                    having bool_or(m.body like 'Booking approved%')
                    order by max(m.created_at) desc
                    limit 1
                ");
                $pickStmt->execute([
                    ':lid' => $listingParam,
                    ':owner' => $ownerId, ':owner2' => $ownerId, ':owner3' => $ownerId, ':owner4' => $ownerId, ':owner5' => $ownerId,
                ]);
                $pickedRenter = (string)($pickStmt->fetchColumn() ?: '');
                if ($pickedRenter !== '') {
                    $renterParam = $pickedRenter;
                }
            }
            if ($renterParam === '' || $renterParam === $ownerId) {
                flash_set('error', 'No approved booking found for this listing.');
                header('Location: ' . g2g_u('/inbox'));
                exit;
            }
            $stmt = $pdo->prepare("
                select m.id, m.body, m.created_at, m.from_user_id, m.to_user_id,
                       fu.display_name as from_name, tu.display_name as to_name
                from messages m
                join users fu on fu.id = m.from_user_id
                join users tu on tu.id = m.to_user_id
                where m.listing_id = :lid
                  and (
                    (m.from_user_id = :owner and m.to_user_id = :renter)
                    or (m.from_user_id = :renter2 and m.to_user_id = :owner2)
                  )
                  and (m.body like 'Booking request:%' or m.body like 'Booking approved%' or m.body like 'Booking rejected%')
                order by m.created_at asc
            ");
            $stmt->execute([
                ':lid' => $listingParam,
                ':owner' => $ownerId, ':owner2' => $ownerId,
                ':renter' => $renterParam, ':renter2' => $renterParam,
            ]);
        } else {
            $stmt = $pdo->prepare("
                select m.id, m.body, m.created_at, m.from_user_id, m.to_user_id,
                       fu.display_name as from_name, tu.display_name as to_name
                from messages m
                join users fu on fu.id = m.from_user_id
                join users tu on tu.id = m.to_user_id
                where m.listing_id = :lid and (m.from_user_id = :uid or m.to_user_id = :uid2)
                  and not (:uid3 = any(m.hidden_for))
                order by m.created_at asc
            ");
            $stmt->execute([':lid' => $listingParam, ':uid' => $uid, ':uid2' => $uid, ':uid3' => $uid]);
        }
        $thread = $stmt->fetchAll();
        $otherUserId = null;
        $otherUserName = '';
        if ($isAdmin && $renterParam !== '') {
            $otherUserId = $renterParam;
        }
        foreach ($thread as $m) {
            $from = (string) $m['from_user_id'];
            $to = (string) $m['to_user_id'];
            if ($from !== $uid) {
                $otherUserId = $from;
                $otherUserName = (string) ($m['from_name'] ?? '');
                break;
            }
            if ($to !== $uid) {
                $otherUserId = $to;
                $otherUserName = (string) ($m['to_name'] ?? '');
                break;
            }
        }
        if ($otherUserId === null && $thread) {
            $last = end($thread);
            $otherUserId = (string) $uid === (string) $last['from_user_id'] ? $last['to_user_id'] : $last['from_user_id'];
            $otherUserName = (string) $uid === (string) $last['from_user_id'] ? ($last['to_name'] ?? '') : ($last['from_name'] ?? '');
        }
        if ($otherUserId !== null && $otherUserName === '') {
            $stmt = $pdo->prepare('select display_name from users where id = :id');
            $stmt->execute([':id' => $otherUserId]);
            $otherUserName = (string) ($stmt->fetchColumn() ?: 'User');
        }

        if (($otherUserId === null || $otherUserId === '') && empty($thread)) {
            $ownerId = (string)($listing['owner_user_id'] ?? '');
            if ($ownerId !== '' && $ownerId !== $uid) {
                $otherUserId = $ownerId;
                $otherUserName = (string)($listing['owner_name'] ?? 'Owner');
            }
        }
        view_render(__DIR__ . '/../app/views/inbox.php', [
            'config' => $config,
            'conversations' => [],
            'messages' => [],
            'conversation_listing' => $listing,
            'thread' => $thread,
            'other_user_id' => $otherUserId,
            'other_user_name' => $otherUserName,
            'is_admin' => $isAdmin,
        ]);
        exit;
    }

    if ($isAdmin) {
        $stmt = $pdo->query("
            select
                conv.listing_id, conv.listing_title, conv.renter_id, conv.owner_id,
                conv.msg_count, conv.booking_status, conv.last_at,
                renter.display_name as renter_name,
                owner.display_name as owner_name
            from (
                select
                    l.id as listing_id, l.title as listing_title, l.owner_user_id as owner_id,
                    case when m.from_user_id = l.owner_user_id then m.to_user_id else m.from_user_id end as renter_id,
                    count(*) as msg_count,
                    max(m.created_at) as last_at,
                    case
                        when bool_or(m.body like 'Booking approved%') then 'approved'
                        when bool_or(m.body like 'Booking rejected%') then 'rejected'
                        when bool_or(m.body like 'Booking request:%') then 'pending'
                        else 'chat'
                    end as booking_status
                from messages m
                join listings l on l.id = m.listing_id
                group by l.id, l.title, l.owner_user_id,
                         case when m.from_user_id = l.owner_user_id then m.to_user_id else m.from_user_id end
                having bool_or(m.body like 'Booking approved%')
            ) conv
            join users renter on renter.id = conv.renter_id
            join users owner on owner.id = conv.owner_id
            order by conv.last_at desc
        ");
        $conversations = $stmt->fetchAll();

        // Fetch last message body for each conversation.
        foreach ($conversations as &$conv) {
            $lm = $pdo->prepare("
                select body from messages
                where listing_id = :lid
                  and (
                      (from_user_id = :r and to_user_id = :o)
                      or (from_user_id = :o2 and to_user_id = :r2)
                  )
                  and (body like 'Booking request:%' or body like 'Booking approved%' or body like 'Booking rejected%')
                order by created_at desc limit 1
            ");
            $lm->execute([
                ':lid' => $conv['listing_id'],
                ':r' => $conv['renter_id'], ':o' => $conv['owner_id'],
                ':o2' => $conv['owner_id'], ':r2' => $conv['renter_id'],
            ]);
            $conv['last_body'] = (string)($lm->fetchColumn() ?: '');
        }
        unset($conv);
    } else {
        $stmt = $pdo->prepare("
            select sub.listing_id, sub.listing_title, sub.last_body, sub.last_at, sub.other_user_id,
                   u.display_name as other_user_name,
                   sub.msg_count, sub.has_booking, sub.booking_status
            from (
                select distinct on (l.id)
                    l.id as listing_id, l.title as listing_title,
                    m.body as last_body, m.created_at as last_at,
                    case when m.from_user_id = :uid then m.to_user_id else m.from_user_id end as other_user_id,
                    (select count(*) from messages m2 where m2.listing_id = l.id and (m2.from_user_id = :uid4 or m2.to_user_id = :uid5) and not (:uid8 = any(m2.hidden_for))) as msg_count,
                    exists(select 1 from messages m3 where m3.listing_id = l.id and m3.body like 'Booking request:%' and (m3.from_user_id = :uid6 or m3.to_user_id = :uid7) and not (:uid9 = any(m3.hidden_for))) as has_booking,
                    case
                        when exists(select 1 from messages m4 where m4.listing_id = l.id and m4.body like 'Booking approved%' and not (:uid10 = any(m4.hidden_for))) then 'approved'
                        when exists(select 1 from messages m4 where m4.listing_id = l.id and m4.body like 'Booking rejected%' and not (:uid11 = any(m4.hidden_for))) then 'rejected'
                        when exists(select 1 from messages m4 where m4.listing_id = l.id and m4.body like 'Booking request:%' and not (:uid12 = any(m4.hidden_for))) then 'pending'
                        else 'chat'
                    end as booking_status
                from messages m
                join listings l on l.id = m.listing_id
                where (m.to_user_id = :uid2 or m.from_user_id = :uid3)
                  and not (:uid13 = any(m.hidden_for))
                order by l.id, m.created_at desc
            ) sub
            join users u on u.id = sub.other_user_id
            order by sub.last_at desc
        ");
        $stmt->execute([':uid' => $uid, ':uid2' => $uid, ':uid3' => $uid, ':uid4' => $uid, ':uid5' => $uid, ':uid6' => $uid, ':uid7' => $uid, ':uid8' => $uid, ':uid9' => $uid, ':uid10' => $uid, ':uid11' => $uid, ':uid12' => $uid, ':uid13' => $uid]);
        $conversations = $stmt->fetchAll();
    }
    view_render(__DIR__ . '/../app/views/inbox.php', [
        'config' => $config,
        'conversations' => $conversations,
        'messages' => [],
        'conversation_listing' => null,
        'thread' => null,
        'other_user_id' => null,
        'other_user_name' => null,
        'is_admin' => $isAdmin,
    ]);
    exit;
}

if (route_is($path, '/booking/respond') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $uid = (string)auth_user_id();

    $messageId = trim((string)($_POST['message_id'] ?? ''));
    $action = trim((string)($_POST['action'] ?? ''));
    if ($messageId === '' || !in_array($action, ['approve', 'reject'], true)) {
        flash_set('error', 'Invalid action.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $stmt = $pdo->prepare('select id, listing_id, from_user_id, to_user_id, body from messages where id = :id');
    $stmt->execute([':id' => $messageId]);
    $msg = $stmt->fetch();
    if (!$msg) {
        flash_set('error', 'Message not found.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $body = (string)($msg['body'] ?? '');
    if (!str_starts_with($body, 'Booking request:')) {
        flash_set('error', 'This message is not a booking request.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode((string)($msg['listing_id'] ?? ''))));
        exit;
    }

    $listingId = (string)($msg['listing_id'] ?? '');
    $renterId = (string)($msg['from_user_id'] ?? '');

    $stmt = $pdo->prepare('select id, title, owner_user_id, status from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $listing = $stmt->fetch();
    if (!$listing || (string)($listing['status'] ?? '') !== 'available') {
        flash_set('error', 'Listing not available.');
        header('Location: ' . g2g_u('/inbox'));
        exit;
    }

    $ownerId = (string)($listing['owner_user_id'] ?? '');
    if ($ownerId === '' || $ownerId !== $uid) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }

    // Prevent duplicate decisions.
    $chk = $pdo->prepare("
        select count(*) from messages
        where listing_id = :lid
          and from_user_id = :owner
          and to_user_id = :renter
          and body ilike :marker
    ");
    $chk->execute([
        ':lid' => $listingId,
        ':owner' => $ownerId,
        ':renter' => $renterId,
        ':marker' => '%[req:' . $messageId . ']%',
    ]);
    $already = (int)$chk->fetchColumn();
    if ($already > 0) {
        flash_set('success', 'Decision already sent.');
        header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
        exit;
    }

    $title = (string)($listing['title'] ?? 'listing');
    $requestedDays = 0;
    $requestedTotal = '';
    if (preg_match('/\\[days:(\\d+)\\]/i', $body, $mDays)) {
        $requestedDays = max(0, (int)$mDays[1]);
    }
    if (preg_match('/\\[total:([0-9]+(?:\\.[0-9]{1,2})?)\\]/i', $body, $mTotal)) {
        $requestedTotal = number_format((float)$mTotal[1], 2, '.', '');
    }

    if ($action === 'approve') {
        $decisionText = 'Booking approved for "' . $title . '".';
        if ($requestedDays > 0 || $requestedTotal !== '') {
            $decisionText .= ' Agreed: ' . ($requestedDays > 0 ? ($requestedDays . ' day(s)') : 'duration n/a')
                . ($requestedTotal !== '' ? (' · €' . $requestedTotal) : '');
        }
        $decisionText .= ' [req:' . $messageId . ']';
    } else {
        $decisionText = 'Booking rejected for "' . $title . '". [req:' . $messageId . ']';
    }

    $pdo->prepare('insert into messages (listing_id, from_user_id, to_user_id, body) values (:lid, :from, :to, :body)')
        ->execute([':lid' => $listingId, ':from' => $ownerId, ':to' => $renterId, ':body' => $decisionText]);

    if ($action === 'approve') {
        // Notify admins only after approval, so they only get "both parties agreed" updates.
        $adminEmails = array_values(array_filter(array_map(
            static fn (string $s): string => strtolower(trim($s)),
            (array)($config['admin_emails'] ?? [])
        )));
        if ($adminEmails !== []) {
            $ownerStmt = $pdo->prepare('select email, display_name from users where id = :id limit 1');
            $ownerStmt->execute([':id' => $ownerId]);
            $ownerRow = $ownerStmt->fetch() ?: [];

            $renterStmt = $pdo->prepare('select email, display_name from users where id = :id limit 1');
            $renterStmt->execute([':id' => $renterId]);
            $renterRow = $renterStmt->fetch() ?: [];

            $ownerEmail = (string)($ownerRow['email'] ?? '');
            $ownerName = (string)($ownerRow['display_name'] ?? 'Owner');
            $renterEmail = (string)($renterRow['email'] ?? '');
            $renterName = (string)($renterRow['display_name'] ?? 'Renter');
            $listingTitle = (string)($listing['title'] ?? 'listing');
            $inboxUrl = rtrim(g2g_base_url(), '/') . '/inbox?listing=' . urlencode($listingId) . '&renter=' . urlencode($renterId);
            $durationText = $requestedDays > 0 ? ($requestedDays . ' day(s)') : 'Not specified';
            $totalText = $requestedTotal !== '' ? ('€' . $requestedTotal) : 'Not specified';

            $subject = 'Gear2Go admin: booking agreement reached';
            $html = '<p>A booking request was approved. Both parties are now in agreement.</p>'
                . '<ul>'
                . '<li><strong>Listing:</strong> ' . htmlspecialchars($listingTitle) . '</li>'
                . '<li><strong>Listing ID:</strong> ' . htmlspecialchars($listingId) . '</li>'
                . '<li><strong>Owner:</strong> ' . htmlspecialchars($ownerName) . ' (' . htmlspecialchars($ownerEmail) . ')</li>'
                . '<li><strong>Renter:</strong> ' . htmlspecialchars($renterName) . ' (' . htmlspecialchars($renterEmail) . ')</li>'
                . '<li><strong>Duration:</strong> ' . htmlspecialchars($durationText) . '</li>'
                . '<li><strong>Total amount:</strong> ' . htmlspecialchars($totalText) . '</li>'
                . '</ul>'
                . '<p><a href="' . htmlspecialchars($inboxUrl) . '">Open conversation</a></p>';

            foreach ($adminEmails as $adminEmail) {
                if ($adminEmail === '') {
                    continue;
                }
                mail_send($config, $adminEmail, $subject, $html);
            }
        }
    }

    flash_set('success', $action === 'approve' ? 'Booking approved.' : 'Booking rejected.');
    header('Location: ' . g2g_u('/inbox?listing=' . urlencode($listingId)));
    exit;
}

if (route_is($path, '/auth/register') && $method === 'POST') {
    $pdo = db_require($config);
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $displayName = trim((string)($_POST['display_name'] ?? ''));

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('error', 'Invalid email address.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    if (strlen($password) < 8) {
        flash_set('error', 'Password must be at least 8 characters.');
        header('Location: ' . g2g_u('/login'));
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
        header('Location: ' . g2g_u('/login'));
        exit;
    }

    $token = token_generate();
    $tokenHash = token_hash($token);
    $expiresAt = (new DateTimeImmutable('+1 day'))->format('c');
    $pdo->prepare('insert into email_verifications (user_id, token_hash, expires_at) values (:uid, :th, :exp)')
        ->execute([':uid' => $userId, ':th' => $tokenHash, ':exp' => $expiresAt]);

    $confirmUrl = rtrim(g2g_base_url(), '/') . '/auth/confirm?token=' . urlencode($token);
    $subject = 'Confirm your Gear2Go account';
    $body = '<p>Confirm your account by clicking this link:</p><p><a href="' . htmlspecialchars($confirmUrl) . '">' . htmlspecialchars($confirmUrl) . '</a></p>';
    mail_send($config, $email, $subject, $body);

    flash_set('success', 'Registration successful. Check your email (or storage/mail.log) for the confirmation link.');
    header('Location: ' . g2g_u('/login'));
    exit;
}

if (route_is($path, '/auth/confirm')) {
    $pdo = db_require($config);
    $token = (string)($_GET['token'] ?? '');
    if ($token === '') {
        flash_set('error', 'Missing token.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $th = token_hash($token);
    $stmt = $pdo->prepare('select user_id, expires_at from email_verifications where token_hash = :th');
    $stmt->execute([':th' => $th]);
    $row = $stmt->fetch();
    if (!$row) {
        flash_set('error', 'Invalid token.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $expiresAt = new DateTimeImmutable((string)$row['expires_at']);
    if ($expiresAt < new DateTimeImmutable()) {
        flash_set('error', 'Token expired.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $uid = (string)$row['user_id'];
    $pdo->prepare('update users set email_verified_at = now() where id = :uid')->execute([':uid' => $uid]);
    $pdo->prepare('delete from email_verifications where user_id = :uid')->execute([':uid' => $uid]);

    flash_set('success', 'Email confirmed. You can now log in.');
    header('Location: ' . g2g_u('/login'));
    exit;
}

if (route_is($path, '/auth/login') && $method === 'POST') {
    $pdo = db_require($config);
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $adminCode = trim((string)($_POST['admin_code'] ?? ''));

    // Simple built-in admin credentials (no separate URL).
    // If the admin user doesn't exist yet, create it as verified.
    if ($email === 'admin@gmail.com' && $password === 'admin123') {
        $stmt = $pdo->prepare('select id from users where email = :email');
        $stmt->execute([':email' => $email]);
        $adminId = (string)($stmt->fetchColumn() ?: '');
        if ($adminId === '') {
            $hash = password_hash_bcrypt($password);
            $stmt = $pdo->prepare("insert into users (email, password_hash, display_name, email_verified_at) values (:email, :hash, :name, now()) returning id");
            $stmt->execute([
                ':email' => $email,
                ':hash' => $hash,
                ':name' => 'Admin',
            ]);
            $adminId = (string)$stmt->fetchColumn();
        }

        $_SESSION['user_id'] = $adminId;
        $_SESSION['admin_moderator_ok'] = [
            'type' => 'admin_console',
            'expires_at' => time() + 60 * 60, // 60 minutes
        ];
        flash_set('success', 'Admin logged in.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    $stmt = $pdo->prepare('select id, password_hash, email_verified_at from users where email = :email');
    $stmt->execute([':email' => $email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify_bcrypt($password, (string)$u['password_hash'])) {
        flash_set('error', 'Invalid credentials.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    if (empty($u['email_verified_at'])) {
        flash_set('error', 'Please confirm your email before logging in.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }

    // Default: normal login does not unlock /admin moderation.
    unset($_SESSION['admin_moderator_ok']);
    // Optional: allow admin unlock from the same login form (if provided).
    $expectedCode = (string)($config['admin_login_code'] ?? '');
    if ($adminCode !== '' && $expectedCode !== '' && hash_equals($expectedCode, $adminCode)) {
        $_SESSION['admin_moderator_ok'] = [
            'type' => 'admin_console',
            'expires_at' => time() + 10 * 60, // 10 minutes
        ];
    }
    $_SESSION['user_id'] = (string)$u['id'];
    flash_set('success', 'Logged in.');
    header('Location: ' . g2g_u(!empty($_SESSION['admin_moderator_ok']) ? '/profile' : '/'));
    exit;
}

if (route_is($path, '/logout')) {
    // Also lock admin moderation, even if user_id stays in session.
    unset($_SESSION['admin_moderator_ok']);
    session_destroy();
    header('Location: ' . g2g_u('/'));
    exit;
}

if (route_is($path, '/profile')) {
    auth_require_login();
    $pdo = db_require($config);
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

    $viewerId = (string) auth_user_id();
    if ($viewerId === (string) $userId) {
        $stmt = $pdo->prepare("select id, title, price_per_day, location_text, lat, lng, photos, status, created_at from listings where owner_user_id = :id order by created_at desc limit 100");
    } else {
        $stmt = $pdo->prepare("select id, title, price_per_day, location_text, lat, lng, photos, status, created_at from listings where owner_user_id = :id and status = 'available' order by created_at desc limit 100");
    }
    $stmt->execute([':id' => $userId]);
    $userListings = $stmt->fetchAll();

    $stmt = $pdo->prepare("select rating, comment, created_at from reviews where reviewed_user_id = :id and status = 'approved' order by created_at desc limit 200");
    $stmt->execute([':id' => $userId]);
    $reviews = $stmt->fetchAll();

    $isSelf = $viewerId === (string) $user['id'];
    $canReview = !$isSelf && $viewerId !== '';
    $canModerate = admin_moderation_is_unlocked();

    $pendingReviewsRows = [];
    if ($canModerate) {
        $pendingReviewsRows = $pdo->query("
            select r.id, r.rating, r.comment, r.created_at,
                   reviewer.display_name as reviewer_name,
                   reviewed.display_name as reviewed_name,
                   reviewed.id as reviewed_user_id
            from reviews r
            join users reviewer on reviewer.id = r.reviewer_user_id
            join users reviewed on reviewed.id = r.reviewed_user_id
            where r.status = 'pending'
            order by r.created_at desc
            limit 200
        ")->fetchAll();
    }

    view_render(__DIR__ . '/../app/views/profile.php', [
        'config' => $config,
        'user' => $user,
        'user_listings' => $userListings,
        'reviews' => $reviews,
        'is_self' => $isSelf,
        'can_review' => $canReview,
        'is_admin' => $canModerate,
        'pending_reviews' => $pendingReviewsRows,
    ]);
    exit;
}

if (route_is($path, '/profile/edit')) {
    auth_require_login();
    $pdo = db_require($config);
    $uid = (string) auth_user_id();
    $stmt = $pdo->prepare('select id, email, display_name from users where id = :id');
    $stmt->execute([':id' => $uid]);
    $user = $stmt->fetch();
    if (!$user) {
        flash_set('error', 'User not found.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    view_render(__DIR__ . '/../app/views/profile_edit.php', ['config' => $config, 'user' => $user]);
    exit;
}

if (route_is($path, '/profile/update') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $displayName = trim((string) ($_POST['display_name'] ?? ''));
    if ($displayName === '' || strlen($displayName) > 120) {
        flash_set('error', 'Display name is required (max 120 characters).');
        header('Location: ' . g2g_u('/profile/edit'));
        exit;
    }
    $uid = (string) auth_user_id();
    $pdo->prepare('update users set display_name = :n where id = :id')->execute([':n' => $displayName, ':id' => $uid]);
    flash_set('success', 'Profile updated.');
    header('Location: ' . g2g_u('/profile'));
    exit;
}

if (route_is($path, '/reviews/create') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $reviewedId = (string) ($_POST['reviewed_user_id'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim((string) ($_POST['comment'] ?? ''));
    $reviewerId = (string) auth_user_id();
    if ($reviewedId === '' || $reviewedId === $reviewerId) {
        flash_set('error', 'Invalid review target.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    if ($rating < 1 || $rating > 5 || $comment === '' || strlen($comment) > 2000) {
        flash_set('error', 'Rating 1–5 and a comment are required.');
        header('Location: ' . g2g_u('/profile?user=' . urlencode($reviewedId)));
        exit;
    }
    $chk = $pdo->prepare('select id from users where id = :id');
    $chk->execute([':id' => $reviewedId]);
    if (!$chk->fetch()) {
        flash_set('error', 'User not found.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    try {
        $pdo->prepare("insert into reviews (reviewer_user_id, reviewed_user_id, rating, comment, status) values (:r, :t, :rating, :c, 'pending')")
            ->execute([':r' => $reviewerId, ':t' => $reviewedId, ':rating' => $rating, ':c' => $comment]);
    } catch (Throwable $e) {
        flash_set('error', 'Could not submit review (maybe you already reviewed this host).');
        header('Location: ' . g2g_u('/profile?user=' . urlencode($reviewedId)));
        exit;
    }
    flash_set('success', 'Review submitted. It will appear after admin approval.');
    header('Location: ' . g2g_u('/profile?user=' . urlencode($reviewedId)));
    exit;
}

if (route_is($path, '/list-your-gear')) {
    auth_require_login();
    view_render(__DIR__ . '/../app/views/list_your_gear.php', ['config' => $config]);
    exit;
}

if (route_is($path, '/listings/delete') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $listingId = trim((string)($_POST['listing_id'] ?? ''));
    if ($listingId === '') {
        flash_set('error', 'Missing listing.');
        header('Location: ' . g2g_u('/search'));
        exit;
    }

    $uid = (string)auth_user_id();
    $isAdmin = auth_is_admin($pdo, $config);

    $stmt = $pdo->prepare('select owner_user_id, title from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $row = $stmt->fetch();

    if (!$row) {
        flash_set('error', 'Listing not found.');
        header('Location: ' . g2g_u('/search'));
        exit;
    }

    $isOwner = (string)($row['owner_user_id'] ?? '') === $uid;
    if (!$isOwner && !$isAdmin) {
        flash_set('error', 'You do not have permission to delete this listing.');
        header('Location: ' . g2g_u('/listing?id=' . urlencode($listingId)));
        exit;
    }

    $pdo->prepare('delete from messages where listing_id = :lid')->execute([':lid' => $listingId]);
    $pdo->prepare('delete from listings where id = :id')->execute([':id' => $listingId]);

    flash_set('success', 'Listing "' . htmlspecialchars((string)($row['title'] ?? '')) . '" has been deleted.');
    header('Location: ' . g2g_u('/search'));
    exit;
}

if (route_is($path, '/listings/edit')) {
    auth_require_login();
    $pdo = db_require($config);
    $id = (string)($_GET['id'] ?? '');
    if ($id === '') {
        flash_set('error', 'Missing listing.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    $uid = (string) auth_user_id();
    $stmt = $pdo->prepare('select id, owner_user_id, title, description, category, price_per_day, location_text, lat, lng, status from listings where id = :id');
    $stmt->execute([':id' => $id]);
    $listing = $stmt->fetch();
    if (!$listing) {
        flash_set('error', 'Listing not found.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    if ((string)($listing['owner_user_id'] ?? '') !== $uid) {
        http_response_code(403);
        flash_set('error', 'You cannot edit this listing.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    view_render(__DIR__ . '/../app/views/listing_edit.php', ['config' => $config, 'listing' => $listing]);
    exit;
}

if (route_is($path, '/listings/create') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $status = 'available';

    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $category = trim((string)($_POST['category'] ?? ''));
    $price = (string)($_POST['price_per_day'] ?? '');
    $location = trim((string)($_POST['location_text'] ?? ''));
    $placeName = trim((string)($_POST['place_name'] ?? ''));
    $lat = trim((string)($_POST['lat'] ?? ''));
    $lng = trim((string)($_POST['lng'] ?? ''));

    if ($title === '' || $description === '' || $category === '' || $price === '' || $location === '') {
        flash_set('error', 'Please fill all required fields.');
        header('Location: ' . g2g_u('/list-your-gear'));
        exit;
    }

    // Fallback: when lat/lng are missing, try to geocode from place name.
    if ($placeName !== '' && ($lat === '' || $lng === '')) {
        $query = $placeName;
        if ($location !== '') {
            $query .= ', ' . $location;
        }
        $geo = g2g_geocode_nominatim($query);
        if ($geo) {
            $lat = (string)$geo['lat'];
            $lng = (string)$geo['lng'];
        }
    }

    $photos = [];
    if (!empty($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
        $count = min(count($_FILES['photos']['name']), 6);
        $maxBytesPerImage = 5 * 1024 * 1024; // 5MB
        for ($i = 0; $i < $count; $i++) {
            $tmp = (string)($_FILES['photos']['tmp_name'][$i] ?? '');
            if (!is_uploaded_file($tmp)) {
                continue;
            }

            $size = (int)($_FILES['photos']['size'][$i] ?? 0);
            if ($size <= 0 || $size > $maxBytesPerImage) {
                continue;
            }

            $mime = '';
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo !== false) {
                    $detected = finfo_file($finfo, $tmp);
                    if (is_string($detected)) {
                        $mime = $detected;
                    }
                    finfo_close($finfo);
                }
            }

            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                continue;
            }

            $bin = @file_get_contents($tmp);
            if (!is_string($bin) || $bin === '') {
                continue;
            }

            // Store as data URL in DB so all app instances can render images (shared DB, separate filesystems).
            $photos[] = 'data:' . $mime . ';base64,' . base64_encode($bin);
        }
    }

    $ownerId = (string)auth_user_id();
    $stmt = $pdo->prepare("insert into listings (owner_user_id, title, description, category, price_per_day, location_text, lat, lng, photos, status)
                           values (:uid, :t, :d, :c, :p, :loc, :lat, :lng, :photos::jsonb, :status)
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
        ':status' => $status,
    ]);
    $id = (string)$stmt->fetchColumn();

    flash_set('success', 'Listing published! It is now visible in search and on the map.');
    header('Location: ' . g2g_u('/listing?id=' . urlencode($id)));
    exit;
}

if (route_is($path, '/listings/update') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);

    $listingId = (string)($_POST['listing_id'] ?? '');
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $category = trim((string)($_POST['category'] ?? ''));
    $price = (string)($_POST['price_per_day'] ?? '');
    $location = trim((string)($_POST['location_text'] ?? ''));
    $placeName = trim((string)($_POST['place_name'] ?? ''));
    $lat = trim((string)($_POST['lat'] ?? ''));
    $lng = trim((string)($_POST['lng'] ?? ''));

    if ($listingId === '' || $title === '' || $description === '' || $category === '' || $price === '' || $location === '') {
        flash_set('error', 'Please fill all required fields.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    $uid = (string) auth_user_id();
    $stmt = $pdo->prepare('select owner_user_id from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $ownerId = (string)($stmt->fetchColumn() ?: '');
    if ($ownerId === '') {
        flash_set('error', 'Listing not found.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    if ($ownerId !== $uid) {
        http_response_code(403);
        flash_set('error', 'You cannot edit this listing.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    if ($placeName !== '' && ($lat === '' || $lng === '')) {
        $query = $placeName;
        if ($location !== '') {
            $query .= ', ' . $location;
        }
        $geo = g2g_geocode_nominatim($query);
        if ($geo) {
            $lat = (string)$geo['lat'];
            $lng = (string)$geo['lng'];
        }
    }

    $pdo->prepare('update listings set title = :t, description = :d, category = :c, price_per_day = :p, location_text = :loc, lat = :lat, lng = :lng where id = :id')
        ->execute([
            ':id' => $listingId,
            ':t' => $title,
            ':d' => $description,
            ':c' => $category,
            ':p' => $price,
            ':loc' => $location,
            ':lat' => ($lat === '' ? null : (float)$lat),
            ':lng' => ($lng === '' ? null : (float)$lng),
        ]);

    flash_set('success', 'Listing updated.');
    header('Location: ' . g2g_u('/listing?id=' . urlencode($listingId)));
    exit;
}

if (route_is($path, '/listings/delete') && $method === 'POST') {
    auth_require_login();
    $pdo = db_require($config);
    $listingId = (string)($_POST['listing_id'] ?? '');
    if ($listingId === '') {
        flash_set('error', 'Missing listing.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    $uid = (string) auth_user_id();
    $stmt = $pdo->prepare('select owner_user_id from listings where id = :id');
    $stmt->execute([':id' => $listingId]);
    $ownerId = (string)($stmt->fetchColumn() ?: '');
    if ($ownerId === '') {
        flash_set('error', 'Listing not found.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    if ($ownerId !== $uid) {
        http_response_code(403);
        flash_set('error', 'You cannot delete this listing.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }

    $pdo->prepare('delete from listings where id = :id')->execute([':id' => $listingId]);
    flash_set('success', 'Listing deleted.');
    header('Location: ' . g2g_u('/profile'));
    exit;
}

if (route_is($path, '/moderation/reviews/approve') && $method === 'POST') {
    if (!admin_moderation_is_unlocked()) {
        http_response_code(403);
        exit;
    }
    $pdo = db_require($config);
    $id = (string) ($_POST['review_id'] ?? '');
    $action = (string) ($_POST['action'] ?? 'approve');
    if ($id === '') {
        flash_set('error', 'Missing review.');
        header('Location: ' . g2g_u('/profile'));
        exit;
    }
    if ($action === 'reject') {
        $pdo->prepare("delete from reviews where id = :id and status = 'pending'")->execute([':id' => $id]);
        flash_set('success', 'Review rejected.');
    } else {
        $pdo->prepare("update reviews set status = 'approved' where id = :id and status = 'pending'")->execute([':id' => $id]);
        flash_set('success', 'Review approved.');
    }
    header('Location: ' . g2g_u('/profile'));
    exit;
}

// /admin/login has been removed. Admin unlock happens via /login (admin credentials).

if (route_is($path, '/admin/logout')) {
    unset($_SESSION['admin_moderator_ok']);
    header('Location: ' . g2g_u(auth_user_id() !== null ? '/profile' : '/login'));
    exit;
}

if (route_is($path, '/admin')) {
    if (!admin_moderation_is_unlocked()) {
        flash_set('error', 'Admin access required.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $pdo = db_require($config);
    $pendingReviews = (int) $pdo->query("select count(*) from reviews where status = 'pending'")->fetchColumn();
    view_render(__DIR__ . '/../app/views/admin_dashboard.php', [
        'config' => $config,
        'pending_reviews' => $pendingReviews,
    ]);
    exit;
}

if (route_is($path, '/admin/reviews')) {
    if (!admin_moderation_is_unlocked()) {
        flash_set('error', 'Admin access required.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $pdo = db_require($config);
    $stmt = $pdo->query("
        select r.id, r.rating, r.comment, r.created_at,
               reviewer.display_name as reviewer_name,
               reviewed.display_name as reviewed_name,
               reviewed.id as reviewed_user_id
        from reviews r
        join users reviewer on reviewer.id = r.reviewer_user_id
        join users reviewed on reviewed.id = r.reviewed_user_id
        where r.status = 'pending'
        order by r.created_at desc
    ");
    $rows = $stmt->fetchAll();
    view_render(__DIR__ . '/../app/views/admin_reviews.php', ['config' => $config, 'rows' => $rows]);
    exit;
}

if (route_is($path, '/admin/reviews/approve') && $method === 'POST') {
    if (!admin_moderation_is_unlocked()) {
        flash_set('error', 'Admin access required.');
        header('Location: ' . g2g_u('/login'));
        exit;
    }
    $pdo = db_require($config);
    $id = (string) ($_POST['review_id'] ?? '');
    $action = (string) ($_POST['action'] ?? 'approve');
    if ($id === '') {
        flash_set('error', 'Missing review.');
        header('Location: ' . g2g_u('/admin/reviews'));
        exit;
    }
    if ($action === 'reject') {
        $pdo->prepare("delete from reviews where id = :id and status = 'pending'")->execute([':id' => $id]);
        flash_set('success', 'Review rejected.');
    } else {
        $pdo->prepare("update reviews set status = 'approved' where id = :id and status = 'pending'")->execute([':id' => $id]);
        flash_set('success', 'Review approved.');
    }
    header('Location: ' . g2g_u('/admin/reviews'));
    exit;
}

if (route_is($path, '/_health/db')) {
    header('Content-Type: application/json; charset=utf-8');
    try {
        $pdo = db_connect($config);
        $row = $pdo->query('select 1 as ok')->fetch();
        echo json_encode([
            'ok' => true,
            'db' => $row,
            'debug' => array_merge($config['debug'] ?? [], [
                'db_host' => $config['db']['host'] ?? null,
                'db_name' => $config['db']['name'] ?? null,
                'db_user' => $config['db']['user'] ?? null,
            ]),
        ], JSON_PRETTY_PRINT);
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'ok' => false,
            'error' => $e->getMessage(),
            'debug' => array_merge($config['debug'] ?? [], [
                'db_host' => $config['db']['host'] ?? null,
                'db_name' => $config['db']['name'] ?? null,
                'db_user' => $config['db']['user'] ?? null,
            ]),
        ], JSON_PRETTY_PRINT);
    }
    exit;
}

http_response_code(404);
echo '404 Not Found';

