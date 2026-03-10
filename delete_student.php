<?php
session_start();
require_once 'includes/db.php';

// التأكد من أن اللي بيحذف هو المعلم
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    die("غير مسموح لك بالقيام بهذا الإجراء.");
}

// التأكد من وجود ID الطالب في الرابط
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // حذف الطالب من قاعدة البيانات
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$id]);

        // بعد الحذف، نرجعه لصفحة عرض الطلاب مع رسالة نجاح
        header("Location: view_students.php?msg=deleted");
        exit;
    } catch (PDOException $e) {
        die("خطأ أثناء الحذف: " . $e->getMessage());
    }
} else {
    header("Location: view_students.php");
    exit;
}
?>