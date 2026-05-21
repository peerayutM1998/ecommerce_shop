<?php
session_start();
require_once '../config/db.php';

// ตรวจสอบว่ามีการส่ง Action อะไรมา
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ---------------------------------------------------------
// 1. ระบบสมัครสมาชิก (Register)
// ---------------------------------------------------------
if ($action == 'register') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        try {
            $member_id = "USR-" . date("YmdHis") . rand(10,99); // สร้างรหัสสมาชิกอัตโนมัติ
            $email = $_POST['email'];
            // แนะนำ: รหัสผ่านควรเข้ารหัสด้วย password_hash() แต่เพื่อให้ตรงกับ VARCHAR(20) ในฐานข้อมูลเดิมชั่วคราว จะเก็บแบบปกติ (เพื่อความปลอดภัยจริง ควรแก้ DB เป็น VARCHAR(255) และใช้ password_hash)
            $password = $_POST['password']; 
            $name = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $tel = $_POST['tel'];
            $address = $_POST['address'];
            $sex = $_POST['sex']; // 1 = ชาย, 2 = หญิง
            $birthday = $_POST['birthday'];

            // เช็คอีเมลซ้ำ
            $check = $conn->prepare("SELECT member_email FROM tb_member WHERE member_email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                echo "<script>alert('อีเมลนี้มีในระบบแล้ว!'); window.history.back();</script>";
                exit;
            }

            // บันทึกข้อมูล
            $stmt = $conn->prepare("INSERT INTO tb_member (member_id, member_email, member_password, member_tel, member_name, member_lastname, member_address, member_sex, member_birthday, member_permis) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$member_id, $email, $password, $tel, $name, $lastname, $address, $sex, $birthday]);

            echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ'); window.location.href='../login.php';</script>";
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}

// ---------------------------------------------------------
// 2. ระบบเข้าสู่ระบบ (Login)
// ---------------------------------------------------------
elseif ($action == 'login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM tb_member WHERE member_email = ? AND member_password = ?");
        $stmt->execute([$email, $password]);
        $user = $stmt->fetch();

        if ($user) {
            // สร้าง Session เก็บข้อมูลผู้ใช้
            $_SESSION['member_id'] = $user['member_id'];
            $_SESSION['member_name'] = $user['member_name'];
            $_SESSION['member_permis'] = $user['member_permis'];

            // เช็คสิทธิ์ 1 = Admin, 0 = Customer
            if ($user['member_permis'] == 1) {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
        } else {
            echo "<script>alert('อีเมลหรือรหัสผ่านไม่ถูกต้อง!'); window.history.back();</script>";
        }
    }
}

// ---------------------------------------------------------
// 3. ระบบออกจากระบบ (Logout)
// ---------------------------------------------------------
elseif ($action == 'logout') {
session_destroy();
    header("Location: ../login.php");
    exit; // 🌟 เติมคำนี้เข้าไปเพื่อให้ระบบเด้งเปลี่ยนหน้าทันที
}
?>