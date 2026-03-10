<?php
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) { header("Location: available_quizzes.php"); exit; }

$quiz_id = $_GET['id'];
$student_id = $_SESSION['user_id'];

// 1. جلب بيانات الاختبار والأسئلة
$stmt = $conn->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

$stmt_q = $conn->prepare("SELECT * FROM questions WHERE quiz_id = ?");
$stmt_q->execute([$quiz_id]);
$questions = $stmt_q->fetchAll();

// 2. منطق تصحيح الاختبار عند الإرسال
if (isset($_POST['submit_quiz'])) {
    $score = 0;
    $total = count($questions);

    foreach ($questions as $q) {
        $q_id = $q['id'];
        $correct_ans = $q['correct_option'];
        
        // التحقق إذا كان الطالب اختار إجابة وهل هي صحيحة
        if (isset($_POST['question_' . $q_id]) && $_POST['question_' . $q_id] == $correct_ans) {
            $score++;
        }
    }

    // 3. حفظ النتيجة في قاعدة البيانات
    $stmt_score = $conn->prepare("INSERT INTO scores (student_id, quiz_id, score, total_questions) VALUES (?, ?, ?, ?)");
    $stmt_score->execute([$student_id, $quiz_id, $score, $total]);

    echo "<div style='text-align:center; margin-top:50px;'>
            <h2 style='color:#27ae60;'>🎉 تم الانتهاء من الاختبار!</h2>
            <h3>درجتك هي: $score من $total</h3>
            <a href='student_dash.php' style='color:#3498db;'>العودة للرئيسية</a>
          </div>";
    exit;
}
?>

<div style="max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
    <div style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">
        <h2 style="color: #2c3e50;">📝 <?php echo $quiz['title']; ?></h2>
        <span id="timer" style="font-weight: bold; color: #e74c3c; font-size: 1.2em;">الوقت المتبقي: 10:00</span>
    </div>

    <form method="POST" id="quizForm">
        <?php foreach ($questions as $index => $q): ?>
            <div style="margin-bottom: 30px; padding: 15px; border-right: 4px solid #3498db; background: #f9f9f9;">
                <p style="font-size: 18px; font-weight: bold;">سؤال <?php echo $index + 1; ?>: <?php echo $q['question_text']; ?></p>
                
                <label style="display: block; cursor: pointer; margin: 10px 0;">
                    <input type="radio" name="question_<?php echo $q['id']; ?>" value="A" required> (A) <?php echo $q['option_a']; ?>
                </label>
                <label style="display: block; cursor: pointer; margin: 10px 0;">
                    <input type="radio" name="question_<?php echo $q['id']; ?>" value="B"> (B) <?php echo $q['option_b']; ?>
                </label>
                <label style="display: block; cursor: pointer; margin: 10px 0;">
                    <input type="radio" name="question_<?php echo $q['id']; ?>" value="C"> (C) <?php echo $q['option_c']; ?>
                </label>
                <label style="display: block; cursor: pointer; margin: 10px 0;">
                    <input type="radio" name="question_<?php echo $q['id']; ?>" value="D"> (D) <?php echo $q['option_d']; ?>
                </label>
            </div>
        <?php endforeach; ?>

        <button type="submit" name="submit_quiz" style="width: 100%; background: #2c3e50; color: white; border: none; padding: 15px; border-radius: 10px; font-size: 18px; cursor: pointer; font-family: 'Cairo';">إرسال الإجابات وإنهاء الاختبار</button>
    </form>
</div>

<script>
    // تايمر بسيط لمدة 10 دقائق
    let time = 600; 
    const timerElement = document.getElementById('timer');

    const countdown = setInterval(() => {
        let minutes = Math.floor(time / 60);
        let seconds = time % 60;
        timerElement.innerHTML = `الوقت المتبقي: ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        if (time <= 0) {
            clearInterval(countdown);
            alert("انتهى الوقت! سيتم إرسال إجاباتك تلقائياً.");
            document.getElementById('quizForm').submit();
        }
        time--;
    }, 1000);
</script>

<?php include 'includes/footer.php'; ?>