<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Δημοτική Βιβλιοθήκη') ?></title>
<link rel="stylesheet" href="/library/public/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="/library/public/index.php">📚 Δημοτική Βιβλιοθήκη</a>
  <nav>
    <a href="/library/public/index.php">Αρχική</a>
    <?php if (current_user()): ?>
      <a href="/library/public/dashboard.php">Dashboard</a>
      <a href="/library/public/logout.php">Αποσύνδεση</a>
    <?php else: ?>
      <a href="/library/public/login.php">Σύνδεση</a>
      <a class="nav-cta" href="/library/public/register.php">Εγγραφή</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">