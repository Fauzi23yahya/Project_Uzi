<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Perulangan PHP</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #fafafa;
        margin: 20px;
    }

    h3 {
        color: #333;
    }

    table {
        border-collapse: collapse;
        width: 40%;
        margin: 10px auto 30px auto;
        text-align: center;
    }

    th,
    td {
        border: 1px solid #777;
        padding: 8px;
    }

    th {
        background-color: #007BFF;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    hr {
        border: none;
        border-top: 2px solid #ccc;
        margin: 30px 0;
    }
    </style>
</head>

<body>

    <!-- PERULANGAN FOR -->
    <hr>
    <center>
        <h3>Perulangan For PHP</h3>
    </center>
    <table>
        <tr>
            <th>No</th>
        </tr>
        <?php  
    for($i=1; $i <=10; $i++){
        echo "<tr><td>$i</td></tr>";
    }
    ?>
    </table>

    <!-- PERULANGAN WHILE -->
    <hr>
    <center>
        <h3>Perulangan While PHP</h3>
    </center>
    <table>
        <tr>
            <th>Angka Ganjil</th>
        </tr>
        <?php
    $i = 1;
    while ($i < 10) {
        echo "<tr><td>$i</td></tr>";
        $i += 2;
    }
    ?>
    </table>

    <!-- PERULANGAN DO WHILE -->
    <hr>
    <center>
        <h3>Perulangan Do While PHP</h3>
    </center>
    <table>
        <tr>
            <th>Nomor</th>
        </tr>
        <?php
    $i = 1;
    do {
        echo "<tr><td>Nomor: $i</td></tr>";
        $i++;
    } while ($i <= 5);
    ?>
    </table>

    <!-- PERULANGAN FOREACH -->
    <hr>
    <center>
        <h3>Perulangan Foreach PHP</h3>
    </center>
    <table>
        <tr>
            <th>Nama Siswa</th>
        </tr>
        <?php
    $siswa = ["Andi", "Budi", "Citra", "Dewi"];
    foreach ($siswa as $nama) {
        echo "<tr><td>$nama</td></tr>";
    }
    ?>
    </table>

    <!-- NESTED LOOP -->
    <hr>
    <center>
        <h3>Nested Loop PHP (Segitiga Bintang)</h3>
    </center>
    <center>
        <pre style="font-size:18px; line-height:1;">
<?php
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "\n";
}
?>
</pre>
    </center>

    <hr>

</body>

</html>