<?php

session_start();

include 'db.php';

// Cookies
$nama_cookie = $_COOKIE['nama'] ?? '';

// Get selected display
$show = $_GET['show'] ?? '';

// Success message
$success = isset($_GET['success']);

// MySQL records
$result = null;

if ($show == "mysql") {

    $result = $conn->query(
        "SELECT * FROM permohonan_cuti ORDER BY id DESC"
    );

}

// Display interface
require 'borang.view.php';

?>