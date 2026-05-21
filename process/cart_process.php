<?php
session_start();
require_once '../config/db.php';

// บังคับให้ Login ก่อนใช้งานตะกร้า
if (!isset($_SESSION['member_id'])) {
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อนเพิ่มสินค้าลงตะกร้า'); window.location.href='../login.php';</script>";
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$member_id = $_SESSION['member_id'];

// ---------------------------------------------------------
// 1. เพิ่มสินค้าลงตะกร้า
// ---------------------------------------------------------
if ($action == 'add') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $pro_id = $_POST['pro_id'];
        $pro_size = isset($_POST['size']) ? $_POST['size'] : '-';

        try {
            // บันทึกลงตาราง tb_shopcart
            $stmt = $conn->prepare("INSERT INTO tb_shopcart (member_id, pro_id, pro_size) VALUES (?, ?, ?)");
            $stmt->execute([$member_id, $pro_id, $pro_size]);

            // อัปเดตจำนวนใน Session (เอาไว้โชว์เลขที่ไอคอนตะกร้า)
            $_SESSION['cart'] = isset($_SESSION['cart']) ? $_SESSION['cart'] + 1 : 1;

            echo "<script>alert('เพิ่มสินค้าลงตะกร้าเรียบร้อยแล้ว'); window.history.back();</script>";
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// ---------------------------------------------------------
// 2. ลบสินค้าออกจากตะกร้า
// ---------------------------------------------------------
elseif ($action == 'delete') {
    $cart_id = isset($_GET['id']) ? $_GET['id'] : '';
    
    if ($cart_id) {
        $stmt = $conn->prepare("DELETE FROM tb_shopcart WHERE cart_id = ? AND member_id = ?");
        $stmt->execute([$cart_id, $member_id]);
        
        // ลดจำนวนใน Session
        if(isset($_SESSION['cart']) && $_SESSION['cart'] > 0) {
            $_SESSION['cart'] -= 1;
        }
        
        header("Location: ../cart.php");
    }
}
?>