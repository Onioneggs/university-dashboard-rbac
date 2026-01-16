<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('student');

$student_id = $_SESSION['user_id'];
$assignment_id = $_GET['assignment_id'] ?? null;

if (!$assignment_id) {
    echo "Μη έγκυρη εργασία.";
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $upload_dir = '../../uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    $target = $upload_dir . basename($file['name']);

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iis", $assignment_id, $student_id, $target);
        mysqli_stmt_execute($stmt);
        $message = "Υποβολή επιτυχής!";
    } else {
        $message = "Σφάλμα κατά την υποβολή.";
    }
}
?>

<link rel="stylesheet" href="/prototype/assets/css/style.css">

<div class="page-container">
    <h1>Υποβολή Εργασίας</h1>

    <?php if($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit">Υποβολή</button>
    </form>

    <a href="assignments.php">Πίσω στις Εργασίες</a>
</div>
