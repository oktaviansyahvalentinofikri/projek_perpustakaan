<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .glass { 
            backdrop-filter: blur(20px); 
            background: rgba(255,255,255,0.85);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all .3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        .btn-primary:hover { 
            transform: translateY(-3px) scale(1.02); 
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }
        .btn-primary:active { transform: scale(.98); }

        .btn-outline {
            transition: all .25s ease;
            border: 2px solid;
        }
        .btn-outline:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
        }
        .btn-outline:active { transform: scale(.95); }

        .book-card {
            transition: all .3s ease;
            cursor: pointer;
            transform-style: preserve-3d;
        }
        .book-card:hover {
            transform: translateY(-10px) rotateY(5deg);
            box-shadow: 0 25px 50px rgba(0,0,0,.2);
        }
        
        .hero-image {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen overflow-x-hidden">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50">
    <div class="glass border-b border-white/40">
        <div class="max-w-7xl mx-auto px-10 h-20 flex items-center justify-between">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 text-white shadow-lg relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent"></div>
                    <svg class="w-6 h-6 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-2xl font-extrabold gradient-text">
                    Pusaka Verse
                </span>
            </div>

            <!-- MENU -->
            <ul class="hidden md:flex gap-10 font-semibold">
                <li><a href="{{ route('landing') }}" class="text-purple-700 hover:text-purple-900 transition">Home</a></li>
                <li><a href="{{ route('about') }}" class="text-slate-600 hover:text-purple-600 transition">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-slate-600 hover:text-purple-600 transition">Contact</a></li>
            </ul>

            <!-- ACTION -->
            <div class="flex items-center gap-4">

                {{-- GUEST --}}
                @guest
                    <a href="{{ route('login') }}"
                       class="btn-outline px-6 py-2.5 rounded-2xl border-purple-600 text-purple-600 font-bold hover:bg-purple-50">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn-primary text-white px-6 py-2.5 rounded-2xl font-bold">
                        Register
                    </a>
                @endguest

                {{-- AUTH --}}
                @auth
                    <a href="{{ optional(auth()->user())->role === 'admin'
                                ? route('dashboard.admin')
                                : route('dashboard.user') }}"
                       class="btn-primary text-white px-6 py-2.5 rounded-2xl shadow-lg">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="btn-outline px-6 py-2.5 rounded-2xl border border-red-500 text-red-500 font-semibold">
                            Logout
                        </button>
                    </form>
                @endauth

            </div>

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="pt-40 pb-28">
    <div class="max-w-7xl mx-auto px-10 grid md:grid-cols-2 gap-20 items-center">

        <div>
            <span class="inline-flex items-center gap-2 mb-6 px-5 py-2 rounded-full bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-700 text-sm font-bold shadow-md">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                Perpustakaan Digital Generasi Baru
            </span>

            <h1 class="text-6xl font-extrabold leading-tight text-slate-900 mb-6">
                Jelajahi Dunia<br>
                <span class="gradient-text">
                    Pusaka Verse
                </span>
            </h1>

            <p class="text-slate-600 text-lg mb-10 max-w-xl leading-relaxed">
                Akses ribuan koleksi buku digital berkualitas dengan pengalaman membaca modern dan interaktif.
            </p>

            <a href="#koleksi"
               class="btn-primary text-white px-10 py-4 rounded-2xl font-bold text-lg shadow-xl inline-flex items-center gap-2">
                Jelajahi Koleksi
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>

        <div class="relative flex justify-center">
            <div class="absolute -top-12 -right-12 w-[320px] h-[320px] bg-purple-300 rounded-full blur-3xl opacity-40"></div>
            <div class="absolute -bottom-12 -left-12 w-[280px] h-[280px] bg-indigo-300 rounded-full blur-3xl opacity-40"></div>
            <img src="{{ asset('images/hore2.png') }}"
                 class="hero-image relative w-full max-w-md drop-shadow-2xl">
        </div>

    </div>
</section>

<!-- KOLEKSI -->
<section id="koleksi" class="py-28 bg-gradient-to-b from-white via-purple-50 to-indigo-50">
    <div class="max-w-7xl mx-auto px-10">

        <div class="text-center mb-16">
            <h2 class="text-5xl font-bold gradient-text mb-4">
                Koleksi Buku Digital
            </h2>
            <p class="text-slate-600 text-lg">
                Jelajahi berbagai koleksi buku digital kami
            </p>
        </div>

        @php
            $books = [
                ['img'=>'buku13.jpeg','title'=>'Laskar Pelangi','author'=>'Andrea Hirata'],
                ['img'=>'buku12.jpeg','title'=>'Negeri 5 Menara','author'=>'Ahmad Fuadi'],
                ['img'=>'buku14.jpeg','title'=>'Perahu Kertas','author'=>'Dee Lestari'],
                ['img'=>'buku9.jpg','title'=>'Sang Pemimpi','author'=>'Andrea Hirata'],
                ['img'=>'buku6.jpg','title'=>'Ayat-Ayat Cinta','author'=>'Habiburrahman El Shirazy'],
            ];
        @endphp

        <div class="flex gap-6 overflow-x-auto pb-6">
            @foreach ($books as $book)
                <div class="book-card min-w-[240px] bg-white rounded-2xl p-5 shadow-lg">
                    <img src="{{ asset('images/'.$book['img']) }}"
                         class="rounded-xl mb-4 h-72 w-full object-cover shadow-md">
                    <h3 class="font-bold text-slate-800 leading-tight mb-1">
                        {{ $book['title'] }}
                    </h3>
                    <p class="text-sm text-slate-500">
                        {{ $book['author'] }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-14 text-center">
            <a href="{{ route('books.index') }}"
               class="inline-flex items-center gap-2 btn-primary text-white px-10 py-4 rounded-2xl font-bold text-lg shadow-xl">
                Lihat Semua Koleksi
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>

    </div>
</section>

<footer class="bg-gradient-to-r from-indigo-900 to-purple-900 text-slate-300 py-12">
    <div class="max-w-7xl mx-auto px-10 text-center">
        <div class="mb-4">
            <div class="inline-flex items-center gap-2 text-white font-bold text-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Pusaka Verse
            </div>
        </div>
        <p class="text-sm">© 2026 Pusaka Verse. All rights reserved.</p>
    </div>
</footer>

<script>
    lucide.createIcons();
</script>

</body>
</html>
