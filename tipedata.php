<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Tipe Data</title>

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
        <h2>Contoh Tipe Data</h2>

        <?php  
            $jumlah = 5;
            $harga = 20000;
            $total = $harga * $jumlah;
        ?>

        <div class="row">
            <div class="label">Jumlah beli</div>
            <div class="value"><?= $jumlah ?></div>
        </div>

        <div class="row">
            <div class="label">Harga barang</div>
            <div class="value">Rp <?= number_format($harga, 0, ',', '.') ?></div>
        </div>

        <div class="row">
            <div class="label">Total Bayar</div>
            <div class="value">Rp <?= number_format($total, 0, ',', '.') ?></div>
        </div>
    </div>

</body>

</html>