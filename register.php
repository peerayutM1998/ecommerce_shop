<?php include 'includes/header.php'; ?>

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">สร้างบัญชี<span class="text-gold">ผู้ใช้งาน</span></h2>
                    <p class="text-muted small">กรอกข้อมูลด้านล่างเพื่อเริ่มช้อปปิ้งกับเรา</p>
                </div>

                <form action="process/auth_process.php?action=register" method="POST">
                    <h6 class="text-gold fw-bold border-bottom pb-2 mb-3">ข้อมูลบัญชี</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">อีเมล *</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">รหัสผ่าน *</label>
                            <input type="password" name="password" class="form-control bg-light border-0 py-2" required>
                        </div>
                    </div>

                    <h6 class="text-gold fw-bold border-bottom pb-2 mb-3">ข้อมูลส่วนตัว</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">ชื่อจริง *</label>
                            <input type="text" name="firstname" class="form-control bg-light border-0 py-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">นามสกุล *</label>
                            <input type="text" name="lastname" class="form-control bg-light border-0 py-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">เบอร์โทรศัพท์ *</label>
                            <input type="tel" name="tel" class="form-control bg-light border-0 py-2" maxlength="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small">วันเกิด *</label>
                            <input type="date" name="birthday" class="form-control bg-light border-0 py-2" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small d-block">เพศ *</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input custom-radio" type="radio" name="sex" value="1" id="male" required>
                                <label class="form-check-label" for="male">ชาย</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input custom-radio" type="radio" name="sex" value="2" id="female">
                                <label class="form-check-label" for="female">หญิง</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small">ที่อยู่ปัจจุบัน *</label>
                            <textarea name="address" class="form-control bg-light border-0 py-2" rows="3" required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn bg-gold text-white w-100 py-3 rounded-pill fw-bold mb-3 shadow-sm hover-gold-dark">
                        สมัครสมาชิก
                    </button>
                </form>

                <div class="text-center mt-3">
                    <p class="text-muted small mb-0">มีบัญชีผู้ใช้งานแล้ว? 
                        <a href="login.php" class="text-decoration-none text-gold fw-bold">เข้าสู่ระบบ</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-gold-dark:hover { background-color: #9c7209 !important; }
    .form-control:focus { box-shadow: none; border-color: #b8860b; background-color: #fff !important; }
    .custom-radio:checked { background-color: #b8860b; border-color: #b8860b; }
</style>

<?php include 'includes/footer.php'; ?>