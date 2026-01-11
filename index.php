<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once './config/config.php';

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6;
$offset = ($page - 1) * $limit;

$search_term = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$sql_search_condition = "";

if (!empty($search_term)) {
    $sql_search_condition = " AND (judul_karya LIKE '%$search_term%' OR nama_pengirim LIKE '%$search_term%' OR deskripsi LIKE '%$search_term%') ";
}

$count_sql = "SELECT COUNT(*) as total FROM karya WHERE status = 'approved' $sql_search_condition";
$count_result = $conn->query($count_sql);
$total_karya = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_karya / $limit);

$sql = "SELECT * FROM karya WHERE status = 'approved' $sql_search_condition ORDER BY uploaded_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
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
        
        /* Modern Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        @keyframes float-reverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(-5deg); }
        }
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.05); }
        }
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .float-animation { animation: float 6s ease-in-out infinite; }
        .float-animation-reverse { animation: float-reverse 8s ease-in-out infinite; }
        .pulse-glow { animation: pulse-glow 4s ease-in-out infinite; }
        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient-shift 8s ease infinite;
        }
        
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        
        /* Modern Card Hover */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(79, 70, 229, 0.25);
        }
        
        /* Gradient Border */
        .gradient-border {
            position: relative;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #818cf8, #4f46e5, #6366f1) border-box;
            border: 2px solid transparent;
        }
        
        /* Button Glow */
        .btn-glow {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .btn-glow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-glow:hover::before {
            left: 100%;
        }
        .btn-glow:hover {
            box-shadow: 0 10px 40px -10px rgba(79, 70, 229, 0.5);
            transform: translateY(-2px);
        }
        
        /* Search Input Glow */
        .search-glow:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15), 0 8px 25px -8px rgba(79, 70, 229, 0.3);
        }
        
        /* Modern Modal */
        .modal-glass {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-indigo-50/30">
    <!-- Navbar -->
    <nav class="glass shadow-lg shadow-indigo-500/5 sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex">
                    <div class="flex flex-shrink-0 items-center gap-2">
                        <img class="block h-7 w-auto" src="assets/galeri.png" alt="Logo">
                        <p class="font-bold text-gray-800 text-lg">Galeri Karya</p>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-8">
                    <a href="./" class="inline-flex items-center border-b-2 border-indigo-500 px-1 pt-1 text-sm font-semibold text-indigo-600">
                        Galeri
                    </a>
                    <a href="upload/" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-gray-500 hover:border-indigo-300 hover:text-indigo-600 transition-all duration-300">
                        Upload Karya
                    </a>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="upload/" class="btn-glow inline-flex items-center rounded-xl border border-transparent bg-gradient-to-r from-indigo-600 to-indigo-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                        Kirim Proyek
                    </a>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center rounded-xl p-2 text-gray-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-300" aria-controls="mobile-menu" aria-expanded="false">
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
            <div class="space-y-1 pt-2 pb-3 bg-white/80 backdrop-blur-lg">
                <a href="./" class="block border-l-4 border-indigo-500 bg-indigo-50 py-2 pl-3 pr-4 text-base font-medium text-indigo-700">Galeri</a>
                <a href="upload/" class="block border-l-4 border-transparent py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700">Upload Karya</a>
            </div>
            <div class="border-t border-gray-200/50 pt-4 pb-3 px-4">
                <a href="upload/" class="flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-2.5 text-base font-semibold text-white shadow-lg">Kirim Proyek</a>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <div class="relative overflow-hidden">
            <!-- Animated Background Shapes -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-indigo-400/20 to-purple-400/20 rounded-full blur-3xl float-animation"></div>
                <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-tr from-blue-400/20 to-indigo-400/20 rounded-full blur-3xl float-animation-reverse"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-indigo-200/30 to-purple-200/30 rounded-full blur-3xl pulse-glow"></div>
            </div>
            
            <!-- Grid Pattern -->
            <div class="absolute inset-0" style="background-image: radial-gradient(circle, rgba(99, 102, 241, 0.06) 1px, transparent 1px); background-size: 2rem 2rem;" aria-hidden="true"></div>
            
            <div class="relative mx-auto max-w-7xl py-24 px-4 sm:py-36 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100/80 backdrop-blur-sm border border-indigo-200/50 mb-6">
                        <span class="w-2 h-2 bg-indigo-500 rounded-full mr-2 animate-pulse"></span>
                        <span class="text-sm font-medium text-indigo-700">Platform Galeri Kreatif</span>
                    </div>
                    <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                        <span class="block">Galeri Karya Digital</span>
                        <span class="block mt-2 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 gradient-animate bg-clip-text text-transparent">Komunitas Kreatif</span>
                    </h1>
                    <p class="mt-6 max-w-2xl mx-auto text-xl text-gray-600 leading-relaxed">
                        Temukan inspirasi dari berbagai proyek website luar biasa yang dibuat oleh para pengembang dan desainer berbakat.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="upload/" class="btn-glow inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-8 py-4 text-base font-semibold text-white shadow-xl shadow-indigo-500/30">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Upload Karya Anda
                        </a>
                        <a href="#galeri" class="inline-flex items-center justify-center rounded-2xl bg-white/80 backdrop-blur-sm border-2 border-gray-200 px-8 py-4 text-base font-semibold text-gray-700 hover:border-indigo-300 hover:text-indigo-600 transition-all duration-300 shadow-lg shadow-gray-200/50">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            Lihat Galeri
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Galeri Karya -->
        <div id="galeri" class="relative bg-gradient-to-b from-indigo-50/50 via-white to-slate-50">
            <div class="mx-auto max-w-7xl py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                <!-- Search Bar -->
                <div class="max-w-2xl mx-auto mb-12">
                    <form action="index.php" method="GET" class="flex items-center gap-3">
                        <label for="search" class="sr-only">Cari Karya</label>
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input type="text" name="search" id="search"
                                   class="search-glow block w-full rounded-2xl border-0 bg-white pl-12 pr-4 py-4 text-base placeholder-gray-400 shadow-lg shadow-gray-200/50 ring-1 ring-gray-200 focus:ring-2 focus:ring-indigo-500 transition-all duration-300"
                                   placeholder="Cari berdasarkan judul, nama, atau deskripsi..."
                                   value="<?php echo htmlspecialchars($search_term, ENT_QUOTES); ?>">
                        </div>
                        <button type="submit"
                                class="btn-glow inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 p-4 text-white shadow-lg shadow-indigo-500/30 hover:shadow-xl">
                            <span class="sr-only">Cari</span>
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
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

                        <div class="card-hover glass-card gradient-border rounded-2xl overflow-hidden shadow-lg shadow-indigo-500/5">
                            <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                                <img src="<?php echo $thumbnail_path; ?>"
                                    alt="Preview <?php echo $judul_karya; ?>."
                                    class="h-full w-full object-cover object-center transition-transform duration-500 hover:scale-110">
                            </div>
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-900">
                                    <?php echo $judul_karya; ?>
                                </h3>
                                <p class="text-sm font-medium text-gray-600 mt-2">
                                    Oleh: 
                                    <span class="text-indigo-600 font-semibold"><?php echo $nama_pengirim; ?></span>
                                </p>
                                <p class="text-sm text-gray-500 mt-3 line-clamp-2 leading-relaxed">
                                    <?php echo $deskripsi; ?>
                                </p>
                            </div>
                            <div class="px-6 pb-6">
                                <button type="button"
                                   onclick="openDetailModal(
                                       '<?php echo $thumbnail_path; ?>',
                                       '<?php echo $judul_karya_js; ?>',
                                       '<?php echo $nama_pengirim_js; ?>',
                                       '<?php echo $deskripsi_js; ?>'
                                   )"
                                   class="btn-glow w-full flex items-center justify-center py-3 px-4 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-700 shadow-lg shadow-indigo-500/25 transition-all duration-300">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                        
                        <?php endwhile; ?>

                    </div>
                    
                    <!-- Pagination -->
                    <nav class="mt-16 flex items-center justify-between border-t border-gray-200/50 px-4 sm:px-0 pt-6">
                        <div class="w-0 flex-1 flex">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-white shadow-md border border-gray-200 text-sm font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all duration-300">
                                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Sebelumnya
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center px-4 py-2.5 rounded-xl bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed">
                                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    Sebelumnya
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="hidden md:flex gap-2">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-semibold transition-all duration-300
                                   <?php echo ($i == $page) ? 'bg-gradient-to-r from-indigo-600 to-indigo-700 text-white shadow-lg shadow-indigo-500/30' : 'bg-white border border-gray-200 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200'; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                        <div class="w-0 flex-1 flex justify-end">
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search_term); ?>"
                                   class="inline-flex items-center px-4 py-2.5 rounded-xl bg-white shadow-md border border-gray-200 text-sm font-medium text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-200 transition-all duration-300">
                                    Selanjutnya
                                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            <?php else: ?>
                                <span class="inline-flex items-center px-4 py-2.5 rounded-xl bg-gray-100 text-sm font-medium text-gray-400 cursor-not-allowed">
                                    Selanjutnya
                                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            <?php endif; ?>
                        </div>
                    </nav>

                <?php else: ?>
                    <div class="text-center py-16">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-indigo-100 mb-6">
                            <svg class="h-10 w-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900">
                            <?php echo empty($search_term) ? 'Mohon Maaf...' : 'Pencarian Tidak Ditemukan'; ?>
                        </h3>
                        <p class="mt-2 text-base text-gray-500">
                            <?php echo empty($search_term) ? 'Belum ada karya yang disetujui untuk ditampilkan.' : 'Tidak ada karya yang cocok dengan kata kunci Anda.'; ?>
                        </p>
                        <div class="mt-8">
                            <a href="upload/" class="btn-glow inline-flex items-center rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                                <?php echo empty($search_term) ? 'Jadilah yang Pertama Upload' : 'Upload Karya Baru'; ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php $conn->close(); ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-50"></div>
        <div class="relative mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center">
                <div class="flex items-center gap-2 mb-4">
                    <img class="h-8 w-auto brightness-0 invert" src="assets/galeri.png" alt="Logo">
                    <span class="font-bold text-white text-lg">Galeri Karya</span>
                </div>
                <p class="text-center text-sm text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal fixed inset-0 z-50 overflow-y-auto bg-gray-900/80 backdrop-blur-sm flex items-center justify-center p-4 hidden opacity-0">
        <div class="modal-content modal-glass rounded-3xl shadow-2xl w-full max-w-3xl mx-auto max-h-[90vh] overflow-y-auto transform scale-95 flex flex-col border border-gray-200/50">
            <div class="w-full bg-gradient-to-br from-gray-100 to-gray-200 rounded-t-3xl max-h-[60vh] flex justify-center items-center overflow-hidden">
                <img id="modalImage" src="" alt="Detail Karya" class="w-auto h-auto max-w-full max-h-[60vh] object-contain">
            </div>
            <div class="p-8">
                <h3 id="modalTitle" class="text-2xl font-bold text-gray-900"></h3>
                <p id="modalAuthor" class="text-base font-semibold text-indigo-600 mt-2"></p>
                <p id="modalDescription" class="text-base text-gray-600 mt-4 leading-relaxed"></p>
            </div>
        </div>
    </div>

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
                        background: 'linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%)',
                        borderRadius: '1rem',
                        boxShadow: '0 10px 40px -10px rgba(79, 70, 229, 0.5)'
                    },
                }).showToast();
            });
            ";
            unset($_SESSION['upload_success']);
        }
        ?>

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

