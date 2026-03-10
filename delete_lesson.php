<?php
require_once 'includes/db.php';
session_start();
if($_SESSION['role'] == 'teacher' && isset($_GET['id'])){
    $id = $_GET['id'];
    // ЬсШ угЧб Чсусн сЭанх уф ЧсхЧбЯ Яэгп УцсЧ№
    $stmt = $conn->prepare("SELECT file_path FROM lessons WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    
    if($file && file_exists("uploads/".$file)){
        unlink("uploads/".$file); // Эан Чсусн Чснксэ
    }
    
    $stmt = $conn->prepare("DELETE FROM lessons WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: teacher_dash.php");
?>