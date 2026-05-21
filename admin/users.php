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
    <title>User Management - Executive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .btn-gold { background-color: #d4af37; color: #000; font-weight: 500; border: none; transition: 0.3s; }
        .btn-gold:hover { background-color: #b8860b; color: #fff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(184,134,11,0.2); }
        .table-luxury th { background-color: #ffffff; border-bottom: 2px solid #f0f0f0; font-weight: 500; color: #6c757d; }
        .table-luxury td { border-bottom: 1px solid #f8f9fa; vertical-align: middle; }
        .modal-content { border: none; border-radius: 15px; }
        .modal-header { background-color: #fdfbf5; border-radius: 15px 15px 0 0; border-bottom: 1px solid #f0f0f0; }
        .form-control:focus { border-color: #d4af37; box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25); }
    </style>
</head>
<body style="background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif;">
    <div class="d-flex">
        <?php include '../includes/sidebar.php'; ?>
        <div class="flex-grow-1 p-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-light text-dark">User <span class="fw-bold" style="color: #b8860b;">Management</span></h2>
                <button class="btn btn-gold px-4 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-plus-fill me-2"></i>สร้างบัญชีแอดมิน
                </button>
            </div>
            
            <div class="table-responsive rounded-4 shadow-sm border-0 bg-white p-4">
                <div class="mb-4">
                    <input type="text" id="userSearch" class="form-control bg-light border-0 rounded-pill px-4 py-2 w-25 shadow-sm" placeholder="🔍 ค้นหาชื่อ, อีเมล, เบอร์โทร...">
                </div>
                <table class="table table-hover table-luxury mb-0">
                    <thead>
                        <tr>
                            <th>ชื่อสมาชิก</th>
                            <th>อีเมล</th>
                            <th>เบอร์โทร</th>
                            <th>ระดับสิทธิ์</th>
                            <th class="text-end">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM tb_member ORDER BY member_id ASC");
                        while($row = $stmt->fetch()) {
                            $role_class = $row['member_permis'] == 1 ? 'bg-warning-subtle text-warning-emphasis border-warning' : 'bg-light text-secondary border-secondary';
                            $role_text = $row['member_permis'] == 1 ? 'Administrator' : 'Customer';
                        ?>
                        <tr>
                            <td class="fw-bold text-dark">
                                <img src="https://ui-avatars.com/api/?name=<?= $row['member_name'] ?>&background=f0f0f0&color=b8860b" width="35" class="rounded-circle me-3 shadow-sm">
                                <?= $row['member_name'] ?> <?= $row['member_lastname'] ?>
                            </td>
                            <td class="text-secondary"><?= $row['member_email'] ?></td>
                            <td class="text-secondary"><?= $row['member_tel'] ?></td>
                            <td><span class="badge border <?= $role_class ?> rounded-pill px-3 py-2"><?= $role_text ?></span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light text-secondary rounded-circle me-1 border btn-edit-user" 
                                    data-id="<?= $row['member_id'] ?>"
                                    data-name="<?= $row['member_name'] ?>"
                                    data-lastname="<?= $row['member_lastname'] ?>"
                                    data-email="<?= $row['member_email'] ?>"
                                    data-tel="<?= $row['member_tel'] ?>"
                                    data-permis="<?= $row['member_permis'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if($row['member_id'] != $_SESSION['member_id']): ?>
                                <button class="btn btn-sm btn-light text-danger rounded-circle border btn-delete-user" data-id="<?= $row['member_id'] ?>" data-name="<?= $row['member_name'] ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-gold me-2"></i>แก้ไขข้อมูลสมาชิก</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../process/user_process.php" method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="member_id" id="edit_member_id">
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="small fw-bold text-secondary">ชื่อ</label>
                                <input type="text" name="name" id="edit_name" class="form-control bg-light border-0" required>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-secondary">นามสกุล</label>
                                <input type="text" name="lastname" id="edit_lastname" class="form-control bg-light border-0" required>
                            </div>
                            <div class="col-12">
                                <label class="small fw-bold text-secondary">อีเมล</label>
                                <input type="email" name="email" id="edit_email" class="form-control bg-light border-0" required>
                            </div>
                            <div class="col-12">
                                <label class="small fw-bold text-secondary">เบอร์โทรศัพท์</label>
                                <input type="text" name="tel" id="edit_tel" class="form-control bg-light border-0" required>
                            </div>
                            <div class="col-12">
                                <label class="small fw-bold text-secondary">ระดับสิทธิ์</label>
                                <select name="permis" id="edit_permis" class="form-select bg-light border-0">
                                    <option value="0">Customer (ลูกค้า)</option>
                                    <option value="1">Administrator (ผู้ดูแลระบบ)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" class="btn btn-gold rounded-pill px-4">บันทึกการเปลี่ยนแปลง</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> <div class="modal-content shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill text-gold me-2"></i>สร้างบัญชีผู้ดูแลระบบใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../process/user_process.php" method="POST">
                <input type="hidden" name="action" value="add_admin">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <h6 class="text-gold fw-bold border-bottom pb-2">Login Information</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">อีเมล (Email) *</label>
                            <input type="email" name="email" class="form-control bg-light border-0" required placeholder="admin@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">รหัสผ่าน (Password) *</label>
                            <input type="password" name="password" class="form-control bg-light border-0" required placeholder="อย่างน้อย 6 ตัวอักษร">
                        </div>

                        <div class="col-12 mt-4">
                            <h6 class="text-gold fw-bold border-bottom pb-2">Personal Information</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">ชื่อจริง *</label>
                            <input type="text" name="name" class="form-control bg-light border-0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">นามสกุล *</label>
                            <input type="text" name="lastname" class="form-control bg-light border-0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">เบอร์โทรศัพท์ *</label>
                            <input type="text" name="tel" class="form-control bg-light border-0" maxlength="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">เพศ *</label>
                            <select name="sex" class="form-select bg-light border-0" required>
                                <option value="1">ชาย</option>
                                <option value="2">หญิง</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-secondary">ที่อยู่ *</label>
                            <textarea name="address" class="form-control bg-light border-0" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">วันเกิด *</label>
                            <input type="date" name="birthday" class="form-control bg-light border-0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 pe-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-gold rounded-pill px-4 shadow-sm">ยืนยันสร้างบัญชีแอดมิน</button>
                </div>
            </form>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 1. ระบบค้นหา Real-time (ลูกเล่นเพิ่มเติม)
        document.getElementById('userSearch').addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });

        // 2. จัดการ Modal แก้ไข
        document.querySelectorAll('.btn-edit-user').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_member_id').value = this.dataset.id;
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_lastname').value = this.dataset.lastname;
                document.getElementById('edit_email').value = this.dataset.email;
                document.getElementById('edit_tel').value = this.dataset.tel;
                document.getElementById('edit_permis').value = this.dataset.permis;
                new bootstrap.Modal(document.getElementById('editUserModal')).show();
            });
        });

        // 3. ลูกเล่นลบสมาชิกด้วย SweetAlert2
        document.querySelectorAll('.btn-delete-user').forEach(btn => {
            btn.addEventListener('click', function() {
                const userId = this.dataset.id;
                const userName = this.dataset.name;
                
                Swal.fire({
                    title: 'คุณแน่ใจหรือไม่?',
                    text: `ต้องการลบสมาชิก "${userName}" ใช่หรือไม่?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'ยืนยันการลบ',
                    cancelButtonText: 'ยกเลิก',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = `../process/user_process.php?action=delete&id=${userId}`;
                    }
                });
            });
        });

        // 4. แสดงผลการทำงานสำเร็จ
        <?php if(isset($_GET['msg'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: 'ดำเนินการเรียบร้อยแล้ว',
                timer: 2000,
                showConfirmButton: false
            });
        <?php endif; ?>
    </script>
</body>
</html>