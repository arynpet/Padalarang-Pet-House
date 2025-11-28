<?php
require 'koneksi.php';
$id = $_GET['id'];

// Ambil data lama
$stmt = $koneksi->prepare("SELECT * FROM hewan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_hewan'];
    $jenis = $_POST['jenis_hewan'];
    $umur = $_POST['umur'];
    $ket = $_POST['keterangan'];
    
    // Ambil nama gambar lama dari database
    $gambar_db = $data['gambar'];

    // --- Logika Cek Gambar Baru ---
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $target_dir = "uploads/";
        $new_file_name = time() . '_' . $_FILES['gambar']['name'];
        
        // Upload gambar baru
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_dir . $new_file_name)) {
            // Hapus gambar lama fisik jika ada
            if ($gambar_db && file_exists($target_dir . $gambar_db)) {
                unlink($target_dir . $gambar_db);
            }
            // Update nama file untuk database
            $gambar_db = $new_file_name;
        }
    }
    // ------------------------------

    $stmt_upd = $koneksi->prepare("UPDATE hewan SET nama_hewan=?, jenis_hewan=?, umur=?, keterangan=?, gambar=? WHERE id=?");
    $stmt_upd->bind_param("sssssi", $nama, $jenis, $umur, $ket, $gambar_db, $id);

    if ($stmt_upd->execute()) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - Padalarang Pet House</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-blue-600 p-6">
            <h2 class="text-2xl font-bold text-white text-center">Edit Data Hewan</h2>
            <p class="text-blue-100 text-center text-sm mt-1">Silakan ubah data yang diperlukan</p>
        </div>
        
        <form action="" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan</label>
                        <input type="text" name="nama_hewan" required 
                               value="<?= htmlspecialchars($data['nama_hewan']); ?>"
                               class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Hewan</label>
                        <select name="jenis_hewan" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white shadow-sm">
                            <option value="Kucing" <?= ($data['jenis_hewan'] == 'Kucing') ? 'selected' : ''; ?>>Kucing</option>
                            <option value="Anjing" <?= ($data['jenis_hewan'] == 'Anjing') ? 'selected' : ''; ?>>Anjing</option>
                            <option value="Reptil" <?= ($data['jenis_hewan'] == 'Reptil') ? 'selected' : ''; ?>>Reptil</option>
                            <option value="Burung" <?= ($data['jenis_hewan'] == 'Burung') ? 'selected' : ''; ?>>Burung</option>
                            <option value="Lainnya" <?= ($data['jenis_hewan'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                        <input type="text" name="umur" placeholder="Misal: 2 Bulan" required 
                               value="<?= htmlspecialchars($data['umur']); ?>"
                               class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto Saat Ini</label>
                        <div class="mb-2">
                            <?php if ($data['gambar'] && file_exists('uploads/' . $data['gambar'])): ?>
                                <img src="uploads/<?= $data['gambar']; ?>" alt="Foto Lama" class="h-20 w-20 object-cover rounded border">
                            <?php else: ?>
                                <span class="text-xs text-gray-400 italic">Belum ada foto</span>
                            <?php endif; ?>
                        </div>

                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" 
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-1.5">
                        <p class="mt-1 text-xs text-gray-500">Biarkan kosong jika tidak ingin mengubah foto.</p>
                    </div>
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="3" placeholder="Kondisi kesehatan, vaksinasi, dll..." 
                          class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 shadow-sm"><?= htmlspecialchars($data['keterangan']); ?></textarea>
            </div>
            
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="index.php" class="text-gray-600 bg-gray-100 hover:bg-gray-200 px-5 py-2.5 rounded-lg text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 px-5 py-2.5 rounded-lg text-sm font-medium shadow-md transition transform hover:scale-105">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</body>
</html>