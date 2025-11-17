<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Luas Lingkaran</title>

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
    }

    h2 {
        color: #007BFF;
        text-align: center;
        margin-bottom: 20px;
    }

    .row {
        display: flex;
        margin-bottom: 10px;
    }

    .label {
        width: 45%;
        font-weight: bold;
        color: #555;
    }

    .value {
        color: #222;
    }
    </style>
</head>

<body>

    <div class="card">
        <h2>Hitung Luas Lingkaran</h2>

        <?php 
            define("judul","Hitung Luas Lingkaran");
            define("PHI", 3.14);

            $r = 10;
            $luas = PHI * $r;
        ?>

        <div class="row">
            <div class="label">Judul</div>
            <div class="value"><?= judul ?></div>
        </div>

        <div class="row">
            <div class="label">Jari-jari</div>
            <div class="value"><?= $r ?></div>
        </div>

        <div class="row">
            <div class="label">Luas</div>
            <div class="value"><?= $luas ?></div>
        </div>

    </div>

</body>

</html>