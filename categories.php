<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 
?>

<div class="bg-light py-5 mb-5 border-bottom" style="background-color: #fdfbf5 !important;">
    <div class="container text-center py-4">
        <h2 class="display-5 fw-light text-dark mb-2">Shop by <span class="fw-bold text-gold">Category</span></h2>
        <p class="text-secondary">ค้นหาสไตล์ที่ใช่ตามหมวดหมู่สินค้า</p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <div class="row g-4 justify-content-center">
        <?php
        // ดึงข้อมูลหมวดหมู่ทั้งหมด
        $stmt = $conn->query("SELECT * FROM tb_category ORDER BY cat_name ASC");
        $categories = $stmt->fetchAll();

        if (count($categories) > 0) {
            foreach($categories as $cat) {
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="products.php?cat=<?= $cat['cat_id'] ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden category-card bg-white text-center h-100">
                    <div style="height: 250px; overflow: hidden; background-color: #f8f9fa;" class="p-4">
                        <img src="assets/images/categories/<?= $cat['cat_images'] ?>" onerror="this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400'" class="w-100 h-100 object-fit-cover rounded-circle shadow-sm" alt="<?= $cat['cat_name'] ?>" style="border: 4px solid #fff;">
                    </div>
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-0"><?= $cat['cat_name'] ?></h5>
                    </div>
                </div>
            </a>
        </div>
        <?php 
            } 
        } else {
            echo '<div class="col-12 text-center py-5"><h4 class="text-muted fw-light">ยังไม่มีหมวดหมู่สินค้า</h4></div>';
        }
        ?>
    </div>
</div>

<style>
    .category-card:hover { transform: scale(1.03); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; }
    .category-card { transition: all 0.3s ease; }
    .object-fit-cover { object-fit: cover; }
</style>

<?php include 'includes/footer.php'; ?>