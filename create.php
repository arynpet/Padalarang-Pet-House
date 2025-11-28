<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_hewan'];
    $jenis = $_POST['jenis_hewan'];
    $umur = $_POST['umur'];
    $ket = $_POST['keterangan'];

    // --- Logika Upload Gambar ---
    $gambar = null; 
    
    // Cek apakah user mengupload file dan tidak error
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $target_dir = "uploads/";
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        
        // Buat nama file unik agar tidak menimpa file lain (timestamp + nama asli)
        $new_file_name = time() . '_' . $file_name;
        
        // Pindahkan file dari penyimpanan sementara ke folder uploads
        if (move_uploaded_file($file_tmp, $target_dir . $new_file_name)) {
            $gambar = $new_file_name;
        }
    }
    
    // Query INSERT sekarang menyertakan kolom 'gambar'
    $stmt = $koneksi->prepare("INSERT INTO hewan (nama_hewan, jenis_hewan, umur, keterangan, gambar) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $jenis, $umur, $ket, $gambar);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Padalarang Pet House</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="bg-blue-600 p-6">
            <h2 class="text-2xl font-bold text-white text-center">Tambah Data Hewan</h2>
            <p class="text-blue-100 text-center text-sm mt-1">Lengkapi formulir di bawah ini dengan data yang valid</p>
        </div>
        
        <form action="" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Hewan</label>
                        <input type="text" name="nama_hewan" required 
                               class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Hewan</label>
                        <select name="jenis_hewan" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white shadow-sm">
                            <option value="Kucing">Kucing</option>
                            <option value="Anjing">Anjing</option>
                            <option value="Reptil">Reptil</option>
                            <option value="Burung">Burung</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                        <input type="text" name="umur" placeholder="Misal: 2 Bulan" required 
                               class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Foto</label>
                        <input type="file" name="gambar" accept="image/*" 
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-1.5">
                        <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG (Max. 2MB)</p>
                    </div>
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="3" placeholder="Kondisi kesehatan, vaksinasi, dll..." 
                          class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 shadow-sm"></textarea>
            </div>
            
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="index.php" class="text-gray-600 bg-gray-100 hover:bg-gray-200 px-5 py-2.5 rounded-lg text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 px-5 py-2.5 rounded-lg text-sm font-medium shadow-md transition transform hover:scale-105">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</body>
</html>