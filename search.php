<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

// รับค่าคำค้นหาจาก URL (ถ้ามี)
$q = isset($_GET['q']) ? $_GET['q'] : '';
?>

<div class="bg-light py-5 mb-5 border-bottom" style="background-color: #fdfbf5 !important;">
    <div class="container text-center py-4" data-aos="fade-down">
        <h2 class="display-5 fw-light text-dark mb-4">Search <span class="fw-bold text-gold">Products</span></h2>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="search.php" method="GET" class="position-relative">
                    <input type="text" name="q" class="form-control bg-white border-0 rounded-pill px-4 py-3 shadow-sm" 
                           placeholder="ค้นหาสไตล์ที่ใช่สำหรับคุณ..." value="<?= htmlspecialchars($q) ?>">
                    <button type="submit" class="btn btn-gold-solid position-absolute rounded-circle" 
                            style="right: 8px; top: 8px; width: 40px; height: 40px; padding: 0;">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5 mb-5">
    <?php if ($q != ''): ?>
        <h5 class="fw-light text-secondary mb-4" data-aos="fade-right">
            ผลการค้นหาสำหรับ: <span class="text-dark fw-bold">"<?= htmlspecialchars($q) ?>"</span>
        </h5>
        
        <div class="row g-4">
            <?php
            // ค้นหาข้อมูลสินค้าจากชื่อ หรือ รายละเอียดสินค้า
            $stmt = $conn->prepare("SELECT * FROM tb_product WHERE (pro_name LIKE ? OR pro_info LIKE ?) AND cat_show = 1 ORDER BY pro_id DESC");
            $search_param = "%$q%";
            $stmt->execute([$search_param, $search_param]);
            $results = $stmt->fetchAll();

            if (count($results) > 0): 
                $delay = 0;
                foreach($results as $row): 
            ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card transition-all bg-white">
                        <div class="position-relative" style="height: 280px; overflow: hidden; background-color: #f8f9fa;">
                            <img src="assets/images/products/<?= $row['pro_image'] ?>" 
                                 onerror="this.src='https://images.unsplash.com/photo-1445205170230-053b83016050?w=600'" 
                                 class="w-100 h-100 object-fit-cover" alt="<?= $row['pro_name'] ?>">
                        </div>
                        <div class="card-body p-4 text-center">
                            <h6 class="card-title text-dark fw-bold text-truncate mb-2"><?= $row['pro_name'] ?></h6>
                            <p class="card-text text-gold fw-bold fs-5 mb-4 font-playfair">฿ <?= number_format($row['pro_price'], 2) ?></p>
                            <a href="product_detail.php?id=<?= $row['pro_id'] ?>" class="btn btn-outline-gold w-100 rounded-pill py-2">
                                ดูรายละเอียด
                            </a>
                        </div>
                    </div>
                </div>
            <?php 
                $delay += 100;
                endforeach; 
            else: 
            ?>
                <div class="col-12 text-center py-5" data-aos="zoom-in">
                    <i class="bi bi-search-heart display-1 text-light mb-4"></i>
                    <h4 class="text-muted fw-light">ขออภัย... ไม่พบสินค้าที่คุณกำลังมองหา</h4>
                    <p class="text-secondary small">ลองค้นหาด้วยคำอื่น หรือเลือกชมสินค้าแนะนำของเรา</p>
                    <a href="products.php" class="btn btn-gold-solid rounded-pill px-5 mt-3 shadow-sm">ดูสินค้าทั้งหมด</a>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="text-center py-5 text-muted" data-aos="fade-up">
            <i class="bi bi-lightbulb-fill text-gold fs-1 mb-3"></i>
            <p>กรุณาพิมพ์ชื่อสินค้าที่ต้องการค้นหาในช่องด้านบน</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
    .btn-gold-solid { background-color: #b8860b; color: #fff; border: none; transition: 0.3s; }
    .btn-gold-solid:hover { background-color: #9c7209; transform: scale(1.05); }
    .object-fit-cover { object-fit: cover; }
</style>

<?php include 'includes/footer.php'; ?>