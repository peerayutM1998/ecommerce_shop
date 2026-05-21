<?php
session_start();
require_once '../config/db.php';

// ป้องกันคนเข้าถึงไฟล์นี้โดยตรงโดยไม่ล็อกอิน
if (!isset($_SESSION['member_id']) || $_SESSION['member_permis'] != 1) {
    die("Access Denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    // ==========================================
    // 1. เพิ่มสินค้า (ADD)
    // ==========================================
    if ($action == 'add') {
        $pro_id = $_POST['pro_id'];
        $pro_name = $_POST['pro_name'];
        $pro_price = $_POST['pro_price'];
        $pro_info = $_POST['pro_info'];
        $image_name = 'default.jpg';

        // จัดการอัปโหลดรูปภาพ
        if (isset($_FILES['pro_image']) && $_FILES['pro_image']['error'] == 0) {
            $ext = pathinfo($_FILES['pro_image']['name'], PATHINFO_EXTENSION);
            $image_name = "PRO_" . time() . "." . $ext;
            move_uploaded_file($_FILES['pro_image']['tmp_name'], "../assets/images/products/" . $image_name);
        }

        try {
            $stmt = $conn->prepare("INSERT INTO tb_product (pro_id, pro_name, pro_price, pro_info, pro_image, cat_show) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$pro_id, $pro_name, $pro_price, $pro_info, $image_name]);
            header("Location: ../admin/products.php?msg=success");
        } catch(PDOException $e) {
            header("Location: ../admin/products.php?msg=error");
        }
    }

    // ==========================================
    // 2. แก้ไขสินค้า (EDIT)
    // ==========================================
    elseif ($action == 'edit') {
        $old_pro_id = $_POST['old_pro_id'];
        $pro_name = $_POST['pro_name'];
        $pro_price = $_POST['pro_price'];
        $pro_info = $_POST['pro_info'];
        
        try {
            // ถ้ายูสเซอร์อัปโหลดรูปมาใหม่
            if (isset($_FILES['pro_image']) && $_FILES['pro_image']['error'] == 0) {
                $ext = pathinfo($_FILES['pro_image']['name'], PATHINFO_EXTENSION);
                $image_name = "PRO_" . time() . "." . $ext;
                move_uploaded_file($_FILES['pro_image']['tmp_name'], "../assets/images/products/" . $image_name);
                
                $stmt = $conn->prepare("UPDATE tb_product SET pro_name=?, pro_price=?, pro_info=?, pro_image=? WHERE pro_id=?");
                $stmt->execute([$pro_name, $pro_price, $pro_info, $image_name, $old_pro_id]);
            } else {
                // ถ้าไม่ได้อัปโหลดรูปใหม่ ให้อัปเดตแค่ข้อความ
                $stmt = $conn->prepare("UPDATE tb_product SET pro_name=?, pro_price=?, pro_info=? WHERE pro_id=?");
                $stmt->execute([$pro_name, $pro_price, $pro_info, $old_pro_id]);
            }
            header("Location: ../admin/products.php?msg=success");
        } catch(PDOException $e) {
            header("Location: ../admin/products.php?msg=error");
        }
    }

    // ==========================================
    // 3. ลบสินค้า (DELETE)
    // ==========================================
    elseif ($action == 'delete') {
        $pro_id = $_POST['pro_id'];
        try {
            $stmt = $conn->prepare("DELETE FROM tb_product WHERE pro_id=?");
            $stmt->execute([$pro_id]);
            header("Location: ../admin/products.php?msg=deleted");
        } catch(PDOException $e) {
            header("Location: ../admin/products.php?msg=error");
        }
    }
}
?>