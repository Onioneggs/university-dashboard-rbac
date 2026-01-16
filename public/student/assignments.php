<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('student');

$student_id = $_SESSION['user_id'];

// Παίρνουμε όλες τις εργασίες από όλα τα μαθήματα
$sql = "SELECT assignments.id, assignments.title, assignments.deadline, courses.name AS course_name
        FROM assignments
        JOIN courses ON assignments.course_id = courses.id";
$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Εργασίες</h1>

    <ul>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['course_name']) ?> - <?= htmlspecialchars($row['title']) ?> 
                (Λήξη: <?= $row['deadline'] ?? 'Δεν έχει καθοριστεί' ?>) 
                - <a href="submissions.php?assignment_id=<?= $row['id'] ?>">Υποβολή</a>
            </li>
        <?php endwhile; ?>
    </ul>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>