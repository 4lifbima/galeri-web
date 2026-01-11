<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Asumsi config.php ada di folder config/
require_once './config/config.php';

// --- LOGIKA BARU: PENCARIAN & PAGINATION ---

// 1. Tentukan variabel untuk pagination
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6; // 6 karya per halaman
$offset = ($page - 1) * $limit;

// 2. Tentukan variabel untuk pencarian
// Kita menggunakan real_escape_string untuk keamanan query
$search_term = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql_search_condition = "";

if (!empty($search_term)) {
    // Tambahkan kondisi WHERE jika ada pencarian
    $sql_search_condition = " AND (judul_karya LIKE '%$search_term%' OR nama_pengirim LIKE '%$search_term%' OR deskripsi LIKE '%$search_term%') ";
}

// 3. Dapatkan TOTAL karya (untuk menghitung total halaman)
$count_sql = "SELECT COUNT(*) as total FROM karya WHERE status = 'approved' $sql_search_condition";
$count_result = $conn->query($count_sql);
$total_karya = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_karya / $limit);

// 4. Dapatkan karya untuk HALAMAN INI (dengan LIMIT dan OFFSET)
$sql = "SELECT * FROM karya WHERE status = 'approved' $sql_search_condition ORDER BY uploaded_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// --- AKHIR LOGIKA BARU ---
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Karya Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .line-clamp-2 { overflow: hidden; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .modal { transition: opacity 0.25s ease; }
        .modal-content { transition: transform 0.25s ease; }
        /* Style untuk pagination active */
        .pagination-active {
            background-color: #4f46e5; /* bg-indigo-600 */
            color: white;
            border-color: #4f46e5;
        }
    </style>
</head>
<body class="bg-white">
    <nav class="bg-white/95 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex">
                    <div class="flex flex-shrink-0 items-center gap-2">
                        <img class="block h-6 w-auto" src="assets/galeri.png" alt="Logo Perusahaan">
                        <p class="font-bold">Galeri Karya</p>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-8">
                    <a href="./" class="inline-flex items-center border-b-2 border-indigo-500 px-1 pt-1 text-sm font-medium text-gray-900">
                        Galeri
                    </a>
                    <a href="upload/" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                        Upload Karya
                    </a>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="upload/" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Kirim Proyek
                    </a>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Buka menu</span>
                        <svg class="block h-6 w-6" id="icon-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg class="hidden h-6 w-6" id="icon-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="hidden sm:hidden" id="mobile-menu">
            <div class="space-y-1 pt-2 pb-3">
                <a href="./" class="block border-l-4 border-indigo-500 bg-indigo-50 py-2 pl-3 pr-4 text-base font-medium text-indigo-700">Galeri</a>
                <a href="upload/" class="block border-l-4 border-transparent py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700">Upload Karya</a>
            </div>
            <div class="border-t border-gray-200 pt-4 pb-3">
                <a href="upload/" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 mx-4 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700">Kirim Proyek</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="relative bg-white overflow-hidden">
            <div class="absolute inset-0" style="background-image: radial-gradient(circle, rgba(0, 0, 0, 0.03) 1px, transparent 1px); background-size: 1rem 1rem;" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                        <span class="block">Galeri Karya Digital</span>
                        <span class="block text-indigo-600">Komunitas Kreatif</span>
                    </h1>
                    <p class="mt-6 max-w-lg mx-auto text-xl text-gray-500 sm:max-w-3xl">
                        Temukan inspirasi dari berbagai proyek website luar biasa yang dibuat oleh para pengembang dan desainer berbakat.
                    </p>
                    <div class="mt-10 max-w-sm mx-auto sm:max-w-none sm:flex sm:justify-center">
                        <a href="upload/" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white shadow-lg hover:bg-indigo-700 sm:text-lg">
                            Upload Karya Anda
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Galeri Karya -->
        <div class="bg-blue-50">
            <div class="mx-auto max-w-7xl py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                <div class="max-w-2xl mx-auto mb-12">
                    <form action="index.php" method="GET" class="flex items-center gap-2">
                        <label for="search" class="sr-only">Cari Karya</label>
                        <input type="text" name="search" id="search"
                               class="block w-full rounded-lg border-indigo-300 p-3 text-base placeholder-gray-400 shadow-sm focus:border-indigo-300 focus:ring-2 focus:ring-indigo-300"
                               placeholder="Cari berdasarkan judul, nama, atau deskripsi..."
                               value="<?php echo htmlspecialchars($search_term, ENT_QUOTES); ?>">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg border border-transparent bg-indigo-600 p-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span class="sr-only">Cari</span>
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <h2 class="text-3xl font-bold tracking-tight text-center text-gray-900 mb-12">
                    <?php echo empty($search_term) ? 'Karya Terbaru' : 'Hasil Pencarian'; ?>
                </h2>

                <?php if ($result && $result->num_rows > 0): ?>
                    <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                        
                        <?php while($row = $result->fetch_assoc()): 
                            
                            $thumbnail_path_db = $row['thumbnail_path'];
                            $thumbnail_path_bersih = str_replace("../", "", $thumbnail_path_db);
                            $thumbnail_path = htmlspecialchars($thumbnail_path_bersih); 

                            $judul_karya = htmlspecialchars($row['judul_karya']);
                            $nama_pengirim = htmlspecialchars($row['nama_pengirim']);
                            $deskripsi = htmlspecialchars($row['deskripsi']);
                            
                            $judul_karya_js = addslashes($judul_karya);
                            $nama_pengirim_js = addslashes($nama_pengirim);
                            $deskripsi_js = addslashes(str_replace(["\r", "\n"], ' ', $deskripsi));
                        ?>

                        <div class="group relative flex flex-col bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden transition-shadow hover:shadow-lg">
                            <div class="aspect-video bg-gray-200 overflow-hidden">
                                <img src="<?php echo $thumbnail_path; ?>"
                                    alt="Preview <?php echo $judul_karya; ?>."
                                    class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="p-5 flex-grow">
                                <h3 class="text-lg font-bold text-gray-900">
                                    <?php echo $judul_karya; ?>
                                </h3>
                                <p class="text-sm font-medium text-gray-700 mt-1">
                                    Oleh: 
                                    <span class="text-indigo-600"><?php echo $nama_pengirim; ?></span>
                                </p>
                                <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                                    <?php echo $deskripsi; ?>
                                </p>
                            </div>
                            <div class="p-4 bg-gray-50 border-t border-gray-200">
                                <button type="button"
                                   onclick="openDetailModal(
                                       '<?php echo $thumbnail_path; ?>',
                                       '<?php echo $judul_karya_js; ?>',
                                       '<?php echo $nama_pengirim_js; ?>',
                                       '<?php echo $deskripsi_js; ?>'
                                   )"
                                   class="w-full flex items-center justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                        
                        <?php endwhile; ?>

                    </div> 
                    <nav class="mt-16 flex items-center justify-between border-t border-gray-200 px-4 sm:px-0">
                        <div class="w-0 flex-1 flex mt-2">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center bg-white py-2 px-2 rounded-md border-t-2 border-transparent text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                                    <svg class="mr-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                                    </svg>
                                    Sebelumnya
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center bg-white py-2 px-2 rounded-md border-t-2 border-transparent text-sm font-medium text-gray-400 cursor-not-allowed opacity-50">
                                    <svg class="mr-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                                    </svg>
                                    Sebelumnya
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="hidden md:flex mt-2">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center bg-white py-2 px-2 rounded-md border-t-2 text-sm font-medium 
                                   <?php echo ($i == $page) ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                        <div class="w-0 flex-1 flex justify-end mt-2">
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center bg-white py-2 px-2 rounded-md border-t-2 border-transparent text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                                    Selanjutnya
                                    <svg class="ml-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center bg-white py-2 px-2 rounded-md border-t-2 border-transparent text-sm font-medium text-gray-400 cursor-not-allowed opacity-50">
                                    Selanjutnya
                                    <svg class="ml-3 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            <?php endif; ?>
                        </div>
                    </nav>

                <?php else: ?>
                    <div class="text-center py-16">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <h3 class="mt-2 text-xl font-medium text-gray-900">
                            <?php echo empty($search_term) ? 'Mohon Maaf...' : 'Pencarian Tidak Ditemukan'; ?>
                        </h3>
                        <p class="mt-1 text-base text-gray-500">
                            <?php echo empty($search_term) ? 'Belum ada karya yang disetujui untuk ditampilkan.' : 'Tidak ada karya yang cocok dengan kata kunci Anda.'; ?>
                        </p>
                        <div class="mt-6">
                            <a href="upload/" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700">
                                <?php echo empty($search_term) ? 'Jadilah yang Pertama Upload' : 'Upload Karya Baru'; ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php $conn->close(); ?>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200">
        <div class="mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-base text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <div id="detailModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-80 flex items-center justify-center p-4 hidden opacity-0">
        
        <div class="modal-content bg-white rounded-lg shadow-xl w-full max-w-3xl mx-auto max-h-[90vh] overflow-y-auto transform scale-95 flex flex-col">
            
            <div class="w-full bg-gray-200 rounded-t-lg max-h-[60vh] flex justify-center items-center overflow-hidden">
                <img id="modalImage" src="" alt="Detail Karya" class="w-auto h-auto max-w-full max-h-[60vh] object-contain">
            </div>
            <div class="p-6 sm:p-8 flex-shrink-0">
                <h3 id="modalTitle" class="text-2xl font-bold text-gray-900"></h3>
                <p id="modalAuthor" class="text-base font-medium text-indigo-600 mt-2"></p>
                <p id="modalDescription" class="text-base text-gray-600 mt-4"></p>
            </div>

        </div>
    </div>


    <!-- Script -->
    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');
        btn.addEventListener('click', () => {
            const isExpanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', !isExpanded);
            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        <?php
        if (isset($_SESSION['upload_success']) && $_SESSION['upload_success'] == true) {
            echo "
            document.addEventListener('DOMContentLoaded', function() {
                var toastHTML = document.createElement('div');
                toastHTML.className = 'flex items-center gap-3';
                var svgIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svgIcon.setAttribute('class', 'w-6 h-6 flex-shrink-0');
                svgIcon.setAttribute('fill', 'none');
                svgIcon.setAttribute('viewBox', '0 0 24 24');
                svgIcon.setAttribute('stroke-width', '2.5');
                svgIcon.setAttribute('stroke', 'currentColor');
                svgIcon.innerHTML = '<path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z\" />';
                var textNode = document.createElement('span');
                textNode.textContent = 'Success!!';
                toastHTML.appendChild(svgIcon);
                toastHTML.appendChild(textNode);
                Toastify({
                    node: toastHTML,
                    duration: 5000,
                    close: false, 
                    gravity: 'top', 
                    position: 'right', 
                    stopOnFocus: true,
                    style: {
                        background: '#00b09b',
                        borderRadius: '0.5rem',
                        boxShadow: '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)'
                    },
                }).showToast();
            });
            ";
            unset($_SESSION['upload_success']);
        }
        ?>

        // Skrip Modal Detail (Tidak berubah)
        const detailModal = document.getElementById('detailModal');
        const modalContent = detailModal.querySelector('.modal-content');
        function openDetailModal(imgSrc, title, author, desc) {
            document.getElementById('modalImage').src = imgSrc;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalAuthor').textContent = 'Oleh: ' + author;
            document.getElementById('modalDescription').textContent = desc || 'Tidak ada deskripsi.';
            detailModal.classList.remove('hidden');
            setTimeout(() => {
                detailModal.classList.remove('opacity-0');
                modalContent.classList.remove('scale-95');
            }, 10);
        }
        function closeDetailModal() {
            detailModal.classList.add('opacity-0');
            modalContent.classList.add('scale-95');
            setTimeout(() => detailModal.classList.add('hidden'), 250);
        }
        detailModal.addEventListener('click', function(event) {
            if (event.target === detailModal) {
                closeDetailModal();
            }
        });
    </script>
</body>
</html>

