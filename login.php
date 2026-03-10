<?php
session_start();
require_once 'includes/db.php'; // استدعاء ملف الاتصال بقاعدة البيانات

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        // البحث عن المستخدم في قاعدة البيانات
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === $user['password']) { // ملاحظة: يفضل مستقبلاً استخدام password_verify
            // تخزين بيانات الجلسة
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // التوجيه حسب الرتبة
            if ($user['role'] == 'teacher') {
                header("Location: teacher_dash.php");
            } else {
                header("Location: student_dash.php");
            }
            exit;
        } else {
            $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
        }
    } else {
        $error = "يرجى ملء جميع الحقول!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | منصة د. محمد خيري</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* سأضع لك نفس التصميم الزجاجي (Glassmorphism) الذي أعجبك */
        body {
            font-family: 'Cairo', sans-serif;
            margin: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }

        .background-shapes .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border-radius: 50%;
            animation: float 20s infinite linear;
            z-index: 1;
        }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            50% { opacity: 0.5; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        .login-card {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            color: white;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
        }

        .input-group { position: relative; margin-bottom: 20px; text-align: right; }
        .input-group i { position: absolute; right: 15px; top: 43px; color: #ddd; }
        .input-group input {
            width: 100%; padding: 12px 45px 12px 15px;
            border-radius: 10px; border: none; background: rgba(255,255,255,0.2);
            color: white; outline: none; box-sizing: border-box;
        }
        .input-group input::placeholder { color: #eee; }

        .login-btn {
            width: 100%; padding: 12px; border: none; border-radius: 10px;
            background: #3498db; color: white; font-weight: bold; cursor: pointer;
            transition: 0.3s; font-family: 'Cairo';
        }
        .login-btn:hover { background: #2980b9; transform: scale(1.02); }

        .error-msg {
            background: rgba(231, 76, 60, 0.3); border: 1px solid #e74c3c;
            padding: 10px; border-radius: 10px; margin-bottom: 15px; font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="background-shapes">
        <div class="shape" style="width: 80px; height: 80px; left: 10%;"></div>
        <div class="shape" style="width: 120px; height: 120px; left: 70%;"></div>
        <div class="shape" style="width: 50px; height: 50px; left: 40%;"></div>
    </div>

    <div class="login-card">
        <i class="fas fa-graduation-cap" style="font-size: 50px; color: #3498db; margin-bottom: 15px;"></i>
        <h2>دخول المنصة</h2>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <label>اسم المستخدم</label>
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="أدخل اسم المستخدم" required>
            </div>
            <div class="input-group">
                <label>كلمة المرور</label>
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
            </div>
            <button type="submit" class="login-btn">تسجيل الدخول</button>
        </form>
    </div>

</body>
</html>