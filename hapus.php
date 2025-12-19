<?php
include 'config/database.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: data.php");
    exit();
}

$id = $_GET['id'];

// Ambil data untuk hapus foto
$query_select = "SELECT cover_image FROM buku_dongeng WHERE id = $id";
$result = mysqli_query($conn, $query_select);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
    
    // Hapus foto jika ada
    if (!empty($data['cover_image']) && file_exists('images/covers/' . $data['cover_image'])) {
        unlink('images/covers/' . $data['cover_image']);
    }
}

// Query delete data dari database
$query = "DELETE FROM buku_dongeng WHERE id = $id";

if (mysqli_query($conn, $query)) {
    header("Location: data.php?status=deleted");
    exit();
} else {
    header("Location: data.php?status=error");
    exit();
}
?>