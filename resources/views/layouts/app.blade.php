<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'NeoAnime'))</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style type="text/tailwindcss">
        @layer base {
            html {
                font-family: 'Figtree', sans-serif;
            }
        }
        @layer components {
            .btn-icon {
                @apply flex items-center justify-center h-10 w-10 rounded-full text-gray-500 dark:text-gray-400 hover:bg-gray-500/10 transition-colors duration-300;
            }
            .btn-primary {
                @apply px-5 py-2.5 rounded-full text-sm font-semibold bg-cyan-600 text-white hover:bg-cyan-500 transition-all duration-300 shadow-lg shadow-cyan-500/20 transform hover:scale-105;
            }
            .nav-link {
                @apply relative px-4 py-2 text-sm font-semibold rounded-lg transition-colors duration-300;
            }
            .nav-link-active {
                @apply bg-cyan-500/10 text-cyan-600 dark:text-cyan-400;
            }
            .nav-link-inactive {
                @apply text-gray-500 dark:text-gray-300 hover:bg-gray-500/10 hover:text-gray-900 dark:hover:text-white;
            }
            .dropdown-item {
                @apply flex items-center gap-3 w-full px-4 py-2.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors;
            }
            .footer-heading {
                @apply text-sm font-semibold uppercase text-gray-500 dark:text-gray-400 mb-4 tracking-wider;
            }
            .footer-link {
                @apply text-gray-400 hover:text-cyan-400 transition-colors duration-300;
            }
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif'],
                    },
                    colors: {
                        cyan: {
                            50: '#ecfeff', 100: '#cffafe', 200: '#a5f3fd', 300: '#67e8f9', 400: '#22d3ee',
                            500: '#06b6d4', 600: '#0891b2', 700: '#0e7490', 800: '#155e75', 900: '#164e63', 950: '#083344'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-800 dark:text-gray-200 transition-colors duration-300">
    <div class="min-h-screen flex flex-col">
        <header id="page-header" class="sticky top-0 z-40 w-full transition-transform duration-300">
            <div class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200/50 dark:border-gray-800/50">
                <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-20">
                        <div class="flex items-center">
                            <button id="mobile-menu-button" class="lg:hidden btn-icon -ml-2 mr-2">
                                <i class="fa-solid fa-bars-staggered text-xl"></i>
                            </button>
                            <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center space-x-3">
                                <i class="fa-solid fa-ghost text-4xl bg-gradient-to-br from-cyan-400 to-emerald-500 bg-clip-text text-transparent"></i>
                                <span class="hidden sm:block text-2xl font-extrabold text-gray-800 dark:text-white">{{ config('app.name', 'NeoAnime') }}</span>
                            </a>
                        </div>
                        
                        <nav class="hidden lg:flex items-center gap-2">
                            @php
                                $links = [
                                    'Home' => ['route' => 'dashboard', 'active' => 'dashboard'],
                                    'Update' => ['route' => '#', 'active' => 'update'],
                                    'Anime List' => ['route' => '#', 'active' => 'anime-list'],
                                    'Riwayat' => ['route' => '#', 'active' => 'riwayat'],
                                    'Subscribe' => ['route' => '#', 'active' => 'subscribe'],
                                ];
                            @endphp
                            @foreach ($links as $name => $link)
                                <a href="{{ $link['route'] == '#' ? '#' : route($link['route']) }}" class="nav-link {{ request()->is($link['active']) || (request()->routeIs('dashboard') && $link['active'] == 'dashboard') ? 'nav-link-active' : 'nav-link-inactive' }}">{{ $name }}</a>
                            @endforeach
                        </nav>
                        
                        <div class="flex items-center gap-1 sm:gap-2">
                            <button id="mobile-search-button" class="lg:hidden btn-icon"><i class="fa-solid fa-magnifying-glass text-lg"></i></button>
                            <form action="#" method="GET" class="relative hidden lg:block">
                                <input name="q" type="search" placeholder="Search..." class="w-40 bg-transparent border-2 border-gray-200 dark:border-gray-700 text-sm pl-4 pr-9 py-2 rounded-full focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all duration-300">
                                <i class="fa-solid fa-magnifying-glass absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </form>
                            
                            <button id="themeToggle" aria-label="Toggle Theme" class="btn-icon">
                                <i class="fa-solid fa-sun-bright text-lg hidden dark:block"></i>
                                <i class="fa-solid fa-moon-stars text-lg dark:hidden"></i>
                            </button>

                            @auth
                                <div class="relative">
                                    <button id="user-menu-button">
                                        <img class="w-10 h-10 rounded-full object-cover ring-2 ring-offset-2 ring-offset-white dark:ring-offset-gray-950 ring-cyan-500" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0891b2&color=fff&bold=true" alt="Avatar">
                                    </button>
                                    
                                    <div id="user-menu" class="hidden absolute right-0 mt-3 w-60 bg-white dark:bg-gray-800 rounded-lg shadow-2xl ring-1 ring-black/5 origin-top-right transition-all duration-300 transform opacity-0 scale-95">
                                        <div class="py-2">
                                            <div class="px-4 py-2 border-b border-gray-200 dark:border-gray-700 mb-2">
                                                <p class="font-semibold truncate">{{ Auth::user()->name }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
                                            </div>
                                            <a href="{{ route('profile.edit') }}" class="dropdown-item"><i class="fa-regular fa-user w-5"></i> Profile</a>
                                            <div class="border-t border-gray-200 dark:border-gray-700 my-2"></div>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-red-500 hover:!bg-red-500/10 w-full"><i class="fa-solid fa-right-from-bracket w-5"></i> Log Out</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="hidden lg:flex items-center gap-2">
                                    <a href="{{ route('login') }}" class="nav-link nav-link-inactive">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn-primary">Register</a>
                                    @endif
                                </div>
                            @endguest
                        </div>
                    </div>
                </div>

                <div id="mobile-search-panel" class="hidden lg:hidden absolute top-full w-full bg-white/95 dark:bg-gray-900/95 backdrop-blur-lg border-t border-gray-200 dark:border-gray-800">
                     <form action="#" method="GET" class="relative p-4">
                        <input id="mobile-search-input" name="q" type="search" placeholder="Cari anime apa hari ini?" class="w-full bg-gray-100 dark:bg-gray-800 text-sm pl-5 pr-12 py-3 rounded-full focus:outline-none focus:ring-2 focus:ring-cyan-500" value="">
                        <button type="submit" class="absolute right-5 top-1/2 -translate-y-1/2 w-9 h-9 flex items-center justify-center rounded-full bg-cyan-600 text-white"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </form>
                </div>
            </div>
        </header>

        <div id="mobile-menu-container" class="hidden lg:hidden fixed inset-0 z-50">
            <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 transition-opacity opacity-0"></div>
            <div id="mobile-menu" class="relative w-80 max-w-[90vw] h-full bg-white dark:bg-gray-900 shadow-xl flex flex-col transition-transform duration-300 transform -translate-x-full">
                <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-800">
                    <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center space-x-3"><i class="fa-solid fa-ghost text-2xl text-cyan-500"></i><span class="text-xl font-bold">{{ config('app.name', 'NeoAnime') }}</span></a>
                    <button id="mobile-menu-close-button" class="btn-icon"><i class="fa-solid fa-xmark text-2xl"></i></button>
                </div>
                
                <nav class="flex-grow p-4 space-y-1">
                    @php $mobileLinkClasses = "flex items-center gap-4 w-full px-4 py-3 text-base font-medium rounded-lg transition-colors"; @endphp
                    @foreach ($links as $name => $link)
                        <a href="{{ $link['route'] == '#' ? '#' : route($link['route']) }}" class="{{ $mobileLinkClasses }} {{ request()->is($link['active']) || (request()->routeIs('dashboard') && $link['active'] == 'dashboard') ? 'bg-cyan-500/10 text-cyan-600 dark:text-cyan-400' : 'hover:bg-gray-500/10' }}">
                            @if($name == 'Home')<i class="fa-solid fa-house-chimney-window w-5"></i>
                            @elseif($name == 'Update')<i class="fa-solid fa-bolt w-5"></i>
                            @elseif($name == 'Anime List')<i class="fa-solid fa-list-ul w-5"></i>
                            @elseif($name == 'Riwayat')<i class="fa-solid fa-clock-rotate-left w-5"></i>
                            @elseif($name == 'Subscribe')<i class="fa-solid fa-bell w-5"></i>
                            @endif
                            <span>{{ $name }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="{{ $mobileLinkClasses }} hover:bg-gray-500/10"><i class="fa-regular fa-user w-5"></i> Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf<button type="submit" class="{{ $mobileLinkClasses }} text-red-500 hover:!bg-red-500/10 w-full"><i class="fa-solid fa-right-from-bracket w-5"></i> Log Out</button></form>
                    @else
                        <div class="flex gap-2">
                             <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 rounded-lg text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Log In</a>
                             @if (Route::has('register'))<a href="{{ route('register') }}" class="flex-1 text-center text-white px-4 py-2.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 transition">Register</a>@endif
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-gray-900 dark:bg-black/50 text-white">
            <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="col-span-2 lg:col-span-1">
                        <a href="{{ url('/') }}" class="flex items-center space-x-3 text-2xl font-extrabold mb-4"><i class="fa-solid fa-ghost text-cyan-400"></i><span>NeoAnime</span></a>
                        <p class="text-sm text-gray-400 leading-relaxed">Platform streaming anime dengan koleksi terlengkap, update tercepat, dan pengalaman menonton modern.</p>
                    </div>
                    <div>
                        <h3 class="footer-heading">Navigasi</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="footer-link">Anime List</a></li>
                            <li><a href="#" class="footer-link">Jadwal Rilis</a></li>
                            <li><a href="#" class="footer-link">Genre</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="footer-heading">Komunitas</h3>
                        <ul class="space-y-3">
                            <li><a href="#" class="footer-link">Discord</a></li>
                            <li><a href="#" class="footer-link">Telegram</a></li>
                        </ul>
                    </div>
                    <div class="col-span-2 lg:col-span-1">
                        <h3 class="footer-heading">Ikuti Kami</h3>
                        <div class="flex space-x-3">
                            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 transition-colors hover:text-white hover:bg-sky-500"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 transition-colors hover:text-white hover:bg-red-600"><i class="fa-brands fa-youtube"></i></a>
                            <a href="#" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-800 text-gray-400 transition-colors hover:text-white hover:bg-pink-600"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-10 pt-8 text-center text-sm text-gray-500">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'NeoAnime') }}. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggle = document.getElementById('themeToggle');
            const html = document.documentElement;

            const applyTheme = (theme) => { html.classList.toggle('dark', theme === 'dark'); };
            const toggleTheme = () => { const newTheme = html.classList.contains('dark') ? 'light' : 'dark'; localStorage.setItem('theme', newTheme); applyTheme(newTheme); };
            const savedTheme = localStorage.getItem('theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme) { applyTheme(savedTheme); } else { applyTheme(systemPrefersDark ? 'dark' : 'light'); }
            if (themeToggle) { themeToggle.addEventListener('click', toggleTheme); }
            
            let lastScrollTop = 0;
            const header = document.getElementById('page-header');
            if (header) {
                window.addEventListener('scroll', () => {
                    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    header.style.transform = (scrollTop > lastScrollTop && scrollTop > header.offsetHeight) ? 'translateY(-100%)' : 'translateY(0)';
                    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
                }, { passive: true });
            }

            const mobileMenu = {
                container: document.getElementById('mobile-menu-container'),
                panel: document.getElementById('mobile-menu'),
                overlay: document.getElementById('mobile-menu-overlay'),
                openBtn: document.getElementById('mobile-menu-button'),
                closeBtn: document.getElementById('mobile-menu-close-button'),
                
                open() {
                    if (!this.container) return;
                    this.container.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    requestAnimationFrame(() => {
                        this.overlay.classList.remove('opacity-0');
                        this.panel.classList.remove('-translate-x-full');
                    });
                },
                close() {
                    if (!this.container) return;
                    document.body.classList.remove('overflow-hidden');
                    this.overlay.classList.add('opacity-0');
                    this.panel.classList.add('-translate-x-full');
                    setTimeout(() => {
                        this.container.classList.add('hidden');
                    }, 300);
                }
            };
            
            if (mobileMenu.openBtn) mobileMenu.openBtn.addEventListener('click', () => mobileMenu.open());
            if (mobileMenu.closeBtn) mobileMenu.closeBtn.addEventListener('click', () => mobileMenu.close());
            if (mobileMenu.overlay) mobileMenu.overlay.addEventListener('click', () => mobileMenu.close());

            const userMenu = {
                button: document.getElementById('user-menu-button'),
                panel: document.getElementById('user-menu'),
                toggle() {
                    if (!this.panel) return;
                    const isHidden = this.panel.classList.contains('hidden');
                    if(isHidden) {
                        this.panel.classList.remove('hidden');
                        requestAnimationFrame(() => {
                            this.panel.classList.remove('opacity-0', 'scale-95');
                        });
                    } else {
                        this.panel.classList.add('opacity-0', 'scale-95');
                        setTimeout(() => this.panel.classList.add('hidden'), 300);
                    }
                }
            };

            const mobileSearch = {
                button: document.getElementById('mobile-search-button'),
                panel: document.getElementById('mobile-search-panel'),
                input: document.getElementById('mobile-search-input'),
                toggle() {
                    if(!this.panel) return;
                    this.panel.classList.toggle('hidden');
                    if (!this.panel.classList.contains('hidden')) {
                        this.input.focus();
                    }
                }
            };

            if (userMenu.button) userMenu.button.addEventListener('click', (e) => { e.stopPropagation(); userMenu.toggle(); });
            if (mobileSearch.button) mobileSearch.button.addEventListener('click', (e) => { e.stopPropagation(); mobileSearch.toggle(); });
            
            window.addEventListener('click', (e) => {
                if (userMenu.panel && !userMenu.panel.classList.contains('hidden') && !userMenu.panel.contains(e.target) && !userMenu.button.contains(e.target)) {
                    userMenu.toggle();
                }
                if (mobileSearch.panel && !mobileSearch.panel.classList.contains('hidden') && !mobileSearch.panel.contains(e.target) && !mobileSearch.button.contains(e.target)) {
                    mobileSearch.panel.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html> 