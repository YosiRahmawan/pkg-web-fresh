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

<body class="font-sans antialiased bg-white text-slate-800 m-0 p-0 min-h-screen overflow-x-hidden">
    <main class="w-full h-screen min-h-screen m-0 p-0 overflow-hidden flex flex-col md:flex-row bg-white">
        <!-- Left Side: Visual Area with Padding & Rounded Shape -->
        <section class="w-full md:w-1/2 h-[380px] md:h-full p-4 md:p-6 bg-white flex flex-col">
            <div class="relative w-full h-full rounded-3xl overflow-hidden flex flex-col justify-between p-8 lg:p-12 shadow-sm">
                <!-- Background Image -->
                <img src="{{ asset('assets/images/GambarLogin.jpeg') }}" class="absolute inset-0 w-full h-full object-cover object-center" alt="Background Image">
                
                <!-- Dark Navy Overlay -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#0c1524]/90 via-[#0f1e36]/80 to-[#102a45]/85 mix-blend-multiply"></div>
                <!-- Cyan/Teal Accent Overlay -->
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,rgba(20,184,166,0.35),transparent_60%)]"></div>

                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div>
                        <!-- Tagline badge -->
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/95 backdrop-blur-md border border-white/15 shadow-sm tracking-wide self-start">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                            Sistem Penilaian Kinerja Guru
                        </div>
                    </div>
                    
                    <div class="mt-auto">
                        <h1 class="text-2xl lg:text-3xl font-extrabold leading-tight tracking-tight text-white">
                            SIMPEG MTSS <br class="hidden lg:inline" />JIDRIS ASSALAM
                        </h1>
                        <p class="mt-3 text-xs lg:text-sm leading-relaxed text-slate-300 font-light">
                            Portal terpadu untuk pengelolaan data guru, evidence, monitoring, dan penilaian kinerja madrasah.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Right Side: Form Area (Centered & Touching Edges) -->
        <section class="w-full md:w-1/2 h-full bg-white flex flex-col justify-center items-center px-8 md:px-20 overflow-y-auto">
            <div class="w-full max-w-md my-auto text-slate-800 py-8">
                <div class="mb-8 flex flex-col items-center md:items-start">
                    <!-- School Logo -->
                    <img src="{{ asset('assets/images/logo sekolah.jpeg') }}" class="h-20 w-auto object-contain mb-4 rounded-xl shadow-sm border border-slate-100/50" alt="Logo School">
                    
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke akun</h2>
                    <p class="mt-1.5 text-sm text-slate-500 font-medium">Gunakan email dan password yang sudah terdaftar.</p>
                </div>

                <x-auth-session-status class="mb-5" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Field -->
                    <div class="space-y-1.5">
                        <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="mangOci@mail.com"
                            class="block w-full py-3 px-4 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                            required
                            autofocus
                            autocomplete="username"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-500" />
                    </div>

                    <!-- Password Field -->
                    <div x-data="{ showPassword: false }" class="space-y-1.5">
                        <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
                        <div class="relative mt-1">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                placeholder="••••••••"
                                class="block w-full py-3 pl-4 pr-11 rounded-xl border border-slate-200 bg-slate-50/20 text-slate-800 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 focus:bg-white focus:outline-none"
                                required
                                autocomplete="current-password"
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

                    <!-- Remember & Forgot Options -->
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <label for="remember_me" class="inline-flex items-center gap-2 font-medium text-slate-600 cursor-pointer">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 text-teal-600 shadow-sm focus:ring-teal-500 focus:ring-offset-0 transition cursor-pointer"
                            >
                            Ingat saya
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-semibold text-teal-600 hover:text-teal-800 transition-colors">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl text-white font-semibold shadow-lg shadow-teal-600/15 hover:shadow-teal-600/25 bg-gradient-to-r from-blue-800 to-teal-500 hover:from-blue-900 hover:to-teal-600 active:scale-[0.98] transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-teal-500/50 cursor-pointer">
                        Login
                    </button>
                </form>
            </div>
        </section>
    </main>
</body>

</html>
