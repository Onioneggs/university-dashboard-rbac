<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('professor');

$professor_id = $_SESSION['user_id'];
$message = '';

// Αν υποβληθεί βαθμός
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submission_id = $_POST['submission_id'];
    $grade = floatval($_POST['grade']);

    if ($grade < 0) $grade = 0;
    if ($grade > 100) $grade = 100;

    $stmt = mysqli_prepare($conn, "UPDATE submissions SET grade=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "di", $grade, $submission_id);
    mysqli_stmt_execute($stmt);
    $message = "Βαθμός καταχωρήθηκε!";
}

// Παίρνουμε όλες τις υποβολές
$sql = "SELECT submissions.id AS submission_id,
               submissions.grade,
               assignments.title AS assignment_title,
               courses.name AS course_name,
               users.username AS student_name
        FROM submissions
        JOIN assignments ON submissions.assignment_id = assignments.id
        JOIN courses ON assignments.course_id = courses.id
        JOIN users ON submissions.student_id = users.id
        WHERE courses.professor_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Βαθμολόγηση Υποβολών</h1>

    <?php if($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>

    <ul>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['student_name']) ?> - <?= htmlspecialchars($row['course_name']) ?>/<?= htmlspecialchars($row['assignment_title']) ?>
                <form method="POST" style="display:inline-block; margin-left:10px;">
                    <input type="hidden" name="submission_id" value="<?= $row['submission_id'] ?>">
                    <input type="number" step="0.5" name="grade" value="<?= $row['grade'] ?>" min="0" max="100" required>
                    <button type="submit">Αποθήκευση</button>
                </form>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>