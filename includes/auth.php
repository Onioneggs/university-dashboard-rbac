<?php
session_start();

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function check_role($role_name) {
    check_login();

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role_name) {
        http_response_code(403);
        echo "Forbidden Action";
        exit();
    }
}
?>