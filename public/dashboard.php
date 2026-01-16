<?php
require_once '../includes/auth.php';
check_login();

if ($_SESSION['role'] === 'student') {
    include 'student/index.php';
} elseif ($_SESSION['role'] === 'professor') {
    include 'professor/index.php';
} else {
    echo "Forbidden Action";
}
?>
