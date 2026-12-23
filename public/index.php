<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Αρχική | Δημοτική Βιβλιοθήκη';
include __DIR__ . '/../includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">Μόρφωση · Ηερμία · Κουλτούρα</span>
    <h1>Τα βιβλία είναι κομμάτι<br><em>της ζωής σας</em></h1>
    <p>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη. Μέσα από την Δημοτική Βιβλιοθήκη ανακαλύπτεται νέες πτυχές του ευατού σας θέτοντας παράλληλα γνώσεις που δεν φαντάζεσαι</p>
    <div class="actions">
      <a class="button" href="/library/public/register.php">Γίνε μέλος</a>
      <a class="button button-light" href="/library/public/login.php">Σύνδεση</a>
    </div>
  </div>
</section>
<section class="section-grid">
  <article class="feature"><span class="feature-icon">📖</span><h2>Παροχή βιβλίων</h2><p>Βιβλία για όλους.Δίνοντας την δυνατότητα για δανεισμό</p></article>
  <article class="feature"><span class="feature-icon">⌚️</span><h2>Πρόγραμμα ωρών</h2><p>Από Δευτέρα - Παρασκευή 07:00-17:00</p></article>
  <article class="feature"><span class="feature-icon">🗼</span><h2>Contant</h2><p>Επικοινωνία μέσω σύνδεσης,μέσω καταστήματος ή στο τηλέφωνο 2310559077</p></article>
</section>
<section class="location panel">
  <div><span class="eyebrow">Τοποθεσία</span><h2>ΜΕΡΟΣ ΤΗΣ ΒΙΒΛΙΟΘΗΚΗΣ</h2><p>Ο χώρος μας είναι ανοιχτός για όλους. Μπορείτε να μας βρείτε στον χάρτη κάνωντας zoom έτσι ώστε να βρείτε την πινέζα</p><p><strong>Διεύθυνση:</strong> Δημοτική Βιβλιοθήκη Θεσσαλονίκης</p></div>
  <div id="map" class="map" role="application" aria-label="Χάρτης τοποθεσίας βιβλιοθήκης"></div>
</section>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.L) return;
  // Demo coordinates: replace with the library's actual latitude/longitude.
  const map = L.map('map').setView([40.6343, 22.9393], 17);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
  L.marker([40.6343, 22.9393]).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη').openPopup();
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
