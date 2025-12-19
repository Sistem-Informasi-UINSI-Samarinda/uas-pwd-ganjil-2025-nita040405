<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku Dongeng</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">📚 Kids Story Library</h1>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="data.php">Data Buku</a></li>
                <li><a href="tambah.php" class="active">Tambah Buku</a></li>
                <li><a href="galeri.php">Galeri</a></li>
                <li><a href="tentang.php">Tentang</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>➕ Tambah Buku Dongeng Baru</h2>
            
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data" class="form-input">
                
                <!-- Upload Foto Cover -->
                <div class="form-group">
                    <label for="cover_image">📷 Cover Buku (Foto)</label>
                    <div class="upload-area" id="uploadArea">
                        <div class="upload-icon">📸</div>
                        <p>Klik atau drag & drop foto cover buku</p>
                        <small>Format: JPG, PNG, GIF (Max: 2MB)</small>
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" onchange="previewImage(this)" style="display: none;">
                    </div>
                    <div id="imagePreview" style="display: none; margin-top: 1rem; text-align: center;">
                        <img id="preview" src="" alt="Preview" style="max-width: 300px; max-height: 400px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                        <br>
                        <button type="button" onclick="removeImage()" style="margin-top: 1rem; padding: 0.5rem 1rem; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">❌ Hapus Foto</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="judul">Judul Buku *</label>
                    <input type="text" id="judul" name="judul" required placeholder="Masukkan judul buku">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="penulis">Penulis *</label>
                        <input type="text" id="penulis" name="penulis" required placeholder="Nama penulis">
                    </div>

                    <div class="form-group">
                        <label for="penerbit">Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit" placeholder="Nama penerbit">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2100" placeholder="2025" value="2025">
                    </div>

                    <div class="form-group">
                        <label for="isbn">ISBN</label>
                        <input type="text" id="isbn" name="isbn" placeholder="978-xxx-xxx-xxx">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jumlah_halaman">Jumlah Halaman</label>
                        <input type="number" id="jumlah_halaman" name="jumlah_halaman" min="1" placeholder="50" value="50">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori">
                            <option value="">Pilih Kategori</option>
                            <option value="Dongeng Klasik">🏰 Dongeng Klasik</option>
                            <option value="Dongeng Nusantara">🇮🇩 Dongeng Nusantara</option>
                            <option value="Dongeng Modern">🆕 Dongeng Modern</option>
                            <option value="Fabel">🦊 Fabel</option>
                            <option value="Legenda">⚔️ Legenda</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="sinopsis">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" rows="4" placeholder="Ceritakan sedikit tentang buku ini..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" min="0" value="10" placeholder="10">
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" min="0" step="1000" placeholder="50000" value="50000">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan Data</button>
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
        // Preview image saat upload
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            const uploadArea = document.getElementById('uploadArea');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    uploadArea.style.display = 'none';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Remove image
        function removeImage() {
            document.getElementById('cover_image').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('uploadArea').style.display = 'block';
        }

        // Click area untuk upload
        document.getElementById('uploadArea').addEventListener('click', function() {
            document.getElementById('cover_image').click();
        });

        // Drag & Drop
        const uploadArea = document.getElementById('uploadArea');
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#f792e1';
            this.style.background = 'rgba(247, 146, 225, 0.1)';
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            this.style.borderColor = '#ddd';
            this.style.background = 'rgba(247, 146, 225, 0.05)';
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#ddd';
            this.style.background = 'rgba(247, 146, 225, 0.05)';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('cover_image').files = files;
                previewImage(document.getElementById('cover_image'));
            }
        });
    </script>
    <script src="js/script.js"></script>
</body>
</html>