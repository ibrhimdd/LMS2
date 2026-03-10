<?php
require_once 'includes/db.php';
include 'includes/header.php';

// التأكد من أن المستخدم هو المعلم
if ($_SESSION['role'] != 'teacher') { 
    header("Location: login.php"); 
    exit; 
}

// استعلام لجلب نتائج الطلاب مع دمج بيانات المستخدم والاختبار
$query = "
    SELECT 
        users.username, 
        quizzes.title AS quiz_title, 
        scores.score, 
        scores.total_questions, 
        scores.completed_at 
    FROM scores
    JOIN users ON scores.student_id = users.id
    JOIN quizzes ON scores.quiz_id = quizzes.id
    ORDER BY scores.completed_at DESC
";

$stmt = $conn->query($query);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .results-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        text-align: right;
    }
    .results-table th, .results-table td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    .results-table th {
        background-color: #2c3e50;
        color: white;
    }
    .score-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 14px;
    }
    .high-score { background: #d4edda; color: #155724; }
    .low-score { background: #f8d7da; color: #721c24; }
</style>

<div class="results-container">
    <h2 style="text-align: center; color: #2c3e50;">📊 سجل درجات الطلاب</h2>
    
    <table class="results-table">
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>اسم الاختبار</th>
                <th>النتيجة</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($results) > 0): ?>
                <?php foreach ($results as $row): ?>
                    <?php 
                        $percentage = ($row['score'] / $row['total_questions']) * 100;
                        $badgeClass = ($percentage >= 50) ? 'high-score' : 'low-score';
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
                        <td>
                            <span class="score-badge <?php echo $badgeClass; ?>">
                                <?php echo $row['score']; ?> / <?php echo $row['total_questions']; ?>
                            </span>
                        </td>
                        <td style="font-size: 13px; color: #666;">
                            <?php echo date('Y-m-d H:i', strtotime($row['completed_at'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">لا توجد نتائج مسجلة حتى الآن.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>