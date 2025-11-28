<?php
require 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil info gambar dulu sebelum menghapus row
    $stmt = $koneksi->prepare("SELECT gambar FROM hewan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    // Hapus file fisik jika ada
    if ($data['gambar'] && file_exists("uploads/" . $data['gambar'])) {
        unlink("uploads/" . $data['gambar']);
    }

    // Baru hapus data di database
    $stmt_del = $koneksi->prepare("DELETE FROM hewan WHERE id = ?");
    $stmt_del->bind_param("i", $id);
    
    if ($stmt_del->execute()) {
        header("Location: index.php");
    }
}
?>