<?php
// Shared admin layout: sidebar, top bar, head tags and icons.
// Usage (new pages):   sr_admin_head('Title'); sr_admin_nav('products', $admin, 'Title'); ... sr_admin_end();
// Usage (older pages): replace their <header> with sr_admin_nav('products', $admin, 'Title', true);

function sr_icon($name) {
    $p = [
        'home'     => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'box'      => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>',
        'chart'    => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
        'truck'    => '<path d="M1 4h14v12H1zM15 9h4l3 3v4h-7z"/><circle cx="5.5" cy="18.5" r="2"/><circle cx="18.5" cy="18.5" r="2"/>',
        'coin'     => '<circle cx="12" cy="12" r="9"/><path d="M15 9.5c-.5-1-1.6-1.5-3-1.5-1.7 0-3 .8-3 2s1.3 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.4 0-2.5-.5-3-1.5M12 6v2M12 16v2"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'edit'     => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
        'trash'    => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
        'menu'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
        'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($p[$name] ?? '') . '</svg>';
}

function sr_admin_head($title) {
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> | Shoprise Admin</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="../css/admin.css" rel="stylesheet">
    <link rel="icon" href="../pic/logonatinnobg.png" type="image/png">
</head>
<body class="sr-admin">
<?php
}

function sr_admin_nav($active, $admin, $title, $legacy = false) {
    $links = [
        'home'     => ['Admin-index.php', 'Dashboard', 'home'],
        'products' => ['Admin-product.php', 'Products', 'box'],
        'orders'   => ['Admin-tracker.php', 'Orders', 'truck'],
        'sales'    => ['Admin-sales.php', 'Sales', 'chart'],
        'users'    => ['Admin-user-manage.php', 'Users & Admins', 'users'],
    ];
    $pp = $admin['profile_picture'] ?? '';
    if ($pp === '') {
        $pic = '../pic/pfp.png';
    } elseif (strpos($pp, '/') !== false) {
        $pic = '../' . ltrim(preg_replace('#^(\.\./)+#', '', $pp), '/');   // stored as a path like pic/Profile/x.jpg
    } else {
        $pic = '../pic/Profile/' . $pp;                                     // stored as a bare file name
    }
    $name = $admin['full_name'] ?? ($admin['username'] ?? 'Admin');
    if ($legacy) {
        // Older pages have their own <head>; pull in the theme and switch the body over.
        echo '<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700;800&display=swap" rel="stylesheet">';
        echo '<link href="../css/admin.css" rel="stylesheet">';
        echo '<script>document.body.classList.add("sr-admin","sr-legacy");</script>';
    }
    ?>
<aside class="sr-side" id="srSide">
    <a class="sr-side__brand" href="Admin-index.php">
        <img src="../pic/logonatinnobg.png" alt="" width="38" height="38">
        <span>Shop<em>rise</em></span>
    </a>
    <div class="sr-side__label">Menu</div>
    <ul class="sr-nav">
        <?php foreach ($links as $key => [$href, $label, $icon]): ?>
            <li><a href="<?php echo $href; ?>" class="<?php echo $key === $active ? 'is-active' : ''; ?>"><?php echo sr_icon($icon) . htmlspecialchars($label); ?></a></li>
        <?php endforeach; ?>
    </ul>
    <a class="sr-side__me" href="Admin-profile.php" title="Edit profile">
        <img src="<?php echo htmlspecialchars($pic); ?>" alt="" width="38" height="38" onerror="this.src='../pic/pfp.png'">
        <span><strong><?php echo htmlspecialchars($name); ?></strong><small>Edit profile</small></span>
    </a>
    <a class="sr-logout" href="Admin-logout.php">Log out</a>
</aside>
<div class="sr-scrim" onclick="document.body.classList.remove('sr-nav-open')"></div>
<div class="sr-top">
    <button class="sr-burger" type="button" aria-label="Open menu" onclick="document.body.classList.toggle('sr-nav-open')"><?php echo sr_icon('menu'); ?></button>
    <div>
        <div class="sr-crumb">Shoprise Admin</div>
        <h1><?php echo htmlspecialchars($title); ?></h1>
    </div>
</div>
<?php
}

function sr_admin_end() {
    ?>
</body>
</html>
<?php
}

function sr_status_badge($status) {
    $s = strtolower((string)$status);
    $tone = ['delivered' => 'tone-green', 'cancelled' => 'tone-red', 'pending' => 'tone-gold'][$s] ?? 'tone-blue';
    return '<span class="sr-badge ' . $tone . '">' . htmlspecialchars($s ?: 'pending') . '</span>';
}

// Loads the signed-in admin or sends the visitor to the login page.
function sr_require_admin() {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (!isset($_SESSION['admin_id'])) {
        header('Location: Admin-login.php');
        exit();
    }
    $admin = getAdminById($_SESSION['admin_id']);
    if ($admin === false) {
        session_destroy();
        header('Location: Admin-login.php');
        exit();
    }
    return $admin;
}
