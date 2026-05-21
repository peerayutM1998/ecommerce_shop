<?php
// เริ่มต้น Session เพื่อใช้ตรวจสอบการเข้าสู่ระบบและจำนวนสินค้าในตะกร้า
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🌟 แก้ไขบรรทัดนี้: ลบคำว่า count() ออก และดึงค่าตัวเลขมาแสดงได้เลย
$cart_count = isset($_SESSION['cart']) ? $_SESSION['cart'] : 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKShop - Premium Fashion</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* ตั้งค่าฟอนต์หลักเป็น Prompt */
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #fdfbf7; /* สีครีมสว่างสุดหรู */
            color: #2c2c2c;
        }
        /* ตั้งค่าหัวข้อภาษาอังกฤษให้เป็น Playfair Display */
        h1, h2, h3, .font-playfair {
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
        }
        
        .text-gold { color: #b8860b !important; }
        .bg-gold { background-color: #b8860b !important; color: #ffffff !important; }
        
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px); /* เอฟเฟกต์กระจกเบลอ (Glassmorphism) */
            border-bottom: 1px solid rgba(184, 134, 11, 0.2);
        }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 2px;}
        .nav-link { color: #555; font-weight: 400; transition: all 0.4s ease; letter-spacing: 0.5px; }
        .nav-link:hover, .nav-link.active { color: #b8860b !important; transform: translateY(-2px); }
        
        /* เอฟเฟกต์ปุ่ม */
        .btn-outline-gold { color: #b8860b; border: 1px solid #b8860b; transition: all 0.4s ease; }
        .btn-outline-gold:hover { background-color: #b8860b; color: #ffffff; box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3); }
        .btn-gold-solid { background-color: #b8860b; color: #fff; transition: all 0.4s ease; border: none; }
        .btn-gold-solid:hover { background-color: #9c7209; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(184, 134, 11, 0.4); }
        
        .cart-badge { top: 0; right: 0; transform: translate(30%, -20%); font-size: 0.65rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top shadow-sm py-3" data-aos="fade-down" data-aos-duration="800">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">DK<span class="text-gold">Shop</span></a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">หน้าแรก</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="products.php">สินค้าทั้งหมด</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="categories.php">หมวดหมู่</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="contact.php">ติดต่อเรา</a></li>
            </ul>
            <div class="d-flex align-items-center mt-3 mt-lg-0">
                <a href="search.php" class="btn btn-link text-dark fs-5 text-decoration-none me-2"><i class="bi bi-search"></i></a>
                <a href="cart.php" class="btn btn-link text-dark fs-5 position-relative text-decoration-none me-4">
                    <i class="bi bi-bag"></i>
                    <?php if($cart_count > 0): ?>
                        <span class="position-absolute translate-middle badge rounded-pill bg-gold cart-badge"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
                <?php if(isset($_SESSION['member_id'])): ?>
                    <div class="dropdown">
                        <a class="btn btn-outline-gold rounded-pill px-4 dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> บัญชีของฉัน
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 rounded-3">
                            <li><a class="dropdown-item py-2" href="profile.php">ข้อมูลส่วนตัว</a></li>
                            <li><a class="dropdown-item py-2" href="orders.php">ประวัติการสั่งซื้อ</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="/ecommerce_shop/process/auth_process.php?action=logout">ออกจากระบบ</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-gold rounded-pill px-4">เข้าสู่ระบบ</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="min-vh-100">