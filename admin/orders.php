<?php
session_start();
if (!isset($_SESSION['member_id']) || $_SESSION['member_permis'] != 1) {
    header("Location: ../login.php");
    exit;
}
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Order Tracking - Executive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .table-luxury th { background-color: #ffffff; border-bottom: 2px solid #f0f0f0; font-weight: 500; color: #6c757d; }
        .table-luxury td { border-bottom: 1px solid #f8f9fa; vertical-align: middle; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: 500; border: none; transition: 0.3s; }
        .btn-gold:hover { background-color: #b8860b; color: #fff; }
        .modal-content { border: none; border-radius: 15px; }
        .order-id-tag { background: #fdfbf5; color: #b8860b; padding: 2px 10px; border-radius: 5px; font-weight: bold; }
        /* เอฟเฟกต์รูปภาพสลิป */
        .slip-thumb { cursor: pointer; transition: 0.3s; border: 1px solid #eee; }
        .slip-thumb:hover { transform: scale(1.1); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif;">
    <div class="d-flex">
        <?php include '../includes/sidebar.php'; ?>
        <div class="flex-grow-1 p-5">
            <h2 class="fw-light mb-4 text-dark">Order <span class="fw-bold" style="color: #b8860b;">Tracking</span></h2>
            
            <div class="table-responsive rounded-4 shadow-sm border-0 bg-white p-4">
                <table class="table table-hover table-luxury mb-0">
                    <thead>
                        <tr>
                            <th>รหัสสั่งซื้อ</th>
                            <th>ลูกค้า</th>
                            <th>วันที่สั่ง</th>
                            <th>สถานะ</th>
                            <th class="text-end">ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM tb_order ORDER BY order_date DESC");
                        while($row = $stmt->fetch()) {
                            $status_badge = $row['order_status'] == '0' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success-emphasis';
                            $status_text = $row['order_status'] == '0' ? 'รอตรวจสอบ' : 'จัดส่งแล้ว';
                        ?>
                        <tr>
                            <td class="fw-bold text-dark"><span class="order-id-tag">#<?= $row['order_id'] ?></span></td>
                            <td class="text-secondary"><?= $row['member_name'] ?></td>
                            <td class="text-secondary"><?= date('d/m/Y H:i', strtotime($row['order_date'])) ?></td>
                            <td><span class="badge rounded-pill px-3 py-2 <?= $status_badge ?> border"><?= $status_text ?></span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-dark px-3 rounded-pill btn-manage-order" 
                                    data-id="<?= $row['order_id'] ?>"
                                    data-status="<?= $row['order_status'] ?>"
                                    data-slip="../assets/images/slips/<?= $row['order_slip_image'] ?>"
                                    data-track="<?= $row['order_numberts'] ?>">
                                    จัดการพัสดุ
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">จัดการคำสั่งซื้อ <span id="display_order_id" class="text-gold"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../process/order_manage_process.php" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="order_id" id="input_order_id">
                        
                        <div class="text-center mb-4">
                            <label class="small fw-bold text-secondary d-block mb-2">หลักฐานการโอนเงิน</label>
                            <img src="" id="slip_preview" class="img-fluid rounded-3 slip-thumb" style="max-height: 250px;" onclick="window.open(this.src)">
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold text-secondary">สถานะออเดอร์</label>
                            <select name="order_status" id="input_status" class="form-select border-0 bg-light">
                                <option value="0">รอตรวจสอบสลิป</option>
                                <option value="1">ชำระเงินเรียบร้อย / จัดส่งแล้ว</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="small fw-bold text-secondary">เลขพัสดุ (Tracking Number)</label>
                            <input type="text" name="order_numberts" id="input_track" class="form-control border-0 bg-light" placeholder="ระบุเลขติดตามพัสดุ">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ปิด</button>
                        <button type="submit" class="btn btn-gold rounded-pill px-4 shadow-sm">บันทึกข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ระบบจัดการข้อมูลเข้า Modal
        document.querySelectorAll('.btn-manage-order').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                document.getElementById('display_order_id').innerText = '#' + id;
                document.getElementById('input_order_id').value = id;
                document.getElementById('input_status').value = this.dataset.status;
                document.getElementById('input_track').value = this.dataset.track;
                
                // เช็ครูปภาพสลิป
                const slipImg = document.getElementById('slip_preview');
                if (this.dataset.slip.includes('null') || this.dataset.slip == '../assets/images/slips/') {
                    slipImg.src = 'https://via.placeholder.com/300x400?text=No+Slip+Image';
                } else {
                    slipImg.src = this.dataset.slip;
                }

                new bootstrap.Modal(document.getElementById('orderModal')).show();
            });
        });

        // แจ้งเตือนเมื่อสำเร็จ
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
            Swal.fire({
                icon: 'success',
                title: 'อัปเดตสถานะสำเร็จ',
                showConfirmButton: false,
                timer: 1500,
                toast: true,
                position: 'top-end'
            });
        <?php endif; ?>
    </script>
</body>
</html>