<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Pusaka Verse</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { 
            font-family: 'Inter', sans-serif;
            perspective: 1500px;
        }
        
        .glass { 
            backdrop-filter: blur(20px); 
            background: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
        }
        
        .register-card {
            transform-style: preserve-3d;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotateX(0deg); }
            50% { transform: translateY(-20px) rotateX(2deg); }
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.6;
            animation: morph 8s ease-in-out infinite;
        }
        
        @keyframes morph {
            0%, 100% { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            50% { border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%; }
        }
        
        .input-3d {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }
        
        .input-3d:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.2);
        }
        
        .logo-3d {
            transform-style: preserve-3d;
            animation: rotate3d 10s linear infinite;
        }
        
        @keyframes rotate3d {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-pink-500 via-purple-600 to-indigo-600 min-h-screen flex items-center justify-center overflow-hidden relative">

    <!-- Floating Shapes Background -->
    <div class="floating-shape" style="width: 400px; height: 400px; background: rgba(255,255,255,0.1); top: -100px; right: -100px;"></div>
    <div class="floating-shape" style="width: 300px; height: 300px; background: rgba(255,255,255,0.1); bottom: -50px; left: -50px; animation-delay: 2s;"></div>
    <div class="floating-shape" style="width: 250px; height: 250px; background: rgba(255,255,255,0.1); top: 40%; right: 10%; animation-delay: 4s;"></div>

    <div class="register-card glass border border-white/40 p-10 rounded-3xl shadow-2xl w-full max-w-md relative z-10">

        <!-- LOGO -->
        <div class="text-center mb-8">
            <div class="logo-3d w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-pink-500 via-purple-600 to-indigo-600 rounded-3xl flex items-center justify-center shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent"></div>
                <svg class="w-12 h-12 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>

            <h2 class="text-4xl font-extrabold text-slate-900 mb-2">
                <span class="bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
                    Pusaka Verse
                </span>
            </h2>

            <p class="text-sm text-slate-600 mt-2">
                Buat akun baru untuk mengakses perpustakaan
            </p>
        </div>


        <!-- ERROR VALIDASI -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-5">
                <strong class="block mb-1">Terjadi kesalahan:</strong>
                <ul class="list-disc ml-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- FORM REGISTER -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">

            @csrf

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold mb-2 text-slate-700 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Masukkan nama lengkap"
                    class="input-3d w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
            </div>


            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-semibold mb-2 text-slate-700 flex items-center gap-2">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Masukkan email"
                    class="input-3d w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
            </div>


            <!-- PASSWORD -->
            <div>
                <label class="block text-sm font-semibold mb-2 text-slate-700 flex items-center gap-2">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Minimal 6 karakter"
                    class="input-3d w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
            </div>


            <!-- KONFIRMASI PASSWORD -->
            <div>
                <label class="block text-sm font-semibold mb-2 text-slate-700 flex items-center gap-2">
                    <i data-lucide="lock-keyhole" class="w-4 h-4"></i>
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Ulangi password"
                    class="input-3d w-full border-2 border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition"
                >
            </div>


            <!-- BUTTON -->
            <button
                type="submit"
                class="w-full btn-primary text-white py-4 rounded-xl font-bold text-lg shadow-md transition-all duration-300 hover:scale-105"
            >
                Buat Akun
            </button>

        </form>


        <!-- LINK LOGIN -->
        <p class="text-sm text-center mt-8 text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}"
               class="text-purple-600 font-bold hover:underline">
                Login disini
            </a>
        </p>

    </div>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>
