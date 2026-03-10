<?php
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') { header("Location: login.php"); exit; }

// جلب الإحصائيات
$total_students = $conn->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$total_lessons = $conn->query("SELECT COUNT(*) FROM lessons")->fetchColumn();
$total_quizzes = $conn->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();

// معالجة رفع الدروس
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['lesson_file'])) {
    $title = htmlspecialchars($_POST['title']);
    $type = $_POST['file_type'];
    $file = $_FILES['lesson_file'];
    $fileName = time() . '_' . $file['name'];
    
    if (move_uploaded_file($file['tmp_name'], "uploads/" . $fileName)) {
        $stmt = $conn->prepare("INSERT INTO lessons (title, file_path, file_type) VALUES (?, ?, ?)");
        $stmt->execute([$title, $fileName, $type]);
        $msg = "<p style='color:green;'>✅ تم رفع المحتوى بنجاح!</p>";
    }
}
?>

<div style="padding: 20px; max-width: 1200px; margin: auto;">
    <h2 style="text-align: center;">لوحة تحكم المعلم 🎓</h2>
    
    <div style="display: flex; gap: 20px; margin: 30px 0; flex-wrap: wrap;">
        <div style="flex: 1; background: #3498db; color: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3><?php echo $total_students; ?></h3> <p>طالب</p>
        </div>
        <div style="flex: 1; background: #2ecc71; color: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3><?php echo $total_lessons; ?></h3> <p>درس</p>
        </div>
        <div style="flex: 1; background: #f1c40f; color: white; padding: 20px; border-radius: 10px; text-align: center;">
            <h3><?php echo $total_quizzes; ?></h3> <p>اختبار</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div style="background: white; padding: 20px; border-radius: 10px; shadow: 0 0 10px #ccc;">
            <h3>➕ إضافة درس جديد (PDF / Video)</h3>
            <?php echo $msg; ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="عنوان الدرس" required style="width:100%; padding:10px; margin:10px 0;">
                <select name="file_type" style="width:100%; padding:10px; margin:10px 0;">
                    <option value="pdf">PDF ملف</option>
                    <option value="video">فيديو</option>
                </select>
                <input type="file" name="lesson_file" required style="margin:10px 0;">
                <button type="submit" style="width:100%; padding:10px; background:#2c3e50; color:white; border:none; cursor:pointer;">نشر المحتوى</button>
            </form>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px;">
            <h3>📚 الدروس المرفوعة</h3>
            <table border="1" style="width:100%; border-collapse: collapse; text-align:center;">
                <tr style="background:#eee;"><th>العنوان</th><th>النوع</th><th>الإجراء</th></tr>
                <?php
                $lessons = $conn->query("SELECT * FROM lessons ORDER BY id DESC")->fetchAll();
                foreach($lessons as $l): ?>
                <tr>
                    <td><?php echo $l['title']; ?></td>
                    <td><?php echo strtoupper($l['file_type']); ?></td>
                    <td><a href="delete_lesson.php?id=<?php echo $l['id']; ?>" style="color:red;" onclick="return confirm('حذف؟')">حذف</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>