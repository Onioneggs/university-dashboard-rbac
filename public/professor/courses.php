<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('professor');

$professor_id = $_SESSION['user_id'];
$message = '';

// Δημιουργία νέου μαθήματος
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['new_course'])) {
    $new_course = trim($_POST['new_course']);

    $stmt = mysqli_prepare($conn, "INSERT INTO courses (name, professor_id) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "si", $new_course, $professor_id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Μάθημα '$new_course' δημιουργήθηκε με επιτυχία!";
    } else {
        $message = "Σφάλμα: " . mysqli_error($conn);
    }
}

// Παίρνουμε όλα τα courses του καθηγητή
$stmt = mysqli_prepare($conn, "SELECT * FROM courses WHERE professor_id = ?");
mysqli_stmt_bind_param($stmt, "i", $professor_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Τα Μαθήματά μου</h1>

    <?php if ($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>

    <ul>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['name']) ?> 
                - <a href="posts.php?course_id=<?= $row['id'] ?>">Αναρτήσεις</a>
                - <a href="grading.php?course_id=<?= $row['id'] ?>">Βαθμολογίες</a>
            </li>
        <?php endwhile; ?>
    </ul>

    <h3>Δημιουργία Νέου Μαθήματος</h3>
    <form method="POST">
        <input type="text" name="new_course" placeholder="Όνομα μαθήματος" required>
        <button type="submit">Δημιουργία</button>
    </form>

    <br>
    <a href="index.php">Πίσω στο Dashboard</a>
</div>

