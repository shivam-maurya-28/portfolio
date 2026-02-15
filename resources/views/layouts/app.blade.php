<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shivam Maurya - PHP Developer')</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out',
                        'spin-slow': 'spinSlow 20s linear infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        spinSlow: {
                            '0%': { transform: 'rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Smooth transitions for theme */
        * {
            transition-property: background-color, border-color, color, fill, stroke;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white dark:bg-gray-900 shadow z-50">
        <div class="max-w-6xl mx-auto px-4 flex justify-between h-16 items-center">

            <!-- Logo -->
            <h1 class="font-bold text-xl text-gray-900 dark:text-white">
                Shivam.dev
            </h1>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-6 text-sm font-medium text-gray-700 dark:text-gray-300">
                <a href="#home" class="hover:text-blue-500 transition-colors">Home</a>
                <a href="#about" class="hover:text-blue-500 transition-colors">About</a>
                <a href="#skills" class="hover:text-blue-500 transition-colors">Skills</a>
                <a href="#experience" class="hover:text-blue-500 transition-colors">Experience</a>
                <a href="#projects" class="hover:text-blue-500 transition-colors">Projects</a>
                <a href="#resume" class="hover:text-blue-500 transition-colors">Resume</a>
                <a href="#hire" class="hover:text-blue-500 transition-colors">Hire Me</a>
                <a href="#contact" class="hover:text-blue-500 transition-colors">Contact</a>

                <!-- iOS Style Theme Toggle -->
                <button id="themeToggle"
                    class="ml-4 relative w-14 h-8 flex items-center rounded-full transition-colors duration-300 bg-gray-300 dark:bg-blue-600"
                    aria-label="Toggle theme">
                    <!-- Sliding Circle -->
                    <div id="themeSlider"
                        class="absolute w-7 h-7 rounded-full bg-white shadow-md flex items-center justify-center text-sm transition-transform duration-300 translate-x-1 dark:translate-x-6">
                        <span id="themeEmoji">☀️</span>
                    </div>
                </button>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn"
                class="md:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                aria-label="Toggle mobile menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-gray-200 dark:border-gray-800">
            <div class="px-4 py-4 space-y-2">
                <a href="#home"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Home</a>
                <a href="#about"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">About</a>
                <a href="#skills"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Skills</a>
                <a href="#experience"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Experience</a>
                <a href="#projects"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Projects</a>
                <a href="#resume"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Resume</a>
                <a href="#hire"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Hire
                    Me</a>
                <a href="#contact"
                    class="block py-2 text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors">Contact</a>

                <!-- Mobile Theme Toggle -->
                <div class="pt-2">
                    <button id="mobileThemeToggle"
                        class="w-full relative w-14 h-8 flex items-center rounded-full transition-colors duration-300 bg-gray-300 dark:bg-blue-600"
                        aria-label="Toggle theme">
                        <div id="mobileThemeSlider"
                            class="absolute w-7 h-7 rounded-full bg-white shadow-md flex items-center justify-center text-sm transition-transform duration-300 translate-x-1 dark:translate-x-6">
                            <span id="mobileThemeEmoji">☀️</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-4 gap-12">

            <!-- Brand -->
            <div>
                <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white">
                    Shivam Maurya
                </h3>

                <p class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                    PHP Full Stack Developer specializing in Laravel, MySQL, and modern web technologies.
                    Building scalable, secure, and high-performance web applications.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    Quick Links
                </h4>

                <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                    <li><a href="#home" class="hover:text-blue-600 transition">Home</a></li>
                    <li><a href="#about" class="hover:text-blue-600 transition">About</a></li>
                    <li><a href="#skills" class="hover:text-blue-600 transition">Skills</a></li>
                    <li><a href="#projects" class="hover:text-blue-600 transition">Projects</a></li>
                    <li><a href="#contact" class="hover:text-blue-600 transition">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    Contact
                </h4>

                <ul class="space-y-3 text-gray-600 dark:text-gray-400">
                    <li>📧 shivammaurya.dev@gmail.com</li>
                    <li>📍 Mumbai, India</li>
                    <li>💼 Open for Full-Time & Freelance</li>
                </ul>
            </div>

            <!-- Social Links -->
            <div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    Follow Me
                </h4>

                <div class="flex flex-col gap-3 text-gray-600 dark:text-gray-400">

                    <a href="https://github.com/shivam-maurya" target="_blank" rel="noopener noreferrer"
                        class="hover:text-blue-600 transition flex items-center gap-2">
                        <span class="text-xl">🐙</span> GitHub
                    </a>

                    <a href="https://linkedin.com/in/shivam-maurya" target="_blank" rel="noopener noreferrer"
                        class="hover:text-blue-600 transition flex items-center gap-2">
                        <span class="text-xl">💼</span> LinkedIn
                    </a>

                </div>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div
            class="border-t border-gray-200 dark:border-gray-800 text-center py-6 text-gray-600 dark:text-gray-400 text-sm">
            © {{ date('Y') }} Shivam Maurya. All Rights Reserved.
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Theme Toggle Functionality (iOS Style)
        const themeToggle = document.getElementById('themeToggle');
        const mobileThemeToggle = document.getElementById('mobileThemeToggle');
        const themeEmoji = document.getElementById('themeEmoji');
        const mobileThemeEmoji = document.getElementById('mobileThemeEmoji');
        const html = document.documentElement;

        // Check for saved theme preference or default to 'light'
        const savedTheme = localStorage.getItem('theme');
        let isDarkMode = savedTheme === 'dark';

        // Set initial theme
        if (isDarkMode) {
            html.classList.add('dark');
            updateThemeUI(true);
        } else {
            html.classList.remove('dark');
            updateThemeUI(false);
        }

        // Update UI elements based on theme
        function updateThemeUI(dark) {
            if (dark) {
                themeEmoji.textContent = '🌙';
                mobileThemeEmoji.textContent = '🌙';
            } else {
                themeEmoji.textContent = '☀️';
                mobileThemeEmoji.textContent = '☀️';
            }
        }

        // Toggle theme function
        function toggleTheme() {
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                updateThemeUI(false);
                isDarkMode = false;
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                updateThemeUI(true);
                isDarkMode = true;
            }
        }

        // Desktop theme toggle
        themeToggle.addEventListener('click', toggleTheme);

        // Mobile theme toggle
        mobileThemeToggle.addEventListener('click', toggleTheme);

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Smooth scroll for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        $('#contactForm').on('submit', function (e) {
            e.preventDefault();
            var contactForm = new FormData(this);
            $.ajax({
                method: 'POST',
                url: "{{ route('contactForm') }}",
                data: contactForm,
                processData:false,
                contentData:false,
                header:{
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    alert(res.message);
                   $('#contactForm')[0].reset();
                },
                error: function (xhr) {
                    console.log(xhr.responseJSON);
                }
            });
        });
    </script>

    @stack('scripts')
</body>

</html>