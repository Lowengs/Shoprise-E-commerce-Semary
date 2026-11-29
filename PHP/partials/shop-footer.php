<?php
// Shared storefront footer. Include it where the page's <footer> used to be.
$srDir = basename(dirname($_SERVER['SCRIPT_FILENAME']));
$srLoggedIn = isset($_SESSION['user_id']);
if ($srDir === 'Users' || $srDir === 'guest') {
    $srBase = '';
    $srPic  = '../pic/';
} else {
    // Root pages (login, signup) link into the guest shop
    $srBase = 'guest/';
    $srPic  = 'pic/';
}
$srCart = $srDir === 'Users' ? 'shopcart.php' : ($srDir === 'guest' ? '../login.php' : 'login.php');
?>
<footer class="sh-footer">
    <div class="sh-footer__inner">
        <div class="sh-footer__brand">
            <a href="<?php echo $srBase; ?>homepage.php" class="sh-footer__logo">
                <img src="<?php echo $srPic; ?>logonatinnobg.png" alt="" width="40" height="40">
                <span>Shop<em>rise</em></span>
            </a>
            <p>Copy paper, barcode printers, thermal paper and more for small and growing businesses.</p>
        </div>
        <nav class="sh-footer__col" aria-label="Shop">
            <h4>Shop</h4>
            <a href="<?php echo $srBase; ?>homepage.php">Home</a>
            <a href="<?php echo $srBase; ?>product.php">Products</a>
            <a href="<?php echo $srBase; ?>about.php">About</a>
            <a href="<?php echo $srCart; ?>">Cart</a>
        </nav>
        <div class="sh-footer__col">
            <h4>Account</h4>
            <?php if ($srLoggedIn && $srDir === 'Users'): ?>
                <a href="profile.php">My profile</a>
                <a href="../logout.php">Log out</a>
            <?php else: ?>
                <a href="<?php echo $srDir === 'Semary' ? '' : '../'; ?>login.php">Log in</a>
                <a href="<?php echo $srDir === 'Semary' ? '' : '../'; ?>signup.php">Sign up</a>
            <?php endif; ?>
        </div>
        <div class="sh-footer__col">
            <h4>Contact</h4>
            <a href="mailto:Support@shopprise.com">Support@shopprise.com</a>
            <a href="tel:+1234567890">+123 456 7890</a>
        </div>
    </div>
    <div class="sh-footer__bottom">© <?php echo date('Y'); ?> Shoprise. Simplify supply.</div>
</footer>
<button type="button" class="sh-top" aria-label="Back to top" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
</button>
<script>
(function () {
    var header = document.querySelector('header.Bg-briblo');
    var top = document.querySelector('.sh-top');
    function onScroll() {
        var y = window.scrollY > 40;
        if (header) header.classList.toggle('is-scrolled', y);
        top.classList.toggle('is-visible', window.scrollY > 400);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Mark the current page in the menu
    var here = location.pathname.split('/').pop() || 'homepage.php';
    document.querySelectorAll('header .nav a').forEach(function (a) {
        var target = (a.getAttribute('href') || '').split('/').pop();
        if (target === '' || target === '#') target = here;
        var on = target === here;
        a.classList.toggle('nav-barok', on);
        if (on) a.setAttribute('aria-current', 'page');
    });
})();
</script>
