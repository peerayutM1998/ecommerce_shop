</main> <footer class="bg-white border-top pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-3">DK<span class="text-gold">Shop</span></h4>
                <p class="text-muted small mb-4 pe-lg-4">
                    ศูนย์รวมแฟชั่นเครื่องแต่งกายออนไลน์ระดับพรีเมียม สัมผัสประสบการณ์การช้อปปิ้งที่สะดวกสบาย รวดเร็ว และหรูหราได้ตลอด 24 ชั่วโมง
                </p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-secondary fs-5 hover-gold transition-all"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-secondary fs-5 hover-gold transition-all"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-secondary fs-5 hover-gold transition-all"><i class="bi bi-line"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold mb-3">เมนูหลัก</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php" class="text-decoration-none text-muted hover-gold transition-all">หน้าแรก</a></li>
                    <li class="mb-2"><a href="products.php" class="text-decoration-none text-muted hover-gold transition-all">สินค้าทั้งหมด</a></li>
                    <li class="mb-2"><a href="categories.php" class="text-decoration-none text-muted hover-gold transition-all">หมวดหมู่สินค้า</a></li>
                    <li class="mb-2"><a href="promotions.php" class="text-decoration-none text-muted hover-gold transition-all">โปรโมชั่น</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3">บริการลูกค้า</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="help.php" class="text-decoration-none text-muted hover-gold transition-all">ศูนย์ช่วยเหลือ</a></li>
                    <li class="mb-2"><a href="shipping.php" class="text-decoration-none text-muted hover-gold transition-all">การจัดส่งสินค้า</a></li>
                    <li class="mb-2"><a href="return.php" class="text-decoration-none text-muted hover-gold transition-all">นโยบายการคืนสินค้า</a></li>
                    <li class="mb-2"><a href="payment.php" class="text-decoration-none text-muted hover-gold transition-all">วิธีการชำระเงิน</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold mb-3">ติดต่อเรา</h6>
                <ul class="list-unstyled small text-muted">
                    <li class="mb-3 d-flex">
                        <i class="bi bi-geo-alt-fill text-gold me-2 fs-5"></i> 
                        <span>70/1 หมู่ 7 ตำบลคลองโยง<br>อำเภอพุทธมณฑล<br>จังหวัดนครปฐม 73170</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-telephone-fill text-gold me-2 fs-5"></i> 
                        <span>062-757-9024</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-envelope-fill text-gold me-2 fs-5"></i> 
                        <span>support@dkshop.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="mt-4 mb-3 border-secondary opacity-10">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted small mb-0">&copy; <?= date('Y') ?> DKShop. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <i class="bi bi-credit-card-fill text-secondary fs-4 me-2 opacity-75"></i>
                <i class="bi bi-paypal text-secondary fs-4 me-2 opacity-75"></i>
                <i class="bi bi-wallet-fill text-secondary fs-4 opacity-75"></i>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-gold:hover { color: #b8860b !important; transform: translateX(5px); }
    .transition-all { transition: all 0.3s ease; }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // ตั้งค่าเริ่มต้นให้ Animation นุ่มนวลขึ้น
    AOS.init({
        once: true, // ให้แสดงอนิเมชั่นแค่ครั้งเดียวเมื่อเลื่อนไปเจอ
        offset: 100, // ระยะห่างก่อนที่อนิเมชั่นจะทำงาน
        easing: 'ease-out-cubic', // รูปแบบความสมูท
    });
</script>
</body>
</html>