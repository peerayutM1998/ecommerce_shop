<?php 
// 1. ตรวจสอบการเข้าสู่ระบบก่อนเป็นอันดับแรก
session_start();
if (!isset($_SESSION['member_id'])) { 
    header("Location: login.php"); 
    exit; 
}

require_once 'config/db.php'; 
include 'includes/header.php'; 

$member_id = $_SESSION['member_id'];

// 2. ดึงข้อมูลประวัติการสั่งซื้อของลูกค้าคนนี้จากฐานข้อมูล [cite: 1682-1683]
try {
    $stmt = $conn->prepare("SELECT * FROM tb_order WHERE member_id = ? ORDER BY order_date DESC");
    $stmt->execute([$member_id]);
    $my_orders = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="container py-5 mt-4">
    <div class="mb-5 text-center" data-aos="fade-up">
        <h2 class="display-6 fw-light text-dark">My <span class="fw-bold text-gold">Orders</span></h2>
        <p class="text-secondary small">ตรวจสอบสถานะและประวัติการช้อปปิ้งของคุณ</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
<?php if (count($my_orders) > 0): ?>
                <?php foreach ($my_orders as $ord): 
                    // กำหนดสีและข้อความสถานะ
                    $status_class = $ord['order_status'] == '0' ? 'bg-warning-subtle text-warning-emphasis border-warning' : 'bg-success-subtle text-success-emphasis border-success';
                    $status_text = $ord['order_status'] == '0' ? 'กำลังตรวจสอบสลิป' : 'จัดส่งเรียบร้อยแล้ว';
                ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white order-card transition-all" data-aos="fade-up">
                    <div class="row align-items-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <span class="text-muted small d-block">รหัสการสั่งซื้อ</span>
                            <h5 class="fw-bold text-dark mb-1">#<?= $ord['order_id'] ?></h5>
                            <span class="text-secondary small">
                                <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y, H:i', strtotime($ord['order_date'])) ?>
                            </span>
                        </div>

                        <div class="col-md-4 mb-3 mb-md-0 border-start-md ps-md-4">
                            <p class="mb-1 small text-muted">ชำระเงินผ่าน: <span class="text-dark fw-medium"><?= $ord['order_payment'] ?></span></p>
                            <?php if($ord['order_numberts']): ?>
                                <p class="mb-0 small text-muted">เลขพัสดุ: <span class="text-success fw-bold"><?= $ord['order_numberts'] ?></span></p>
                            <?php else: ?>
                                <p class="mb-0 small text-muted italic">รอข้อมูลการจัดส่ง</p>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4 text-md-end">
                            <div class="mb-3">
                                <span class="badge rounded-pill px-3 py-2 border <?= $status_class ?>">
                                    <?= $status_text ?>
                                </span>
                            </div>
                            <a href="order_detail.php?id=<?= $ord['order_id'] ?>" class="btn btn-outline-gold rounded-pill px-4 btn-sm">
                                รายละเอียดสินค้า <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm" data-aos="zoom-in">
                    <div class="mb-4">
                        <i class="bi bi-bag-x text-light" style="font-size: 5rem;"></i>
                    </div>
                    <h4 class="fw-light text-secondary">คุณยังไม่มีประวัติการสั่งซื้อในขณะนี้</h4>
                    <a href="products.php" class="btn bg-gold text-white rounded-pill px-5 py-2 mt-3 shadow-sm hover-gold-dark">
                        ไปเลือกชมสินค้า
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* สไตล์เพิ่มเติมสำหรับหน้า Orders */
    .order-card {
        border: 1px solid #f0f0f0 !important;
        transition: all 0.3s ease;
    }
    .order-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(184, 134, 11, 0.08) !important;
        border-color: rgba(184, 134, 11, 0.2) !important;
    }
    @media (min-width: 768px) {
        .border-start-md {
            border-left: 1px solid #f0f0f0 !important;
        }
    }
    .hover-gold-dark:hover {
        background-color: #9c7209 !important;
    }
</style>

<?php include 'includes/footer.php'; ?>