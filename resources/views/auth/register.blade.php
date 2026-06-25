<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar - SIMPEG MTs</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        
        .mesh-gradient {
            background-color: #0c1524;
            background-image: 
                radial-gradient(at 0% 0%, rgba(13, 27, 42, 0.95) 0px, transparent 55%),
                radial-gradient(at 100% 0%, rgba(26, 54, 93, 0.9) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(10, 37, 64, 0.85) 0px, transparent 60%),
                radial-gradient(at 100% 100%, rgba(13, 148, 136, 0.8) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(0, 128, 128, 0.25) 0px, transparent 50%);
            position: relative;
        }
        .mesh-gradient::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(10, 17, 30, 0.15) 0%, rgba(10, 17, 30, 0.45) 100%);
            z-index: 1;
        }
        .mesh-content {
            position: relative;
            z-index: 2;
        }
    </style>
</head>

<body class="font-sans antialiased bg-white text-slate-800 min-h-screen relative overflow-x-hidden">
    <main class="relative w-full min-h-screen flex flex-col md:flex-row z-10">
        <!-- Left Side: Visual Area -->
        <section class="w-full md:w-1/2 min-h-[360px] md:h-screen p-10 lg:p-16 text-white mesh-gradient flex flex-col justify-between overflow-hidden">
            <div class="mesh-content flex flex-col h-full justify-between">
                <div>
                    <!-- Tagline badge -->
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/95 backdrop-blur-md border border-white/15 shadow-sm tracking-wide self-start">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                        Sistem Penilaian Kinerja Guru
                    </div>
                </div>
                
                <div class="mt-auto">
                    <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight tracking-tight text-white">
                        SIMPEG MTSS <br class="hidden lg:inline" />JIDRIS ASSALAM
                    </h1>
                    <p class="mt-4 text-sm lg:text-base leading-relaxed text-slate-300 font-light">
                        Daftarkan diri Anda untuk mengakses fitur penilaian kinerja, monitoring data, dan pengelolaan administrasi guru secara digital.
                    </p>
                </div>
            </div>
        </section>

        <!-- Right Side: Form Area -->
        <section class="w-full md:w-1/2 min-h-screen md:h-screen p-8 sm:p-12 lg:p-16 bg-white flex flex-col justify-center items-center">
            <div class="w-full max-w-md mx-auto text-slate-800">
                <div class="mb-6">
                    <!-- Mobile tagline indicator -->
                    <div class="md:hidden mb-4 inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700 border border-teal-100">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></span>
                        Sistem Penilaian Kinerja Guru
                    </div>
                    
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Buat Akun Baru</h2>
                    <p class="mt-2 text-sm text-slate-500 font-medium">Silakan lengkapi data di bawah ini untuk mendaftar ke sistem.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name Field -->
                    <div class="space-y-1.5">
                        <label for="name" class="text-sm font-semibold text-slate-700">Nama Lengkap</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama Lengkap Anda"
                            class="block w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                            required
                            autofocus
                            autocomplete="name"
                        >
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-red-500" />
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-1.5">
                        <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="mangOci@mail.com"
                            class="block w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                            required
                            autocomplete="username"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-500" />
                    </div>

                    <div x-data="{ showPassword: false, showConfirmPassword: false }" class="space-y-4">
                        <!-- Password Field -->
                        <div class="space-y-1.5">
                            <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
                            <div class="relative mt-1">
                                <input
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    placeholder="••••••••"
                                    class="block w-full py-2.5 pl-4 pr-11 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                                    required
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-teal-600 transition-colors duration-150 focus:outline-none"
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

                        <!-- Confirm Password Field -->
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                            <div class="relative mt-1">
                                <input
                                    id="password_confirmation"
                                    :type="showConfirmPassword ? 'text' : 'password'"
                                    name="password_confirmation"
                                    placeholder="••••••••"
                                    class="block w-full py-2.5 pl-4 pr-11 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                                    required
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-teal-600 transition-colors duration-150 focus:outline-none"
                                    @click="showConfirmPassword = !showConfirmPassword"
                                >
                                    <!-- Eye Icon (when hidden) -->
                                    <svg x-show="!showConfirmPassword" class="h-5 w-5 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <!-- Eye Off Icon (when visible) -->
                                    <svg x-show="showConfirmPassword" x-cloak class="h-5 w-5 transition duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-500" />
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full mt-4 py-3.5 px-4 rounded-xl text-white font-semibold shadow-lg shadow-teal-600/15 hover:shadow-teal-600/25 bg-gradient-to-r from-blue-800 to-teal-500 hover:from-blue-900 hover:to-teal-600 active:scale-[0.98] transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-teal-500/50 cursor-pointer">
                        Daftar
                    </button>
                </form>

                <!-- Navigation Login -->
                <div class="mt-6 text-center text-sm border-t border-slate-100 pt-4">
                    <span class="text-slate-500">Sudah memiliki akun?</span>
                    <a href="{{ route('login') }}" class="ml-1 font-semibold text-teal-600 hover:text-teal-800 transition-colors">
                        Masuk ke akun
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
