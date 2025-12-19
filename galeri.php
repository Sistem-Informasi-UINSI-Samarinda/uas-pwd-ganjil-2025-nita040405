<?php
// Tampilkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/database.php';

// Cek koneksi database
if (!$conn) {
    die("<h2>Error: Koneksi database gagal</h2><p>" . mysqli_connect_error() . "</p>");
}

// Cek apakah tabel ada
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'buku_dongeng'");
if (!$check_table || mysqli_num_rows($check_table) == 0) {
    die("<h2>Error: Tabel 'buku_dongeng' tidak ditemukan</h2><p>Pastikan database sudah di-import dengan benar.</p>");
}

// Query untuk mengambil semua buku
$query = "SELECT * FROM buku_dongeng ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Cek apakah query berhasil
if (!$result) {
    die("<h2>Error Query:</h2><p>" . mysqli_error($conn) . "</p><p><strong>Query:</strong> $query</p>");
}

// Filter hanya yang punya cover
$books_with_cover = [];
while ($row = mysqli_fetch_assoc($result)) {
    if (!empty($row['cover_image'])) {
        $books_with_cover[] = $row;
    }
}

$total = count($books_with_cover);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Buku - Katalog Buku Dongeng</title>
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
                <li><a href="galeri.php" class="active">Galeri</a></li>
                <li><a href="tentang.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h1>🖼️ Galeri Buku Dongeng</h1>
            <p>Koleksi cover buku dongeng yang menarik</p>
        </div>
    </div>

    <div class="container">
        <div class="page-header">
            <h2>📸 Galeri Cover Buku (<?php echo $total; ?> buku)</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
        </div>

        <?php if ($total > 0): ?>
            <!-- Grid Galeri -->
            <div class="gallery-grid">
                <?php
                foreach ($books_with_cover as $row) {
                    $cover_path = 'images/covers/' . $row['cover_image'];
                    ?>
                    <div class="gallery-item" onclick="openModal(<?php echo $row['id']; ?>)">
                        <div class="gallery-image">
                            <?php if (file_exists($cover_path)): ?>
                                <img src="<?php echo $cover_path; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                            <?php else: ?>
                                <div class="no-image">📚</div>
                            <?php endif; ?>
                        </div>
                        <div class="gallery-info">
                            <h3 class="gallery-title"><?php echo htmlspecialchars($row['judul']); ?></h3>
                            <p class="gallery-author">oleh <?php echo htmlspecialchars($row['penulis']); ?></p>
                            <?php if (!empty($row['kategori'])): ?>
                                <span class="gallery-badge"><?php echo htmlspecialchars($row['kategori']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="gallery-overlay">
                            <div class="overlay-content">
                                <p>👁️ Klik untuk lihat detail</p>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
        <?php else: ?>
            <!-- Empty State -->
            <div class="empty-gallery">
                <div class="empty-icon">📷</div>
                <h3>Belum Ada Cover Buku</h3>
                <p>Mulai tambahkan buku dengan cover yang menarik untuk mengisi galeri ini.</p>
                <a href="tambah.php" class="btn btn-primary" style="margin-top: 1rem;">+ Tambah Buku Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Detail -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-body" id="modalBody">
                <!-- Content akan diisi via JavaScript -->
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Magic Story Catalog - Temukan Cerita Favoritmu</p>
        </div>
    </footer>

    <script>
        // Data buku untuk modal
        const booksData = <?php 
            $books = [];
            foreach ($books_with_cover as $row) {
                $books[$row['id']] = [
                    'id' => $row['id'],
                    'judul' => htmlspecialchars($row['judul'], ENT_QUOTES),
                    'penulis' => htmlspecialchars($row['penulis'], ENT_QUOTES),
                    'penerbit' => htmlspecialchars($row['penerbit'], ENT_QUOTES),
                    'tahun_terbit' => $row['tahun_terbit'],
                    'isbn' => htmlspecialchars($row['isbn'], ENT_QUOTES),
                    'kategori' => htmlspecialchars($row['kategori'], ENT_QUOTES),
                    'sinopsis' => htmlspecialchars($row['sinopsis'], ENT_QUOTES),
                    'stok' => $row['stok'],
                    'harga' => $row['harga'],
                    'cover_image' => $row['cover_image']
                ];
            }
            echo json_encode($books);
        ?>;

        function openModal(id) {
            const book = booksData[id];
            if (!book) return;

            const modal = document.getElementById('imageModal');
            const modalBody = document.getElementById('modalBody');
            
            const coverPath = book.cover_image ? 'images/covers/' + book.cover_image : '';
            const hargaFormat = new Intl.NumberFormat('id-ID').format(book.harga);
            
            modalBody.innerHTML = `
                <div class="modal-grid">
                    <div class="modal-image">
                        ${coverPath ? `<img src="${coverPath}" alt="${book.judul}">` : '<div class="no-image-large">📚</div>'}
                    </div>
                    <div class="modal-details">
                        <h2>${book.judul}</h2>
                        <p class="modal-author">oleh ${book.penulis}</p>
                        
                        <div class="detail-group">
                            <label>📖 Penerbit:</label>
                            <span>${book.penerbit || '-'}</span>
                        </div>
                        
                        <div class="detail-group">
                            <label>📅 Tahun Terbit:</label>
                            <span>${book.tahun_terbit || '-'}</span>
                        </div>
                        
                        <div class="detail-group">
                            <label>🏷️ ISBN:</label>
                            <span>${book.isbn || '-'}</span>
                        </div>
                        
                        <div class="detail-group">
                            <label>📂 Kategori:</label>
                            <span class="badge">${book.kategori || '-'}</span>
                        </div>
                        
                        <div class="detail-group">
                            <label>📦 Stok:</label>
                            <span>${book.stok} unit</span>
                        </div>
                        
                        <div class="detail-group">
                            <label>💰 Harga:</label>
                            <span class="price">Rp ${hargaFormat}</span>
                        </div>
                        
                        ${book.sinopsis ? `
                        <div class="detail-group full-width">
                            <label>📝 Sinopsis:</label>
                            <p class="sinopsis">${book.sinopsis}</p>
                        </div>
                        ` : ''}
                        
                        <div class="modal-actions">
                            <a href="edit.php?id=${book.id}" class="btn btn-primary">✏️ Edit</a>
                            <button onclick="closeModal()" class="btn btn-secondary">Tutup</button>
                        </div>
                    </div>
                </div>
            `;
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal saat klik di luar
        window.onclick = function(event) {
            const modal = document.getElementById('imageModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        // Close dengan ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>