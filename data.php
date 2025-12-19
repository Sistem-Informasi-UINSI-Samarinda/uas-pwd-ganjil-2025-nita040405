<?php
include 'config/database.php';

// Query untuk mengambil semua data
$query = "SELECT * FROM buku_dongeng ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Pesan notifikasi
$message = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $message = '<div class="alert alert-success">✅ Data berhasil disimpan!</div>';
    } elseif ($_GET['status'] == 'deleted') {
        $message = '<div class="alert alert-success">✅ Data berhasil dihapus!</div>';
    } elseif ($_GET['status'] == 'error') {
        $error_msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : 'Terjadi kesalahan!';
        $message = '<div class="alert alert-error">❌ ' . $error_msg . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku Dongeng</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">📚 Kids Story Library</h1>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="data.php" class="active">Data Buku</a></li>
                <li><a href="tambah.php">Tambah Buku</a></li>
                <li><a href="galeri.php">Galeri</a></li>
                <li><a href="tentang.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>📋 Data Buku Dongeng</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
        </div>

        <?php echo $message; ?>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if (!empty($row['cover_image']) && file_exists('images/covers/' . $row['cover_image'])): ?>
                                        <img src="images/covers/<?php echo $row['cover_image']; ?>" alt="Cover" class="book-cover">
                                    <?php else: ?>
                                        <div class="no-cover">📚</div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($row['judul']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                                <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                                <td><?php echo $row['tahun_terbit']; ?></td>
                                <td><span class="badge"><?php echo htmlspecialchars($row['kategori']); ?></span></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td class="action-buttons">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit" title="Edit">✏️ Edit</a>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus buku ini?')" title="Hapus">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="10" class="text-center">Belum ada data buku</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Magic Story Catalog - Temukan Cerita Favoritmu</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>