<?php
// Mulai session untuk menampilkan pesan error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-full bg-gray-50">
    <div class="flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Ganti 'logo.svg' dengan logo Anda -->
            <img class="mx-auto h-12 w-auto" src="assets/galeri.png" alt="Logo Perusahaan">
            <h2 class="mt-6 text-center text-3xl font-bold tracking-tight text-gray-900">
                Admin Panel Login
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Masuk untuk mengelola karya
            </p>
        </div>

        <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md p-3">
            <div class="bg-white py-8 px-4 shadow-xl rounded-lg sm:px-10">
                
                <!-- Tampilkan pesan error jika login gagal -->
                <?php
                if (isset($_GET['error']) && $_GET['error'] == '1') {
                    echo '
                    <div class="mb-4 rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Login Gagal</h3>
                                <p class="text-sm text-red-700 mt-1">Username atau password yang Anda masukkan salah.</p>
                            </div>
                        </div>
                    </div>
                    ';
                }
                ?>

                <form class="space-y-6" action="./config/proses_login.php" method="POST">
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Email</label>
                        <div class="mt-1">
                            <input id="username" name="email" type="email" autocomplete="username" required
                                class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-3 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm" placeholder="Masukan email kamu">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="block w-full appearance-none rounded-md border border-gray-300 px-3 py-3 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm" placeholder="Masukan password">
                        </div>
                    </div>

                    <div>
                        <button type="submit"
                            class="flex w-full justify-center rounded-md border border-transparent bg-indigo-600 py-3 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors duration-200">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
