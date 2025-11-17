<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>

    <style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        margin: 0;
        padding: 0;
    }

    .card {
        background-color: white;
        width: 350px;
        margin: 80px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        text-align: left;
    }

    h2 {
        color: #007BFF;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 16px;
    }

    td {
        padding: 8px;
    }

    td.label {
        font-weight: bold;
        color: #555;
        width: 35%;
    }

    td.value {
        color: #222;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2>Data Siswa</h2>
        <table>
            <?php
            $nis = "07213654635473647564654372647547364";
            $nama = "Fauzi Yahya";
            $kelas = "XII RPL";
            ?>
            <tr>
                <td class="label">NIS</td>
                <td class="value"><?= $nis ?></td>
            </tr>
            <tr>
                <td class="label">Nama</td>
                <td class="value"><?= $nama ?></td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="value"><?= $kelas ?></td>
            </tr>
        </table>
    </div>

</body>

</html>