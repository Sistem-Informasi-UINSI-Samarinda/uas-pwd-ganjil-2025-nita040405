<?php
// Tampilkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Proses Tambah</title></head><body>";
echo "<h2>🔄 Proses Input Data Buku</h2>";

include 'config/database.php';

// Cek method POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo "<p style='color:red;'>❌ Bukan POST request!</p>";
    echo "<a href='tambah.php'>← Kembali ke Form</a>";
    exit();
}

echo "<p>✅ POST request diterima</p>";

// Cek koneksi database
if (!$conn) {
    echo "<p style='color:red;'>❌ Koneksi database gagal: " . mysqli_connect_error() . "</p>";
    echo "<a href='tambah.php'>← Kembali</a>";
    exit();
}

echo "<p>✅ Koneksi database berhasil</p>";

// Ambil data dari form
$judul = isset($_POST['judul']) ? mysqli_real_escape_string($conn, trim($_POST['judul'])) : '';
$penulis = isset($_POST['penulis']) ? mysqli_real_escape_string($conn, trim($_POST['penulis'])) : '';
$penerbit = isset($_POST['penerbit']) ? mysqli_real_escape_string($conn, trim($_POST['penerbit'])) : '';
$tahun_terbit = isset($_POST['tahun_terbit']) && !empty($_POST['tahun_terbit']) ? intval($_POST['tahun_terbit']) : 2025;
$isbn = isset($_POST['isbn']) ? mysqli_real_escape_string($conn, trim($_POST['isbn'])) : '';
$jumlah_halaman = isset($_POST['jumlah_halaman']) && !empty($_POST['jumlah_halaman']) ? intval($_POST['jumlah_halaman']) : 50;
$kategori = isset($_POST['kategori']) ? mysqli_real_escape_string($conn, trim($_POST['kategori'])) : '';
$sinopsis = isset($_POST['sinopsis']) ? mysqli_real_escape_string($conn, trim($_POST['sinopsis'])) : '';
$stok = isset($_POST['stok']) && !empty($_POST['stok']) ? intval($_POST['stok']) : 10;
$harga = isset($_POST['harga']) && !empty($_POST['harga']) ? intval($_POST['harga']) : 50000;

echo "<p>✅ Data form berhasil diambil</p>";
echo "<ul>";
echo "<li>Judul: $judul</li>";
echo "<li>Penulis: $penulis</li>";
echo "<li>Kategori: $kategori</li>";
echo "</ul>";

// Validasi field wajib
if (empty($judul)) {
    echo "<p style='color:red;'>❌ Judul wajib diisi!</p>";
    echo "<a href='tambah.php'>← Kembali</a>";
    exit();
}

if (empty($penulis)) {
    echo "<p style='color:red;'>❌ Penulis wajib diisi!</p>";
    echo "<a href='tambah.php'>← Kembali</a>";
    exit();
}

echo "<p>✅ Validasi data berhasil</p>";

// Proses upload foto
$cover_image = '';
if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
    echo "<p>📸 Memproses upload foto...</p>";
    
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['cover_image']['name'];
    $filesize = $_FILES['cover_image']['size'];
    
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Validasi format file
    if (!in_array($ext, $allowed)) {
        echo "<p style='color:orange;'>⚠️ Format file tidak didukung, upload diabaikan</p>";
    }
    // Validasi ukuran file (max 2MB)
    elseif ($filesize > 2097152) {
        echo "<p style='color:orange;'>⚠️ File terlalu besar (max 2MB), upload diabaikan</p>";
    }
    else {
        // Cek dan buat folder jika belum ada
        if (!is_dir('images')) {
            mkdir('images', 0777, true);
            echo "<p>📁 Folder 'images' dibuat</p>";
        }
        if (!is_dir('images/covers')) {
            mkdir('images/covers', 0777, true);
            echo "<p>📁 Folder 'images/covers' dibuat</p>";
        }
        
        // Generate nama file unik
        $newname = uniqid() . '_' . time() . '.' . $ext;
        $upload_path = 'images/covers/' . $newname;
        
        // Upload file
        if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $upload_path)) {
            $cover_image = $newname;
            echo "<p style='color:green;'>✅ Upload foto berhasil: $newname</p>";
        } else {
            echo "<p style='color:orange;'>⚠️ Upload foto gagal, diabaikan</p>";
        }
    }
} else {
    if (isset($_FILES['cover_image']['error']) && $_FILES['cover_image']['error'] != 4) {
        echo "<p style='color:orange;'>⚠️ Error upload (code: " . $_FILES['cover_image']['error'] . "), diabaikan</p>";
    } else {
        echo "<p>ℹ️ Tidak ada foto yang diupload</p>";
    }
}

// Query INSERT (tanpa cover_image jika kosong)
if (!empty($cover_image)) {
    $query = "INSERT INTO buku_dongeng 
              (judul, penulis, penerbit, tahun_terbit, isbn, jumlah_halaman, kategori, sinopsis, cover_image, stok, harga) 
              VALUES 
              ('$judul', '$penulis', '$penerbit', $tahun_terbit, '$isbn', $jumlah_halaman, '$kategori', '$sinopsis', '$cover_image', $stok, $harga)";
} else {
    $query = "INSERT INTO buku_dongeng 
              (judul, penulis, penerbit, tahun_terbit, isbn, jumlah_halaman, kategori, sinopsis, stok, harga) 
              VALUES 
              ('$judul', '$penulis', '$penerbit', $tahun_terbit, '$isbn', $jumlah_halaman, '$kategori', '$sinopsis', $stok, $harga)";
}

echo "<h3>Query SQL:</h3>";
echo "<pre style='background:#f0f0f0; padding:10px; overflow:auto;'>$query</pre>";

// Eksekusi query
if (mysqli_query($conn, $query)) {
    $id_baru = mysqli_insert_id($conn);
    echo "<h2 style='color:green;'>✅ DATA BERHASIL DISIMPAN!</h2>";
    echo "<p>ID Buku Baru: <strong>$id_baru</strong></p>";
    echo "<p><a href='data.php' style='padding:10px 20px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>✅ Lihat Data</a></p>";
    echo "<p><a href='tambah.php'>➕ Tambah Data Lagi</a></p>";
    
    // Auto redirect setelah 3 detik
    echo "<script>setTimeout(function(){ window.location.href='data.php?status=success'; }, 3000);</script>";
    echo "<p style='color:#666;'><em>Redirect otomatis dalam 3 detik...</em></p>";
} else {
    echo "<h2 style='color:red;'>❌ GAGAL MENYIMPAN DATA!</h2>";
    echo "<p><strong>Error MySQL:</strong></p>";
    echo "<pre style='background:#fee; padding:10px; color:red;'>" . mysqli_error($conn) . "</pre>";
    echo "<p><strong>Error Code:</strong> " . mysqli_errno($conn) . "</p>";
    
    // Hapus foto jika gagal insert
    if (!empty($cover_image) && file_exists('images/covers/' . $cover_image)) {
        unlink('images/covers/' . $cover_image);
        echo "<p>🗑️ Foto yang diupload telah dihapus karena insert gagal</p>";
    }
    
    echo "<p><a href='tambah.php'>← Kembali ke Form</a></p>";
}

echo "</body></html>";

mysqli_close($conn);
?>