<?php 
// 1. เริ่ม Session เพื่อดึงข้อมูลคนที่ล็อกอิน
session_start();

// 2. เช็คว่า "ไม่ได้ล็อกอิน" หรือ "ไม่ใช่แอดมิน (member_permis != 1)" ใช่หรือไม่?
if (!isset($_SESSION['member_id']) || $_SESSION['member_permis'] != 1) {
    // ถ้าไม่ใช่ ให้เตะกลับไปหน้า Login ทันที
    header("Location: ../login.php");
    exit;
}

// 3. ถ้าผ่านด่านข้างบนมาได้ (เป็นแอดมินจริง) ค่อยเชื่อมต่อฐานข้อมูลและแสดงผลหน้าเว็บ
require_once '../config/db.php';
// ดึงข้อมูลสถิติ
$stmt_sales = $conn->query("SELECT SUM(price * quantity) as total FROM tb_orderdetail");
$total_sales = $stmt_sales->fetch()['total'] ?? 0;
$stmt_orders = $conn->query("SELECT COUNT(*) as count FROM tb_order WHERE order_status = '0'");
$pending_orders = $stmt_orders->fetch()['count'];
$stmt_stock = $conn->query("SELECT COUNT(*) as count FROM tb_stock WHERE pro_stock < 5");
$low_stock = $stmt_stock->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Executive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif;">
    <div class="d-flex">
        <?php include '../includes/sidebar.php'; ?>
        <div class="flex-grow-1 p-5">
            <h2 class="mb-4 fw-light text-dark">Overview <span class="fw-bold" style="color: #b8860b;">Dashboard</span></h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card p-4 rounded-4 shadow-sm border-0 bg-white">
                        <h6 class="text-muted mb-2">ยอดขายทั้งหมด</h6>
                        <h3 class="fw-bold text-dark">฿ <?= number_format($total_sales, 2) ?></h3>
                        <small class="text-success"><i class="bi bi-graph-up"></i> รายได้รวมจากระบบ</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 rounded-4 shadow-sm border-0 bg-white">
                        <h6 class="text-muted mb-2">ออเดอร์รอดำเนินการ</h6>
                        <h3 class="fw-bold" style="color: #b8860b;"><?= $pending_orders ?> รายการ</h3>
                        <small class="text-secondary"><i class="bi bi-clock"></i> รอตรวจสอบชำระเงิน</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 rounded-4 shadow-sm border-0 bg-white">
                        <h6 class="text-muted mb-2">สต็อกสินค้าวิกฤต</h6>
                        <h3 class="fw-bold text-danger"><?= $low_stock ?> รายการ</h3>
                        <small class="text-danger"><i class="bi bi-exclamation-triangle"></i> ควรเติมสินค้าด่วน</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>