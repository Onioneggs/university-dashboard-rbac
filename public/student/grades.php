<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('student');

$student_id = $_SESSION['user_id'];

$sql = "SELECT c.name AS course_name, a.title AS assignment_title, s.grade
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ?
        ORDER BY c.name, a.title";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<link rel="stylesheet" href="/prototype/assets/css/style.css">

<div class="page-container">
    <h1>Βαθμολογίες</h1>
    <ul>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['course_name']) ?> - <?= htmlspecialchars($row['assignment_title']) ?> :
                <?= is_null($row['grade']) ? 'Δεν έχει βαθμολογηθεί' : $row['grade'] ?>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>

