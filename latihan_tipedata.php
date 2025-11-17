<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Tipe Data</title>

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
        <h2>Data Diri</h2>

        <?php  
            $nama = "Fauzi";
            $alamat = "Jaringao";
            $ttl = "Garut, 23-10-2025";
            $no_hp = "08********";
        ?>

        <div class="row">
            <div class="label">Nama</div>
            <div class="value"><?= $nama ?></div>
        </div>

        <div class="row">
            <div class="label">Alamat</div>
            <div class="value"><?= $alamat ?></div>
        </div>

        <div class="row">
            <div class="label">TTL</div>
            <div class="value"><?= $ttl ?></div>
        </div>

        <div class="row">
            <div class="label">No. HP</div>
            <div class="value"><?= $no_hp ?></div>
        </div>
    </div>

</body>

</html>