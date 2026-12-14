<?php

session_start();

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $nama = trim($_POST['nama'] ?? '');
    $matrik = trim($_POST['matrik'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $jenis = $_POST['jenis_cuti'] ?? '';
    $mula = $_POST['tarikh_mula'] ?? '';
    $akhir = $_POST['tarikh_akhir'] ?? '';
    $sebab = trim($_POST['sebab'] ?? '');

    // Validation
    if (
        $nama == "" ||
        $matrik == "" ||
        $program == "" ||
        $jenis == "" ||
        $mula == "" ||
        $akhir == "" ||
        $sebab == "" ||
        $akhir < $mula
    ) {

        die("Sila isi semua maklumat dengan betul.");

    }

    // SESSION
    $_SESSION['nama'] = $nama;
    $_SESSION['matrik'] = $matrik;

    // COOKIES - 7 DAYS
    setcookie("nama", $nama, time() + (86400 * 7), "/");

    // MYSQL - INSERT DATA
    $stmt = $conn->prepare(
        "INSERT INTO permohonan_cuti
        (nama, matrik, program, jenis_cuti,
        tarikh_mula, tarikh_akhir, sebab)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssss",
        $nama,
        $matrik,
        $program,
        $jenis,
        $mula,
        $akhir,
        $sebab
    );

    if ($stmt->execute()) {

        header("Location: index.php?success=1");
        exit;

    } else {

        echo "Error: " . $stmt->error;

    }

    $stmt->close();
    $conn->close();

}

?>