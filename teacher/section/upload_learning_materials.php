<?php
session_start();
include('../../db_connect.php');

// Only allow logged in teachers
if (!isset($_SESSION['teacher_id'])) {
    header('Location: ../login_signup.php');
    exit();
}

// Handle upload
if (isset($_POST['upload_material'])) {
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $uploaded_by = $_SESSION['teacher_name'];

    $file_name = $_FILES['material_file']['name'];
    $file_tmp = $_FILES['material_file']['tmp_name'];
    $target_dir = "../../uploads/";
    $file_path = basename($file_name);

    if (move_uploaded_file($file_tmp, $target_dir . $file_path)) {
        $query = "INSERT INTO learning_materials (class, subject, title, description, file_path, uploaded_by) 
                  VALUES ('$class', '$subject', '$title', '$description', '$file_path', '$uploaded_by')";
        $message = mysqli_query($conn, $query) ? "✅ Material uploaded successfully!" : "❌ Database Error: " . mysqli_error($conn);
    } else {
        $message = "❌ Failed to upload file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Learning Material - Teacher Portal</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 20px; }
        .container { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #800000; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 8px; background: #fafafa; }
        input[type="submit"] { background: #3498db; color: white; border: none; margin-top: 20px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background: #2980b9; }
        .message { background: #d4edda; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        .back-button { margin-bottom: 20px; }
        .back-button a { background: #3498db; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .back-button a:hover { background: #2980b9; }
    </style>
</head>
<body>

<div class="back-button">
    <a href="../dashboard.php">⬅️ Back to Dashboard</a>
</div>

<div class="container">
    <h2>📚 Upload Learning Material</h2>

    <?php if (isset($message)) { echo "<div class='message'>$message</div>"; } ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label>Class:</label>
        <select name="class" required>
            <option value="">--Select Class--</option>
            <?php for ($i=1; $i<=9; $i++) { echo "<option value='Grade $i'>Grade $i</option>"; } ?>
        </select>

        <label>Subject:</label>
        <input type="text" name="subject" required placeholder="e.g., English, Mathematics">

        <label>Title:</label>
        <input type="text" name="title" required placeholder="Material Title">

        <label>Description (optional):</label>
        <textarea name="description" rows="4"></textarea>

        <label>Upload File:</label>
        <input type="file" name="material_file" required>

        <input type="submit" name="upload_material" value="Upload Material">
    </form>
</div>

</body>
</html>
