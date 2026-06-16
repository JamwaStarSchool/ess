<?php
session_start();
include('../../db_connect.php');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$class = $_POST['class'] ?? '';
$term = $_POST['term'] ?? '';
$principal_feedback = $_POST['principal_feedback'] ?? '';

if (isset($_POST['send_feedback'])) {
    $send = mysqli_query($conn, "INSERT INTO principal_remarks (class, term, remark) VALUES ('$class', '$term', '$principal_feedback') ON DUPLICATE KEY UPDATE remark='$principal_feedback'");
    $success = "✅ Feedback Sent to Teachers Successfully!";
}

function calculateGrade($mark) {
    if ($mark >= 80) return "A";
    elseif ($mark >= 60) return "B";
    elseif ($mark >= 40) return "C";
    else return "D";
}

function generatePerformanceRemark($class_average) {
    if ($class_average >= 80) return ["Outstanding performance! Keep it up!", "Exceptional understanding displayed.", "Students have shown excellent mastery."];
    elseif ($class_average >= 60) return ["Good performance overall.", "Steady progress made by the class.", "Majority of students performed well."];
    elseif ($class_average >= 40) return ["Average performance. Need more focus.", "Class needs to work harder.", "Performance fair but can greatly improve."];
    else return ["Below average. Immediate improvement needed.", "Struggling performance. Urgent attention needed.", "Students require serious academic intervention."];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin View Results - Jamwa Star School</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f9; margin: 0; padding: 0; }
        .container { padding: 40px; }
        .card { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); max-width: 1200px; margin: auto; margin-top: 40px; position: relative; }
        .back-btn a { background: #3498db; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; }
        .back-btn a:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #5a189a; color: white; }
        .subject-average { background: #eef; font-weight: bold; }
        .watermark { position: absolute; top: 40%; left: 50%; transform: translate(-50%, -50%); font-size: 100px; color: #800000; opacity: 0.08; font-weight: bold; pointer-events: none; }
        .print-btn { background: #800000; color: white; padding: 10px 20px; border-radius: 8px; margin: 10px; text-decoration: none; font-weight: bold; cursor: pointer; }
        .remark-card, .admin-remark-card { background: #f0f0f0; border-left: 6px solid #5a189a; padding: 20px; margin: 20px 0; border-radius: 10px; }
    </style>
</head>
<body>

<div class="back-btn" style="margin: 20px;">
    <a href="../dashboard.php">⬅️ Back to Dashboard</a>
</div>

<div class="container" id="reportcard">
    <div class="card">
        <div class="watermark">Jamwa Star School</div>
        <h1><img src="../../uploads/school_logo.png" width="80"> Jamwa Star School</h1>
        <h2>📄 Admin View Results</h2>

        <?php if (isset($success)) echo "<div style='background:#d4edda;padding:10px;margin-bottom:20px;'>$success</div>"; ?>

        <form method="POST" style="text-align:center;margin-bottom:20px;">
            <label>Select Class:</label>
            <select name="class" required>
                <option value="">--Select Class--</option>
                <?php for ($i = 1; $i <= 9; $i++) echo "<option value='Grade $i'".(($class=="Grade $i")?' selected':'').">Grade $i</option>"; ?>
            </select>
            <label>Select Term:</label>
            <select name="term" required>
                <option value="">--Select Term--</option>
                <option value="Term 1" <?= ($term=="Term 1")?"selected":"" ?>>Term 1</option>
                <option value="Term 2" <?= ($term=="Term 2")?"selected":"" ?>>Term 2</option>
                <option value="Term 3" <?= ($term=="Term 3")?"selected":"" ?>>Term 3</option>
            </select>
            <input type="submit" name="view" value="View Results">
        </form>

<?php
if (!empty($class) && !empty($term)) {
    $query = mysqli_query($conn, "SELECT students.student_name, results.* FROM results JOIN students ON students.id = results.student_id WHERE results.class='$class' AND results.term='$term' ORDER BY results.total DESC");

    if (mysqli_num_rows($query) > 0) {
        $position = 1;
        $totals = array_fill_keys(["math","english","kiswahili","science","agriculture","pretechnical","creativearts","sst","cre"], 0);
        $total_avg = 0;
        $count_students = 0;

        echo "<table>";
        echo "<tr><th>Pos</th><th>Name</th><th>Math</th><th>English</th><th>Kiswahili</th><th>Science</th><th>Agriculture</th><th>Pretechnical</th><th>Creative Arts</th><th>SST</th><th>CRE</th><th>Total</th><th>Average</th></tr>";

        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr>";
            echo "<td>".$position++."</td>";
            echo "<td>".htmlspecialchars($row['student_name'])."</td>";
            foreach (array_keys($totals) as $subject) {
                echo "<td>".$row[$subject]." (".calculateGrade($row[$subject]).")</td>";
                $totals[$subject] += $row[$subject];
            }
            echo "<td>".number_format($row['total'],2)."</td>";
            echo "<td>".number_format($row['average'],2)."</td>";
            echo "</tr>";
            $total_avg += $row['average'];
            $count_students++;
        }

        echo "<tr class='subject-average'><th colspan='2'>Subject Averages</th>";
        foreach (array_keys($totals) as $subject) echo "<th>".round($totals[$subject]/$count_students,2)."</th>";
        echo "<th>-</th><th>".round($total_avg/$count_students,2)."</th></tr>";
        echo "</table>";

        $class_average = $total_avg / $count_students;
        $remarks = generatePerformanceRemark($class_average);

        echo "<div class='remark-card'><h3>📊 Class Average: ".round($class_average,2)."%</h3>";
        echo "<h3>📝 Automated Performance Remarks:</h3>";
        foreach($remarks as $remark) echo "<p>- $remark</p>";
        echo "</div>";

        echo '<div class="admin-remark-card"><h3>🖋️ Admin Principal Review:</h3><form method="POST"><input type="hidden" name="class" value="'.$class.'"><input type="hidden" name="term" value="'.$term.'"><textarea name="principal_feedback" placeholder="Write your feedback here..." rows="4" required>'.htmlspecialchars($principal_feedback).'</textarea><br><input type="submit" name="send_feedback" value="Send Feedback"></form></div>';
    } else {
        echo "<p style='text-align:center;color:red;'>⚠️ No results found for selected class and term.</p>";
    }
}
?>

    </div>
</div>

<div style="text-align:center; margin:20px;">
    <button onclick="printDiv('reportcard')" class="print-btn">📄 Print</button>
    <button onclick="downloadPDF()" class="print-btn">⬇️ Download PDF</button>
</div>

<script>
function printDiv(divName) {
    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}

function downloadPDF() {
    var element = document.getElementById('reportcard');
    html2pdf().from(element).save('Jamwa_Star_Class_Report.pdf');
}
</script>

</body>
</html>
