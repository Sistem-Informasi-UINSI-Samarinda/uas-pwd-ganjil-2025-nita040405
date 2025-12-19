<?php
include 'config/database.php';

// Ambil statistik
$query_total = "SELECT COUNT(*) as total FROM buku_dongeng";
$result_total = mysqli_query($conn, $query_total);
$total_buku = mysqli_fetch_assoc($result_total)['total'];

$query_stok = "SELECT SUM(stok) as total_stok FROM buku_dongeng";
$result_stok = mysqli_query($conn, $query_stok);
$total_stok = mysqli_fetch_assoc($result_stok)['total_stok'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids Story Library - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">📚 Kids Story Library</h1>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="data.php">Data Buku</a></li>
                <li><a href="tambah.php">Tambah Buku</a></li>
                <li><a href="galeri.php">Galeri</a></li>
                <li><a href="tentang.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h1>Selamat Datang di Kids Story Library</h1>
            <p>Kelola koleksi katalog buku dongeng Anak-Anak dengan mudah</p>
            <a href="data.php" class="btn btn-primary">Lihat Katalog</a>
            <a href="tambah.php" class="btn btn-secondary">Tambah Buku</a>
        </div>
    </div>

    <div class="container">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">📖</div>
                <div class="stat-number"><?php echo $total_buku; ?></div>
                <div class="stat-label">Total Buku</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-number"><?php echo $total_stok ?? 0; ?></div>
                <div class="stat-label">Total Stok</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-number">4.8</div>
                <div class="stat-label">Rating</div>
            </div>
        </div>

        <div class="features">
            <h2>Fitur Aplikasi</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <h3>➕ Tambah Data</h3>
                    <p>Tambahkan buku dongeng baru ke dalam katalog dengan mudah</p>
                </div>
                <div class="feature-card">
                    <h3>📋 Lihat Data</h3>
                    <p>Tampilkan seluruh koleksi buku dongeng dalam bentuk tabel</p>
                </div>
                <div class="feature-card">
                    <h3>✏️ Edit Data</h3>
                    <p>Perbarui informasi buku yang sudah ada dalam katalog</p>
                </div>
                <div class="feature-card">
                    <h3>🗑️ Hapus Data</h3>
                    <p>Hapus buku dari katalog jika sudah tidak diperlukan</p>
                </div>
                <div class="feature-card">
                    <h3>📸 Upload Cover</h3>
                    <p>Tambahkan foto cover buku untuk tampilan yang lebih menarik</p>
                </div>
                <div class="feature-card">
                    <h3>📱 Responsive</h3>
                    <p>Tampilan optimal di berbagai perangkat desktop, tablet, dan mobile</p>
                </div>
            </div>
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