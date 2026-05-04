<?php
require_once 'config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_siswa'];
    $status = $_POST['status'];
    $tanggal = $_POST['tanggal'];

    $query = "INSERT INTO tb_absensi (nama_siswa, status, tanggal)
              VALUES ('$nama', '$status', '$tanggal')";

    if ($conn->query($query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 10px;
            text-decoration: none;
            color: #555;
        }

        .back:hover {
            color: #000;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Data Absensi</h2>

    <form method="POST">
        <label>Nama Siswa</label>
        <input type="text" name="nama_siswa" required>

        <label>Status</label>
        <select name="status">
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Alpa">Alpa</option>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>

        <button type="submit" name="simpan">💾 Simpan</button>
    </form>

    <a href="index.php" class="back">← Kembali</a>
</div>

</body>
</html>