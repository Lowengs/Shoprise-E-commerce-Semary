<?php
// Admin-sales.php: sales report for delivered orders
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

$sum = $conn->query("
    SELECT COUNT(*) AS orders, COALESCE(SUM(total), 0) AS revenue, COALESCE(AVG(total), 0) AS avg_order
    FROM orders WHERE status = 'delivered'
")->fetch_assoc();

// Revenue per day, last 30 days, for the chart
$daily = $conn->query("
    SELECT DATE(created_at) AS day, SUM(total) AS revenue
    FROM orders
    WHERE status = 'delivered' AND created_at >= CURDATE() - INTERVAL 29 DAY
    GROUP BY DATE(created_at)
");
$byDay = [];
while ($daily && $r = $daily->fetch_assoc()) $byDay[$r['day']] = (float)$r['revenue'];
$labels = []; $values = [];
for ($i = 29; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $labels[] = date('M j', strtotime($d));
    $values[] = $byDay[$d] ?? 0;
}

$sales = $conn->query("
    SELECT o.created_at, o.order_number, o.total, o.address, o.payment_method, u.full_name
    FROM orders o JOIN users u ON o.user_id = u.id
    WHERE o.status = 'delivered'
    ORDER BY o.created_at DESC
");

sr_admin_head('Sales');
sr_admin_nav('sales', $admin, 'Sales report');
?>
<main class="sr-main">
    <section class="sr-stats">
        <div class="sr-card sr-stat sr-rise">
            <div class="sr-stat__icon tone-gold"><?php echo sr_icon('coin'); ?></div>
            <div class="sr-stat__label">Total revenue</div>
            <div class="sr-stat__value">₱<?php echo number_format($sum['revenue'], 2); ?></div>
        </div>
        <div class="sr-card sr-stat sr-rise">
            <div class="sr-stat__icon tone-green"><?php echo sr_icon('truck'); ?></div>
            <div class="sr-stat__label">Delivered orders</div>
            <div class="sr-stat__value"><?php echo (int)$sum['orders']; ?></div>
        </div>
        <div class="sr-card sr-stat sr-rise">
            <div class="sr-stat__icon tone-blue"><?php echo sr_icon('chart'); ?></div>
            <div class="sr-stat__label">Average order</div>
            <div class="sr-stat__value">₱<?php echo number_format($sum['avg_order'], 2); ?></div>
        </div>
    </section>

    <section class="sr-card mb-4 sr-rise">
        <div class="sr-card__head"><h2>Revenue, last 30 days</h2></div>
        <div class="sr-card__body"><div style="height:300px"><canvas id="salesChart"></canvas></div></div>
    </section>

    <section class="sr-card sr-rise">
        <div class="sr-card__head"><h2>Delivered orders</h2></div>
        <div class="sr-table-wrap">
            <table class="table">
                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Ship to</th><th>Payment</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                <?php if ($sales && $sales->num_rows): while ($row = $sales->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?php echo htmlspecialchars($row['order_number']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td class="text-secondary text-nowrap"><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                        <td class="text-secondary" style="max-width:260px"><div class="text-truncate"><?php echo htmlspecialchars($row['address']); ?></div></td>
                        <td class="text-capitalize"><?php echo htmlspecialchars($row['payment_method']); ?></td>
                        <td class="text-end fw-semibold">₱<?php echo number_format($row['total'], 2); ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="6" class="sr-empty">No delivered orders yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script>
window.addEventListener('load', function () {
    if (!window.Chart) return;
    const ctx = document.getElementById('salesChart');
    const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 300);
    grad.addColorStop(0, 'rgba(201,154,46,.35)');
    grad.addColorStop(1, 'rgba(201,154,46,0)');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode($values); ?>,
                borderColor: '#c99a2e', backgroundColor: grad, fill: true,
                tension: .35, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false },
                tooltip: { callbacks: { label: c => '₱' + c.parsed.y.toLocaleString(undefined, { minimumFractionDigits: 2 }) } } },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8, color: '#7a6d63' } },
                y: { beginAtZero: true, grid: { color: '#eee7df' }, ticks: { color: '#7a6d63', callback: v => '₱' + v.toLocaleString() } }
            }
        }
    });
});
</script>
<?php sr_admin_end(); ?>
