<?php

// مصفوفة الطلاب
$students = [
    ["name" => "أحمد", "grade" => 95, "age" => 20],
    ["name" => "محمد", "grade" => 85, "age" => 21],
    ["name" => "سارة", "grade" => 75, "age" => 19],
    ["name" => "لينا", "grade" => 65, "age" => 22],
    ["name" => "خالد", "grade" => 50, "age" => 23],
];

// دالة حساب الحالة
function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جداً";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}

// حساب الإحصائيات
$max = $students[0]["grade"];
$min = $students[0]["grade"];
$sum = 0;
$passCount = 0;

foreach ($students as $student) {
    $grade = $student["grade"];
    
    if ($grade > $max) $max = $grade;
    if ($grade < $min) $min = $grade;
    
    $sum += $grade;
    
    if ($grade >= 60) $passCount++;
}

$average = $sum / count($students);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>الطلاب</title>
</head>
<body>

<h2>جدول الطلاب</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>الاسم</th>
        <th>الدرجة</th>
        <th>العمر</th>
        <th>الحالة</th>
    </tr>

    <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["grade"]; ?></td>
            <td><?php echo $student["age"]; ?></td>
            <td><?php echo calculateStatus($student["grade"]); ?></td>
        </tr>
    <?php } ?>

</table>

<h3>الإحصائيات</h3>
<p>أعلى درجة: <?php echo $max; ?></p>
<p>أقل درجة: <?php echo $min; ?></p>
<p>معدل الدرجات: <?php echo $average; ?></p>
<p>عدد الطلاب الناجحين: <?php echo $passCount; ?></p>

</body>
</html>