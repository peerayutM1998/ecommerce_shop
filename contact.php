<?php include 'includes/header.php'; ?>

<div class="bg-light py-5 mb-5 border-bottom" style="background-color: #fdfbf5 !important;">
    <div class="container text-center py-4">
        <h2 class="display-5 fw-light text-dark mb-2">Get in <span class="fw-bold text-gold">Touch</span></h2>
        <p class="text-secondary">มีข้อสงสัยหรือต้องการความช่วยเหลือ? ติดต่อเราได้ทันที</p>
    </div>
</div>

<div class="container pb-5 mb-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <div class="pe-lg-4">
                <h3 class="fw-bold mb-4">DK<span class="text-gold">Shop</span> Studio</h3>
                <p class="text-secondary mb-5">เราพร้อมให้บริการและตอบทุกข้อสงสัยของคุณเกี่ยวกับการสั่งซื้อ สินค้า หรือบริการอื่นๆ ของเรา เพื่อประสบการณ์การช้อปปิ้งที่ดีที่สุด</p>
                
                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-gold shadow-sm" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="bi bi-geo-alt-fill fs-5"></i>
                    </div>
                    <div class="ms-4">
                        <h6 class="fw-bold mb-1">ที่ตั้งร้านค้า</h6>
                        <p class="text-secondary mb-0">70/1 หมู่ 7 ตำบลคลองโยง<br>อำเภอพุทธมณฑล จังหวัดนครปฐม 73170</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-gold shadow-sm" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="bi bi-telephone-fill fs-5"></i>
                    </div>
                    <div class="ms-4">
                        <h6 class="fw-bold mb-1">เบอร์โทรศัพท์</h6>
                        <p class="text-secondary mb-0">062-757-9024</p>
                    </div>
                </div>

                <div class="d-flex mb-4 align-items-start">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-gold shadow-sm" style="width: 50px; height: 50px; min-width: 50px;">
                        <i class="bi bi-envelope-fill fs-5"></i>
                    </div>
                    <div class="ms-4">
                        <h6 class="fw-bold mb-1">อีเมล</h6>
                        <p class="text-secondary mb-0">support@dkshop.com</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <h4 class="fw-bold mb-4">ส่งข้อความถึงเรา</h4>
                <form action="#" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">ชื่อ - นามสกุล</label>
                            <input type="text" class="form-control bg-light border-0 py-2" placeholder="ชื่อของคุณ" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">อีเมล</label>
                            <input type="email" class="form-control bg-light border-0 py-2" placeholder="name@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small fw-bold">หัวข้อ</label>
                            <input type="text" class="form-control bg-light border-0 py-2" placeholder="เรื่องที่ต้องการติดต่อ" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small fw-bold">ข้อความ</label>
                            <textarea class="form-control bg-light border-0 py-2" rows="5" placeholder="พิมพ์ข้อความของคุณที่นี่..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn bg-gold text-white px-5 py-3 rounded-pill fw-bold shadow-sm w-100 hover-gold-dark">
                                ส่งข้อความ
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-gold-dark:hover { background-color: #9c7209 !important; }
    .form-control:focus { box-shadow: none; border-color: #b8860b; background-color: #fff !important; border: 1px solid #b8860b !important; }
</style>

<?php include 'includes/footer.php'; ?>