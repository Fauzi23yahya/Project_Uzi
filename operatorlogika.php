<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator Logika</title>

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

    pre {
        background: #f5f5f5;
        padding: 15px;
        border-radius: 8px;
        font-size: 15px;
        overflow-x: auto;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2>Operator Logika</h2>

        <pre>
<?php 
$bil1 = 100;
$bil2 = 20;
$teks1 = "PHP";
$teks2 = "php";

$hasil = ($bil1 <> $bil2) or ($teks1 == $teks2);
echo "$bil1<>$bil2 or $teks1==teks2 adalah $hasil\n";

$hasil = !($teks1 == $teks2);
echo "!($teks1==teks2) adalah $hasil\n";
?>
        </pre>
    </div>

</body>

</html>