<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_SESSION['member_id'];
    $address_id = $_POST['address_id']; // ไอดีที่อยู่ที่ลูกค้าเลือก
    $ts_id = $_POST['ts_id']; // รหัสบริษัทขนส่ง
    $order_payment = $_POST['payment_method']; // วิธีชำระเงิน (เช่น 'โอนเงิน', 'เก็บปลายทาง')
    
    // ดึงข้อมูลที่อยู่จากตาราง tb_address
    $stmt_addr = $conn->prepare("SELECT * FROM tb_address WHERE address_id = ?");
    $stmt_addr->execute([$address_id]);
    $address = $stmt_addr->fetch();
    
    $full_address = $address['member_address'];
    $member_name = $address['member_name'];
    $member_tel = $address['member_tel'];

    // จัดการอัปโหลดสลิป (ถ้ามี)
    $slip_image = null;
    if (isset($_FILES['slip_image']) && $_FILES['slip_image']['error'] == 0) {
        $ext = pathinfo($_FILES['slip_image']['name'], PATHINFO_EXTENSION);
        $slip_image = "SLIP_" . date("YmdHis") . "." . $ext;
        $target_dir = "../assets/images/slips/" . $slip_image;
        move_uploaded_file($_FILES['slip_image']['tmp_name'], $target_dir);
    }

    try {
        // เริ่ม Transaction เพื่อป้องกันข้อมูลสูญหายระหว่างบันทึกหลายตาราง
        $conn->beginTransaction();

        // 1. สร้างรหัสใบสั่งซื้อ
        $order_id = "ORD" . date("ymdHis");
        $order_date = date("Y-m-d H:i:s");
        
        // บันทึกลง tb_order
        $stmt_order = $conn->prepare("INSERT INTO tb_order (order_id, member_id, member_name, member_tel, member_address, ts_id, order_date, order_payment, order_slip_image, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '0')");
        $stmt_order->execute([$order_id, $member_id, $member_name, $member_tel, $full_address, $ts_id, $order_date, $order_payment, $slip_image]);

        // 2. ดึงข้อมูลจากตะกร้ามาบันทึกลง tb_orderdetail
        $stmt_cart = $conn->prepare("SELECT c.*, p.pro_price FROM tb_shopcart c JOIN tb_product p ON c.pro_id = p.pro_id WHERE c.member_id = ?");
        $stmt_cart->execute([$member_id]);
        $cart_items = $stmt_cart->fetchAll();

        $stmt_detail = $conn->prepare("INSERT INTO tb_orderdetail (order_id, member_id, pro_id, size, quantity, price) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_update_stock = $conn->prepare("UPDATE tb_stock SET pro_stock = pro_stock - 1 WHERE pro_id = ? AND pro_size = ?");

        foreach ($cart_items as $item) {
            // สมมติว่าแต่ละแถวในตะกร้าคือ 1 ชิ้น (Quantity = 1)
            $stmt_detail->execute([$order_id, $member_id, $item['pro_id'], $item['pro_size'], 1, $item['pro_price']]);
            
            // 3. ตัดสต็อก
            $stmt_update_stock->execute([$item['pro_id'], $item['pro_size']]);
        }

        // 4. ล้างตะกร้าสินค้า
        $stmt_clear_cart = $conn->prepare("DELETE FROM tb_shopcart WHERE member_id = ?");
        $stmt_clear_cart->execute([$member_id]);
        $_SESSION['cart'] = 0; // รีเซ็ต session ตะกร้า

        // ยืนยันการบันทึก (Commit)
        $conn->commit();

        echo "<script>alert('สั่งซื้อสำเร็จ! รหัสคำสั่งซื้อของคุณคือ $order_id'); window.location.href='../profile.php';</script>";

    } catch(PDOException $e) {
        // หากเกิดข้อผิดพลาด ให้ย้อนกลับข้อมูลทั้งหมด (Rollback)
        $conn->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>