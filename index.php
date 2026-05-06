<?php
require_once 'config/koneksi.php';

// Query ambil data
$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);

// Cek error query
if (!$result) {
  die("Query gagal: " . $conn->error);
}

?>

<!DOCTYPE html>
<html>

<head>
  <title>Data Absensi</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 20px;
    }

    h2 {
      text-align: center;
    }

    .container {
      width: 90%;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .btn-tambah {
      display: inline-block;
      margin-bottom: 15px;
      padding: 8px 12px;
      background-color: #28a745;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }

    .btn-tambah:hover {
      background-color: #218838;
    }

    table {
      border-collapse: collapse;
      width: 100%;
    }

    th, td {
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #007bff;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    tr:hover {
      background-color: #ddd;
    }

    .aksi a {
      text-decoration: none;
      padding: 5px 8px;
      border-radius: 4px;
      color: white;
    }

    .edit {
      background-color: #ffc107;
    }

    .edit:hover {
      background-color: #e0a800;
    }

    .hapus {
      background-color: #dc3545;
    }

    .hapus:hover {
      background-color: #c82333;
    }
  </style>
</head>

<body>

<div class="container">

  <h2>Data Absensi Siswa</h2>

  <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>

  <table>
    <tr>
      <th>No</th>
      <th>Nama Siswa</th>
      <th>keterangan</th>
      <th>Tanggal</th>
      <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_siswa']); ?></td>
        <td><?= htmlspecialchars($row['keterangan']); ?></td>
        <td><?= htmlspecialchars($row['tanggal']); ?></td>
        <td class="aksi">
        <a href="edit.php?id=<?= $row['id']; ?>" class="edit">edit</a>
          <a href="hapus.php?id=<?= $row['id']; ?>"
             class="hapus"
             onclick="return confirm('Yakin ingin menghapus data ini?')">
             Hapus
          </a>
        </td>
      </tr>
    <?php } ?>

  </table>

</div>

</body>
</html>