<?php
session_start();
include('../../db_connect.php');

function calculateGrade($mark) {
    if ($mark >= 80) return "A";
    elseif ($mark >= 60) return "B";
    elseif ($mark >= 40) return "C";
    else return "D";
}

$class = $_POST['class'] ?? '';
$term = $_POST['term'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin View Report Cards - Jamwa Star School</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .back-btn { margin-bottom: 20px; }
        .back-btn a { background: #3498db; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .card { background: white; padding: 30px; border-radius: 12px; max-width: 900px; margin: auto; box-shadow: 0 6px 12px rgba(0,0,0,0.1); margin-bottom: 40px; page-break-after: always; }
        h1, h3 { text-align: center; color: #800000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #5a189a; color: white; }
        .info { margin-top: 20px; }
        .print-btn { background: #3498db; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 10px; display: inline-block; }
        .footer { margin-top: 40px; text-align: center; font-size: 14px; }
        img.logo { display: block; margin: auto; max-height: 100px; }
        .signature { margin-top: 30px; text-align: right; padding-right: 50px; }
        .signature img { max-height: 80px; }
    </style>
</head>
<body>

<div class="back-btn">
    <a href="../dashboard.php">⬅️ Back to Dashboard</a>
</div>

<div style="text-align:center;">
    <form method="POST">
        <label>Select Class:</label>
        <select name="class" required>
            <option value="">--Select Class--</option>
            <?php
            $classes = ["Play Group", "PP1", "PP2"];
            for ($i = 1; $i <= 9; $i++) $classes[] = "Grade $i";
            foreach ($classes as $c) {
                $sel = ($class == $c) ? "selected" : "";
                echo "<option value='$c' $sel>$c</option>";
            }
            ?>
        </select>

        <label>Select Term:</label>
        <select name="term" required>
            <option value="">--Select Term--</option>
            <option value="Term 1" <?= ($term=="Term 1") ? "selected" : "" ?>>Term 1</option>
            <option value="Term 2" <?= ($term=="Term 2") ? "selected" : "" ?>>Term 2</option>
            <option value="Term 3" <?= ($term=="Term 3") ? "selected" : "" ?>>Term 3</option>
        </select>

        <input type="submit" value="View Report Cards" style="margin-left:10px; padding:10px 20px; background:#800000; color:white; font-weight:bold; border:none; border-radius:6px;">
    </form>
</div>

<br>

<?php if ($class && $term): ?>

<?php
$students = mysqli_query($conn, "SELECT students.id, students.student_name, students.class FROM students 
                                 JOIN results ON students.id = results.student_id
                                 WHERE students.class='$class' AND results.term='$term'
                                 ORDER BY results.total DESC");

if (mysqli_num_rows($students) > 0) {
    $logo_path = "../../uploads/school_logo.png";
    $signature_path = "../../uploads/admin_signature.png";

    while ($student = mysqli_fetch_assoc($students)) {
        $student_id = $student['id'];
        $student_name = $student['student_name'];

        $result = mysqli_query($conn, "SELECT * FROM results WHERE student_id='$student_id' AND term='$term' LIMIT 1");
        $marks = mysqli_fetch_assoc($result);

        echo "<div class='card'>";

        if (file_exists($logo_path)) {
            echo "<img src='$logo_path' class='logo'>";
        }

        echo "<h1>Jamwa Star School</h1>";
        echo "<h3>STUDENT REPORT CARD</h3>";

        echo "<div class='info'>";
        echo "<p><b>Name:</b> ".htmlspecialchars($student_name)."</p>";
        echo "<p><b>Class:</b> ".htmlspecialchars($student['class'])."</p>";
        echo "<p><b>Term:</b> ".htmlspecialchars($term)."</p>";
        echo "</div>";

        echo "<table>";
        echo "<tr><th>Subject</th><th>Marks</th><th>Grade</th></tr>";
        echo "<tr><td>Mathematics</td><td>{$marks['math']}</td><td>".calculateGrade($marks['math'])."</td></tr>";
        echo "<tr><td>English</td><td>{$marks['english']}</td><td>".calculateGrade($marks['english'])."</td></tr>";
        echo "<tr><td>Kiswahili</td><td>{$marks['kiswahili']}</td><td>".calculateGrade($marks['kiswahili'])."</td></tr>";
        echo "<tr><td>Integrated Science</td><td>{$marks['science']}</td><td>".calculateGrade($marks['science'])."</td></tr>";
        echo "<tr><td>Agriculture & Nutrition</td><td>{$marks['agriculture']}</td><td>".calculateGrade($marks['agriculture'])."</td></tr>";
        echo "<tr><td>Pretechnical Studies</td><td>{$marks['pretechnical']}</td><td>".calculateGrade($marks['pretechnical'])."</td></tr>";
        echo "<tr><td>Creative Arts & Sports</td><td>{$marks['creativearts']}</td><td>".calculateGrade($marks['creativearts'])."</td></tr>";
        echo "<tr><td>Social Studies (SST)</td><td>{$marks['sst']}</td><td>".calculateGrade($marks['sst'])."</td></tr>";
        echo "<tr><td>Christian Religious Education (CRE)</td><td>{$marks['cre']}</td><td>".calculateGrade($marks['cre'])."</td></tr>";
        echo "<tr><th>Total</th><th colspan='2'>{$marks['total']}</th></tr>";
        echo "<tr><th>Average</th><th colspan='2'>".number_format($marks['average'],2)."</th></tr>";
        echo "</table>";

        echo "<div class='signature'>";
        if (file_exists($signature_path)) {
            echo "<img src='$signature_path' alt='Admin Signature'>";
        } else {
            echo "<p>Signature: ________________________</p>";
        }
        echo "</div>";

        echo "<div class='footer'><p>© Jamwa Star School | 2025</p></div>";
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center; color:red;'>⚠️ No report cards found for this class and term.</p>";
}
?>
<?php endif; ?>
</body>
</html>
