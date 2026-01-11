<?php
// Mulai session untuk menampilkan pesan error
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
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-white/95 backdrop-blur-sm shadow-sm sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 justify-between">
                <div class="flex">
                    <div class="flex flex-shrink-0 items-center gap-2">
                        <img class="block h-6 w-auto" src="../assets/galeri.png" alt="Logo Perusahaan">
                        <p class="font-bold">Galeri Karya</p>
                    </div>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-8">
                    <a href="../" class="inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                        Galeri
                    </a>
                    <a href="./" class="inline-flex items-center border-b-2 border-indigo-500 px-1 pt-1 text-sm font-medium text-gray-900">
                        Upload Karya
                    </a>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:items-center">
                    <a href="./" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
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
                <a href="../" class="block border-l-4 border-transparent py-2 pl-3 pr-4 text-base font-medium text-gray-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700">Galeri</a>
                <a href="." class="block border-l-4 border-indigo-500 bg-indigo-50 py-2 pl-3 pr-4 text-base font-medium text-indigo-700">Upload Karya</a>
            </div>
            <div class="border-t border-gray-200 pt-4 pb-3">
                <a href="./" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 mx-4 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700">Kirim Proyek</a>
            </div>
        </div>
    </nav>

    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="space-y-6">
            <div class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Upload Karya Website Anda</h1>
                <p class="mt-3 text-lg text-gray-600">
                    Karya akan ditinjau oleh Admin sebelum dipublikasikan.
                </p>
            </div>

            <?php
            if (isset($_SESSION['upload_error'])) {
                echo '
                <div class="rounded-md bg-red-50 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Upload Gagal</h3>
                            <p class="text-sm text-red-700 mt-1">' . htmlspecialchars($_SESSION['upload_error']) . '</p>
                        </div>
                    </div>
                </div>
                ';
                unset($_SESSION['upload_error']);
            }
            ?>

            <form action="../config/proses_upload.php" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-10 shadow-xl rounded-lg space-y-8">
                
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                    <div>
                        <label for="nama_pengirim" class="block text-sm font-medium text-gray-700">Nama Anda</label>
                        <div class="mt-1">
                            <input type="text" name="nama_pengirim" id="nama_pengirim" required
                                class="block w-full rounded-lg border-gray-100 p-3 text-base placeholder-gray-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-300">
                        </div>
                    </div>
                    <div>
                        <label for="judul_karya" class="block text-sm font-medium text-gray-700">Judul Karya</label>
                        <div class="mt-1">
                            <input type="text" name="judul_karya" id="judul_karya" required
                                class="block w-full rounded-lg border-gray-300 p-3 text-base placeholder-gray-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-300">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi Singkat (Opsional)</label>
                    <div class="mt-1">
                        <textarea id="deskripsi" name="deskripsi" rows="4" 
                            class="block w-full rounded-lg border-gray-300 p-3 text-base placeholder-gray-400 shadow-sm focus:border-indigo-600 focus:ring-2 focus:ring-indigo-300" 
                            placeholder="Jelaskan tentang teknologi yang Anda gunakan..."></textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Screenshot / Thumbnail (.jpg, .png)</label>
                    <p class="text-xs text-gray-500">Wajib. Ini akan menjadi sampul di galeri. (Maks 2MB)</p>
                    
                    <div id="thumbnail-dropzone" class="mt-2 flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 pt-5 pb-6 transition-all duration-300">
                        
                        <div class="space-y-1 text-center" id="thumbnail-placeholder">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="thumbnail" class="relative cursor-pointer rounded-md bg-white font-medium text-indigo-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:text-indigo-500">
                                    <span>Upload file gambar</span>
                                    <input id="thumbnail" name="thumbnail" type="file" class="sr-only" required accept="image/png, image/jpeg, image/gif">
                                </label>
                                <p class="pl-1">atau tarik dan lepas</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                        </div>

                        <div id="thumbnail-preview-container" class="hidden w-full text-center">
                            <img id="thumbnail-preview-image" src="" alt="Thumbnail Preview" class="mx-auto max-h-48 w-auto object-contain rounded-md shadow-sm">
                            <button type="button" id="thumbnail-change-btn" class="mt-3 text-sm font-medium text-indigo-600 hover:text-indigo-500 focus:outline-none">
                                Ganti gambar
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">File Proyek (.zip, .rar)</label>
                    <p class="text-xs text-gray-500">Wajib. Ini adalah file kode sumber Anda. (Maks 10MB)</p>
                    <div class="mt-2 flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 pt-5 pb-6">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9 13.5l3 3m0 0l3-3m-3 3v-6m1.06-4.19l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="file_zip" class="relative cursor-pointer rounded-md bg-white font-medium text-indigo-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:text-indigo-500">
                                    <span>Upload file arsip</span>
                                    <input id="file_zip" name="file_zip" type="file" class="sr-only" required accept=".zip,.rar">
                                </label>
                                <p class="pl-1">atau tarik dan lepas</p>
                            </div>
                            <p class="text-xs text-gray-500" id="zip-filename">ZIP, RAR hingga 10MB</p>
                        </div>
                    </div>
                </div>

                <div class="pt-5">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-lg text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-200">
                        Kirim Karya
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-white border-t border-gray-200 mt-16">
        <div class="mx-auto max-w-7xl py-12 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-base text-gray-400">&copy; 2025 Galeri Karya. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        // --- Skrip Hamburger Menu ---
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

        // --- Skrip untuk menampilkan nama file ZIP ---
        const zipInput = document.getElementById('file_zip');
        const zipLabel = document.getElementById('zip-filename');
        zipInput.addEventListener('change', (e) => {
            zipLabel.textContent = e.target.files[0] ? e.target.files[0].name : 'ZIP, RAR hingga 10MB';
        });

        
        // --- SCRIPT BARU: Preview Thumbnail ---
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
                    // 1. Set gambar preview
                    previewImage.src = event.target.result;
                    
                    // 2. Sembunyikan placeholder
                    placeholder.classList.add('hidden');
                    
                    // 3. Tampilkan kontainer preview
                    previewContainer.classList.remove('hidden');
                    
                    // 4. (Opsional) Ubah padding dropzone agar pas
                    dropzone.classList.remove('px-6', 'pt-5', 'pb-6');
                    dropzone.classList.add('p-4'); // Padding lebih kecil
                };
                // Baca file sebagai URL
                reader.readAsDataURL(file);
            }
        });

        // Fungsikan tombol "Ganti gambar"
        changeBtn.addEventListener('click', (e) => {
            e.preventDefault(); // Hentikan aksi default jika di dalam form
            thumbInput.click(); // Memicu klik pada input file yang tersembunyi
        });
    </script>

</body>
</html>