<!DOCTYPE html>
<html>

<head>
    <title>DATA MAHASISWA</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        padding: 30px;
    }

    table {
        width: 500px;
        margin: 0 auto;
        border-collapse: collapse;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    td,
    th {
        border: 1px solid #ccc;
        padding: 10px;
    }

    th {
        background-color: #4CAF50;
        color: white;
    }

    td[colspan="2"] {
        text-align: center;
        font-weight: bold;
        font-size: 18px;
        background-color: #4CAF50;
        color: white;
    }

    a {
        display: block;
        width: 200px;
        margin: 20px auto;
        text-align: center;
        padding: 10px;
        background-color: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 4px;
    }

    a:hover {
        background-color: #45a049;
    }
    </style>
</head>

<body>
    <?php
    $nama = isset($_POST["nama"]) ? $_POST["nama"] : '';
    $alamat = isset($_POST["alamat"]) ? $_POST["alamat"] : '';
    $jeniskel = isset($_POST["jeniskel"]) ? $_POST["jeniskel"] : '';
    $pekerjaan = isset($_POST["Pekerjaan"]) ? $_POST["Pekerjaan"] : '';
    $hobi = isset($_POST["hobi"]) ? $_POST["hobi"] : []; // array karena checkbox
    ?>

    <table>
        <tr>
            <td colspan="2">DATA MAHASISWA</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><?= htmlspecialchars($nama); ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?= nl2br(htmlspecialchars($alamat)); ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?= htmlspecialchars($jeniskel); ?></td>
        </tr>
        <tr>
            <td>Pekerjaan</td>
            <td><?= htmlspecialchars($pekerjaan); ?></td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td><?= !empty($hobi) ? htmlspecialchars(implode(", ", $hobi)) : '-'; ?></td>
        </tr>
    </table>

    <a href="inputdatasiswa.php">INPUT DATA LAGI</a>
</body>

</html>