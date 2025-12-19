<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Katalog Buku Dongeng</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">📚 Kids Story Library</h1>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="data.php">Data Buku</a></li>
                <li><a href="tambah.php">Tambah Buku</a></li>
                <li><a href="galeri.php">Galeri</a></li>
                <li><a href="tentang.php" class="active">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h1>Tentang Aplikasi</h1>
            <p>Katalog Buku Dongeng - Sistem Manajemen Perpustakaan Digital</p>
        </div>
    </div>

    <div class="container">
        <div class="about-section">
            <div class="about-card">
                <h2>📖 Tentang Aplikasi</h2>
                <p>Katalog Buku Dongeng adalah aplikasi web sederhana yang dibuat untuk mengelola koleksi buku-buku dongeng. Aplikasi ini memungkinkan pengguna untuk menambah, melihat, mengubah, dan menghapus data buku dongeng dengan mudah.</p>
                
                <p>Aplikasi ini dikembangkan sebagai bagian dari Final Project mata kuliah Pemrograman Web Dasar, dengan tujuan untuk mendemonstrasikan kemampuan dalam pengembangan aplikasi web menggunakan teknologi HTML, CSS, JavaScript, PHP, dan MySQL.</p>
            </div>

            <div class="about-card">
                <h2>🎯 Fitur Utama</h2>
                <ul class="feature-list">
                    <li>✅ <strong>Create</strong> - Menambah data buku dongeng baru</li>
                    <li>✅ <strong>Read</strong> - Menampilkan daftar semua buku dongeng</li>
                    <li>✅ <strong>Update</strong> - Mengubah informasi buku yang sudah ada</li>
                    <li>✅ <strong>Delete</strong> - Menghapus buku dari katalog</li>
                    <li>✅ <strong>Upload Cover</strong> - Upload foto cover buku dengan drag & drop</li>
                    <li>✅ <strong>Preview Foto</strong> - Preview foto sebelum upload</li>
                    <li>✅ <strong>Responsive Design</strong> - Tampilan optimal di berbagai perangkat</li>
                    <li>✅ <strong>Modern UI/UX</strong> - Antarmuka yang menarik dan mudah digunakan</li>
                </ul>
            </div>

            <div class="about-card">
                <h2>💻 Teknologi yang Digunakan</h2>
                <div class="tech-grid">
                    <div class="tech-item">
                        <h3>Frontend</h3>
                        <ul>
                            <li>HTML5</li>
                            <li>CSS3 (Custom Styling)</li>
                            <li>JavaScript (Vanilla)</li>
                        </ul>
                    </div>
                    <div class="tech-item">
                        <h3>Backend</h3>
                        <ul>
                            <li>PHP Native</li>
                            <li>MySQL Database</li>
                            <li>MySQLi Extension</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="about-card">
                <h2>📚 Kategori Buku yang Tersedia</h2>
                <div class="category-grid">
                    <div class="category-item">🏰 Dongeng Klasik</div>
                    <div class="category-item">🇮🇩 Dongeng Nusantara</div>
                    <div class="category-item">🆕 Dongeng Modern</div>
                    <div class="category-item">🦊 Fabel</div>
                    <div class="category-item">⚔️ Legenda</div>
                </div>
            </div>

            <div class="about-card">
                <h2>📝 Struktur Database</h2>
                <div class="db-structure">
                    <h3>Tabel: buku_dongeng</h3>
                    <table class="db-table">
                        <tr>
                            <td><strong>id</strong></td>
                            <td>Primary Key (Auto Increment)</td>
                        </tr>
                        <tr>
                            <td><strong>judul</strong></td>
                            <td>Judul buku dongeng</td>
                        </tr>
                        <tr>
                            <td><strong>penulis</strong></td>
                            <td>Nama penulis buku</td>
                        </tr>
                        <tr>
                            <td><strong>penerbit</strong></td>
                            <td>Nama penerbit</td>
                        </tr>
                        <tr>
                            <td><strong>tahun_terbit</strong></td>
                            <td>Tahun penerbitan</td>
                        </tr>
                        <tr>
                            <td><strong>isbn</strong></td>
                            <td>Nomor ISBN buku</td>
                        </tr>
                        <tr>
                            <td><strong>kategori</strong></td>
                            <td>Kategori dongeng</td>
                        </tr>
                        <tr>
                            <td><strong>cover_image</strong></td>
                            <td>Nama file foto cover</td>
                        </tr>
                        <tr>
                            <td><strong>stok</strong></td>
                            <td>Jumlah stok buku</td>
                        </tr>
                        <tr>
                            <td><strong>harga</strong></td>
                            <td>Harga buku (Rupiah)</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="about-card cta-card">
                <h2>🚀 Mulai Kelola Koleksi Anda</h2>
                <p>Segera tambahkan buku dongeng favorit Anda ke dalam katalog!</p>
                <div class="cta-buttons">
                    <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
                    <a href="data.php" class="btn btn-secondary">📋 Lihat Katalog</a>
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