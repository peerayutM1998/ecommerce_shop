<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

$pro_id = $_GET['id'] ?? '';
$stmt = $conn->prepare("SELECT * FROM tb_product WHERE pro_id = ?");
$stmt->execute([$pro_id]);
$product = $stmt->fetch();

if (!$product) { echo "<script>alert('ไม่พบสินค้า'); window.location.href='index.php';</script>"; exit; }
?>

<div class="container py-5 mt-5">
    <div class="row g-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="assets/images/products/<?= $product['pro_image'] ?>" onerror="this.src='https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=800'" class="img-fluid" alt="<?= $product['pro_name'] ?>">
            </div>
        </div>

        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-4">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">หน้าแรก</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $product['pro_name'] ?></li>
                </ol>
            </nav>
            <h1 class="display-6 fw-bold mb-3"><?= $product['pro_name'] ?></h1>
            <h2 class="text-gold fw-light mb-4">฿ <?= number_format($product['pro_price'], 2) ?></h2>
            <p class="text-secondary mb-5"><?= nl2br($product['pro_info']) ?></p>

            <form action="process/cart_process.php?action=add" method="POST">
                <input type="hidden" name="pro_id" value="<?= $product['pro_id'] ?>">
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark mb-3">เลือกขนาด (Size)</label>
                    <div class="d-flex gap-3">
                        <?php 
                        // ดึงไซส์ที่มีในสต็อก
                        $stmt_size = $conn->prepare("SELECT pro_size FROM tb_stock WHERE pro_id = ? AND pro_stock > 0");
                        $stmt_size->execute([$pro_id]);
                        while($s = $stmt_size->fetch()){
                        ?>
                        <input type="radio" class="btn-check" name="size" id="size_<?= $s['pro_size'] ?>" value="<?= $s['pro_size'] ?>" required>
                        <label class="btn btn-outline-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;" for="size_<?= $s['pro_size'] ?>"><?= $s['pro_size'] ?></label>
                        <?php } ?>
                    </div>
                </div>

                <button type="submit" class="btn bg-gold text-white px-5 py-3 rounded-pill shadow-sm w-100 fw-bold">
                    <i class="bi bi-bag-plus me-2"></i> เพิ่มลงตะกร้าสินค้า
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>