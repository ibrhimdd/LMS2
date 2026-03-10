<?php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=students_template.csv');
$output = fopen('php://output', 'w');
fputcsv($output, array('الاسم', 'كلمة المرور')); // سطر العناوين
fclose($output);
?>