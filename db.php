<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mschf");
if ($conn->connect_error) die("HIBA: " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Kosár inicializálása ha nincs
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>