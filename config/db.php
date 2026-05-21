<?php
// กำหนดตัวแปรสำหรับการเชื่อมต่อฐานข้อมูล
$host = "localhost"; // ชื่อโฮสต์ (สำหรับ XAMPP ให้ใช้ localhost)
$username = "root";  // ชื่อผู้ใช้ฐานข้อมูล (ค่าเริ่มต้นของ XAMPP คือ root)
$password = "";      // รหัสผ่านฐานข้อมูล (ค่าเริ่มต้นของ XAMPP จะไม่มีรหัสผ่าน ให้เว้นว่างไว้)
$dbname = "dkshop_db"; // ชื่อฐานข้อมูลที่คุณสร้างไว้ใน phpMyAdmin (เปลี่ยนให้ตรงกับชื่อของคุณ)

try {
    // สร้างการเชื่อมต่อด้วย PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // ตั้งค่าให้ PDO แสดงข้อผิดพลาด (Exception) เมื่อมีปัญหาเกิดขึ้น
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ตั้งค่าให้ดึงข้อมูลออกมาเป็นแบบ Associative Array เสมอ (ใช้งานง่ายกว่า)
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // เลิกคอมเมนต์บรรทัดด้านล่างนี้เพื่อใช้ทดสอบว่าเชื่อมต่อสำเร็จหรือไม่
    // echo "เชื่อมต่อฐานข้อมูลสำเร็จ";

} catch(PDOException $e) {
    // ถ้าเชื่อมต่อไม่สำเร็จ จะหยุดการทำงานและแสดงข้อความแจ้งเตือน
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $e->getMessage());
}
?>