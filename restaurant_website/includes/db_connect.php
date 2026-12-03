<?php
// Database connection - included by every page that needs MySQL.
// Default XAMPP settings: user "root", empty password.
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "restaurant_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Could not connect to the database. Did you import database/restaurant_db.sql?");
}
$conn->set_charset("utf8mb4");

// Short helper: makes text safe to print inside HTML.
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
