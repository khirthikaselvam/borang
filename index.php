<?php

session_start();

include 'db.php';

// COOKIES
$nama_cookie = $_COOKIE['nama'] ?? '';

// GET DATA
$show = $_GET['show'] ?? '';

// SUCCESS MESSAGE
$success = isset($_GET['success']);

// MYSQL DATA
$result = null;

if ($show == "mysql") {

    $result = $conn->query(
        "SELECT * FROM permohonan_cuti ORDER BY id DESC"
    );

}

// LOAD VIEW
require 'borang.view.php';

?>