<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('professor');

$professor_id = $_SESSION['user_id'];
$message = '';

// Αν υποβληθεί νέα εργασία
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $course_id = $_POST['course_id'];

    $stmt = mysqli_prepare($conn, "INSERT INTO assignments (course_id, title, description) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $course_id, $title, $description);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Η εργασία '$title' δημιουργήθηκε επιτυχώς!";
    } else {
        $message = "Σφάλμα: " . mysqli_error($conn);
    }
}

// Παίρνουμε τα courses του καθηγητή
$stmt = mysqli_prepare($conn, "SELECT * FROM courses WHERE professor_id = ?");
mysqli_stmt_bind_param($stmt, "i", $professor_id);
mysqli_stmt_execute($stmt);
$courses_result = mysqli_stmt_get_result($stmt);
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Αναρτήσεις Εργασιών</h1>

    <?php if($message): ?>
        <div class="message success"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Μάθημα</label>
        <select name="course_id" required>
            <?php while($course = mysqli_fetch_assoc($courses_result)): ?>
                <option value="<?= $course['id'] ?>"><?= htmlspecialchars($course['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <label>Τίτλος Εργασίας</label>
        <input type="text" name="title" required>

        <label>Περιγραφή</label>
        <textarea name="description" rows="4" required></textarea>

        <button type="submit">Δημιουργία Εργασίας</button>
    </form>

    <a href="index.php">Πίσω στο Dashboard</a>
</div>
