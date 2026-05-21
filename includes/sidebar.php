<div class="sidebar p-3 shadow-sm" style="width: 250px; min-height: 100vh; background-color: #ffffff; border-right: 1px solid #f0f0f0;">
    <h4 class="text-gold text-center py-3 border-bottom fw-bold" style="border-color: #f0f0f0 !important;">
        DKShop<br><small class="text-muted fs-6 fw-light">EXECUTIVE</small>
    </h4>
    <ul class="nav flex-column mt-4">
        <li class="nav-item mb-2"><a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-gold fw-bold' : 'text-secondary' ?>"><i class="bi bi-grid-1x2-fill me-2"></i> Dashboard</a></li>
        <li class="nav-item mb-2"><a href="products.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'text-gold fw-bold' : 'text-secondary' ?>"><i class="bi bi-box-seam me-2"></i> จัดการสินค้า</a></li>
        <li class="nav-item mb-2"><a href="orders.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'text-gold fw-bold' : 'text-secondary' ?>"><i class="bi bi-receipt me-2"></i> รายการสั่งซื้อ</a></li>
        <li class="nav-item mb-2"><a href="users.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'text-gold fw-bold' : 'text-secondary' ?>"><i class="bi bi-people-fill me-2"></i> ข้อมูลสมาชิก</a></li>
        <li class="nav-item mt-5"><a href="/ecommerce_shop/process/auth_process.php?action=logout" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-2"></i> ออกจากระบบ</a></li>
    </ul>
</div>
<style>
    /* ปรับสีทองให้เข้มขึ้นเล็กน้อยเพื่อให้ตัดกับพื้นขาว */
    .text-gold { color: #b8860b !important; } 
    .bg-gold { background-color: #d4af37 !important; color: #000 !important; }
    .nav-link { transition: all 0.3s ease; }
    .nav-link:hover { color: #b8860b !important; background-color: #fdfbf5; border-radius: 8px; }
</style>