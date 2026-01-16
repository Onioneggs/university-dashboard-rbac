<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('student');
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Dashboard Φοιτητή</h1>
    <p>Περιεχόμενο μόνο για φοιτητές</p>

    <a href="courses.php">Μαθήματα</a>
    <a href="assignments.php">Εργασίες</a>
    <a href="grades.php">Βαθμολογίες</a>
    <a href="../logout.php">Αποσύνδεση</a>
</div>

