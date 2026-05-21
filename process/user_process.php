<?php
session_start();
require_once '../config/db.php';

// ป้องกันคนที่ไม่ใช่ Admin
if (!isset($_SESSION['member_id']) || $_SESSION['member_permis'] != 1) {
    die("Access Denied");
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'edit') {
    $id = $_POST['member_id'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $permis = $_POST['permis'];

    try {
        $stmt = $conn->prepare("UPDATE tb_member SET member_name=?, member_lastname=?, member_email=?, member_tel=?, member_permis=? WHERE member_id=?");
        $stmt->execute([$name, $lastname, $email, $tel, $permis, $id]);
        header("Location: ../admin/users.php?msg=success");
    } catch(PDOException $e) {
        header("Location: ../admin/users.php?msg=error");
    }
}

if ($action == 'delete') {
    $id = $_GET['id'];
    // ห้ามลบตัวเอง
    if ($id == $_SESSION['member_id']) {
        header("Location: ../admin/users.php?msg=error");
        exit;
    }

    try {
        $stmt = $conn->prepare("DELETE FROM tb_member WHERE member_id=?");
        $stmt->execute([$id]);
        header("Location: ../admin/users.php?msg=success");
    } catch(PDOException $e) {
        header("Location: ../admin/users.php?msg=error");
    }
}

// เพิ่มส่วนนี้เข้าไปในไฟล์ process/user_process.php
if ($action == 'add_admin') {
    $email = $_POST['email'];
    $password = $_POST['password']; // แนะนำให้ใช้ password_hash() ในอนาคต
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $tel = $_POST['tel'];
    $address = $_POST['address'];
    $sex = $_POST['sex'];
    $birthday = $_POST['birthday'];
    
    // สร้าง member_id แบบสุ่มหรือรันนิ่ง
    $member_id = "ADM-" . date("His") . rand(10, 99);

    try {
        // เช็คอีเมลซ้ำก่อน
        $check = $conn->prepare("SELECT member_email FROM tb_member WHERE member_email = ?");
        $check->execute([$email]);
        
        if ($check->rowCount() > 0) {
            header("Location: ../admin/users.php?msg=email_exists");
            exit;
        }

        // บันทึกข้อมูล (member_permis เป็น 1 เสมอสำหรับหน้านี้)
        $stmt = $conn->prepare("INSERT INTO tb_member (member_id, member_email, member_password, member_tel, member_name, member_lastname, member_address, member_sex, member_birthday, member_permis) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$member_id, $email, $password, $tel, $name, $lastname, $address, $sex, $birthday]);
        
        header("Location: ../admin/users.php?msg=success");
    } catch(PDOException $e) {
        header("Location: ../admin/users.php?msg=error");
    }
}