@extends('layouts.app')

@section('title', 'Shivam Maurya - Full Stack PHP Developer')

@section('content')

<!-- Hero Section -->
<section
    id="home"
    class="min-h-screen flex items-center bg-gray-50 dark:bg-gray-950"
>
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- LEFT CONTENT -->
        <div class="space-y-6 animate-fade-in">
            <p class="text-blue-600 font-semibold tracking-wide">
                👋 Hello, I'm
            </p>

            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
                <span class="block">Shivam</span>
                <span class="block bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Maurya
                </span>
            </h1>

            <h2 class="text-xl text-gray-700 dark:text-gray-300 font-medium">
                Full Stack Developer — Core PHP & Laravel
            </h2>

            <p class="text-gray-600 dark:text-gray-400 max-w-xl">
                Full Stack PHP Developer specializing in Laravel, building scalable, secure, and high-performance web applications. Passionate about clean architecture, system design, and crafting impactful digital solutions.
            </p>

            <!-- BUTTONS -->
            <div class="flex flex-wrap gap-4 pt-4">
                <a
                    href="#projects"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow-md transition transform hover:-translate-y-1"
                >
                    View Projects
                </a>

                <a
                    href="/download-cv"
                    download
                    class="px-6 py-3 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-800 transition"
                >
                    Download CV
                </a>
            </div>
        </div>

        <!-- RIGHT VISUAL -->
        <div class="hidden md:flex justify-center relative">

            <div class="absolute w-80 h-80 bg-blue-600 blur-3xl opacity-20 rounded-full"></div>

            <div class="relative w-72 h-72 flex items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-purple-600 animate-spin-slow shadow-2xl">
                <span class="text-white text-5xl font-bold">&lt;/&gt;</span>
            </div>

        </div>

    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-gray-50 dark:bg-gray-950">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-14 items-center">

        <!-- Left Content -->
        <div>
            <p class="text-blue-500 font-semibold tracking-wide mb-3">
                About Me
            </p>

            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white leading-tight">
                PHP Full Stack Developer<br />Building Scalable Web Solutions
            </h2>

            <p class="mt-6 text-gray-600 dark:text-gray-400 leading-relaxed">
                I'm a <strong>PHP Full Stack Developer</strong> with hands-on experience in 
                <strong> Laravel, MySQL, JavaScript, and WordPress</strong>, building secure, scalable,
                and high-performance web applications. I completed my 
                <strong> B.Sc. in IT (2024)</strong> from 
                <strong> Shankar Narayan College, Mumbai</strong>, scoring a 
                <strong> CGPA of 8.7</strong>.
            </p>

            <p class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                At <strong>Ideastack</strong>, I worked on <strong>8+ websites</strong>, including WordPress
                and custom web apps. I enhanced a <strong>CRM tool</strong>, built a 
                <strong> Feedback Panel</strong>, created a 
                <strong> Google Ads Spend Analytics Dashboard</strong>, and developed a 
                <strong> Laravel Inventory Management System</strong>.
            </p>

            <p class="mt-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                Currently at <strong>eProtect360</strong>, I work on a 
                <strong> GRC (Governance, Risk & Compliance) Tool</strong>, developing dashboards,
                automation workflows, and secure compliance modules. I enjoy solving complex problems,
                writing clean code, and improving full-stack efficiency.
            </p>

            <!-- CTA Buttons -->
            <div class="mt-8 flex gap-4">
                <a href="#projects" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    View Projects
                </a>

                <a href="/download-cv" class="px-6 py-3 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                    Download CV
                </a>
            </div>
        </div>

        <!-- Right Stats Cards -->
        <div class="grid grid-cols-2 gap-6">

            <div class="p-6 rounded-xl bg-white dark:bg-gray-900 shadow-lg hover:scale-105 transition">
                <h3 class="text-3xl font-bold text-blue-600">8+</h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Websites Built</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-gray-900 shadow-lg hover:scale-105 transition">
                <h3 class="text-3xl font-bold text-blue-600">1.6+</h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Years Experience</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-gray-900 shadow-lg hover:scale-105 transition">
                <h3 class="text-xl font-bold text-blue-600">Laravel</h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Primary Backend</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-gray-900 shadow-lg hover:scale-105 transition">
                <h3 class="text-xl font-bold text-blue-600">GRC Tools</h3>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Enterprise Systems</p>
            </div>

        </div>

    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-24 bg-black text-white">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Heading -->
        <div class="text-center mb-16">
            <p class="text-blue-500 font-semibold tracking-wide mb-2">
                My Skills
            </p>

            <h2 class="text-4xl md:text-5xl font-bold">
                Technologies & Tools
            </h2>

            <div class="mt-3 w-20 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        <!-- Skills Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-8">

            @php
            $skills = [
                ['name' => 'HTML5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg'],
                ['name' => 'CSS3', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg'],
                ['name' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg'],
                ['name' => 'jQuery', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/jquery/jquery-original.svg'],
                ['name' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg'],
                ['name' => 'Laravel', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg'],
                ['name' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg'],
                ['name' => 'WordPress', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/wordpress/wordpress-original.svg'],
                ['name' => 'Git', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg'],
                ['name' => 'APIs (Postman)', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/postman/postman-original.svg'],
            ];
            @endphp

            @foreach($skills as $skill)
            <div class="group bg-gray-900 border border-gray-800 rounded-xl p-8 flex flex-col items-center justify-center hover:border-blue-500 hover:shadow-[0_0_25px_#3b82f6] transition duration-300 transform hover:-translate-y-2">
                <img 
                    src="{{ $skill['icon'] }}" 
                    alt="{{ $skill['name'] }}" 
                    class="w-14 h-14 mb-4 group-hover:scale-110 transition"
                    loading="lazy"
                />

                <p class="font-semibold tracking-wide text-gray-200 group-hover:text-blue-400">
                    {{ $skill['name'] }}
                </p>
            </div>
            @endforeach

        </div>
    </div>
</section>

<!-- Hire Me Section -->
<section id="hire" class="py-28 bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <p class="uppercase tracking-widest text-blue-200 font-semibold mb-3">
            Hire Me
        </p>

        <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
            Looking for a Reliable <br />
            <span class="text-yellow-300">PHP Full Stack Developer?</span>
        </h2>

        <p class="mt-6 text-blue-100 max-w-3xl mx-auto text-lg leading-relaxed">
            I specialize in building <strong>secure, scalable, and high-performance web applications</strong> 
            using <strong>Laravel, PHP, MySQL, JavaScript, and WordPress</strong>. 
            From business websites to enterprise tools, I deliver solutions that are fast, reliable, and built to scale.
        </p>

        <!-- Highlights -->
        <div class="mt-12 grid md:grid-cols-3 gap-8 text-left">

            <div class="bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition">
                <h3 class="text-xl font-bold mb-2">⚡ Fast & Efficient</h3>
                <p class="text-blue-100">
                    Clean, optimized, and maintainable code with performance in mind.
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition">
                <h3 class="text-xl font-bold mb-2">🔐 Secure & Scalable</h3>
                <p class="text-blue-100">
                    Secure architecture following best practices for long-term growth.
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-xl p-6 hover:bg-white/20 transition">
                <h3 class="text-xl font-bold mb-2">💼 Real Business Experience</h3>
                <p class="text-blue-100">
                    Experience with CRM systems, GRC tools, dashboards, and enterprise applications.
                </p>
            </div>

        </div>

        <!-- CTA Buttons -->
        <div class="mt-14 flex justify-center gap-5 flex-wrap">

            <a 
                href="#contact"
                class="px-8 py-3 bg-white text-blue-700 font-semibold rounded-lg shadow-lg hover:bg-gray-100 transition"
            >
                Contact Me
            </a>

            <a 
                href="/download-cv"
                class="px-8 py-3 border border-white/60 rounded-lg hover:bg-white/10 transition"
            >
                Download CV
            </a>

        </div>

    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-28 bg-gray-50 dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">

        <!-- Left Info -->
        <div>
            <p class="text-blue-500 font-semibold tracking-widest mb-3 uppercase">
                Contact Me
            </p>

            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight">
                Let's Build Something <span class="text-blue-600">Great Together</span>
            </h2>

            <p class="mt-6 text-gray-600 dark:text-gray-400 text-lg leading-relaxed">
                Have a project idea, job opportunity, or collaboration in mind?  
                Feel free to reach out — I'm always open to discussing new challenges.
            </p>

            <!-- Contact Details -->
            <div class="mt-10 space-y-5">

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center text-blue-600 text-xl">
                        📧
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Email</p>
                        <p class="font-semibold text-gray-800 dark:text-white">
                            shivam28203@gmail.com
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center text-blue-600 text-xl">
                        📍
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Location</p>
                        <p class="font-semibold text-gray-800 dark:text-white">
                            Mumbai, India
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center text-blue-600 text-xl">
                        💼
                    </div>
                    <div>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">Open For</p>
                        <p class="font-semibold text-gray-800 dark:text-white">
                            Full-Time • Freelance • Remote
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Right Form -->
        <form  class="bg-white dark:bg-gray-900 p-10 rounded-2xl shadow-xl space-y-6" id="contactForm">
            @csrf
            <div>
                <label class="text-gray-700 dark:text-gray-300 text-sm font-medium">
                    Full Name
                </label>
                <input
                    type="text"
                    name="name"
                    placeholder="Enter your name"
                    value="{{ old('name') }}"
                    class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                />
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 text-sm font-medium">
                    Email Address
                </label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    value="{{ old('email') }}"
                    class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                />
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 text-sm font-medium">
                    Subject
                </label>
                <input
                    type="text"
                    name="subject"
                    placeholder="Project / Job / Inquiry"
                    value="{{ old('subject') }}"
                    class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none"
                />
            </div>

            <div>
                <label class="text-gray-700 dark:text-gray-300 text-sm font-medium">
                    Message
                </label>
                <textarea
                    rows="5"
                    name="message"
                    placeholder="Write your message here..."
                    class="w-full mt-2 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                    required
                >{{ old('message') }}</textarea>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg"
            >
                Send Message 🚀
            </button>

        </form>

    </div>
</section>

@endsection

@push('styles')
<style>
    /* Fade In Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 1s ease-out;
    }

    /* Slow Spin Animation */
    @keyframes spinSlow {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin-slow {
        animation: spinSlow 20s linear infinite;
    }

    /* Gradient Text Support for older browsers */
    .bg-clip-text {
        -webkit-background-clip: text;
        background-clip: text;
    }
</style>
@endpush
