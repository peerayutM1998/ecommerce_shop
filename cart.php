<?php 
// 1. เปิด Session และเช็คการล็อกอินก่อนเป็นอันดับแรกสุด!
session_start();
if (!isset($_SESSION['member_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// 2. ค่อยดึงฐานข้อมูลและส่วนหัว (HTML) เข้ามา
require_once 'config/db.php'; 
include 'includes/header.php'; 

$member_id = $_SESSION['member_id'];
$stmt = $conn->prepare("SELECT c.*, p.pro_name, p.pro_price, p.pro_image FROM tb_shopcart c JOIN tb_product p ON c.pro_id = p.pro_id WHERE c.member_id = ?");
$stmt->execute([$member_id]);
$items = $stmt->fetchAll();
$total = 0;
?>

<div class="container py-5 mt-4">
    <h3 class="fw-light mb-5">Shopping <span class="fw-bold text-gold">Cart</span></h3>

    <?php if (count($items) > 0): ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <?php foreach($items as $item): $total += $product_total = $item['pro_price']; ?>
                <div class="row align-items-center mb-4 pb-4 border-bottom g-3">
                    <div class="col-3 col-md-2">
                        <img src="assets/images/products/<?= $item['pro_image'] ?>" onerror="this.src='https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=400'" class="img-fluid rounded-3" alt="">
                    </div>
                    <div class="col-6 col-md-7">
                        <h6 class="fw-bold mb-1"><?= $item['pro_name'] ?></h6>
                        <p class="small text-muted mb-0">ไซส์: <?= $item['pro_size'] ?></p>
                        <p class="text-gold fw-bold">฿ <?= number_format($item['pro_price'], 2) ?></p>
                    </div>
                    <div class="col-3 col-md-3 text-end">
                        <a href="process/cart_process.php?action=delete&id=<?= $item['cart_id'] ?>" class="btn btn-sm btn-light text-danger rounded-circle border"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 100px;">
                <h5 class="fw-bold mb-4">สรุปยอดคำสั่งซื้อ</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">ยอดรวมสินค้า</span>
                    <span>฿ <?= number_format($total, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-secondary">ค่าจัดส่ง</span>
                    <span class="text-success">คำนวณในขั้นตอนถัดไป</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">ยอดสุทธิ</span>
                    <span class="fw-bold text-gold fs-4">฿ <?= number_format($total, 2) ?></span>
                </div>
                <a href="checkout.php" class="btn bg-gold text-white w-100 py-3 rounded-pill fw-bold">ดำเนินการสั่งซื้อ</a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-light mb-4"></i>
        <h4>ตะกร้าของคุณยังว่างอยู่</h4>
        <a href="index.php" class="btn btn-outline-gold rounded-pill px-5 mt-3">เลือกซื้อสินค้าเลย</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>