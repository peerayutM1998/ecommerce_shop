<?php
session_start();
require_once '../config/db.php';

// ป้องกันคนที่ไม่ใช่ Admin
if (!isset($_SESSION['member_id']) || $_SESSION['member_permis'] != 1) {
    die("Access Denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];
    $order_numberts = $_POST['order_numberts'];

    try {
        $stmt = $conn->prepare("UPDATE tb_order SET order_status = ?, order_numberts = ? WHERE order_id = ?");
        $stmt->execute([$order_status, $order_numberts, $order_id]);
        
        header("Location: ../admin/orders.php?msg=success");
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}