<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require("function.php");

// Handle tambah buku
if (isset($_POST["tambah_buku"])) {
    if (tambah_buku($_POST) > 0) {
        echo "<script>
                alert('Data buku berhasil ditambahkan');
                document.location.href = 'buku.php';
              </script>";
    } else {
        echo "<script>
                alert('Data buku gagal ditambahkan');
              </script>";
    }
}

// Handle hapus buku
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    if (hapus_buku($id) > 0) {
        echo "<script>
                alert('Data buku berhasil dihapus');
                document.location.href = 'buku.php';
              </script>";
    } else {
        echo "<script>
                alert('Data buku gagal dihapus');
              </script>";
    }
}

// Handle ubah buku
if (isset($_POST["ubah_buku"])) {
    if (ubah_buku($_POST) > 0) {
        echo "<script>
                alert('Data buku berhasil diubah');
                document.location.href = 'buku.php';
              </script>";
    } else {
        echo "<script>
                alert('Data buku gagal diubah');
              </script>";
    }
}

// Ambil data buku
$buku = query("SELECT buku.*, kategori.nama AS kategori_nama FROM buku JOIN kategori ON buku.kategori_id = kategori.id");

// Ambil data kategori untuk dropdown
$kategori = query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SIMBS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="buku.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><span class="navbar-text">Logged in as: <?php echo $_SESSION["username"]; ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Kelola Buku</h1>

        <!-- Form Tambah Buku -->
        <div class="card mb-4">
            <div class="card-header">Tambah Buku Baru</div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>
                        <div class="col-md-4">
                            <label for="penulis" class="form-label">Penulis</label>
                            <input type="text" class="form-control" id="penulis" name="penulis" required>
                        </div>
                        <div class="col-md-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select class="form-control" id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($kategori as $kat) : ?>
                                    <option value="<?php echo $kat['id']; ?>"><?php echo $kat['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" name="tambah_buku" class="btn btn-primary">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Buku -->
        <div class="card">
            <div class="card-header">Daftar Buku</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($buku as $row) : ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $row["judul"]; ?></td>
                                <td><?php echo $row["penulis"]; ?></td>
                                <td><?php echo $row["kategori_nama"]; ?></td>
                                <td><?php echo $row["tanggal_input"]; ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick="editBuku(<?php echo $row['id']; ?>, '<?php echo $row['judul']; ?>', '<?php echo $row['penulis']; ?>', <?php echo $row['kategori_id']; ?>)">Edit</button>
                                    <a href="?hapus=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="edit_judul" name="judul" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_penulis" class="form-label">Penulis</label>
                            <input type="text" class="form-control" id="edit_penulis" name="penulis" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_kategori_id" class="form-label">Kategori</label>
                            <select class="form-control" id="edit_kategori_id" name="kategori_id" required>
                                <?php foreach ($kategori as $kat) : ?>
                                    <option value="<?php echo $kat['id']; ?>"><?php echo $kat['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="ubah_buku" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editBuku(id, judul, penulis, kategori_id) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_judul').value = judul;
            document.getElementById('edit_penulis').value = penulis;
            document.getElementById('edit_kategori_id').value = kategori_id;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>
