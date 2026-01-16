<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
check_role('professor');
?>

<link rel="stylesheet" href="../../assets/css/style.css">

<div class="page-container">
    <h1>Dashboard Καθηγητή</h1>
    <p>Περιεχόμενο μόνο για καθηγητές</p>
  
    <a href="courses.php">Διαχείριση Μαθημάτων</a>
    <a href="posts.php">Αναρτήσεις Εργασιών</a>
    <a href="submissions.php">Υποβολές</a>
    <a href="grading.php">Βαθμολόγηση</a>
    <a href="../logout.php">Αποσύνδεση</a>
</div>