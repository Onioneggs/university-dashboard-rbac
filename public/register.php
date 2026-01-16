<?php
require_once '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $code     = $_POST['code'];

    // Έλεγχος ειδικού κωδικού
    if (($role === 'student' && $code !== 'STUD2025') || ($role === 'professor' && $code !== 'PROF2025')) {
        die("Λάθος ειδικός κωδικός εγγραφής");
    }

    // Ορισμός role_id
    $role_id = ($role === 'student') ? 1 : 2;

    // Hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Εισαγωγή στη ΒΔ
    $sql = "INSERT INTO users (username,email,password,role_id) VALUES (?,?,?,?)";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"sssi",$username,$email,$hash,$role_id);

    if(mysqli_stmt_execute($stmt)){
        echo "Επιτυχής εγγραφή! <a href='login.php'>Σύνδεση εδώ</a>";
        exit();
    } else {
        echo "Σφάλμα: " . mysqli_error($conn);
    }
}
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="auth-container">
    <h2>Εγγραφή Χρήστη</h2>

    <?php if(!empty($error)): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Ρόλος</label>
        <select name="role">
            <option value="student">Φοιτητής</option>
            <option value="professor">Καθηγητής</option>
        </select>

        <label>Κωδικός Εγγραφής</label>
        <input type="text" name="secret_code" required>

        <button>Εγγραφή</button>
    </form>

    <div class="link">
        <a href="login.php">Έχεις ήδη λογαριασμό;</a>
    </div>
</div>

