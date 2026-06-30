<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - SIMPEG MTs</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="font-sans antialiased text-slate-800 dark:text-slate-200 m-0 bg-slate-50 dark:bg-slate-950">
    <!-- Main Full Screen Container -->
    <main class="min-h-screen w-full flex bg-slate-50 dark:bg-slate-950 overflow-hidden">
        
        <!-- Left Column: Image Area -->
        <section class="hidden md:flex md:w-1/2 h-screen relative flex-col items-center justify-center p-12 text-white">
            <!-- Background Image & Overlay -->
            <img src="{{ asset('assets/images/GambarLogin.jpeg') }}" class="absolute inset-0 w-full h-full object-cover z-0" alt="Background Image">
            <div class="absolute inset-0 bg-slate-900/50 z-10"></div>

            <!-- Top Content -->
            <div class="absolute top-10 left-10 z-20 flex items-center gap-3">
                <img src="{{ asset('assets/images/logo sekolah.jpeg') }}" class="h-10 w-auto rounded-lg shadow-sm" alt="Logo School">
                <span class="font-bold tracking-wider text-sm uppercase text-white">SIMPEG <span class="text-blue-400">MTSS Jidris Assalam</span></span>
            </div>

            <!-- Centered Minimalist Glassmorphism Box -->
            <div class="relative z-20 bg-slate-950/40 backdrop-blur-md border border-white/10 shadow-2xl rounded-2xl p-8 max-w-sm text-center">
                <h3 class="text-lg md:text-xl font-bold tracking-tight text-white mb-3">Mewujudkan Integritas & Kinerja Madrasah Unggulan</h3>
                <p class="text-xs md:text-sm text-slate-200/90 leading-relaxed font-light">Selamat datang di Portal SIMPEG MTSS Jidris Assalam. Mari bersama tingkatkan kualitas mutu pendidikan melalui monitoring kinerja guru yang transparan, akuntabel, dan terintegrasi.</p>
            </div>
        </section>

        <!-- Right Column: Form Area -->
        <section class="w-full md:w-1/2 h-screen flex flex-col justify-center items-center p-8 md:p-16 bg-white dark:bg-slate-900">
            <div class="w-full max-w-md flex flex-col">
                <div class="mb-8 flex flex-col items-center">
                    <!-- School Logo -->
                    <img src="{{ asset('assets/images/logo sekolah.jpeg') }}" class="h-16 w-auto object-contain mb-6 rounded-xl shadow-sm border border-slate-100/50 dark:border-slate-800" alt="Logo School">
                    
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight text-center">Masuk ke akun</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 font-medium text-center">Gunakan email dan password yang sudah terdaftar.</p>
                </div>

                <x-auth-session-status class="mb-5" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Field -->
                    <div class="space-y-1.5">
                        <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            class="block w-full py-3 px-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-sm shadow-sm transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                            required
                            autofocus
                            autocomplete="username"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-500" />
                    </div>

                    <!-- Password Field -->
                    <div x-data="{ showPassword: false }" class="space-y-1.5">
                        <label for="password" class="text-sm font-semibold text-slate-700 dark:text-slate-300">Password</label>
                        <div class="relative mt-1">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="Enter your password"
                                class="block w-full py-3 pl-4 pr-11 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-sm shadow-sm transition placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-blue-600 transition-colors duration-150 focus:outline-none"
                                @click="showPassword = !showPassword"
                            >
                                <!-- Eye Icon (when hidden) -->
                                <svg x-show="!showPassword" class="h-5 w-5 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Eye Off Icon (when visible) -->
                                <svg x-show="showPassword" x-cloak class="h-5 w-5 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-500" />
                    </div>

                    <!-- Remember & Forgot Options -->
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <label for="remember_me" class="inline-flex items-center gap-2 font-medium text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-offset-0 transition cursor-pointer"
                            >
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-white font-semibold shadow-lg shadow-blue-600/20 hover:shadow-blue-600/30 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500/50 cursor-pointer mt-4">
                        Login
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>

</html>
