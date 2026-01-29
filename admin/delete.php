<?php
include "conact.php"; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 2. تجهيز جملة الحذف من جدول الـ rooms
        $sql = "DELETE FROM rooms WHERE id = :id";
        $stmt = $conn->prepare($sql);
        
        // 3. تنفيذ الحذف
        $stmt->execute([':id' => $id]);

        // 4. توجيه الإدمن لصفحة العرض بعد الحذف بنجاح
        header("Location: show.php?msg=deleted");
        exit();

    } catch (PDOException $e) {
        // في حال حدوث خطأ
        echo "خطأ في عملية الحذف: " . $e->getMessage();
    }
} else {
    // إذا حاول أحد دخول الصفحة بدون ID
    header("Location: show.php");
    exit();
}
?>