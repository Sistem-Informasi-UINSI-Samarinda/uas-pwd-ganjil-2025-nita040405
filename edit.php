<?php
include 'config/database.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: data.php");
    exit();
}

$id = $_GET['id'];

// Query untuk mengambil data berdasarkan ID
$query = "SELECT * FROM buku_dongeng WHERE id = $id";
$result = mysqli_query($conn, $query);

// Cek apakah data ditemukan
if (mysqli_num_rows($result) == 0) {
    header("Location: data.php?status=error");
    exit();
}

$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku Dongeng</title>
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
        <div class="form-container">
            <h2>✏️ Edit Buku Dongeng</h2>
            
            <form action="proses_edit.php" method="POST" enctype="multipart/form-data" class="form-input">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <!-- Cover Saat Ini & Upload Baru -->
                <div class="form-group">
                    <label for="cover_image">📷 Cover Buku</label>
                    
                    <?php if (!empty($data['cover_image']) && file_exists('images/covers/' . $data['cover_image'])): ?>
                        <div style="margin-bottom: 1rem; text-align: center;">
                            <p style="color: #666; margin-bottom: 0.5rem;">Cover saat ini:</p>
                            <img src="images/covers/<?php echo $data['cover_image']; ?>" alt="Current Cover" style="max-width: 200px; max-height: 300px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                        </div>
                    <?php else: ?>
                        <p style="color: #999; margin-bottom: 1rem;">Belum ada cover</p>
                    <?php endif; ?>
                    
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">📸</div>
                        <p>Klik untuk upload cover baru</p>
                        <small>Format: JPG, PNG, GIF (Max: 2MB)</small>
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" onchange="previewImage(this)" style="display: none;">
                    </div>
                    
                    <div id="imagePreview" style="display: none; margin-top: 1rem; text-align: center;">
                        <p style="color: #f792e1; font-weight: 600; margin-bottom: 0.5rem;">Preview cover baru:</p>
                        <img id="preview" src="" alt="Preview" style="max-width: 300px; max-height: 400px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                        <br>
                        <button type="button" onclick="removeImage()" style="margin-top: 1rem; padding: 0.5rem 1rem; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">❌ Batal Upload</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" required value="<?php echo htmlspecialchars($data['judul']); ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis *</label>
                        <input type="text" id="penulis" name="penulis" required value="<?php echo htmlspecialchars($data['penulis']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" value="<?php echo htmlspecialchars($data['penerbit']); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2100" value="<?php echo $data['tahun_terbit']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($data['isbn']); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jumlah_halaman">Jumlah Halaman</label>
                        <input type="number" id="jumlah_halaman" name="jumlah_halaman" min="1" value="<?php echo $data['jumlah_halaman']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori">
                            <option value="">Pilih Kategori</option>
                            <option value="Dongeng Klasik" <?php echo ($data['kategori'] == 'Dongeng Klasik') ? 'selected' : ''; ?>>🏰 Dongeng Klasik</option>
                            <option value="Dongeng Nusantara" <?php echo ($data['kategori'] == 'Dongeng Nusantara') ? 'selected' : ''; ?>>🇮🇩 Dongeng Nusantara</option>
                            <option value="Dongeng Modern" <?php echo ($data['kategori'] == 'Dongeng Modern') ? 'selected' : ''; ?>>🆕 Dongeng Modern</option>
                            <option value="Fabel" <?php echo ($data['kategori'] == 'Fabel') ? 'selected' : ''; ?>>🦊 Fabel</option>
                            <option value="Legenda" <?php echo ($data['kategori'] == 'Legenda') ? 'selected' : ''; ?>>⚔️ Legenda</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sinopsis">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" rows="4"><?php echo htmlspecialchars($data['sinopsis']); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="0" value="<?php echo $data['stok']; ?>">
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" step="1000" value="<?php echo $data['harga']; ?>">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Update Data</button>
                    <a href="data.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2025 Magic Story Catalog - Temukan Cerita Favoritmu</p>
        </div>
    </footer>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            const uploadArea = document.getElementById('uploadArea');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeImage() {
            document.getElementById('cover_image').value = '';
            document.getElementById('imagePreview').style.display = 'none';
        }

        document.getElementById('uploadArea').addEventListener('click', function() {
            document.getElementById('cover_image').click();
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>