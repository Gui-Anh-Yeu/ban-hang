<!-- bottom_nav.php -->
<div class="bottom-nav">
    <a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_dashboard.php' ? 'active' : '' ?>">Trang Admin</a>
    <a href="products.php" class="<?= basename($_SERVER['PHP_SELF'])=='products.php' ? 'active' : '' ?>">Sản phẩm</a>
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF'])=='orders.php' ? 'active' : '' ?>">🛒Đơn hàng</a>
    <a href="inventory.php" class="<?= basename($_SERVER['PHP_SELF'])=='inventory.php' ? 'active' : '' ?>">📦Tồn kho</a>
    <a href="revenue.php" class="<?= basename($_SERVER['PHP_SELF'])=='revenue.php' ? 'active' : '' ?>">📊Doanh thu</a>
</div>
