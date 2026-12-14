
<?php

include 'db.php';

$result = $conn->query(
    "SELECT * FROM permohonan_cuti ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <title>Senarai Permohonan Cuti</title>

    <style>

        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ccc;
        }

        h2 {
            text-align: center;
            color: #0d6efd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #cfe2ff;
        }

        tr:nth-child(even) {
            background-color: #f4f4f4;
        }

        .btn {
            display: inline-block;
            background-color: #0d6efd;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .btn:hover {
            background-color: #084298;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Senarai Permohonan Cuti</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No. Matrik</th>
            <th>Program</th>
            <th>Jenis Cuti</th>
            <th>Tarikh Mula</th>
            <th>Tarikh Akhir</th>
            <th>Sebab</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td><?= htmlspecialchars($row['id']) ?></td>

                    <td><?= htmlspecialchars($row['nama']) ?></td>

                    <td><?= htmlspecialchars($row['matrik']) ?></td>

                    <td><?= htmlspecialchars($row['program']) ?></td>

                    <td><?= htmlspecialchars($row['jenis_cuti']) ?></td>

                    <td><?= htmlspecialchars($row['tarikh_mula']) ?></td>

                    <td><?= htmlspecialchars($row['tarikh_akhir']) ?></td>

                    <td><?= htmlspecialchars($row['sebab']) ?></td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">Tiada rekod permohonan cuti.</td>
            </tr>

        <?php endif; ?>

    </table>

    <a href="index.php" class="btn">
        Kembali ke Borang
    </a>

</div>

</body>
</html>

<?php

$conn->close();

?>