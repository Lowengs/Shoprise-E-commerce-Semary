<?php
// Admin-product.php: product list
require_once '../PHP/config.php';
require_once __DIR__ . '/partials/layout.php';
$admin = sr_require_admin();

$products = getProducts();

sr_admin_head('Products');
sr_admin_nav('products', $admin, 'Products');
?>
<main class="sr-main">
    <section class="sr-card sr-rise">
        <div class="sr-card__head flex-wrap">
            <h2><?php echo $products ? $products->num_rows : 0; ?> products</h2>
            <div class="d-flex gap-2 flex-wrap">
                <label class="sr-search m-0">
                    <?php echo sr_icon('search'); ?>
                    <input id="productFilter" type="search" class="form-control" placeholder="Search products">
                </label>
                <a href="Admin-create.php" class="btn sr-btn-gold"><?php echo sr_icon('plus'); ?> Add product</a>
            </div>
        </div>
        <div class="sr-table-wrap">
            <table class="table">
                <thead>
                    <tr><th>Product</th><th>Price</th><th>Stock</th><th>Description</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody id="productTable">
                <?php if ($products && $products->num_rows > 0): while ($row = $products->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img class="sr-thumb" loading="lazy" decoding="async" src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="">
                                <div>
                                    <div class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></div>
                                    <small class="text-secondary">#<?php echo (int)$row['id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-semibold">₱<?php echo number_format($row['price'], 2); ?></td>
                        <td>
                            <span class="sr-badge <?php echo $row['stock'] <= 0 ? 'tone-red' : ($row['stock'] <= 5 ? 'tone-gold' : 'tone-green'); ?>">
                                <?php echo $row['stock'] <= 0 ? 'Out of stock' : (int)$row['stock'] . ' in stock'; ?>
                            </span>
                        </td>
                        <td class="text-secondary" style="max-width:340px">
                            <div class="text-truncate"><?php echo htmlspecialchars($row['description']); ?></div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="Admin-edit.php?id=<?php echo (int)$row['id']; ?>" class="btn sr-icon-btn" title="Edit"><?php echo sr_icon('edit'); ?></a>
                            <a href="Admin-delete.php?id=<?php echo (int)$row['id']; ?>" class="btn sr-icon-btn is-danger" title="Delete"
                               onclick="return confirm('Delete this product? This cannot be undone.')"><?php echo sr_icon('trash'); ?></a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" class="sr-empty">No products yet. <a href="Admin-create.php">Add your first one</a>.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
document.getElementById('productFilter').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#productTable tr').forEach(function (tr) {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
<?php sr_admin_end(); ?>
