<!DOCTYPE html>
<html lang="en" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In - Tarlac Province</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'float-medium': 'floatMedium 10s ease-in-out infinite',
                        'progress-bar': 'progressBar 2s linear infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        floatMedium: {
                            '0%, 100%': { transform: 'translateY(0) scale(1)' },
                            '50%': { transform: 'translateY(-20px) scale(1.05)' },
                        },
                        progressBar: {
                            '0%': { transform: 'translateX(-100%)' },
                            '100%': { transform: 'translateX(100%)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .animate-float {
            animation: float var(--duration, 4s) ease-in-out infinite;
            animation-delay: var(--delay, 0s);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(calc(var(--float-y, 12px) * -1)); }
        }
        .accent-glow {
            background: radial-gradient(45% 45% at 20% 25%, #10b98133 0%, transparent 60%), 
                        radial-gradient(35% 35% at 80% 75%, #10b98126 0%, transparent 70%);
        }
    </style>
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }

        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            localStorage.setItem('darkMode', html.classList.contains('dark'));
        }
    </script>
</head>
<body class="font-sans antialiased">
    <main class="min-h-dvh flex items-center justify-center p-4 sm:p-6 md:p-8 relative overflow-hidden bg-zinc-950"
          style="background-image: url('{{ asset('tarlac_capitol.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
        
        <!-- Dark overlay for better readability with accent glow -->
        <div class="absolute inset-0 bg-gradient-to-br from-black/55 via-black/65 to-black/55"></div>
        <div class="absolute inset-0 accent-glow"></div>

        <!-- Floating background icons -->
        <div class="absolute inset-0 pointer-events-none z-0">
            <!-- File Icon 1 -->
            <div class="absolute top-20 left-10 w-12 h-12 opacity-10 dark:opacity-5 animate-float" style="--duration: 6s; --float-y: 15px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
            </div>
            <!-- Shield Icon -->
            <div class="absolute top-32 right-16 w-10 h-10 opacity-10 dark:opacity-5 animate-float" style="--duration: 5s; --delay: 0.4s; --float-y: 12px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <!-- Building Icon -->
            <div class="absolute bottom-40 left-16 w-14 h-14 opacity-10 dark:opacity-5 animate-float" style="--duration: 6.5s; --delay: 0.2s; --float-y: 18px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="9" y1="22" x2="9" y2="18"/><line x1="15" y1="22" x2="15" y2="18"/><line x1="17" y1="4" x2="17" y2="4"/><line x1="7" y1="4" x2="7" y2="4"/><line x1="12" y1="4" x2="12" y2="4"/><line x1="12" y1="8" x2="12" y2="8"/><line x1="12" y1="12" x2="12" y2="12"/><line x1="12" y1="16" x2="12" y2="16"/><line x1="7" y1="8" x2="7" y2="8"/><line x1="7" y1="12" x2="7" y2="12"/><line x1="7" y1="16" x2="7" y2="16"/><line x1="17" y1="8" x2="17" y2="8"/><line x1="17" y1="12" x2="17" y2="12"/><line x1="17" y1="16" x2="17" y2="16"/></svg>
            </div>
            <!-- Check Icon -->
            <div class="absolute bottom-32 right-20 w-11 h-11 opacity-10 dark:opacity-5 animate-float" style="--duration: 5.8s; --delay: 0.6s; --float-y: 10px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-white"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <!-- Circles -->
            <div class="absolute top-1/4 right-1/4 animate-float" style="--duration: 7s; --float-y: 10px;">
                <div class="w-16 h-16 rounded-full border border-white/10 dark:border-white/5"></div>
            </div>
            <div class="absolute bottom-1/3 left-1/3 animate-float" style="--duration: 5.5s; --delay: 0.3s; --float-y: 8px;">
                <div class="w-12 h-12 rounded-full border border-white/10 dark:border-white/5"></div>
            </div>
        </div>

        <!-- Container -->
        <div class="w-full max-w-6xl mx-auto flex flex-col md:flex-row rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden relative z-20 bg-white/85 dark:bg-zinc-900/85 backdrop-blur-md"
             style="box-shadow: 0 20px 70px -25px rgba(0,0,0,0.45), 0 0 0 1px #10b98140;">
            
            <!-- Left Panel -->
            <div class="hidden md:flex md:w-1/2 relative overflow-hidden bg-zinc-900 flex-col group p-10 lg:p-12">
                <!-- Background Image with Zoom Effect -->
                <div class="absolute inset-0 z-0 transition-transform duration-[20000ms] ease-out group-hover:scale-110"
                     style="background-image: url('{{ asset('outline_b1.png') }}'); background-size: cover; background-position: center;"></div>
                
                <!-- Multi-layered Premium Overlays -->
                <div class="absolute inset-0 z-10 bg-gradient-to-t from-zinc-950 via-zinc-900/60 to-transparent"></div>
                <div class="absolute inset-0 z-10 bg-gradient-to-r from-emerald-950/40 via-transparent to-transparent"></div>

                <!-- Decorative Orbs -->
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-1/2 -right-24 w-64 h-64 bg-emerald-600/5 rounded-full blur-3xl animate-float-medium"></div>

                <!-- Left Panel Content -->
                <div class="relative z-20 flex flex-col w-full h-full">
                    <div class="flex flex-col space-y-6 animate-fade-in-up justify-center items-center">
                        <div class="flex items-center gap-4 p-4 rounded-2xl w-fit">
                            <img src="{{ asset('logo.png') }}" alt="Tarlac Official Seal" class="h-24 w-auto object-contain drop-shadow-lg">
                            <img src="{{ asset('y.png') }}" alt="Yap Logo" class="h-24 w-auto object-contain drop-shadow-lg">
                        </div>
                    </div>

                    <div class="mt-auto pt-10">
                        <div class="p-6 rounded-3xl bg-white/5 backdrop-blur-xl border border-white/10 shadow-2xl animate-fade-in-up relative overflow-hidden">
                            <!-- Large Background Quote Icon -->
                            <svg class="absolute -top-4 -right-4 w-24 h-24 text-white/5 rotate-12" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H16.017C14.9124 8 14.017 7.10457 14.017 6V3L21.017 3V15C21.017 18.3137 18.3307 21 15.017 21H14.017ZM3 21L3 18C3 16.8954 3.89543 16 5 16H8C8.55228 16 9 15.5523 9 15V9C9 8.44772 8.55228 8 8 8H5C3.89543 8 3 7.10457 3 6V3L10 3V15C10 18.3137 7.31371 21 4 21H3Z" />
                            </svg>

                            <div class="relative z-10">
                                <blockquote class="text-xl font-medium text-white italic leading-relaxed">
                                    "Building a better tomorrow for Tarlac, one system at a time."
                                </blockquote>

                                <div class="mt-4 flex items-center gap-3">
                                    <div class="h-8 w-[2px] bg-emerald-500 rounded-full"></div>
                                    <div>
                                        <p class="text-white font-bold leading-none">Gov. Christian Yap</p>
                                        <p class="text-zinc-400 text-xs mt-1">Provincial Governor</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subtle Floating Elements in Panel -->
                    <div class="absolute inset-0 z-20 pointer-events-none overflow-hidden">
                        <div class="absolute top-[30%] right-[15%] w-10 h-10 opacity-10 animate-float" style="--duration: 8s;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="text-white"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                        </div>
                        <div class="absolute bottom-[40%] left-[10%] w-12 h-12 opacity-10 animate-float" style="--duration: 10s; --delay: 1s;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" class="text-white"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel (Sign In Form) -->
            <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-8 md:p-12 lg:p-16 bg-white/95 dark:bg-zinc-900/95 backdrop-blur-sm relative">
                <div class="w-full max-w-md">
                    <!-- Dark Mode Toggle -->
                    <div class="absolute top-4 right-4 md:top-6 md:right-6">
                        <button onclick="toggleDarkMode()" class="p-2 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-emerald-500 transition-colors">
                            <svg class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd"></path></svg>
                            <svg class="w-5 h-5 block dark:hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        </button>
                    </div>

                    <div class="text-center md:text-left mb-8 md:mb-12">
                        <h1 class="text-3xl sm:text-4xl font-bold text-zinc-900 dark:text-zinc-100 mb-2">Sign In</h1>
                        <p class="text-zinc-600 dark:text-zinc-400">Enter your credentials to continue</p>
                    </div>

                    <!-- Error Messages -->
                    @if ($errors->any() || session('error'))
                        <div role="alert" class="mb-6 p-4 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 animate-fade-in-up">
                            {{ $errors->first() ?: session('error') }}
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST" id="loginForm" class="space-y-6">
                        @csrf
                        @if(request()->has('redirect_uri'))
                            <input type="hidden" name="redirect_uri" value="{{ request('redirect_uri') }}">
                        @endif
                        <div>
                            <label for="email" class="block text-sm font-medium text-zinc-900 dark:text-zinc-100 mb-2">Email Address</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full px-4 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all"
                                   placeholder="you@example.com">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-zinc-900 dark:text-zinc-100 mb-2">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required
                                       class="w-full px-4 py-3 rounded-xl border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder:text-zinc-400 dark:placeholder:text-zinc-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all"
                                       placeholder="••••••••">
                                <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-emerald-500 transition-colors">
                                    <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="text-right">
                             <a href="#" class="text-sm text-zinc-500 hover:text-emerald-500 transition-colors">Forgot password?</a>
                        </div>

                        <button type="submit" id="submitBtn" class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold shadow-lg shadow-emerald-900/20 transform hover:-translate-y-0.5 active:scale-[0.98] transition-all relative overflow-hidden group">
                            <div id="loadingBar" class="absolute inset-0 bg-emerald-400/20 -translate-x-full hidden group-disabled:block animate-progress-bar"></div>
                            <span id="btnText" class="relative z-10">Sign In</span>
                        </button>
                    </form>

                    <div class="mt-8 pt-8 border-t border-zinc-200 dark:border-zinc-700 text-center">
                        <p class="text-sm text-zinc-600 dark:text-zinc-400">
                            Don't have an account? 
                            <a href="#" class="font-medium text-emerald-600 dark:text-emerald-400 hover:underline">Contact administrator</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            btn.disabled = true;
            btnText.innerText = 'Authenticating...';
        });
    </script>
</body>
</html>
