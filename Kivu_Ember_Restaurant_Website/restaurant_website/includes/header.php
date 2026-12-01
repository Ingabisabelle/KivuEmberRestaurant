<?php
$pageTitle = $pageTitle ?? "Kivu Ember Restaurant";
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Fresh meals, warm hospitality and memorable dining at Kivu Ember.">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><span class="brand-mark">KE</span><span>Kivu <b>Ember</b></span></a>
    <button class="nav-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Main navigation">
      <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
      <a class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>" href="menu.php">Our Menu</a>
      <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a>
      <a class="<?= $currentPage === 'reservation.php' ? 'active' : '' ?>" href="reservation.php">Reservation</a>
      <a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact</a>
    </nav>
  </div>
</header>
<main>