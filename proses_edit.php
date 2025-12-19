<?php
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $penulis = mysqli_real_escape_string($conn, $_POST['penulis']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = !empty($_POST['tahun_terbit']) ? $_POST['tahun_terbit'] : NULL;
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $jumlah_halaman = !empty($_POST['jumlah_halaman']) ? $_POST['jumlah_halaman'] : NULL;
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $sinopsis = mysqli_real_escape_string($conn, $_POST['sinopsis']);
    $stok = !empty($_POST['stok']) ? $_POST['stok'] : 0;
    $harga = !empty($_POST['harga']) ? $_POST['harga'] : 0;

    // Query update
    $query = "UPDATE buku_dongeng SET 
              judul = '$judul',
              penulis = '$penulis',
              penerbit = '$penerbit',
              tahun_terbit = " . ($tahun_terbit ? "'$tahun_terbit'" : "NULL") . ",
              isbn = '$isbn',
              jumlah_halaman = " . ($jumlah_halaman ? $jumlah_halaman : "NULL") . ",
              kategori = '$kategori',
              sinopsis = '$sinopsis',
              stok = $stok,
              harga = $harga
              WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        // Redirect ke halaman data dengan status sukses
        header("Location: data.php?status=success");
        exit();
    } else {
        // Redirect dengan status error
        header("Location: data.php?status=error");
        exit();
    }
} else {
    // Jika bukan POST, redirect ke halaman data
    header("Location: data.php");
    exit();
}
?>