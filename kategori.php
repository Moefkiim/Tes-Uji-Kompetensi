<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require("function.php");

// Handle tambah kategori
if (isset($_POST["tambah_kategori"])) {
    if (tambah_kategori($_POST) > 0) {
        echo "<script>
                alert('Data kategori berhasil ditambahkan');
                document.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Data kategori gagal ditambahkan');
              </script>";
    }
}

// Handle hapus kategori
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    if (hapus_kategori($id) > 0) {
        echo "<script>
                alert('Data kategori berhasil dihapus');
                document.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Data kategori gagal dihapus');
              </script>";
    }
}

// Handle ubah kategori
if (isset($_POST["ubah_kategori"])) {
    if (ubah_kategori($_POST) > 0) {
        echo "<script>
                alert('Data kategori berhasil diubah');
                document.location.href = 'kategori.php';
              </script>";
    } else {
        echo "<script>
                alert('Data kategori gagal diubah');
              </script>";
    }
}

// Ambil data kategori
$kategori = query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">SIMBS</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="buku.php">Buku</a></li>
                    <li class="nav-item"><a class="nav-link active" href="kategori.php">Kategori</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><span class="navbar-text">Logged in as: <?php echo $_SESSION["username"]; ?></span></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Kelola Kategori</h1>

        <!-- Form Tambah Kategori -->
        <div class="card mb-4">
            <div class="card-header">Tambah Kategori Baru</div>
            <div class="card-body">
                <form action="" method="post" class="row g-3">
                    <div class="col-md-10">
                        <label for="nama" class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="tambah_kategori" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Kategori -->
        <div class="card">
            <div class="card-header">Daftar Kategori</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Tanggal Input</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($kategori as $row) : ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $row["nama"]; ?></td>
                                <td><?php echo $row["tanggal_input"]; ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick="editKategori(<?php echo $row['id']; ?>, '<?php echo $row['nama']; ?>')">Edit</button>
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

    <!-- Modal Edit Kategori -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="" method="post">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="ubah_kategori" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editKategori(id, nama) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>
