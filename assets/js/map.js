// Συντεταγμένες Μητροπολιτικού Κολλεγίου Πειραιά
var campusLat = 37.941310390228026;
var campusLng = 23.64418767308435;

// Δημιουργία χάρτη
var map = L.map('map').setView([campusLat, campusLng], 16);

// Tiles OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker campus
L.marker([campusLat, campusLng])
    .addTo(map)
    .bindPopup('Μητροπολιτικό Κολλέγιο Πειραιά')
    .openPopup();
