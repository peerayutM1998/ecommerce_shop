<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 
?>

<div class="bg-light py-5 mb-5 border-bottom" style="background-color: #fdfbf5 !important;">
    <div class="container text-center py-4">
        <h2 class="display-5 fw-light text-dark mb-2">Our <span class="fw-bold text-gold">Collection</span></h2>
        <p class="text-secondary">เลือกชมสินค้าแฟชั่นระดับพรีเมียมทั้งหมดของเรา</p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <div class="row g-4">
        <?php
        // ดึงข้อมูลสินค้าทั้งหมดที่อนุญาตให้แสดง (cat_show = 1)
        $stmt = $conn->query("SELECT * FROM tb_product WHERE cat_show = 1 ORDER BY pro_id DESC");
        $products = $stmt->fetchAll();
        
        if (count($products) > 0) {
            foreach($products as $row) {
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card transition-all bg-white">
                <div class="position-relative" style="height: 300px; overflow: hidden; background-color: #f8f9fa;">
                    <img src="assets/images/products/<?= $row['pro_image'] ?>" onerror="this.src='https://images.unsplash.com/photo-1445205170230-053b83016050?w=600'" class="w-100 h-100 object-fit-cover" alt="<?= $row['pro_name'] ?>">
                </div>
                
                <div class="card-body p-4 text-center">
                    <h6 class="card-title text-dark fw-bold text-truncate mb-2"><?= $row['pro_name'] ?></h6>
                    <p class="card-text text-gold fw-bold fs-5 mb-4">฿ <?= number_format($row['pro_price'], 2) ?></p>
                    
                    <a href="product_detail.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-gold w-100 rounded-pill py-2">
                        ดูรายละเอียด
                    </a>
                </div>
            </div>
        </div>
        <?php 
            } 
        } else {
            echo '<div class="col-12 text-center py-5"><h4 class="text-muted fw-light">ขณะนี้ยังไม่มีรายการสินค้า</h4></div>';
        }
        ?>
    </div>
</div>

<style>
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
    .object-fit-cover { object-fit: cover; }
    .transition-all { transition: all 0.3s ease; }
</style>

<?php include 'includes/footer.php'; ?>