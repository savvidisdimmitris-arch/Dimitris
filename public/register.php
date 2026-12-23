<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
if (current_user()) redirect('/library/public/dashboard.php');
$pageTitle = 'Εγγραφή';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string)($_POST['username'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $roleName = (string)($_POST['role'] ?? '');
    $accessCode = (string)($_POST['access_code'] ?? '');
    if (mb_strlen($username) < 3 || mb_strlen($username) > 40) $errors[] = 'Το username πρέπει να έχει 3-40 χαρακτήρες.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Το email δεν είναι έγκυρο.';
    if (strlen($password) < 8) $errors[] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    if (!in_array($roleName, ['Member', 'Librarian'], true)) $errors[] = 'Επιλέξτε έγκυρο ρόλο.';
    $expected = ['Member' => 'MEMB2026', 'Librarian' => 'LIBR2026'];
    if (isset($expected[$roleName]) && !hash_equals($expected[$roleName], $accessCode)) $errors[] = 'Ο ειδικός κωδικός εγγραφής είναι λανθασμένος.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ? OR username = ?');
        $check->execute([$email, $username]);
        if ($check->fetch()) $errors[] = 'Το email ή το username χρησιμοποιείται ήδη.';
        else {
            $roleStmt = $pdo->prepare('SELECT role_id FROM roles WHERE role_name = ?');
            $roleStmt->execute([$roleName]);
            $role = $roleStmt->fetch();
            if (!$role) $errors[] = 'Ο ρόλος δεν βρέθηκε στη βάση.';
            else {
                $insert = $pdo->prepare('INSERT INTO users (username,email,password_hash,role_id) VALUES (?,?,?,?)');
                $insert->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), (int)$role['role_id']]);
                redirect('/library/public/login.php?registered=1');
            }
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<section class="form-wrap"><div class="form-heading"><span class="eyebrow"Καλώς ήρθατε</span><h1>Δημιουργία λογαριασμού </h1><p>Συμπληρώστε τα κενά για την ολοκλήρωση της εγγραφής</p></div>
<?php if ($errors): ?><div class="alert error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="form-card" data-validate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Username<input name="username" required minlength="3" maxlength="40" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username"></label>
<label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"><small>Τουλάχιστον 8 χαρακτήρες.</small></label>
<label>Ρόλος<select name="role" required><option value="">Επιλέξτε ρόλο</option><option value="Member">Μέλος</option><option value="Librarian">Βιβλιοθηκονόμος</option></select></label>
<label>Ειδικός κωδικός εγγραφής<input name="access_code" required autocomplete="off"></label>
<button class="button full" type="submit">Εγγραφή</button>
<p class="form-foot">Έχετε λογαριασμό; <a href="/library/public/login.php">Συνδεθείτε</a></p>
</form></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>