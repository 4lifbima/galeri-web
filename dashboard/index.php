<?php
// require_once '../config/config.php';
// --- EDIT: Pastikan path ini benar & config.php memulai session ---
// Menggunakan __DIR__ adalah cara yang lebih aman
require_once __DIR__ . '/../config/config.php';


// Proteksi Halaman: Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil SEMUA data karya
$karya_list = [];
$sql = "SELECT * FROM karya ORDER BY uploaded_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $karya_list[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .modal { transition: opacity 0.25s ease; }
    </style>
</head>
<body class="bg-gray-100">

    <!-- Navbar Admin (Kode Anda, tidak berubah) -->
    <nav class="bg-white shadow-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex items-center">
                    <img class="block h-8 w-auto" src="../assets/galeri.png" alt="Logo">
                    <span class="ml-3 text-xl font-bold text-gray-900">Admin Panel</span>
                </div>
                <div class="flex items-center">
                    <span class="text-sm text-gray-700 mr-4">Halo, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <button type="button" onclick="openLogoutModal()" class="text-sm font-medium text-red-600 hover:text-red-800">
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="mx-auto max-w-7xl py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-6">Kelola Karya</h1>

        <!-- Tabel Karya -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul Karya</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pengirim</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            
                            <!-- --- PERUBAHAN: Kolom Dipecah --- -->
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preview Gambar</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File Proyek</th>
                            
                            <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (empty($karya_list)): ?>
                            <tr>
                                <!-- --- PERUBAHAN: Colspan jadi 6 --- -->
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada karya yang di-upload.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($karya_list as $karya): ?>
                                <?php
                                    // --- LOGIKA BARU: Perbaikan Path ---
                                    // Halaman admin ada di subfolder, jadi kita perlu '../'
                                    // str_replace() membersihkan path lama jika ada (../uploads/..)
                                    $path_bersih_thumbnail = '../' . str_replace("../", "", $karya['thumbnail_path']);
                                    $path_bersih_file = '../' . str_replace("../", "", $karya['file_zip_path']);
                                ?>
                                <tr class="<?php echo $karya['status'] == 'pending' ? 'bg-yellow-50' : ''; ?>">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($karya['judul_karya']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-700"><?php echo htmlspecialchars($karya['nama_pengirim']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($karya['status'] == 'approved'): ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Approved
                                            </span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- --- PERUBAHAN: Kolom Preview Gambar (Thumbnail) --- -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="<?php echo htmlspecialchars($path_bersih_thumbnail); ?>" target="_blank" rel="noopener noreferrer" 
                                           title="Klik untuk melihat gambar penuh">
                                            <img src="<?php echo htmlspecialchars($path_bersih_thumbnail); ?>" 
                                                 alt="Thumbnail" 
                                                 class="h-10 w-16 object-cover rounded border border-gray-300 hover:ring-2 hover:ring-indigo-500 hover:ring-offset-1 transition-all">
                                        </a>
                                    </td>

                                    <!-- --- PERUBAHAN: Kolom File Proyek (Tombol Download) --- -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="<?php echo htmlspecialchars($path_bersih_file); ?>" download
                                           class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-md shadow-sm hover:bg-indigo-700 transition-colors">
                                            <svg class="w-4 h-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                              <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            Download
                                        </a>
                                    </td>
                                    
                                    <!-- --- PERUBAHAN: Aksi (dibuat text-center) --- -->
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                                    <?php if ($karya['status'] == 'pending'): ?>
                                        <a href="../config/aksi_admin.php?action=approve&id=<?php echo $karya['id']; ?>" 
                                        class="inline-flex items-center justify-center p-2 rounded-lg text-white bg-green-600 hover:bg-green-700 transition-colors"
                                        title="Approve Karya">
                                            <span class="sr-only">Approve</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <button type="button" 
                                            onclick="openDeleteModal(<?php echo $karya['id']; ?>, '<?php echo htmlspecialchars($karya['judul_karya'], ENT_QUOTES); ?>')"
                                            class="inline-flex items-center justify-center p-2 rounded-lg text-white bg-red-600 hover:bg-red-700 transition-colors"
                                            title="Hapus Karya">
                                        <span class="sr-only">Delete</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12.54 0c-.342.052-.682.107-1.022.166m11.522 0l-1.06-1.06a1.5 1.5 0 00-2.12 0l-1.06 1.06" />
                                        </svg>
                                    </button>
                                </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer class="bg-white border-t border-gray-200">
        <div class="mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-base text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <!-- Modal Konfirmasi Delete (Kode Anda, tidak berubah) -->
    <div id="deleteModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 hidden opacity-0">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-auto">
            <div class="p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Hapus Karya</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Anda yakin ingin menghapus karya: <strong id="modalKaryaTitle" class="text-gray-900"></strong>?
                            <br>
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                <a id="modalDeleteLink" href="#" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
                    Ya, Hapus
                </a>
                <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal Konfirmasi Logout (Kode Anda, tidak berubah) -->
    <div id="logoutModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-75 flex items-center justify-center p-4 hidden opacity-0">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-auto">
            <div class="p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Konfirmasi Logout</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Apakah Anda yakin ingin keluar dari Admin Panel?
                        </p>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-lg">
                <!-- --- PERBAIKAN: Path ke logout.php --- -->
                <a href="../logout.php" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
                    Ya, Keluar
                </a>
                <button type="button" onclick="closeLogoutModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        // --- Modal Delete (diperbarui) ---
        const deleteModal = document.getElementById('deleteModal');
        const modalKaryaTitle = document.getElementById('modalKaryaTitle');
        const modalDeleteLink = document.getElementById('modalDeleteLink');

        function openDeleteModal(id, title) {
            modalKaryaTitle.textContent = title;
            // --- PERBAIKAN: Path ke aksi_admin.php ---
            modalDeleteLink.href = `../config/aksi_admin.php?action=delete&id=${id}`;
            deleteModal.classList.remove('hidden');
            setTimeout(() => deleteModal.classList.remove('opacity-0'), 10);
        }

        function closeDeleteModal() {
            deleteModal.classList.add('opacity-0');
            setTimeout(() => deleteModal.classList.add('hidden'), 250);
        }

        // --- SCRIPT MODAL: Logout (Tidak berubah) ---
        const logoutModal = document.getElementById('logoutModal');

        function openLogoutModal() {
            logoutModal.classList.remove('hidden');
            setTimeout(() => logoutModal.classList.remove('opacity-0'), 10);
        }

        function closeLogoutModal() {
            logoutModal.classList.add('opacity-0');
            setTimeout(() => logoutModal.classList.add('hidden'), 250);
        }
        
        // --- Event listener untuk menutup modal saat klik di luar (Tidak berubah) ---
        window.addEventListener('click', function(event) {
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });
    </script>
</body>
</html>

