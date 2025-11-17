<!DOCTYPE html>
<html>

<head>
    <title>Form Data Mahasiswa</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #eef2f3;
        padding: 50px;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    form {
        background-color: #fff;
        padding: 25px;
        width: 450px;
        margin: 0 auto;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
    }

    input[type="text"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }

    input[type="submit"] {
        margin-top: 20px;
        padding: 12px 25px;
        border: none;
        background-color: #28a745;
        color: white;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    input[type="submit"]:hover {
        background-color: #218838;
    }

    .checkbox-group,
    .radio-group {
        display: flex;
        gap: 15px;
        margin-top: 10px;
    }

    .checkbox-group label,
    .radio-group label {
        font-weight: normal;
    }

    input[type="checkbox"],
    input[type="radio"] {
        margin-right: 5px;
        transform: scale(1.2);
        cursor: pointer;
    }
    </style>
</head>

<body>
    <h2>Form Input Data Mahasiswa</h2>
    <form action="tampilansiswa.php" method="POST">
        <label for="nama">Nama:</label>
        <input type="text" name="nama" id="nama" required>

        <label for="alamat">Alamat:</label>
        <textarea name="alamat" id="alamat" rows="3" required></textarea>

        <label>Jenis Kelamin:</label>
        <div class="radio-group">
            <label><input type="radio" name="jeniskel" value="Laki-laki" required> Laki-laki</label>
            <label><input type="radio" name="jeniskel" value="Perempuan"> Perempuan</label>
        </div>

        <label for="Pekerjaan">Pekerjaan:</label>
        <select name="Pekerjaan" id="Pekerjaan" required>
            <option value="">--Pilih--</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Karyawan">Karyawan</option>
            <option value="Wirausaha">Wirausaha</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Hobi:</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
            <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
            <label><input type="checkbox" name="hobi[]" value="Menulis"> Menulis</label>
        </div>

        <input type="submit" value="Simpan Data">
    </form>
</body>

</html>