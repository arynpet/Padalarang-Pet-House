<?php
require 'koneksi.php';

$keyword = "";

if (isset($_GET['cari'])) {
    $keyword = $_GET['cari'];
    $stmt = $koneksi->prepare("SELECT * FROM hewan WHERE nama_hewan LIKE ? OR jenis_hewan LIKE ? ORDER BY id DESC");
    $search_param = "%" . $keyword . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $query = "SELECT * FROM hewan ORDER BY id DESC";
    $result = mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padalarang Pet House</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-10 font-sans">

    <div class="max-w-7xl mx-auto bg-white p-4 md:p-8 rounded-xl shadow-lg">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800 text-center md:text-left">
                🐾 Padalarang Pet House
            </h1>
            
            <div class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                <form action="" method="GET" class="flex gap-2 w-full">
                    <input type="text" name="cari" value="<?= htmlspecialchars($keyword); ?>" 
                           placeholder="Cari data..." 
                           class="border border-gray-300 p-2 rounded-lg w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm text-sm">
                    <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition text-sm font-medium">
                        Cari
                    </button>
                    <?php if($keyword): ?>
                        <a href="index.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition text-sm font-medium flex items-center">Reset</a>
                    <?php endif; ?>
                </form>

                <a href="create.php" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition shadow-md text-center text-sm font-medium whitespace-nowrap">
                    + Tambah
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3 text-center">Foto</th>
                            <th class="px-4 py-3">Nama Hewan</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Umur</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($result) > 0):
                            while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr class="bg-white border-b hover:bg-gray-50 align-middle">
                                <td class="px-4 py-3 text-center font-medium text-gray-900"><?= $no++; ?></td>
                                <td class="px-4 py-3 text-center">
                                    <?php if (!empty($row['gambar']) && file_exists('uploads/' . $row['gambar'])): ?>
                                        <img src="uploads/<?= $row['gambar']; ?>" alt="Foto" class="w-12 h-12 md:w-16 md:h-16 object-cover rounded-full mx-auto border-2 border-gray-200">
                                    <?php else: ?>
                                        <div class="w-12 h-12 md:w-16 md:h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto text-xs text-gray-400">
                                            No Img
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap"><?= htmlspecialchars($row['nama_hewan']); ?></td>
                                <td class="px-4 py-3">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                        <?= htmlspecialchars($row['jenis_hewan']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap"><?= htmlspecialchars($row['umur']); ?></td>
                                <td class="px-4 py-3 min-w-[200px]"><?= htmlspecialchars($row['keterangan']); ?></td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="text-white bg-yellow-500 hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-xs px-3 py-1.5 mr-1 mb-1 inline-block">Edit</a>
                                    <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Hapus data?');" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-xs px-3 py-1.5 inline-block">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; 
                        else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500 italic bg-gray-50">
                                    Belum ada data hewan yang tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>