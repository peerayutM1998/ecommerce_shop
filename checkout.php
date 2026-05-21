<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

$member_id = $_SESSION['member_id'];
// ดึงข้อมูลที่อยู่ลูกค้า
$stmt_addr = $conn->prepare("SELECT * FROM tb_address WHERE member_id = ?");
$stmt_addr->execute([$member_id]);
$addresses = $stmt_addr->fetchAll();

// ดึงช่องทางขนส่ง
$transports = $conn->query("SELECT * FROM tb_transport")->fetchAll();
?>

<div class="container py-5 mt-4">
    <h3 class="fw-light mb-5">Checkout <span class="fw-bold text-gold">Process</span></h3>

    <form action="process/order_process.php" method="POST" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt text-gold me-2"></i>ที่อยู่สำหรับจัดส่ง</h5>
                    <?php if(count($addresses) > 0): ?>
                        <?php foreach($addresses as $addr): ?>
                        <div class="form-check border rounded-3 p-3 mb-2 transition-all">
                            <input class="form-check-input ms-0" type="radio" name="address_id" id="addr_<?= $addr['address_id'] ?>" value="<?= $addr['address_id'] ?>" required>
                            <label class="form-check-label ms-4 w-100" for="addr_<?= $addr['address_id'] ?>">
                                <strong><?= $addr['member_name'] ?></strong> (<?= $addr['member_tel'] ?>)<br>
                                <span class="small text-secondary"><?= $addr['member_address'] ?></span>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">ยังไม่มีข้อมูลที่อยู่ <a href="profile.php" class="text-gold">เพิ่มที่อยู่ใหม่ที่นี่</a></p>
                    <?php endif; ?>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-truck text-gold me-2"></i>ตัวเลือกการจัดส่ง</h5>
                    <?php foreach($transports as $ts): ?>
                    <div class="form-check border rounded-3 p-3 mb-2">
                        <input class="form-check-input ms-0" type="radio" name="ts_id" id="ts_<?= $ts['ts_id'] ?>" value="<?= $ts['ts_id'] ?>" required>
                        <label class="form-check-label ms-4 d-flex justify-content-between w-100" for="ts_<?= $ts['ts_id'] ?>">
                            <span><?= $ts['ts_name'] ?></span>
                            <span class="text-gold fw-bold">฿ <?= number_format($ts['ts_price'], 2) ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-credit-card text-gold me-2"></i>การชำระเงิน</h5>
                    <div class="bg-light p-3 rounded-3 mb-4 text-center">
                        <p class="small text-muted mb-1">โอนผ่านธนาคารกสิกรไทย</p>
                        <h5 class="fw-bold">991-2-12971-0</h5>
                        <p class="small mb-0">ชื่อบัญชี: DKShop Executive</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-secondary">อัปโหลดสลิปหลักฐานการโอนเงิน</label>
                        <input type="file" name="slip_image" class="form-control border-0 bg-light" accept="image/*" required>
                    </div>
                    
                    <input type="hidden" name="payment_method" value="โอนเงิน">
                    <button type="submit" class="btn bg-gold text-white w-100 py-3 rounded-pill fw-bold shadow-sm mt-3">ยืนยันการสั่งซื้อ</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>