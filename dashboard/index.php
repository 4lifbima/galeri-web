<?php
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .modal { transition: opacity 0.25s ease; }
        
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glass-modal {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        /* Table Row Hover */
        .table-row-hover {
            transition: all 0.2s ease;
        }
        .table-row-hover:hover {
            background: linear-gradient(90deg, rgba(79, 70, 229, 0.03), rgba(79, 70, 229, 0.08));
        }
        
        /* Button Glow */
        .btn-glow {
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px -8px currentColor;
        }
        
        /* Gradient Border Card */
        .gradient-border-card {
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #e0e7ff, #c7d2fe, #e0e7ff) border-box;
            border: 1px solid transparent;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-gray-50 to-indigo-50/30 min-h-screen">

    <!-- Navbar -->
    <nav class="glass shadow-lg shadow-indigo-500/5 sticky top-0 z-50 border-b border-gray-200/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex items-center">
                    <img class="block h-8 w-auto" src="../assets/galeri.png" alt="Logo">
                    <span class="ml-3 text-xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">Admin Panel</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-50/80 border border-indigo-100">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                            <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 1)); ?>
                        </div>
                        <span class="text-sm font-semibold text-gray-700"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    </div>
                    <button type="button" onclick="openLogoutModal()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="mx-auto max-w-7xl py-10 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">Kelola Karya</h1>
                <p class="mt-1 text-gray-500">Manage dan approve karya yang masuk</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-white shadow-sm border border-gray-200">
                    <span class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-medium text-gray-600"><?php echo count($karya_list); ?> Total Karya</span>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="gradient-border-card bg-white shadow-xl shadow-indigo-500/5 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/50">
                    <thead class="bg-gradient-to-r from-gray-50 to-indigo-50/30">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Judul Karya</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Pengirim</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Preview</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">File</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php if (empty($karya_list)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada karya yang di-upload.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($karya_list as $karya): ?>
                                <?php
                                    $path_bersih_thumbnail = '../' . str_replace("../", "", $karya['thumbnail_path']);
                                    $path_bersih_file = '../' . str_replace("../", "", $karya['file_zip_path']);
                                ?>
                                <tr class="table-row-hover <?php echo $karya['status'] == 'pending' ? 'bg-amber-50/50' : ''; ?>">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900"><?php echo htmlspecialchars($karya['judul_karya']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold text-xs">
                                                <?php echo strtoupper(substr($karya['nama_pengirim'], 0, 1)); ?>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700"><?php echo htmlspecialchars($karya['nama_pengirim']); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php if ($karya['status'] == 'approved'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 border border-emerald-200/50">
                                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                Approved
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-gradient-to-r from-amber-50 to-yellow-50 text-amber-700 border border-amber-200/50">
                                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                                Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="<?php echo htmlspecialchars($path_bersih_thumbnail); ?>" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo htmlspecialchars($path_bersih_thumbnail); ?>" 
                                                 alt="Thumbnail" 
                                                 class="h-12 w-20 object-cover rounded-lg border-2 border-gray-200 hover:border-indigo-400 hover:shadow-lg hover:shadow-indigo-500/20 transition-all duration-300">
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="<?php echo htmlspecialchars($path_bersih_file); ?>" download
                                           class="btn-glow inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-indigo-500/25">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            Download
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <?php if ($karya['status'] == 'pending'): ?>
                                                <a href="../config/aksi_admin.php?action=approve&id=<?php echo $karya['id']; ?>" 
                                                   class="btn-glow inline-flex items-center justify-center w-10 h-10 rounded-xl text-white bg-gradient-to-r from-emerald-500 to-green-600 shadow-lg shadow-emerald-500/30"
                                                   title="Approve Karya">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                    </svg>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <button type="button" 
                                                    onclick="openDeleteModal(<?php echo $karya['id']; ?>, '<?php echo htmlspecialchars($karya['judul_karya'], ENT_QUOTES); ?>')"
                                                    class="btn-glow inline-flex items-center justify-center w-10 h-10 rounded-xl text-white bg-gradient-to-r from-red-500 to-rose-600 shadow-lg shadow-red-500/30"
                                                    title="Hapus Karya">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-200/50 bg-white/50 backdrop-blur-sm">
        <div class="mx-auto max-w-7xl py-8 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <!-- Delete Modal -->
    <div id="deleteModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900/70 backdrop-blur-sm flex items-center justify-center p-4 hidden opacity-0">
        <div class="glass-modal rounded-3xl shadow-2xl w-full max-w-md mx-auto border border-gray-200/50">
            <div class="p-8">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-2xl bg-gradient-to-br from-red-100 to-red-50">
                        <svg class="h-7 w-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Hapus Karya</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Anda yakin ingin menghapus karya: <strong id="modalKaryaTitle" class="text-gray-900"></strong>?
                            <br><span class="text-red-500">Tindakan ini tidak dapat dibatalkan.</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 px-8 pb-8">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 py-3 px-4 rounded-xl border-2 border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all duration-300">
                    Batal
                </button>
                <a id="modalDeleteLink" href="#" class="btn-glow flex-1 flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-red-500 to-rose-600 text-sm font-semibold text-white shadow-lg shadow-red-500/30">
                    Ya, Hapus
                </a>
            </div>
        </div>
    </div>
    
    <!-- Logout Modal -->
    <div id="logoutModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900/70 backdrop-blur-sm flex items-center justify-center p-4 hidden opacity-0">
        <div class="glass-modal rounded-3xl shadow-2xl w-full max-w-md mx-auto border border-gray-200/50">
            <div class="p-8">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-50">
                        <svg class="h-7 w-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Konfirmasi Logout</h3>
                        <p class="text-sm text-gray-500 mt-2">
                            Apakah Anda yakin ingin keluar dari Admin Panel?
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 px-8 pb-8">
                <button type="button" onclick="closeLogoutModal()" class="flex-1 py-3 px-4 rounded-xl border-2 border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-all duration-300">
                    Batal
                </button>
                <a href="../logout.php" class="btn-glow flex-1 flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-red-500 to-rose-600 text-sm font-semibold text-white shadow-lg shadow-red-500/30">
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>

    <script>
        const deleteModal = document.getElementById('deleteModal');
        const modalKaryaTitle = document.getElementById('modalKaryaTitle');
        const modalDeleteLink = document.getElementById('modalDeleteLink');

        function openDeleteModal(id, title) {
            modalKaryaTitle.textContent = title;
            modalDeleteLink.href = `../config/aksi_admin.php?action=delete&id=${id}`;
            deleteModal.classList.remove('hidden');
            setTimeout(() => deleteModal.classList.remove('opacity-0'), 10);
        }

        function closeDeleteModal() {
            deleteModal.classList.add('opacity-0');
            setTimeout(() => deleteModal.classList.add('hidden'), 250);
        }

        const logoutModal = document.getElementById('logoutModal');

        function openLogoutModal() {
            logoutModal.classList.remove('hidden');
            setTimeout(() => logoutModal.classList.remove('opacity-0'), 10);
        }

        function closeLogoutModal() {
            logoutModal.classList.add('opacity-0');
            setTimeout(() => logoutModal.classList.add('hidden'), 250);
        }
        
        window.addEventListener('click', function(event) {
            if (event.target === deleteModal) closeDeleteModal();
            if (event.target === logoutModal) closeLogoutModal();
        });
    </script>
</body>
</html>
