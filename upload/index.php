<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Karya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes pulse-border {
            0%, 100% { border-color: rgba(99, 102, 241, 0.3); }
            50% { border-color: rgba(99, 102, 241, 0.6); }
        }
        .float-animation { animation: float 4s ease-in-out infinite; }
        .pulse-border { animation: pulse-border 2s ease-in-out infinite; }
        
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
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
            transform: translateY(-2px);
            box-shadow: 0 15px 40px -10px rgba(79, 70, 229, 0.5);
        }
        
        /* Input Focus */
        .input-modern:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1), 0 8px 25px -8px rgba(79, 70, 229, 0.2);
        }
        
        /* Dropzone */
        .dropzone-modern {
            transition: all 0.3s ease;
        }
        .dropzone-modern:hover {
            border-color: rgba(99, 102, 241, 0.5);
            background: rgba(99, 102, 241, 0.02);
        }
        .dropzone-modern.dragover {
            border-color: #4f46e5;
            background: rgba(99, 102, 241, 0.05);
            transform: scale(1.01);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-white to-indigo-50/30 min-h-screen">
    <!-- Background Shapes -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-indigo-200/30 to-purple-200/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-blue-200/30 to-indigo-200/30 rounded-full blur-3xl"></div>
    </div>

    <!-- Navbar -->
    <nav class="glass shadow-lg shadow-indigo-500/5 sticky top-0 z-50 border-b border-gray-200/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex">
                    <div class="flex flex-shrink-0 items-center gap-2">
                        <img class="block h-7 w-auto" src="../assets/galeri.png" alt="Logo">
                        <p class="font-bold text-gray-800 text-lg">Galeri Karya</p>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-8">
                    <a href="../" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-gray-500 hover:border-indigo-300 hover:text-indigo-600 transition-all duration-300">
                        Galeri
                    </a>
                    <a href="./" class="inline-flex items-center border-b-2 border-indigo-500 px-1 pt-1 text-sm font-semibold text-indigo-600">
                        Upload Karya
                    </a>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="./" class="btn-glow inline-flex items-center rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                        Kirim Proyek
                    </a>
                </div>
                <div class="-mr-2 flex items-center sm:hidden">
                    <button type="button" id="mobile-menu-button" class="inline-flex items-center justify-center rounded-xl p-2 text-gray-400 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-300" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Buka menu</span>
                        <svg class="block h-6 w-6" id="icon-open" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg class="hidden h-6 w-6" id="icon-close" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="hidden sm:hidden" id="mobile-menu">
            <div class="space-y-1 pt-2 pb-3 bg-white/90 backdrop-blur-lg">
                <a href="../" class="block border-l-4 border-transparent py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700">Galeri</a>
                <a href="." class="block border-l-4 border-indigo-500 bg-indigo-50 py-2 pl-3 pr-4 text-base font-medium text-indigo-700">Upload Karya</a>
            </div>
            <div class="border-t border-gray-200/50 pt-4 pb-3 px-4">
                <a href="./" class="flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-4 py-2.5 text-base font-semibold text-white shadow-lg">Kirim Proyek</a>
            </div>
        </div>
    </nav>

    <div class="relative mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 mb-6 float-animation shadow-xl shadow-indigo-500/30">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">Upload Karya Website Anda</h1>
                <p class="mt-4 text-lg text-gray-500">
                    Karya akan ditinjau oleh Admin sebelum dipublikasikan.
                </p>
            </div>

            <?php
            if (isset($_SESSION['upload_error'])) {
                echo '
                <div class="rounded-2xl bg-gradient-to-r from-red-50 to-red-100 p-5 border border-red-200/50 shadow-lg">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center">
                                <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-red-800">Upload Gagal</h3>
                            <p class="text-sm text-red-600 mt-1">' . htmlspecialchars($_SESSION['upload_error']) . '</p>
                        </div>
                    </div>
                </div>
                ';
                unset($_SESSION['upload_error']);
            }
            ?>

            <!-- Form Card -->
            <form action="../config/proses_upload.php" method="POST" enctype="multipart/form-data" 
                  class="glass-card p-8 sm:p-10 shadow-2xl shadow-indigo-500/10 rounded-3xl space-y-8 border border-gray-200/50">
                
                <!-- Name & Title Grid -->
                <div class="grid grid-cols-1 gap-y-6 gap-x-6 sm:grid-cols-2">
                    <div>
                        <label for="nama_pengirim" class="block text-sm font-semibold text-gray-700 mb-2">Nama Anda</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <input type="text" name="nama_pengirim" id="nama_pengirim" required
                                class="input-modern block w-full rounded-xl border-0 bg-gray-50/50 pl-12 pr-4 py-4 text-base ring-1 ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all duration-300"
                                placeholder="John Doe">
                        </div>
                    </div>
                    <div>
                        <label for="judul_karya" class="block text-sm font-semibold text-gray-700 mb-2">Judul Karya</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <input type="text" name="judul_karya" id="judul_karya" required
                                class="input-modern block w-full rounded-xl border-0 bg-gray-50/50 pl-12 pr-4 py-4 text-base ring-1 ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all duration-300"
                                placeholder="Portfolio Website">
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Singkat (Opsional)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" 
                        class="input-modern block w-full rounded-xl border-0 bg-gray-50/50 p-4 text-base ring-1 ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all duration-300" 
                        placeholder="Jelaskan tentang teknologi yang Anda gunakan..."></textarea>
                </div>

                <!-- Thumbnail Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Screenshot / Thumbnail</label>
                    <p class="text-xs text-gray-500 mb-3">Wajib. Ini akan menjadi sampul di galeri. (Maks 2MB, PNG/JPG/GIF)</p>
                    
                    <div id="thumbnail-dropzone" class="dropzone-modern flex justify-center rounded-2xl border-2 border-dashed border-gray-300 px-6 py-8 cursor-pointer">
                        
                        <div class="space-y-3 text-center" id="thumbnail-placeholder">
                            <div class="mx-auto h-16 w-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                <svg class="h-8 w-8 text-indigo-500" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="flex justify-center text-sm text-gray-600">
                                <label for="thumbnail" class="relative cursor-pointer rounded-lg font-semibold text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                    <span>Upload file gambar</span>
                                    <input id="thumbnail" name="thumbnail" type="file" class="sr-only" required accept="image/png, image/jpeg, image/gif">
                                </label>
                                <p class="pl-1">atau drag & drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                        </div>

                        <div id="thumbnail-preview-container" class="hidden w-full text-center">
                            <img id="thumbnail-preview-image" src="" alt="Thumbnail Preview" class="mx-auto max-h-48 w-auto object-contain rounded-xl shadow-lg">
                            <button type="button" id="thumbnail-change-btn" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Ganti gambar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- File ZIP Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">File Proyek (.zip, .rar)</label>
                    <p class="text-xs text-gray-500 mb-3">Wajib. Ini adalah file kode sumber Anda. (Maks 10MB)</p>
                    <div id="zip-dropzone" class="dropzone-modern flex justify-center rounded-2xl border-2 border-dashed border-gray-300 px-6 py-8 cursor-pointer">
                        <div class="space-y-3 text-center">
                            <div class="mx-auto h-16 w-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                <svg class="h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 13.5l3 3m0 0l3-3m-3 3v-6m1.06-4.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                </svg>
                            </div>
                            <div class="flex justify-center text-sm text-gray-600">
                                <label for="file_zip" class="relative cursor-pointer rounded-lg font-semibold text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                    <span>Upload file arsip</span>
                                    <input id="file_zip" name="file_zip" type="file" class="sr-only" required accept=".zip,.rar">
                                </label>
                                <p class="pl-1">atau drag & drop</p>
                            </div>
                            <p class="text-xs text-gray-500" id="zip-filename">ZIP, RAR hingga 10MB</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit"
                        class="btn-glow w-full flex justify-center items-center py-4 px-6 rounded-2xl text-base font-semibold text-white bg-gradient-to-r from-indigo-600 to-indigo-700 shadow-xl shadow-indigo-500/30 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Kirim Karya
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="relative bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 mt-16">
        <div class="mx-auto max-w-7xl py-10 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        // Mobile Menu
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

        // ZIP Filename Display
        const zipInput = document.getElementById('file_zip');
        const zipLabel = document.getElementById('zip-filename');
        const zipDropzone = document.getElementById('zip-dropzone');
        
        zipInput.addEventListener('change', (e) => {
            if (e.target.files[0]) {
                zipLabel.innerHTML = '<span class="text-indigo-600 font-semibold">' + e.target.files[0].name + '</span>';
            } else {
                zipLabel.textContent = 'ZIP, RAR hingga 10MB';
            }
        });

        // Thumbnail Preview
        const thumbInput = document.getElementById('thumbnail');
        const dropzone = document.getElementById('thumbnail-dropzone');
        const placeholder = document.getElementById('thumbnail-placeholder');
        const previewContainer = document.getElementById('thumbnail-preview-container');
        const previewImage = document.getElementById('thumbnail-preview-image');
        const changeBtn = document.getElementById('thumbnail-change-btn');

        thumbInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImage.src = event.target.result;
                    placeholder.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        changeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            thumbInput.click();
        });
        
        // Drag & Drop for Thumbnail
        dropzone.addEventListener('click', () => thumbInput.click());
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });
        dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
            if (e.dataTransfer.files[0]) {
                thumbInput.files = e.dataTransfer.files;
                thumbInput.dispatchEvent(new Event('change'));
            }
        });
        
        // Drag & Drop for ZIP
        zipDropzone.addEventListener('click', () => zipInput.click());
        zipDropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            zipDropzone.classList.add('dragover');
        });
        zipDropzone.addEventListener('dragleave', () => zipDropzone.classList.remove('dragover'));
        zipDropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            zipDropzone.classList.remove('dragover');
            if (e.dataTransfer.files[0]) {
                zipInput.files = e.dataTransfer.files;
                zipInput.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>