<?php
require_once 'includes/db.php';
include 'includes/header.php';

// التأكد من أن المستخدم طالب
if ($_SESSION['role'] != 'student') { 
    header("Location: login.php"); 
    exit; 
}

// جلب جميع الدروس المتاحة
$stmt = $conn->query("SELECT * FROM lessons ORDER BY id DESC");
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .student-container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 20px;
    }
    .welcome-card {
        background: linear-gradient(135deg, #3498db, #2c3e50);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .lessons-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }
    .lesson-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        transition: transform 0.3s;
        border-top: 4px solid #3498db;
    }
    .lesson-card:hover {
        transform: translateY(-5px);
    }
    .lesson-info {
        padding: 15px;
    }
    .btn-view {
        display: block;
        text-align: center;
        background: #3498db;
        color: white;
        text-decoration: none;
        padding: 10px;
        border-radius: 5px;
        margin-top: 10px;
        font-weight: bold;
    }
    .badge {
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 10px;
        color: white;
    }
    .badge-video { background: #e67e22; }
    .badge-pdf { background: #e74c3c; }
</style>

<div class="student-container">
    <div class="welcome-card">
        <h2>أهلاً بك يا <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
        <p>هنا تجد جميع الدروس والمواد العلمية الخاصة بك.</p>
        <a href="available_quizzes.php" style="color: #f1c40f; font-weight: bold; text-decoration: none;">
            <i class="fas fa-edit"></i> لديك اختبارات بانتظارك، اضغط هنا للبدء!
        </a>
    </div>

    <h3 style="color: #2c3e50; margin-bottom: 20px; border-right: 5px solid #3498db; padding-right: 15px;">📚 الدروس المتاحة</h3>

    <div class="lessons-grid">
        <?php if (count($lessons) > 0): ?>
            <?php foreach ($lessons as $lesson): ?>
                <div class="lesson-card">
                    <div class="lesson-info">
                        <span class="badge <?php echo ($lesson['file_type'] == 'video') ? 'badge-video' : 'badge-pdf'; ?>">
                            <?php echo ($lesson['file_type'] == 'video') ? '🎬 فيديو' : '📄 PDF'; ?>
                        </span>
                        <h4 style="margin: 10px 0;"><?php echo htmlspecialchars($lesson['title']); ?></h4>
                        
                        <?php if ($lesson['file_type'] == 'video'): ?>
                            <video controls style="width: 100%; border-radius: 8px;">
                                <source src="uploads/<?php echo $lesson['file_path']; ?>" type="video/mp4">
                                متصفحك لا يدعم تشغيل الفيديو.
                            </video>
                        <?php else: ?>
                            <div style="text-align: center; padding: 20px; color: #7f8c8d;">
                                <i class="fas fa-file-pdf fa-3x"></i>
                                <p>ملف دراسي PDF</p>
                            </div>
                        <?php endif; ?>

                        <a href="uploads/<?php echo $lesson['file_path']; ?>" class="btn-view" target="_blank">
                            <?php echo ($lesson['file_type'] == 'video') ? 'مشاهدة الآن' : 'تحميل الملف'; ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="grid-column: 1/-1; text-align: center; color: #7f8c8d;">لا توجد دروس مرفوعة حالياً.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>