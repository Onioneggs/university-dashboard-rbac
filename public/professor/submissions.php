<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('professor');

$professor_id = $_SESSION['user_id'];

// Παίρνουμε όλες τις υποβολές των φοιτητών για τα μαθήματα του καθηγητή
$sql = "SELECT submissions.id AS submission_id,
               submissions.file_path,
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
    <h1>Υποβολές Φοιτητών</h1>

    <ul>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['student_name']) ?> - <?= htmlspecialchars($row['course_name']) ?> / <?= htmlspecialchars($row['assignment_title']) ?> 
                - <a href="<?= $row['file_path'] ?>" target="_blank">Αρχείο</a> 
                - Βαθμός: <?= is_null($row['grade']) ? 'Δεν έχει βαθμολογηθεί' : $row['grade'] ?>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>
