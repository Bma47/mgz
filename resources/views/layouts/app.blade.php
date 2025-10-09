<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ar']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="مجلة كانون للأطفال - مجلة تعليمية وترفيهية للأطفال في سوريا والوطن العربي">
    <meta name="keywords" content="مجلة كانون, مجلة أطفال, تعليم, ترفيه, قصص أطفال">
    <title>@yield('title') | مجلة كانون للأطفال</title>
    <link rel="stylesheet" href="{{asset('/css/style.css')}}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('/images/logopx.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#340086',
                        secondary: '#FF6600',
                        accent: '#FFC107',
                    },
                    fontFamily: {
                        tajawal: ['Tajawal', 'sans-serif'],
                    },
                    animation: {
                        'bounce-slow': 'bounce 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                }
            }
        }
    </script>

    <style>
        :root {
            --bg-nav: #340086;
            --color-text: #340086;
            --color-accent: #FF6600;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--bg-nav);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--color-accent);
        }

        /* Animations */
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--color-accent);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link.active::after {
            width: 100%;
        }

        /* Mobile menu animation */
        .mobile-menu {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .mobile-menu.hidden {
            transform: translateY(-20px);
            opacity: 0;
        }

        .mobile-menu.block {
            transform: translateY(0);
            opacity: 1;
        }

        /* Page transition */
        .page-transition {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating animation for elements */
        .float {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        /* Accessibility focus styles */
        /* Skip to content link for accessibility */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--bg-nav);
            color: white;
            padding: 8px;
            z-index: 100;
            transition: top 0.3s;
        }

        .skip-link:focus {
            top: 0;
        }

        /* Language switcher styles */
        .lang-dropdown {
            position: relative;
            display: inline-block;
        }

        .lang-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            min-width: 160px;
            z-index: 50;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            animation: fadeIn 0.2s ease-out;
        }

        .lang-dropdown:hover .lang-dropdown-content,
        .lang-dropdown:focus-within .lang-dropdown-content {
            display: block;
        }

        .lang-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }

        .lang-option:hover {
            background-color: rgba(52, 0, 134, 0.1);
        }

        .lang-option.active {
            background-color: #340086;
            color: white;
        }

        /* Mobile language grid */
        .lang-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
        }

        .lang-btn {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0.5rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .lang-btn.active {
            background-color: #340086;
            color: white;
        }

        .lang-btn:not(.active) {
            background-color: #f3f4f6;
            color: #340086;
        }

        .lang-btn:not(.active):hover {
            background-color: #e5e7eb;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen bg-gray-50">
<!-- Skip to content link for accessibility -->
<a href="#main-content" class="skip-link">تخطي إلى المحتوى الرئيسي</a>
<!-- Navigation -->
<nav class="bg-primary shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('mag-kanoon.index') }}" class="flex items-center space-x-3 rtl:space-x-reverse" aria-label="{{ __('nav.home') }}">
                <img src="{{ asset('images/logopx.png') }}" alt="{{ __('nav.logo_alt') }}" class="h-14 w-auto transition-transform duration-300 hover:scale-105">
            </a>

            <!-- Mobile menu button -->
            <button type="button" class="lg:hidden text-white focus:outline-none focus:ring-2 focus:ring-secondary rounded-md p-2" id="navbar-toggle" aria-expanded="false" aria-label="{{ __('nav.toggle_menu') }}">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>

            <!-- Mobile Navigation Menu -->
            <div id="navbar-menu" class="hidden lg:hidden absolute top-full left-0 right-0 bg-primary shadow-lg z-50 mobile-menu">
                <div class="px-4 py-3 space-y-2">
                    <a href="{{ route('mag-kanoon.index') }}" class="block text-white hover:text-secondary py-2 text-base font-medium {{ request()->routeIs('mag-kanoon.index') ? 'border-r-4 border-secondary pr-2' : '' }}">{{ __('nav.home') }}</a>
                    <a href="{{ route('pdfs.index') }}" class="block text-white hover:text-secondary py-2 text-base font-medium {{ request()->routeIs('pdfs.index') ? 'border-r-4 border-secondary pr-2' : '' }}">{{ __('nav.pdfs') }}</a>
                    <a href="{{ route('activities.index') }}" class="block text-white hover:text-secondary py-2 text-base font-medium {{ request()->routeIs('activities.index') ? 'border-r-4 border-secondary pr-2' : '' }}">{{ __('nav.activities') }}</a>
                    <a href="{{ route('mag-kanoon.about') }}" class="block text-white hover:text-secondary py-2 text-base font-medium {{ request()->routeIs('mag-kanoon.about') ? 'border-r-4 border-secondary pr-2' : '' }}">{{ __('nav.about') }}</a>

                    <!-- Language Switcher for Mobile -->
                    <div class="py-2 border-t border-white/10 mt-2">
                        <div class="lang-grid">
                            <a href="{{ route('language.switch', 'ar') }}" class="lang-btn {{ app()->getLocale() == 'ar' ? 'active' : '' }}">العربية</a>
                            <a href="{{ route('language.switch', 'en') }}" class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">English</a>
                            <a href="{{ route('language.switch', 'fr') }}" class="lang-btn {{ app()->getLocale() == 'fr' ? 'active' : '' }}">Français</a>
                        </div>
                    </div>

                    @auth
                        <div class="py-2 border-t border-white/10 mt-2">
                            <p class="text-white/70 mb-2">{{ auth()->user()->name }}</p>
                            <a href="{{ route('mag-kanoon.index') }}" class="block text-white hover:text-secondary py-1">{{ __('nav.home') }}</a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('activities.index') }}" class="block text-white hover:text-secondary py-1">{{ __('nav.dashboard') }}</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                                @csrf
                                <button type="submit" class="text-white hover:text-secondary py-1">
                                    {{ __('nav.logout') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="py-2 border-t border-white/10 mt-2">
                            <a href="{{ route('login') }}" class="block text-white hover:text-secondary py-1">{{ __('nav.login') }}</a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex lg:items-center lg:space-x-6 rtl:space-x-reverse">
                <a href="{{ route('mag-kanoon.index') }}" class="nav-link text-white hover:text-secondary px-3 py-2 text-base font-medium {{ request()->routeIs('mag-kanoon.index') ? 'active' : '' }}">{{ __('nav.home') }}</a>

                <a href="{{ route('pdfs.index') }}" class="nav-link text-white hover:text-secondary px-3 py-2 text-base font-medium {{ request()->routeIs('pdfs.index') ? 'active' : '' }}">{{ __('nav.pdfs') }}</a>
                <a href="{{ route('activities.index') }}" class="nav-link text-white hover:text-secondary px-3 py-2 text-base font-medium {{ request()->routeIs('activities.index') ? 'active' : '' }}">{{ __('nav.activities') }}</a>
                <a href="{{ route('mag-kanoon.about') }}" class="nav-link text-white hover:text-secondary px-3 py-2 text-base font-medium {{ request()->routeIs('mag-kanoon.about') ? 'active' : '' }}">{{ __('nav.about') }}</a>

                <!-- Language Switcher -->
                <div class="lang-dropdown">
                    <button class="flex items-center space-x-1 rtl:space-x-reverse text-white hover:text-secondary focus:outline-none px-3 py-2" aria-expanded="false" aria-haspopup="true">
                        <i class="fas fa-globe text-lg"></i>
                        <span class="hidden sm:inline">{{ strtoupper(app()->getLocale()) }}</span>
                        <svg class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="lang-dropdown-content bg-white rounded-lg">
                        <div class="py-1">
                            <a href="{{ route('language.switch', 'ar') }}" class="lang-option {{ app()->getLocale() == 'ar' ? 'active' : '' }}">
                                <span>العربية</span><span class="text-xs opacity-75">AR</span>
                            </a>
                            <a href="{{ route('language.switch', 'en') }}" class="lang-option {{ app()->getLocale() == 'en' ? 'active' : '' }}">
                                <span>English</span><span class="text-xs opacity-75">EN</span>
                            </a>
                            <a href="{{ route('language.switch', 'fr') }}" class="lang-option {{ app()->getLocale() == 'fr' ? 'active' : '' }}">
                                <span>Français</span><span class="text-xs opacity-75">FR</span>
                            </a>
                        </div>
                    </div>
                </div>

                @auth
                    <div class="relative mr-4">
                        <button id="userDropdownButton" data-dropdown-toggle="userDropdown" class="flex items-center space-x-1 rtl:space-x-reverse border border-[#cb4d00] text-white font-medium rounded-lg text-sm px-4 py-2.5 transition-all duration-300" type="button">
                            <span>{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 ms-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/></svg>
                        </button>
                        <div id="userDropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-lg w-44">
                            <ul class="py-2 text-sm text-gray-700" aria-labelledby="userDropdownButton">
                                <li><a href="{{ route('mag-kanoon.index') }}" class="block px-4 py-2 hover:bg-gray-100 hover:text-primary">{{ __('nav.home') }}</a></li>
                                @if(auth()->user()->is_admin)
                                    <li><a href="{{ route('activities.index') }}" class="block px-4 py-2 hover:bg-gray-100 hover:text-primary">{{ __('nav.dashboard') }}</a></li>
                                @endif
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-right px-4 py-2 hover:bg-gray-100 hover:text-primary">
                                            {{ __('nav.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div href="" class="px-5 py-2.5 "></div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Main content -->
<main class="flex-grow w-full">
    @yield('content')
</main>

<!-- Newsletter Section (Optional) -->
@if(isset($showNewsletter) && $showNewsletter)
    <section class="bg-primary/5 py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-2xl font-bold text-primary mb-4">اشترك في نشرتنا البريدية</h2>
                <p class="text-gray-600 mb-6">احصل على أحدث إصدارات المجلة والأنشطة مباشرة إلى بريدك الإلكتروني</p>
                <form class="flex flex-col sm:flex-row gap-2 justify-center">
                    <input type="email" placeholder="أدخل بريدك الإلكتروني" class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-transparent transition duration-200 outline-none">
                    <button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-primary/90 transition duration-300">
                        اشتراك
                    </button>
                </form>
            </div>
        </div>
    </section>
@endif

<!-- Footer -->
<footer class="bg-primary text-white mt-auto">
    <div class="container mx-auto px-4 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Logo and About -->
            <div class="flex flex-col items-center md:items-center ">
                <a href="{{ route('mag-kanoon.home') }}" class="mb-4">
                    <img src="{{ asset('images/logopx.png') }}" class="h-24 w-auto" alt="شعار مجلة كانون" />
                </a>
                <p class="text-lg text-white/90 mb-4 text-center md:text-right">
                    {{ __('messages.slogan') }}                </p>
                <div class="flex gap-8 space-x-4">
                    <a class="hover:opacity-75 w-12 h-12" href="https://x.com/8kanoon_maga"> <img src="{{asset('images/media/x.svg')}}" alt=""></a>
                    <a class="hover:opacity-75 w-12 h-12" href="https://www.instagram.com/8kanoon.maga?igsh=MnNrdGY5ejcyc3lz"> <img src="{{asset('images/media/instagram.svg')}}" alt=""></a>
                    <a class="hover:opacity-75 w-12 h-12" href="https://www.facebook.com/share/1DX322Zcyx/"> <img src="{{asset('images/media/facebook.svg')}}" alt=""></a>



                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-xl font-bold text-secondary mb-4">{{ __('messages.quick_links') }}
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('mag-kanoon.home') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pdfs.index') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.issues') }}                        </a>
                    </li>
                    <li>
                        <a href="{{ route('activities.index') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.activities') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('mag-kanoon.about') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.about_magazine') }}
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Information -->
            <div>
                <h3 class="text-xl font-bold text-secondary mb-4">                            {{ __('messages.info') }}
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ route('mag-kanoon.questions') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.faq') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('mag-kanoon.aboutus') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            {{ __('messages.about_us') }}
                        </a>
                    </li>
{{--                    <li>--}}
{{--                        <a href="{{ route('mag-kanoon.FeaturedContent') }}" class="text-white/80 hover:text-secondary transition-colors duration-300 flex items-center">--}}
{{--                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">--}}
{{--                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />--}}
{{--                            </svg>--}}
{{--                            محتويات مميزة--}}
{{--                        </a>--}}
{{--                    </li>--}}
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-xl font-bold text-secondary mb-4">                            {{ __('messages.contact_us') }}
                </h3>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 mt-0.5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="{{ route('mag-kanoon.contact') }}" class="text-white/80 hover:text-secondary transition-colors duration-300">
                            {{ __('messages.email') }}
                        </a>
                    </li>
                    <li class="flex items-start">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 mt-0.5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-white/80">{{ __('messages.location') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-white/10 mt-12 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-white/70 mb-4 md:mb-0">
                    ©   {{ __('messages.rights') }} {{ date('Y') }}
                </p>
                <div class="flex space-x-4 rtl:space-x-reverse">
                    <p class="text-sm text-white/70 hover:text-secondary transition-colors duration-300">{{ __('messages.privacy_policy') }}</p>
                    <p  class="text-sm text-white/70 hover:text-secondary transition-colors duration-300">{{ __('messages.terms') }}</p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to top button -->
<button id="back-to-top" class="fixed bottom-6 left-6 bg-primary text-white p-3 rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-secondary" aria-label="العودة إلى الأعلى">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
    </svg>
</button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Flowbite dropdowns
        const dropdownButtons = document.querySelectorAll('[data-dropdown-toggle]');

        dropdownButtons.forEach(button => {
            const targetId = button.getAttribute('data-dropdown-toggle');
            const target = document.getElementById(targetId);

            if (button && target) {
                button.addEventListener('click', () => {
                    target.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    if (!button.contains(e.target) && !target.contains(e.target)) {
                        target.classList.add('hidden');
                    }
                });
            }
        });

        // Mobile menu toggle
        const navbarToggle = document.getElementById('navbar-toggle');
        const navbarMenu = document.getElementById('navbar-menu');

        if (navbarToggle && navbarMenu) {
            navbarToggle.addEventListener('click', () => {
                navbarMenu.classList.toggle('hidden');
                navbarToggle.setAttribute('aria-expanded',
                    navbarToggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
                );
            });
        }

        // Auto-hide success/error messages after 5 seconds
        const alerts = document.querySelectorAll('#success-alert, #error-alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert) {
                    alert.classList.add('opacity-0');
                    setTimeout(() => {
                        if (alert) alert.remove();
                    }, 300);
                }
            }, 5000);
        });

        // Back to top button
        const backToTopButton = document.getElementById('back-to-top');

        if (backToTopButton) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTopButton.classList.remove('opacity-0', 'invisible');
                    backToTopButton.classList.add('opacity-100', 'visible');
                } else {
                    backToTopButton.classList.add('opacity-0', 'invisible');
                    backToTopButton.classList.remove('opacity-100', 'visible');
                }
            });

            backToTopButton.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }

        // Add active class to current page in navigation
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>
</body>
</html>
