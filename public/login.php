<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
if (current_user()) redirect('/library/public/dashboard.php');
$pageTitle = 'Σύνδεση';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') $error = 'Συμπληρώστε έγκυρο email και password.';
    else {
        $stmt = $pdo->prepare('SELECT u.user_id,u.username,u.email,u.password_hash,u.role_id,r.role_name FROM users u JOIN roles r ON r.role_id=u.role_id WHERE u.email=? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int)$user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            redirect('/library/public/dashboard.php');
        } else $error = 'Το email ή ο κωδικός είναι λανθασμένος.';
    }
}
include __DIR__ . '/../includes/header.php';
?>
<section class="form-wrap"><div class="form-heading"><span class="eyebrow">Συνδέσου!</span><h1>LOGIN</h1><p>Συνδεθείτε στον λογαριασμό της βιβλιοθήκης.</p></div>
<?php if (isset($_GET['registered'])): ?><div class="alert success">Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.</div><?php endif; ?>
<?php if ($error): ?><DIV class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-card" data-validate>
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="button full" type="submit">Σύνδεση</button>
<p class="form-foot">Δεν έχετε λογαριασμό; <a href="/library/public/register.php">Εγγραφείτε</a></p>
</form></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>