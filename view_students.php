<?php
require_once 'includes/db.php';
include 'includes/header.php';

if ($_SESSION['role'] != 'teacher') { header("Location: login.php"); exit; }

// جلب جميع الطلاب من قاعدة البيانات
$stmt = $conn->query("SELECT id, username, password FROM users WHERE role = 'student' ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .container { max-width: 1000px; margin: 30px auto; padding: 20px; }
    .table-wrapper { background: white; border-radius: 15px; overflow-x: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; text-align: right; }
    th, td { padding: 15px; border-bottom: 1px solid #eee; }
    th { background-color: #3498db; color: white; }
    tr:hover { background-color: #f9f9f9; }
    .action-btn { padding: 5px 10px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; }
    .delete-btn { background: #e74c3c; }
</style>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>👥 إدارة حسابات الطلاب</h2>
        <a href="add_students.php" style="background: #2ecc71; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">+ إضافة طلاب جدد</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>المعرف</th>
                    <th>اسم المستخدم</th>
                    <th>كلمة المرور</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td>#<?php echo $student['id']; ?></td>
                    <td><strong><?php echo $student['username']; ?></strong></td>
                    <td><code><?php echo $student['password']; ?></code></td>
                    <td>
                        <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="action-btn delete-btn" onclick="return confirm('هل أنت متأكد من حذف هذا الطالب؟')">حذف</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>