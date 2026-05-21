<?php 
require_once 'config/db.php'; 
include 'includes/header.php'; 

$member_id = $_SESSION['member_id'];
$user = $conn->prepare("SELECT * FROM tb_member WHERE member_id = ?");
$user->execute([$member_id]);
$u = $user->fetch();

$orders = $conn->prepare("SELECT * FROM tb_order WHERE member_id = ? ORDER BY order_date DESC");
$orders->execute([$member_id]);
$my_orders = $orders->fetchAll();
?>

<div class="container py-5 mt-4">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <img src="https://ui-avatars.com/api/?name=<?= $u['member_name'] ?>&background=fdfbf5&color=b8860b&size=128" class="rounded-circle mx-auto mb-3 shadow-sm" alt="">
                <h5 class="fw-bold mb-1"><?= $u['member_name'] ?> <?= $u['member_lastname'] ?></h5>
                <p class="small text-muted mb-4"><?= $u['member_email'] ?></p>
                <button class="btn btn-outline-gold rounded-pill px-4 btn-sm">แก้ไขโปรไฟล์</button>
            </div>
        </div>

        <div class="col-lg-8">
            <h5 class="fw-light mb-4">Order <span class="fw-bold text-gold">History</span></h5>
            <?php foreach($my_orders as $ord): 
                $status_class = $ord['order_status'] == '0' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success-emphasis';
                $status_text = $ord['order_status'] == '0' ? 'กำลังตรวจสอบ' : 'จัดส่งแล้ว';
            ?>
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 transition-all">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="small text-muted">รหัสสั่งซื้อ:</span> 
                        <span class="fw-bold text-dark ms-1">#<?= $ord['order_id'] ?></span>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 <?= $status_class ?> border"><?= $status_text ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    <span class="small text-muted"><?= date('d M Y, H:i', strtotime($ord['order_date'])) ?></span>
                    <?php if($ord['order_numberts']): ?>
                        <div class="text-end">
                            <span class="small text-muted d-block">เลขพัสดุ:</span>
                            <span class="fw-bold text-success"><?= $ord['order_numberts'] ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if(count($my_orders) == 0): ?>
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <p class="text-muted mb-0">คุณยังไม่มีประวัติการสั่งซื้อ</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>