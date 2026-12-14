
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <title>Borang Permohonan Cuti</title>

    <style>
        body {
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 80%;
            margin: 40px auto;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ccc;
            overflow: hidden;
        }

        .header {
            background-color: #0d6efd;
            color: white;
            padding: 35px 20px;
            text-align: center;
            position: relative;
        }

        .top-links {
            position: absolute;
            top: 15px;
            right: 20px;
        }

        .top-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-left: 8px;
        }

        .top-links a:hover {
            color: yellow;
        }

        .card-body {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .row .form-group {
            flex: 1;
        }

        button {
            width: 100%;
            padding: 13px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #084298;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .primary {
            background-color: #cfe2ff;
        }

        .success {
            background-color: #d1e7dd;
        }

        .info {
            background-color: #cff4fc;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #cfe2ff;
        }

        .link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .link a {
            color: #0d6efd;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .container {
                width: 95%;
            }

            .row {
                display: block;
            }

            .top-links {
                position: static;
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">

            <div class="top-links">
                <a href="index.php?show=session">[ Session ]</a>
                <a href="index.php?show=cookies">[ Cookies ]</a>
                <a href="index.php?show=mysql">[ MySQL ]</a>
            </div>

            <h2>BORANG PERMOHONAN CUTI</h2>
            <p>Permohonan Cuti Pelajar</p>

        </div>

        <div class="card-body">

            <!-- SESSION -->

            <?php if ($show == "session"): ?>

                <div class="alert primary">

                    <h3>Session Information</h3>

                    Nama:
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'No session data') ?>

                    <br><br>

                    No. Matrik:
                    <?= htmlspecialchars($_SESSION['matrik'] ?? 'No session data') ?>

                </div>

            <?php endif; ?>

            <!-- COOKIES -->

            <?php if ($show == "cookies"): ?>

                <div class="alert success">

                    <h3>Cookies Information</h3>

                    Nama:
                    <?= htmlspecialchars($nama_cookie ?: 'No cookie data') ?>

                    <br><br>

                    Cookies expire after 7 days.

                </div>

            <?php endif; ?>

            <!-- MYSQL -->

            <?php if ($show == "mysql"): ?>

                <div class="alert info">

                    <h3>MySQL - Saved Applications</h3>

                    <table>

                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No. Matrik</th>
                            <th>Jenis Cuti</th>
                        </tr>

                        <?php if ($result && $result->num_rows > 0): ?>

                            <?php while ($row = $result->fetch_assoc()): ?>

                                <tr>
                                    <td><?= htmlspecialchars($row['id']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['matrik']) ?></td>
                                    <td><?= htmlspecialchars($row['jenis_cuti']) ?></td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4">Tiada rekod permohonan.</td>
                            </tr>

                        <?php endif; ?>

                    </table>

                </div>

            <?php endif; ?>

            <!-- SUCCESS MESSAGE -->

            <?php if ($success): ?>

                <div class="alert success">
                    Permohonan cuti berjaya dihantar!
                </div>

            <?php endif; ?>

            <!-- APPLICATION FORM -->

            <form action="proses.php" method="POST">

                <div class="form-group">

                    <label>Nama Penuh</label>

                    <input type="text"
                           name="nama"
                           value="<?= htmlspecialchars($nama_cookie) ?>"
                           required>

                </div>

                <div class="form-group">

                    <label>No. Matrik</label>

                    <input type="text"
                           name="matrik"
                           required>

                </div>

                <div class="form-group">

                    <label>Program / Kelas</label>

                    <input type="text"
                           name="program"
                           required>

                </div>

                <div class="form-group">

                    <label>Jenis Cuti</label>

                    <select name="jenis_cuti" required>

                        <option value="">-- Pilih Jenis Cuti --</option>

                        <option value="Cuti Sakit">Cuti Sakit</option>

                        <option value="Cuti Kecemasan">Cuti Kecemasan</option>

                        <option value="Cuti Urusan Keluarga">
                            Cuti Urusan Keluarga
                        </option>

                        <option value="Lain-lain">Lain-lain</option>

                    </select>

                </div>

                <div class="row">

                    <div class="form-group">

                        <label>Tarikh Mula Cuti</label>

                        <input type="date"
                               name="tarikh_mula"
                               required>

                    </div>

                    <div class="form-group">

                        <label>Tarikh Akhir Cuti</label>

                        <input type="date"
                               name="tarikh_akhir"
                               required>

                    </div>

                </div>

                <div class="form-group">

                    <label>Sebab Permohonan</label>

                    <textarea name="sebab"
                              rows="4"
                              required></textarea>

                </div>

                <button type="submit">
                    Hantar Permohonan
                </button>

            </form>

            <div class="link">

                <a href="senarai.php">
                    Lihat Senarai Permohonan
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>