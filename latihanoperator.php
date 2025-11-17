<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Volume Balok</title>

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
        <h2>Volume Balok</h2>

        <div class="output">
            <?php 
$pb = 10;
$lb = 7;
$tb = 15;
$vb = $pb * $lb * $tb;

$teks1 = "Belajar Menghitung ";
$teks2 = "Volume Balok";
$hasil = $teks1 . $teks2;

echo "$hasil <br>";
echo "Panjang Balok = $pb <br>";
echo "Lebar Balok = $lb <br>";
echo "Tinggi Balok = $tb <br>";
echo "Volume Balok = $vb";
?>
        </div>
    </div>

</body>

</html>