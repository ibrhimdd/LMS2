<?php
require_once 'includes/db.php';
include 'includes/header.php';

// التأكد من أن المستخدم هو المعلم
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST['upload_csv'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    
    if (!empty($file)) {
        // 1. اكتشاف نوع الفاصلة تلقائياً (فاصلة عادية أو منقوطة)
        $fileHandle = fopen($file, "r");
        $firstLine = fgets($fileHandle);
        rewind($fileHandle); // العودة لأول الملف
        
        $separator = (strpos($firstLine, ';') !== false) ? ';' : ',';

        // 2. معالجة الملف
        if (($handle = fopen($file, "r")) !== FALSE) {
            fgetcsv($handle, 1000, $separator); // تخطي سطر العناوين الأول
            
            $count = 0;
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
            
            while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
                // التأكد من أن السطر يحتوي على بيانات في العمود الأول والثاني
                $username = isset($data[0]) ? trim($data[0]) : '';
                $password = isset($data[1]) ? trim($data[1]) : '';

                if (!empty($username) && !empty($password)) {
                    try {
                        $stmt->execute([$username, $password]);
                        $count++;
                    } catch (PDOException $e) {
                        // في حال كان اسم المستخدم مكرر أو حدث خطأ في قاعدة البيانات
                        continue; 
                    }
                }
            }
            fclose($handle);
            $message = "<div style='background:#d4edda; color:#155724; padding:15px; border-radius:10px; margin-bottom:20px;'>✅ تم إضافة $count طالب بنجاح إلى قاعدة البيانات.</div>";
        }
    } else {
        $message = "<div style='background:#f8d7da; color:#721c24; padding:15px; border-radius:10px; margin-bottom:20px;'>❌ يرجى اختيار ملف CSV صحيح.</div>";
    }
}
?>

<div style="max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #2c3e50; margin-bottom: 25px;">📤 رفع حسابات الطلاب</h2>
    
    <?php echo $message; ?>

    <div style="background: #f9f9f9; padding: 15px; border-right: 5px solid #3498db; margin-bottom: 20px;">
        <p style="margin: 0; font-size: 14px; color: #555;">
            <strong>تعليمات هامة:</strong><br>
            1. قم بتجهيز ملف Excel يحتوي على عمودين (الاسم، كلمة المرور).<br>
            2. اختر "حفظ باسم" بصيغة <strong>CSV (Comma delimited)</strong>.<br>
            3. ارفع الملف من الزر أدناه.
        </p>
    </div>
    <div style="margin-bottom: 20px;">
    <a href="generate_template.php" style="background: #27ae60; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 13px;">
        <i class="fas fa-file-download"></i> تحميل نموذج ملف الطلاب جاهز
    </a>
</div>
    <form method="POST" enctype="multipart/form-data" style="text-align: center;">
        <div style="margin-bottom: 20px;">
            <input type="file" name="csv_file" accept=".csv" required 
                   style="border: 1px solid #ddd; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer;">
        </div>
        
        <button type="submit" name="upload_csv" 
                style="background: #3498db; color: white; border: none; padding: 12px 40px; border-radius: 8px; font-size: 16px; cursor: pointer; transition: 0.3s;">
            <i class="fas fa-upload"></i> بدء الاستيراد الآن
        </button>
    </form>

    <div style="margin-top: 30px; text-align: center;">
        <a href="view_students.php" style="color: #3498db; text-decoration: none; font-size: 14px;">← العودة لقائمة الطلاب</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>