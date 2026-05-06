<?php
require_once 'config/koneksi.php';

$id = $_GET['id'];

// Ambil data lama
$data = $conn->query("SELECT * FROM tb_absensi WHERE id='$id'")
             ->fetch_assoc();

if (isset($_POST['update'])) {
    $nama = $_POST['nama_siswa'];
    $ket  = $_POST['keterangan'];
    $tgl  = $_POST['tanggal'];

    $query = "UPDATE tb_absensi SET
                nama_siswa='$nama',
                keterangan='$ket',
                tanggal='$tgl'
              WHERE id='$id'";

    if ($conn->query($query)) {
        header("Location: index.php");
    } else {
        echo "Gagal update";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Absensi</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h4 class="mb-4 text-center">Edit Data Absensi</h4>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="nama_siswa"
                                   class="form-control"
                                   value="<?= $data['nama_siswa']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <select name="keterangan" class="form-select" required>
                                <option value="Hadir" <?= $data['keterangan']=='Hadir'?'selected':''; ?>>Hadir</option>
                                <option value="Izin" <?= $data['keterangan']=='Izin'?'selected':''; ?>>Izin</option>
                                <option value="Sakit" <?= $data['keterangan']=='Sakit'?'selected':''; ?>>Sakit</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal"
                                   class="form-control"
                                   value="<?= $data['tanggal']; ?>" required>
                        </div>

                        <button type="submit" name="update" class="btn btn-primary w-100">
                            Update Data
                        </button>

                        <a href="index.php" class="btn btn-link w-100 mt-2">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>