<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('student');

// Παίρνουμε όλα τα courses που υπάρχουν
$sql = "SELECT courses.id, courses.name, users.username AS professor
        FROM courses
        JOIN users ON courses.professor_id = users.id";
$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" href="/prototype/assets/css/style.css">

<div class="page-container">
    <h1>Τα Μαθήματά μου</h1>
    <ul>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
        <li><?= htmlspecialchars($row['name']) ?> - Καθηγητής: <?= htmlspecialchars($row['professor']) ?></li>
    <?php endwhile; ?>
    </ul>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>
