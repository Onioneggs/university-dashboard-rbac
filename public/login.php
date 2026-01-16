<?php
require_once '../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT users.*, roles.name AS role 
            FROM users 
            JOIN roles ON users.role_id = roles.id 
            WHERE email = ?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($user = mysqli_fetch_assoc($result)){
        if(password_verify($password, $user['password'])){
            // Δημιουργία session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'student') {
                header("Location: student/index.php");
            } else {
                header("Location: professor/index.php");
            }
            exit();
            
        } else {
            $error = "Λάθος κωδικός";
        }
    } else {
        $error = "Ο χρήστης δεν βρέθηκε";
    }
}
?>

<link rel="stylesheet" href="../assets/css/style.css">
<div class="auth-container">
    <h2>Σύνδεση Χρήστη</h2>

    <?php if(!empty($error)): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button>Σύνδεση</button>
    </form>
</div>
