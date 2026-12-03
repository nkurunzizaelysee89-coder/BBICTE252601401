<?php
// Expects $page_title and $active (file name of the current page) before inclusion.
$pages = [
    'index.php'       => 'Home',
    'menu.php'        => 'Menu',
    'about.php'       => 'About Us',
    'reservation.php' => 'Reservations',
    'contact.php'     => 'Contact',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Savanna Bites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">
        <img src="images/logo.svg" alt="Savanna Bites logo" width="44" height="44">
        <span>Savanna Bites</span>
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">Menu</button>
    <nav id="mainNav">
        <ul>
            <?php foreach ($pages as $file => $label): ?>
                <li><a href="<?= $file ?>" class="<?= $active === $file ? 'active' : '' ?>"><?= $label ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>
<main>
