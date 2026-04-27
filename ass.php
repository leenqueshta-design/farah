<?php

// مصفوفة الطلاب (5 طلاب على الأقل)
$students = [
    ["name" => "Ahmad", "grade" => 95, "age" => 21],
    ["name" => "Sara", "grade" => 82, "age" => 20],
    ["name" => "Omar", "grade" => 74, "age" => 22],
    ["name" => "Lina", "grade" => 67, "age" => 19],
    ["name" => "Ali", "grade" => 55, "age" => 23],
];

// دالة تحديد حالة الطالب
function calculateStatus($grade) {
    if ($grade >= 90) {
        return "Excellent";
    } elseif ($grade >= 80) {
        return "Very Good";
    } elseif ($grade >= 70) {
        return "Good";
    } elseif ($grade >= 60) {
        return "Pass";
    } else {
        return "Fail";
    }
}

// حساب الإحصائيات
$max = $students[0]["grade"];
$min = $students[0]["grade"];
$total = 0;
$passed = 0;

foreach ($students as $student) {
    $grade = $student["grade"];
    
    if ($grade > $max) $max = $grade;
    if ($grade < $min) $min = $grade;

    $total += $grade;

    if ($grade >= 60) $passed++;
}

$average = $total / count($students);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Students Table</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Grade</th>
        <th>Age</th>
        <th>Status</th>
    </tr>

    <?php foreach ($students as $student): ?>
    <tr>
        <td><?php echo $student["name"]; ?></td>
        <td><?php echo $student["grade"]; ?></td>
        <td><?php echo $student["age"]; ?></td>
        <td><?php echo calculateStatus($student["grade"]); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

<h2>Statistics</h2>
<p style="text-align:center;">Highest Grade: <?php echo $max; ?></p>
<p style="text-align:center;">Lowest Grade: <?php echo $min; ?></p>
<p style="text-align:center;">Average Grade: <?php echo $average; ?></p>
<p style="text-align:center;">Passed Students (>=60): <?php echo $passed; ?></p>

</body>
</html>