<?php
require_once 'includes/db.php';
include 'includes/header.php';

if ($_SESSION['role'] != 'teacher') { header("Location: login.php"); exit; }

if (isset($_POST['save_quiz'])) {
    $title = $_POST['quiz_title'];
    
    // 1. حفظ الاختبار أولاً
    $stmt = $conn->prepare("INSERT INTO quizzes (teacher_id, title) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $title]);
    $quiz_id = $conn->lastInsertId(); // الحصول على ID الاختبار اللي لسه مسجلينه

    // 2. حفظ الأسئلة (نستخدم حلقة تكرار لو رفعنا أكتر من سؤال)
    $stmt_q = $conn->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($_POST['questions'] as $q) {
        $stmt_q->execute([
            $quiz_id, 
            $q['text'], 
            $q['a'], $q['b'], $q['c'], $q['d'], 
            $q['correct']
        ]);
    }
    echo "<script>alert('تم إنشاء الاختبار بنجاح'); window.location='teacher_dash.php';</script>";
}
?>

<div style="max-width: 900px; margin: 30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #2c3e50;">📝 إنشاء اختبار جديد</h2>
    
    <form method="POST">
        <label>عنوان الاختبار:</label>
        <input type="text" name="quiz_title" required placeholder="مثلاً: اختبار لغة عربية - شهر أكتوبر" style="width:100%; padding:10px; margin-bottom:20px;">

        <div id="questions_container">
            <div class="question-block" style="border: 1px solid #ddd; padding: 15px; border-radius: 10px; margin-bottom: 15px; background: #f9f9f9;">
                <h4>السؤال رقم 1:</h4>
                <textarea name="questions[0][text]" placeholder="اكتب نص السؤال هنا..." style="width:100%; padding:10px;" required></textarea>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                    <input type="text" name="questions[0][a]" placeholder="الاختيار A" required>
                    <input type="text" name="questions[0][b]" placeholder="الاختيار B" required>
                    <input type="text" name="questions[0][c]" placeholder="الاختيار C" required>
                    <input type="text" name="questions[0][d]" placeholder="الاختيار D" required>
                </div>
                <label style="margin-top: 10px; display: block;">الإجابة الصحيحة:</label>
                <select name="questions[0][correct]">
                    <option value="A">الاختيار A</option>
                    <option value="B">الاختيار B</option>
                    <option value="C">الاختيار C</option>
                    <option value="D">الاختيار D</option>
                </select>
            </div>
        </div>

        <button type="submit" name="save_quiz" style="background: #27ae60; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; width: 100%; font-size: 18px; font-weight: bold;">حفظ الاختبار ونشره للطلاب</button>
    </form>
</div>