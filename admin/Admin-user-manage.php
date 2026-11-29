<?php
// Admin-user-manage.php: pick which accounts to manage
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

$counts = $conn->query("SELECT (SELECT COUNT(*) FROM users) AS users, (SELECT COUNT(*) FROM admins) AS admins")->fetch_assoc();

sr_admin_head('Users & Admins');
sr_admin_nav('users', $admin, 'Users & Admins');
?>
<main class="sr-main">
    <div class="sr-tiles">
        <a href="users-table.php" class="sr-card sr-tile sr-rise">
            <div class="sr-stat__icon tone-green"><?php echo sr_icon('users'); ?></div>
            <div>
                <h3>Customers</h3>
                <p><?php echo (int)$counts['users']; ?> accounts. View, edit or remove shoppers.</p>
            </div>
        </a>
        <a href="admin-table.php" class="sr-card sr-tile sr-rise">
            <div class="sr-stat__icon tone-gold"><?php echo sr_icon('shield'); ?></div>
            <div>
                <h3>Admins</h3>
                <p><?php echo (int)$counts['admins']; ?> accounts. Manage who can run the store.</p>
            </div>
        </a>
        <a href="Adminuser-create.php" class="sr-card sr-tile sr-rise">
            <div class="sr-stat__icon tone-blue"><?php echo sr_icon('plus'); ?></div>
            <div>
                <h3>New admin</h3>
                <p>Give someone access to this dashboard.</p>
            </div>
        </a>
    </div>
</main>
<?php sr_admin_end(); ?>
