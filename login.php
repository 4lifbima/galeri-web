<?php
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
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
        }
        @keyframes float-reverse {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(-3deg); }
        }
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.4; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.05); }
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
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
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
            box-shadow: 0 15px 40px -10px rgba(79, 70, 229, 0.5);
            transform: translateY(-2px);
        }
        
        /* Input Focus */
        .input-modern:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1), 0 8px 25px -8px rgba(79, 70, 229, 0.2);
        }
        
        /* Logo Float */
        .logo-float {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="h-full bg-gradient-to-br from-indigo-900 via-purple-900 to-indigo-800 overflow-hidden relative">
    <!-- Animated Background Shapes -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-indigo-500/30 to-purple-500/30 rounded-full blur-3xl float-animation"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-tr from-blue-500/30 to-indigo-500/30 rounded-full blur-3xl float-animation-reverse"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-indigo-500/20 to-purple-500/20 rounded-full blur-3xl pulse-glow"></div>
        
        <!-- Grid Pattern -->
        <div class="absolute inset-0" style="background-image: radial-gradient(circle, rgba(255, 255, 255, 0.03) 1px, transparent 1px); background-size: 2rem 2rem;"></div>
        
        <!-- Floating Shapes -->
        <div class="absolute top-20 left-20 w-20 h-20 border border-white/10 rounded-2xl float-animation" style="animation-delay: 0.5s;"></div>
        <div class="absolute bottom-32 right-32 w-32 h-32 border border-white/10 rounded-full float-animation-reverse" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/3 right-20 w-16 h-16 bg-gradient-to-r from-indigo-500/20 to-purple-500/20 rounded-xl float-animation" style="animation-delay: 1.5s;"></div>
    </div>

    <div class="relative flex min-h-full flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- Logo with glow effect -->
            <div class="relative flex justify-center logo-float">
                <div class="absolute inset-0 flex justify-center items-center">
                    <div class="w-20 h-20 bg-indigo-500/30 rounded-full blur-xl"></div>
                </div>
                <img class="relative mx-auto h-14 w-auto drop-shadow-2xl" src="assets/galeri.png" alt="Logo Perusahaan">
            </div>
            <h2 class="mt-8 text-center text-3xl font-extrabold tracking-tight text-white">
                Admin Panel Login
            </h2>
            <p class="mt-3 text-center text-base text-indigo-200">
                Masuk untuk mengelola karya
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md px-4">
            <div class="glass-card py-10 px-6 shadow-2xl rounded-3xl sm:px-12">
                
                <?php
                if (isset($_GET['error']) && $_GET['error'] == '1') {
                    echo '
                    <div class="mb-6 rounded-2xl bg-gradient-to-r from-red-50 to-red-100 p-4 border border-red-200/50">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center w-10 h-10 rounded-full bg-red-100">
                                    <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-bold text-red-800">Login Gagal</h3>
                                <p class="text-sm text-red-600 mt-1">Username atau password yang Anda masukkan salah.</p>
                            </div>
                        </div>
                    </div>
                    ';
                }
                ?>

                <form class="space-y-6" action="./config/proses_login.php" method="POST">
                    <div>
                        <label for="username" class="block text-sm font-semibold text-gray-700">Email</label>
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input id="username" name="email" type="email" autocomplete="username" required
                                class="input-modern block w-full appearance-none rounded-xl border-0 bg-gray-50/50 pl-12 pr-4 py-4 text-gray-900 ring-1 ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all duration-300 sm:text-sm" 
                                placeholder="Masukan email kamu">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                        <div class="mt-2 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="input-modern block w-full appearance-none rounded-xl border-0 bg-gray-50/50 pl-12 pr-4 py-4 text-gray-900 ring-1 ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all duration-300 sm:text-sm" 
                                placeholder="Masukan password">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="btn-glow flex w-full justify-center items-center rounded-xl border border-transparent bg-gradient-to-r from-indigo-600 to-indigo-700 py-4 px-4 text-base font-semibold text-white shadow-xl shadow-indigo-500/30 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Masuk
                        </button>
                    </div>
                </form>
                
                <!-- Back to Gallery Link -->
                <div class="mt-8 text-center">
                    <a href="./" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Galeri
                    </a>
                </div>
            </div>
            
            <!-- Footer Text -->
            <p class="mt-8 text-center text-sm text-indigo-300/60">
                &copy; 2025 Galeri Karya. Semua hak cipta dilindungi.
            </p>
        </div>
    </div>
</body>
</html>
