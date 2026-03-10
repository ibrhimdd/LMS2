<?php
require_once 'includes/db.php';
include 'includes/header.php';

$stmt = $conn->query("SELECT * FROM quizzes ORDER BY id DESC");
$quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="max-width: 800px; margin: 30px auto; padding: 20px;">
    <h2>✍️ الاختبارات المتاحة</h2>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <?php foreach ($quizzes as $quiz): ?>
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-right: 5px solid #3498db;">
                <h3><?php echo $quiz['title']; ?></h3>
                <p style="font-size: 12px; color: #7f8c8d;">تاريخ النشر: <?php echo $quiz['created_at']; ?></p>
                <a href="take_quiz.php?id=<?php echo $quiz['id']; ?>" style="display: inline-block; background: #3498db; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none;">بدء الاختبار الآن</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>