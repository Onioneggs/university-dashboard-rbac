<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Πανεπιστήμιο – Δημόσια Σελίδα</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Leaflet CSS -->
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<header>
    <nav>
        <a href="index.php" class="logo">University of East London</a>
        <span class="menu-toggle" onclick="toggleMenu()">☰</span>
        <ul id="navList">
            <li><a href="index.php">Αρχική</a></li>
            <li><a href="login.php">Σύνδεση</a></li>
            <li><a href="register.php">Εγγραφή</a></li>
        </ul>
    </nav>
</header>


<section class="campus-info">
    <h1>Μητροπολιτικό Κολλέγιο Πειραιά</h1>
    <p>
        Το Μητροπολιτικό Κολλέγιο Πειραιά προσφέρει σύγχρονες ακαδημαϊκές εγκαταστάσεις
        σε ένα δυναμικό και φιλικό περιβάλλον μάθησης. Το campus βρίσκεται σε κομβικό
        σημείο της πόλης και εξυπηρετεί φοιτητές και καθηγητές με υψηλού επιπέδου
        εκπαιδευτικές υποδομές.
    </p>
</section>

<section class="campus-images">
    <div class="image-gallery">
        <img src="../assets/pictures/campus.jpg" alt="Campus Πειραιά">
        <img src="../assets/pictures/library.jpg" alt="Εγκαταστάσεις">
        <img src="../assets/pictures/room.jpg" alt="Αίθουσες διδασκαλίας">
    </div>
</section>
<br>

<section class="campus-map">
    <h2>Τοποθεσία Campus</h2>
    <div id="map"></div>
</section>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="../assets/js/map.js"></script>

</body>
  <script>
  function toggleMenu() {
      const navList = document.getElementById('navList');
      navList.classList.toggle('active');
  }
  </script>

</html>