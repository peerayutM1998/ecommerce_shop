<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 
?>

<section class="bg-light py-5 mb-5" style="background: linear-gradient(135deg, #fdfbf5 0%, #f4f0e6 100%);">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-light mb-3">Welcome to <span class="fw-bold text-gold">DKShop</span></h1>
        <p class="lead text-secondary mb-4">ค้นพบสไตล์ที่ใช่ สำหรับคุณโดยเฉพาะ ด้วยคอลเลกชันระดับพรีเมียม</p>
        <a href="#products" class="btn bg-gold text-white px-5 py-2 rounded-pill shadow-sm">เลือกชมสินค้า</a>
    </div>
</section>

<div class="container pb-5" id="products">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h3 class="fw-light text-dark mb-0">New <span class="fw-bold text-gold">Arrivals</span></h3>
        <a href="products.php" class="text-decoration-none text-secondary small hover-gold">ดูทั้งหมด <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="row g-4">
        <?php
        // ดึงข้อมูลสินค้าจากฐานข้อมูล (แสดงแค่ 8 รายการล่าสุด)
        $stmt = $conn->query("SELECT * FROM tb_product WHERE cat_show = 1 ORDER BY pro_id DESC LIMIT 8");
        while($row = $stmt->fetch()) {
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card transition-all">
                <div class="position-relative bg-light" style="height: 280px; overflow: hidden;">
                    <img src="assets/images/products/<?= $row['pro_image'] ?>" onerror="this.src='https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=600&q=80'" class="w-100 h-100 object-fit-cover" alt="<?= $row['pro_name'] ?>">
                </div>
                
                <div class="card-body p-4 text-center">
                    <h6 class="card-title text-dark fw-bold text-truncate mb-2"><?= $row['pro_name'] ?></h6>
                    <p class="card-text text-gold fw-bold fs-5 mb-3">฿ <?= number_format($row['pro_price'], 2) ?></p>
                    
                    <a href="product_detail.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-gold w-100 rounded-pill">
                        ดูรายละเอียด
                    </a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<style>
    /* เอฟเฟกต์เวลาเอาเมาส์ชี้ที่การ์ดสินค้า */
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    .object-fit-cover { object-fit: cover; }
</style>

<?php include 'includes/footer.php'; ?>