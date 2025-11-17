<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konkatenasi String</title>

    <style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        margin: 0;
        padding: 0;
    }

    .card {
        background-color: white;
        width: 400px;
        margin: 80px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    h2 {
        color: #007BFF;
        text-align: center;
        margin-bottom: 20px;
    }

    .output {
        background: #f5f5f5;
        padding: 15px;
        border-radius: 8px;
        font-size: 16px;
        line-height: 1.5;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2>Konkatenasi String</h2>

        <div class="output">
            <?php 
$teks1 = "Aku Sedang Belajar ";
$teks2 = "Pemrograman WEB ";
$teks3 = "Menggunakan Bahasa Pemrograman PHP";
$hasil = $teks1 . $teks2 . $teks3;
echo $hasil;
?>
        </div>
    </div>

</body>

</html>