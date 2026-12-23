<?php
require_once __DIR__ . '/../includes/functions.php';
$user = require_login();
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-head"><div><span class="eyebrow">Λογαριασμός</span><h1>Καλώς ήρθες <?= e($user['username']) ?>!</h1><p>Συνδεδεμένος ρόλος: <strong><?= e($user['role_name'] === 'Member' ? 'Μέλος' : 'Βιβλιοθηκονόμος') ?>
</strong></p></div><div class="avatar"><?= e(mb_strtoupper(mb_substr($user['username'],0,1))) ?></div></section>
<section class="dashboard-grid">
<?php if ($user['role_name'] === 'Member'): ?>
  <a class="dash-card" href="/library/member/books.php"><span>📚</span><h2>ΒΙΒΛΙΑ</h2><p>Συνέχεια (Β΄ Μέρος).</p></a>
  <a class="dash-card" href="/library/member/reservations.php"><span>🎟️</span><h2>ΚΡΑΤΗΣΕΙΣ</h2><p>Συνέχεια στο (Β΄ Μέρος).</p></a>
  <a class="dash-card" href="/library/member/loans.php"><span> 🤝 </span><h2>ΔΑΝΕΙΣΜΕΝΑ ΔΙΚΑ ΜΟΥ ΒΙΒΛΙΑ</h2><p>Συνέχεια (Β΄ Μέρος).</p></a>
<?php elseif ($user['role_name'] === 'Librarian'): ?>
  <a class="dash-card" href="/library/librarian/books.php"><span>📚</span><h2>Διαχείριση βιβλίων</h2><p>ΒΙΒΛΙΑ (Β΄ Μέρος).</p></a>
  <a class="dash-card" href="/library/librarian/reservations.php"><span>🎟️</span><h2>Κρατήσεις</h2><p>ΚΡΑΤΗΣΕΙΣ(Β΄ Μέρος).</p></a>
  <a class="dash-card" href="/library/librarian/loans.php"><span> 🤝 </span><h2>Δανεισμοί</h2><p>ΔΑΝΕΙΣΜΕΝΑ ΔΙΚΑ ΜΟΥ ΒΙΒΛΙΑ (Β΄ Μέρος).</p></a>
<?php else: ?>
  <div class="alert error">Μη αναγνωρισμένος ρόλος.</div>
<?php endif; ?>
</section>
<div class="notice">Οι ενότητες θα λειτουργήσουν όταν το Β' Μέρος υλοποιηθεί.</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>