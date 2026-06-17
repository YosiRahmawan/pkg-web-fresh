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
</head>

<body class="font-sans antialiased">
    <main
        class="relative min-h-screen bg-cover bg-center"
        style="background-image: url('{{ asset('images/login-school-bg.png') }}');"
    >
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/60 via-slate-900/50 to-blue-950/55"></div>

        <div class="relative flex min-h-screen items-stretch">
            <section class="hidden flex-1 items-end p-10 lg:flex">
                <div class="max-w-xl pb-6 text-white">
                    <div class="mb-5 inline-flex items-center rounded-xl bg-white/[.08] px-4 py-2 text-sm font-semibold backdrop-blur-md ring-1 ring-white/[.12]">
                        Sistem Penilaian Kinerja Guru
                    </div>
                    <h1 class="text-4xl font-bold leading-tight">SIMPEG MTSS JIDRIS ASSALAM</h1>
                    <p class="mt-4 text-lg leading-8 text-slate-100">
                        Portal terpadu untuk pengelolaan data guru, evidence, monitoring, dan penilaian kinerja madrasah.
                    </p>
                </div>
            </section>

            <section class="flex w-full items-center justify-center px-5 py-8 lg:w-[480px] lg:px-10" style="background: rgba(248,250,252,0.88); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);">
                <div class="w-full max-w-md rounded-2xl border border-white/30 bg-white/80 p-7 shadow-xl backdrop-blur-sm lg:border-white/20 lg:bg-white/60 lg:shadow-2xl">
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-slate-900">Masuk ke akun</h2>
                        <p class="mt-2 text-sm text-slate-500">Gunakan email dan password yang sudah terdaftar.</p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="form-label">Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control"
                                required
                                autofocus
                                autocomplete="username"
                            >
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div x-data="{ showPassword: false }">
                            <label for="password" class="form-label">Password</label>
                            <div class="relative mt-1">
                                <input
                                    id="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    name="password"
                                    class="form-control pr-10"
                                    required
                                    autocomplete="current-password"
                                >
                                <button
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-cyan-600 transition duration-150 focus:outline-none"
                                    @click="showPassword = !showPassword"
                                >
                                    <!-- Eye Icon (when hidden) -->
                                    <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <!-- Eye Off Icon (when visible) -->
                                    <svg x-show="showPassword" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88L3 3m12 12l6 6" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <label for="remember_me" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-slate-300 text-cyan-600 shadow-sm focus:ring-cyan-500"
                                >
                                Ingat saya
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-bold text-cyan-700 hover:text-cyan-900">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn-primary w-full py-3">
                            Login
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </main>
</body>

</html>
