<?php
// Admin-index.php: dashboard overview
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

// One query for all the headline numbers
$stats = $conn->query("
    SELECT
        (SELECT COUNT(*) FROM products)                                  AS products,
        (SELECT COUNT(*) FROM products WHERE stock <= 5)                 AS low_stock,
        (SELECT COUNT(*) FROM users)                                     AS users,
        (SELECT COUNT(*) FROM orders WHERE status = 'pending')           AS pending,
        (SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = 'delivered') AS revenue
")->fetch_assoc();

$recent = $conn->query("
    SELECT o.order_number, o.total, o.status, o.created_at, u.full_name
    FROM orders o JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC LIMIT 6
");

$lowStock = $conn->query("SELECT id, name, stock, image_url FROM products ORDER BY stock ASC LIMIT 5");

sr_admin_head('Dashboard');
sr_admin_nav('home', $admin, 'Welcome back, ' . ($admin['full_name'] ?: $admin['username']));
?>
<main class="sr-main">
    <section class="sr-stats">
        <a class="sr-card sr-stat sr-rise" href="Admin-sales.php">
            <div class="sr-stat__icon tone-gold"><?php echo sr_icon('coin'); ?></div>
            <div class="sr-stat__label">Revenue (delivered)</div>
            <div class="sr-stat__value">₱<?php echo number_format($stats['revenue'], 2); ?></div>
        </a>
        <a class="sr-card sr-stat sr-rise" href="Admin-tracker.php">
            <div class="sr-stat__icon tone-blue"><?php echo sr_icon('clock'); ?></div>
            <div class="sr-stat__label">Pending orders</div>
            <div class="sr-stat__value"><?php echo (int)$stats['pending']; ?></div>
        </a>
        <a class="sr-card sr-stat sr-rise" href="Admin-product.php">
            <div class="sr-stat__icon tone-green"><?php echo sr_icon('box'); ?></div>
            <div class="sr-stat__label">Products</div>
            <div class="sr-stat__value"><?php echo (int)$stats['products']; ?></div>
        </a>
        <a class="sr-card sr-stat sr-rise" href="users-table.php">
            <div class="sr-stat__icon tone-red"><?php echo sr_icon('users'); ?></div>
            <div class="sr-stat__label">Customers</div>
            <div class="sr-stat__value"><?php echo (int)$stats['users']; ?></div>
        </a>
    </section>

    <div class="row g-4">
        <div class="col-xl-8">
            <section class="sr-card h-100">
                <div class="sr-card__head">
                    <h2>Recent orders</h2>
                    <a href="Admin-tracker.php" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="sr-table-wrap">
                    <table class="table">
                        <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if ($recent && $recent->num_rows): while ($o = $recent->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($o['order_number']); ?></td>
                                <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                                <td class="text-secondary"><?php echo date('M j, Y', strtotime($o['created_at'])); ?></td>
                                <td>₱<?php echo number_format($o['total'], 2); ?></td>
                                <td><?php echo sr_status_badge($o['status']); ?></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="5" class="sr-empty">No orders yet.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="sr-card h-100">
                <div class="sr-card__head">
                    <h2>Lowest stock</h2>
                    <?php if ($stats['low_stock'] > 0): ?>
                        <span class="sr-badge tone-red"><?php echo (int)$stats['low_stock']; ?> low</span>
                    <?php endif; ?>
                </div>
                <div class="sr-card__body d-flex flex-column gap-3">
                    <?php if ($lowStock && $lowStock->num_rows): while ($p = $lowStock->fetch_assoc()): ?>
                        <a href="Admin-edit.php?id=<?php echo (int)$p['id']; ?>" class="d-flex align-items-center gap-3 text-decoration-none text-reset">
                            <img class="sr-thumb" loading="lazy" src="<?php echo htmlspecialchars($p['image_url']); ?>" alt="">
                            <div class="flex-grow-1 text-truncate fw-semibold"><?php echo htmlspecialchars($p['name']); ?></div>
                            <span class="sr-badge <?php echo $p['stock'] <= 5 ? 'tone-red' : 'tone-green'; ?>"><?php echo (int)$p['stock']; ?> left</span>
                        </a>
                    <?php endwhile; else: ?>
                        <p class="text-secondary m-0">No products yet. <a href="Admin-create.php">Add your first one</a>.</p>
                    <?php endif; ?>
                    <a href="Admin-create.php" class="btn sr-btn-gold mt-2"><?php echo sr_icon('plus'); ?> Add product</a>
                </div>
            </section>
        </div>
    </div>
</main>
<?php sr_admin_end(); ?>
