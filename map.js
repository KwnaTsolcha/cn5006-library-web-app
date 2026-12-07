document.addEventListener("DOMContentLoaded", () => {
  const mapContainer = document.getElementById("library-map");
  if (!mapContainer || typeof L === "undefined") {
    return;
  }

  // Συντεταγμένες Δημοτικής Βιβλιοθήκης Ελευσίνας
  const lat = 38.03971;
  const lng = 23.53981;

  // Δημιουργία χάρτη με κέντρο τη βιβλιοθήκη
  const map = L.map("library-map").setView([lat, lng], 15);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap contributors"
  }).addTo(map);

  // Τοποθέτηση δείκτη με αναδυόμενο παράθυρο διεύθυνσης
  L.marker([lat, lng])
    .addTo(map)
    .bindPopup("<strong>Δημοτική Βιβλιοθήκη Ελευσίνας</strong><br>Παγκάλου & Κίμωνος 11")
    .openPopup();
});