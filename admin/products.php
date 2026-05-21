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
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Products - Executive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .btn-gold { background-color: #d4af37; color: #000; font-weight: 500; border: none; transition: 0.3s; }
        .btn-gold:hover { background-color: #b8860b; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(184,134,11,0.2); }
        .table-luxury th { background-color: #ffffff; border-bottom: 2px solid #f0f0f0; font-weight: 500; color: #6c757d; }
        .table-luxury td { border-bottom: 1px solid #f8f9fa; vertical-align: middle; }
        /* แต่ง Modal ให้ดูหรู */
        .modal-content { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .modal-header { border-bottom: 1px solid #f0f0f0; background-color: #fdfbf5; border-radius: 15px 15px 0 0; }
        .modal-footer { border-top: 1px solid #f0f0f0; }
        .form-control:focus { border-color: #d4af37; box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25); }
    </style>
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif;">
    <div class="d-flex">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="flex-grow-1 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-light text-dark">Product <span class="fw-bold" style="color: #b8860b;">Management</span></h2>
                <button type="button" class="btn btn-gold px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="bi bi-plus-lg"></i> เพิ่มสินค้าใหม่
                </button>
            </div>
            
            <div class="table-responsive rounded-4 shadow-sm border-0 bg-white p-4">
                <table class="table table-hover table-luxury mb-0">
                    <thead>
                        <tr>
                            <th>รหัสสินค้า</th>
                            <th>ภาพ</th>
                            <th>ชื่อสินค้า</th>
                            <th>ราคา</th>
                            <th class="text-end">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM tb_product ORDER BY pro_id DESC");
                        while($row = $stmt->fetch()) {
                        ?>
                        <tr>
                            <td class="text-muted"><?= $row['pro_id'] ?></td>
                            <td><img src="../assets/images/products/<?= $row['pro_image'] ?>" width="50" class="rounded shadow-sm" onerror="this.src='https://via.placeholder.com/50'"></td>
                            <td class="fw-bold text-dark"><?= $row['pro_name'] ?></td>
                            <td class="fw-bold" style="color: #b8860b;">฿ <?= number_format($row['pro_price'], 2) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light text-secondary rounded-circle me-1 border btn-edit" 
                                    data-id="<?= $row['pro_id'] ?>"
                                    data-name="<?= $row['pro_name'] ?>"
                                    data-price="<?= $row['pro_price'] ?>"
                                    data-info="<?= $row['pro_info'] ?>"
                                    data-show="<?= $row['cat_show'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger rounded-circle border btn-delete" data-id="<?= $row['pro_id'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle text-gold me-2"></i>เพิ่มสินค้าใหม่</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="../process/product_process.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">รหัสสินค้า *</label>
                            <input type="text" name="pro_id" class="form-control bg-light border-0" required placeholder="เช่น PRO-004">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ชื่อสินค้า *</label>
                            <input type="text" name="pro_name" class="form-control bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ราคา (บาท) *</label>
                            <input type="number" step="0.01" name="pro_price" class="form-control bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">รายละเอียด</label>
                            <textarea name="pro_info" class="form-control bg-light border-0" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">รูปภาพสินค้า</label>
                            <input type="file" name="pro_image" class="form-control bg-light border-0" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4 pe-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-gold rounded-pill px-4">บันทึกข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square text-gold me-2"></i>แก้ไขข้อมูลสินค้า</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../process/product_process.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="old_pro_id" id="edit_old_id">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">รหัสสินค้า</label>
                            <input type="text" name="pro_id" id="edit_pro_id" class="form-control bg-light border-0" required readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ชื่อสินค้า</label>
                            <input type="text" name="pro_name" id="edit_pro_name" class="form-control bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">ราคา (บาท)</label>
                            <input type="number" step="0.01" name="pro_price" id="edit_pro_price" class="form-control bg-light border-0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">รายละเอียด</label>
                            <textarea name="pro_info" id="edit_pro_info" class="form-control bg-light border-0" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">อัปเดตรูปภาพ (ปล่อยว่างหากใช้รูปเดิม)</label>
                            <input type="file" name="pro_image" class="form-control bg-light border-0" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4 pe-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-gold rounded-pill px-4">อัปเดตข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 1. นำข้อมูลใส่ใน Modal แก้ไข
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit_old_id').value = this.dataset.id;
                document.getElementById('edit_pro_id').value = this.dataset.id;
                document.getElementById('edit_pro_name').value = this.dataset.name;
                document.getElementById('edit_pro_price').value = this.dataset.price;
                document.getElementById('edit_pro_info').value = this.dataset.info;
                
                var editModal = new bootstrap.Modal(document.getElementById('editProductModal'));
                editModal.show();
            });
        });

        // 2. ลูกเล่น SweetAlert2 ตอนกดปุ่มลบ
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const proId = this.dataset.id;
                
                Swal.fire({
                    title: 'ยืนยันการลบสินค้า?',
                    text: "รหัสสินค้า: " + proId + " (ข้อมูลจะไม่สามารถกู้คืนได้!)",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'ใช่, ลบเลย!',
                    cancelButtonText: 'ยกเลิก',
                    shape: 'border-radius: 15px;'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // ส่งข้อมูลไปลบที่ Backend แบบแนบ Form
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = '../process/product_process.php';
                        
                        const actionInput = document.createElement('input');
                        actionInput.type = 'hidden';
                        actionInput.name = 'action';
                        actionInput.value = 'delete';
                        
                        const idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.name = 'pro_id';
                        idInput.value = proId;
                        
                        form.appendChild(actionInput);
                        form.appendChild(idInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                })
            });
        });

        // 3. ตรวจสอบข้อความตอบกลับจาก Backend เพื่อโชว์ Alert สวยๆ (ถ้ามี)
        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'success'): ?>
                Swal.fire({ icon: 'success', title: 'สำเร็จ!', text: 'อัปเดตข้อมูลเรียบร้อยแล้ว', showConfirmButton: false, timer: 2000 });
            <?php elseif($_GET['msg'] == 'deleted'): ?>
                Swal.fire({ icon: 'success', title: 'ลบสำเร็จ!', text: 'นำสินค้าออกจากระบบแล้ว', showConfirmButton: false, timer: 2000 });
            <?php elseif($_GET['msg'] == 'error'): ?>
                Swal.fire({ icon: 'error', title: 'ผิดพลาด!', text: 'เกิดปัญหาบางอย่าง กรุณาลองใหม่' });
            <?php endif; ?>
        <?php endif; ?>
    </script>
</body>
</html>