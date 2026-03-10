<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --nav-bg: #2c3e50;
            --accent: #3498db;
            --danger: #e74c3c;
        }
        body { font-family: 'Cairo', sans-serif; margin: 0; background: #f4f7f6; }
        
        .navbar {
            background: var(--nav-bg);
            color: white;
            padding: 10px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .logo { font-size: 20px; font-weight: bold; color: white; text-decoration: none; }

        .nav-links { list-style: none; display: flex; gap: 15px; margin: 0; padding: 0; align-items: center; }
        .nav-links a { color: #bdc3c7; text-decoration: none; font-size: 14px; transition: 0.3s; padding: 8px 10px; border-radius: 5px; }
        .nav-links a:hover { color: white; background: rgba(255,255,255,0.1); }
        
        .logout-btn { background: var(--danger); color: white !important; }

        /* أيقونة الهاتف */
        .menu-toggle { display: none; cursor: pointer; font-size: 24px; }

        @media (max-width: 992px) {
            .menu-toggle { display: block; }
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 50px;
                right: 0;
                width: 100%;
                background: var(--nav-bg);
                padding: 20px 0;
                border-top: 1px solid #34495e;
            }
            .nav-links.active { display: flex; }
            .nav-links li { width: 100%; text-align: center; margin: 10px 0; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">🏫 منصة د. خيري</a>
    
    <div class="menu-toggle" id="mobile-menu">
        <i class="fas fa-bars"></i>
    </div>

    <ul class="nav-links" id="nav-list">
        <?php if(isset($_SESSION['loggedin'])): ?>
            
            <?php if($_SESSION['role'] == 'teacher'): ?>
                <li><a href="teacher_dash.php"><i class="fas fa-home"></i> الرئيسية</a></li>
                <li><a href="teacher_dash.php"><i class="fas fa-upload"></i> رفع درس</a></li>
                <li><a href="create_quiz.php"><i class="fas fa-plus-circle"></i> إنشاء اختبار</a></li>
                <li><a href="view_students.php"><i class="fas fa-users"></i> الطلاب</a></li>
                <li><a href="add_students.php"><i class="fas fa-file-import"></i> رفع حسابات</a></li>
                <li><a href="view_results.php"><i class="fas fa-poll"></i> النتائج</a></li>
            
            <?php else: ?>
                <li><a href="student_dash.php"><i class="fas fa-book"></i> دروسي</a></li>
                <li><a href="available_quizzes.php"><i class="fas fa-edit"></i> الاختبارات</a></li>
            <?php endif; ?>

            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> خروج</a></li>
        
        <?php else: ?>
            <li><a href="login.php">تسجيل الدخول</a></li>
        <?php endif; ?>
    </ul>
</nav>

<script>
    const menuToggle = document.getElementById('mobile-menu');
    const navList = document.getElementById('nav-list');
    menuToggle.addEventListener('click', () => {
        navList.classList.toggle('active');
    });
</script>