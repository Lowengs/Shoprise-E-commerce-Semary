<?php
// Admin-tracker.php: all orders, grouped by status
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

$result = $conn->query("
    SELECT o.id, o.created_at, o.order_number, o.total, o.address, o.payment_method,
           LOWER(COALESCE(o.status, 'pending')) AS status, u.full_name
    FROM orders o JOIN users u ON o.user_id = u.id
    ORDER BY o.created_at DESC
");
$orders = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$counts = ['pending' => 0, 'delivered' => 0, 'cancelled' => 0];
foreach ($orders as $o) {
    if (isset($counts[$o['status']])) $counts[$o['status']]++;
}

sr_admin_head('Orders');
sr_admin_nav('orders', $admin, 'Orders');
?>
<main class="sr-main">
    <div class="sr-tabs" role="tablist">
        <button class="is-active" data-filter="pending">Pending<span class="count" data-count="pending"><?php echo $counts['pending']; ?></span></button>
        <button data-filter="delivered">Delivered<span class="count" data-count="delivered"><?php echo $counts['delivered']; ?></span></button>
        <button data-filter="cancelled">Cancelled<span class="count" data-count="cancelled"><?php echo $counts['cancelled']; ?></span></button>
        <button data-filter="all">All<span class="count"><?php echo count($orders); ?></span></button>
    </div>

    <section class="sr-card sr-rise">
        <div class="sr-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Order</th><th>Customer</th><th>Date</th><th>Ship to</th><th>Payment</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody id="orderRows">
                <?php foreach ($orders as $o): ?>
                    <tr data-status="<?php echo htmlspecialchars($o['status']); ?>" id="order-<?php echo (int)$o['id']; ?>">
                        <td class="fw-bold"><?php echo htmlspecialchars($o['order_number']); ?></td>
                        <td><?php echo htmlspecialchars($o['full_name']); ?></td>
                        <td class="text-secondary text-nowrap"><?php echo date('M j, Y', strtotime($o['created_at'])); ?></td>
                        <td class="text-secondary" style="max-width:260px"><div class="text-truncate" title="<?php echo htmlspecialchars($o['address']); ?>"><?php echo htmlspecialchars($o['address']); ?></div></td>
                        <td class="text-capitalize"><?php echo htmlspecialchars($o['payment_method']); ?></td>
                        <td class="fw-semibold text-nowrap">₱<?php echo number_format($o['total'], 2); ?></td>
                        <td>
                            <select class="form-select form-select-sm sr-status" data-id="<?php echo (int)$o['id']; ?>">
                                <?php foreach (['pending' => 'Pending', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $v => $label): ?>
                                    <option value="<?php echo $v; ?>" <?php echo $o['status'] === $v ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr id="noRows" style="display:none"><td colspan="7" class="sr-empty">No orders here.</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
(function () {
    let current = 'pending';
    const rows = () => document.querySelectorAll('#orderRows tr[data-status]');
    const tones = { pending: 'tone-gold', delivered: 'tone-green', cancelled: 'tone-red' };

    function paint(select) {
        select.classList.remove('tone-gold', 'tone-green', 'tone-red');
        select.classList.add(tones[select.value]);
    }

    function apply() {
        let shown = 0;
        rows().forEach(tr => {
            const show = current === 'all' || tr.dataset.status === current;
            tr.style.display = show ? '' : 'none';
            if (show) shown++;
        });
        document.getElementById('noRows').style.display = shown ? 'none' : '';
    }

    function recount() {
        const c = { pending: 0, delivered: 0, cancelled: 0 };
        rows().forEach(tr => c[tr.dataset.status]++);
        Object.keys(c).forEach(k => document.querySelector('[data-count="' + k + '"]').textContent = c[k]);
    }

    document.querySelectorAll('.sr-tabs button').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.sr-tabs button').forEach(b => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        current = btn.dataset.filter;
        apply();
    }));

    document.querySelectorAll('.sr-status').forEach(sel => {
        paint(sel);
        sel.dataset.prev = sel.value;
        sel.addEventListener('change', async () => {
            const body = new URLSearchParams({ order_id: sel.dataset.id, status: sel.value });
            sel.disabled = true;
            try {
                const res = await fetch('../PHP/update-order-stat.php', { method: 'POST', body });
                const data = await res.json();
                if (!data.success) throw new Error(data.message || 'Update failed');
                sel.dataset.prev = sel.value;
                sel.closest('tr').dataset.status = sel.value;
                paint(sel);
                recount();
                apply();
            } catch (e) {
                alert('Could not update the order: ' + e.message);
                sel.value = sel.dataset.prev;
            } finally {
                sel.disabled = false;
            }
        });
    });

    apply();
})();
</script>
<?php sr_admin_end(); ?>
