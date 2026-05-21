<?php include 'includes/header.php'; ?>

<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">เข้าสู่<span class="text-gold">ระบบ</span></h2>
                    <p class="text-muted small">ยินดีต้อนรับกลับสู่ DKShop</p>
                </div>

                <form action="process/auth_process.php?action=login" method="POST">
                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold">อีเมล (Email)</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control bg-light border-0" placeholder="name@example.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label class="form-label text-secondary small fw-bold">รหัสผ่าน (Password)</label>
                            <a href="#" class="text-decoration-none text-gold small">ลืมรหัสผ่าน?</a>
                        </div>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control bg-light border-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn bg-gold text-white w-100 py-3 rounded-pill fw-bold mb-4 shadow-sm hover-gold-dark">
                        เข้าสู่ระบบ
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted small mb-0">ยังไม่มีบัญชีผู้ใช้งาน? 
                        <a href="register.php" class="text-decoration-none text-gold fw-bold">สร้างบัญชีใหม่</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-gold-dark:hover { background-color: #9c7209 !important; }
    .form-control:focus { box-shadow: none; border-color: #b8860b; background-color: #fff !important; }
</style>

<?php include 'includes/footer.php'; ?>