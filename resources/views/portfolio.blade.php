<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sase Aditya - Senior Developer, Tech Lead, Project Manager</title>
    <meta name="description" content="Portfolio of Sase Aditya - Senior Full Stack Developer specializing in Laravel, React, Angular, and modern web technologies.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 font-sans antialiased">

    <!-- Navigation -->
    <nav x-data="{ scrolled: false, mobileMenuOpen: false, activeSection: 'home' }"
         @scroll.window="
            scrolled = window.pageYOffset > 50;
            let sections = ['home', 'about', 'skills', 'projects', 'experience', 'certifications', 'contact'];
            for (let section of sections) {
                let element = document.getElementById(section);
                if (element) {
                    let rect = element.getBoundingClientRect();
                    if (rect.top <= 150 && rect.bottom >= 150) {
                        activeSection = section;
                        break;
                    }
                }
            }
         "
         :class="scrolled ? 'bg-gray-900/95 backdrop-blur-sm shadow-lg' : 'bg-transparent'"
         class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="#home" class="text-xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent hover:from-purple-300 hover:to-pink-300 transition-all duration-300">
                    Sase Aditya
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="nav-link" :class="activeSection === 'home' ? 'nav-link-active' : ''">Home</a>
                    <a href="#about" class="nav-link" :class="activeSection === 'about' ? 'nav-link-active' : ''">About</a>
                    <a href="#skills" class="nav-link" :class="activeSection === 'skills' ? 'nav-link-active' : ''">Skills</a>
                    <a href="#projects" class="nav-link" :class="activeSection === 'projects' ? 'nav-link-active' : ''">Projects</a>
                    <a href="#experience" class="nav-link" :class="activeSection === 'experience' ? 'nav-link-active' : ''">Experience</a>
                    <a href="#certifications" class="nav-link" :class="activeSection === 'certifications' ? 'nav-link-active' : ''">Certifications</a>
                    <a href="#contact" class="nav-btn-contact">Contact</a>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-300 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95"
             class="md:hidden bg-gray-900 border-t border-gray-800">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="#home" @click="mobileMenuOpen = false" class="mobile-nav-link">Home</a>
                <a href="#about" @click="mobileMenuOpen = false" class="mobile-nav-link">About</a>
                <a href="#skills" @click="mobileMenuOpen = false" class="mobile-nav-link">Skills</a>
                <a href="#projects" @click="mobileMenuOpen = false" class="mobile-nav-link">Projects</a>
                <a href="#experience" @click="mobileMenuOpen = false" class="mobile-nav-link">Experience</a>
                <a href="#certifications" @click="mobileMenuOpen = false" class="mobile-nav-link">Certifications</a>
                <a href="#contact" @click="mobileMenuOpen = false" class="mobile-nav-btn-contact">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-blue-500 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-float" style="animation-delay: 4s;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative z-10">
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-bold mb-6 animate-fadeInUp">
                    Hi, I'm <span class="bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400 bg-clip-text text-transparent">Sase Aditya</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-400 mb-4 animate-fadeInUp" style="animation-delay: 0.2s;">
                    Senior Developer • Tech Lead • Project Manager
                </p>
                <p class="text-lg md:text-xl text-gray-500 mb-8 max-w-2xl mx-auto animate-fadeInUp" style="animation-delay: 0.4s;">
                    Crafting scalable, high-performance web applications with modern technologies and best practices
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeInUp" style="animation-delay: 0.6s;">
                    <a href="#projects" class="btn-primary">
                        View My Work
                    </a>
                    <a href="#contact" class="btn-secondary">
                        Get In Touch
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex justify-center gap-6 mt-12 animate-fadeInUp" style="animation-delay: 0.8s;">
                    <a href="https://www.linkedin.com/in/sase-aditya-237285169" target="_blank" class="social-link" aria-label="LinkedIn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/sase_aditya/" target="_blank" class="social-link" aria-label="Instagram">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://wa.me/6281249971861" target="_blank" class="social-link" aria-label="WhatsApp">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#about" class="text-gray-400 hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">About Me</h2>
                <div class="section-divider"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Photo Placeholder -->
                <div class="flex justify-center">
                    <div class="relative">
                        <div class="w-64 h-64 md:w-80 md:h-80 rounded-2xl bg-gradient-to-br from-purple-600 to-pink-600 p-1">
                            <div class="w-full h-full rounded-2xl bg-gray-800 flex items-center justify-center">
                                <svg class="w-32 h-32 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-float"></div>
                    </div>
                </div>

                <!-- About Content -->
                <div>
                    <h3 class="text-3xl font-bold mb-4 text-white">Full Stack Developer with 6+ Years of Experience</h3>
                    <p class="text-gray-400 mb-4 leading-relaxed">
                        Since 2018, I've been passionate about building robust, scalable web applications that solve real-world problems.
                        My journey started as a Full Stack Developer, and I've grown into leadership roles including Senior Developer,
                        Tech Lead, and Project Manager.
                    </p>
                    <p class="text-gray-400 mb-4 leading-relaxed">
                        I specialize in modern web technologies including Laravel, React, Angular, and Golang. I'm committed to writing
                        clean, maintainable code and following best practices. I thrive in collaborative environments and enjoy mentoring
                        junior developers.
                    </p>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        Currently available for remote work opportunities where I can contribute my expertise in full-stack development
                        and technical leadership.
                    </p>

                    <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download CV
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">Skills & Technologies</h2>
                <div class="section-divider"></div>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">
                    A comprehensive toolkit of modern technologies and frameworks I use to build exceptional digital experiences
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Languages -->
                <div class="skill-card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-purple-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 7H7v6h6V7z"/>
                                <path fill-rule="evenodd" d="M7 2a1 1 0 012 0v1h2V2a1 1 0 112 0v1h2a2 2 0 012 2v2h1a1 1 0 110 2h-1v2h1a1 1 0 110 2h-1v2a2 2 0 01-2 2h-2v1a1 1 0 11-2 0v-1H9v1a1 1 0 11-2 0v-1H5a2 2 0 01-2-2v-2H2a1 1 0 110-2h1V9H2a1 1 0 010-2h1V5a2 2 0 012-2h2V2zM5 5h10v10H5V5z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Languages</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag">PHP</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">Go</span>
                        <span class="skill-tag">HTML</span>
                        <span class="skill-tag">CSS</span>
                        <span class="skill-tag">SQL</span>
                    </div>
                </div>

                <!-- Frameworks -->
                <div class="skill-card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-pink-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Frameworks</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag">Laravel</span>
                        <span class="skill-tag">React</span>
                        <span class="skill-tag">Angular</span>
                        <span class="skill-tag">jQuery</span>
                        <span class="skill-tag">Alpine.js</span>
                    </div>
                </div>

                <!-- CSS & UI -->
                <div class="skill-card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a2 2 0 00-2 2v11a3 3 0 106 0V4a2 2 0 00-2-2H4zm1 14a1 1 0 100-2 1 1 0 000 2zm5-1.757l4.9-4.9a2 2 0 000-2.828L13.485 5.1a2 2 0 00-2.828 0L10 5.757v8.486zM16 18H9.071l6-6H16a2 2 0 012 2v2a2 2 0 01-2 2z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">CSS & UI</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag">Tailwind CSS</span>
                        <span class="skill-tag">Bootstrap</span>
                        <span class="skill-tag">Responsive Design</span>
                        <span class="skill-tag">UI/UX</span>
                    </div>
                </div>

                <!-- Database & Tools -->
                <div class="skill-card">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-green-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 12v3c0 1.657 3.134 3 7 3s7-1.343 7-3v-3c0 1.657-3.134 3-7 3s-7-1.343-7-3z"/>
                                <path d="M3 7v3c0 1.657 3.134 3 7 3s7-1.343 7-3V7c0 1.657-3.134 3-7 3S3 8.657 3 7z"/>
                                <path d="M17 5c0 1.657-3.134 3-7 3S3 6.657 3 5s3.134-3 7-3 7 1.343 7 3z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white">Database & Tools</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="skill-tag">MySQL</span>
                        <span class="skill-tag">Git</span>
                        <span class="skill-tag">RESTful API</span>
                        <span class="skill-tag">gRPC</span>
                        <span class="skill-tag">RabbitMQ</span>
                        <span class="skill-tag">Swagger</span>
                        <span class="skill-tag">Agile/Scrum</span>
                        <span class="skill-tag">Prompt Engineer</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">Featured Projects</h2>
                <div class="section-divider"></div>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">
                    A selection of projects that showcase my expertise in full-stack development
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="project-card group">
                    <div class="aspect-video bg-gradient-to-br from-purple-600 to-pink-600 rounded-lg mb-4 overflow-hidden">
                        <div class="w-full h-full bg-gray-800 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-16 h-16 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">E-Commerce Platform</h3>
                    <p class="text-gray-400 mb-4">A full-featured e-commerce solution with payment integration, inventory management, and admin dashboard.</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="tech-tag">Laravel</span>
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">Tailwind</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="text-purple-400 hover:text-purple-300 flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/>
                                <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/>
                            </svg>
                            Live Demo
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            GitHub
                        </a>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="project-card group">
                    <div class="aspect-video bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg mb-4 overflow-hidden">
                        <div class="w-full h-full bg-gray-800 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-16 h-16 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Project Management System</h3>
                    <p class="text-gray-400 mb-4">Comprehensive project tracking tool with team collaboration, task management, and reporting features.</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="tech-tag">Laravel</span>
                        <span class="tech-tag">Angular</span>
                        <span class="tech-tag">MySQL</span>
                        <span class="tech-tag">Bootstrap</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="text-purple-400 hover:text-purple-300 flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/>
                                <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/>
                            </svg>
                            Live Demo
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            GitHub
                        </a>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="project-card group">
                    <div class="aspect-video bg-gradient-to-br from-green-600 to-emerald-600 rounded-lg mb-4 overflow-hidden">
                        <div class="w-full h-full bg-gray-800 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-16 h-16 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Real-Time Analytics Dashboard</h3>
                    <p class="text-gray-400 mb-4">Interactive dashboard with real-time data visualization, charts, and business intelligence features.</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="tech-tag">Go</span>
                        <span class="tech-tag">React</span>
                        <span class="tech-tag">WebSocket</span>
                        <span class="tech-tag">PostgreSQL</span>
                    </div>
                    <div class="flex gap-4">
                        <a href="#" class="text-purple-400 hover:text-purple-300 flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"/>
                                <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z"/>
                            </svg>
                            Live Demo
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white flex items-center gap-1">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            GitHub
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section id="experience" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">Work Experience</h2>
                <div class="section-divider"></div>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">
                    My professional journey from Full Stack Developer to leadership roles
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                <!-- Timeline -->
                <div class="relative">
                    <!-- Vertical Line -->
                    <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 h-full w-0.5 bg-gradient-to-b from-purple-600 to-pink-600"></div>

                    <!-- Experience Item 1 -->
                    <div class="mb-12 flex flex-col md:flex-row items-start md:items-center w-full">
                        <div class="w-full md:w-1/2 md:pr-8 md:text-right mb-4 md:mb-0">
                            <div class="experience-card md:ml-auto">
                                <h3 class="text-xl font-bold text-white mb-1">Project Manager</h3>
                                <p class="text-purple-400 mb-2">Tech Company Inc.</p>
                                <p class="text-gray-500 text-sm mb-3">2024 - Present</p>
                                <ul class="text-gray-400 text-sm space-y-1">
                                    <li>• Leading cross-functional teams of 10+ developers</li>
                                    <li>• Managing multiple high-impact projects simultaneously</li>
                                    <li>• Implementing Agile methodologies and best practices</li>
                                </ul>
                            </div>
                        </div>
                        <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-gray-950"></div>
                        <div class="w-full md:w-1/2 md:pl-8"></div>
                    </div>

                    <!-- Experience Item 2 -->
                    <div class="mb-12 flex flex-col md:flex-row items-start md:items-center w-full">
                        <div class="w-full md:w-1/2 md:pr-8"></div>
                        <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-gray-950"></div>
                        <div class="w-full md:w-1/2 md:pl-8">
                            <div class="experience-card">
                                <h3 class="text-xl font-bold text-white mb-1">Tech Lead</h3>
                                <p class="text-purple-400 mb-2">Digital Solutions Ltd.</p>
                                <p class="text-gray-500 text-sm mb-3">2022 - 2024</p>
                                <ul class="text-gray-400 text-sm space-y-1">
                                    <li>• Architected scalable solutions for enterprise clients</li>
                                    <li>• Mentored junior and mid-level developers</li>
                                    <li>• Conducted code reviews and technical interviews</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Experience Item 3 -->
                    <div class="mb-12 flex flex-col md:flex-row items-start md:items-center w-full">
                        <div class="w-full md:w-1/2 md:pr-8 md:text-right mb-4 md:mb-0">
                            <div class="experience-card md:ml-auto">
                                <h3 class="text-xl font-bold text-white mb-1">Senior Full Stack Developer</h3>
                                <p class="text-purple-400 mb-2">Web Innovations Co.</p>
                                <p class="text-gray-500 text-sm mb-3">2020 - 2022</p>
                                <ul class="text-gray-400 text-sm space-y-1">
                                    <li>• Developed complex web applications using Laravel & React</li>
                                    <li>• Improved application performance by 40%</li>
                                    <li>• Collaborated with UX team on user-centric designs</li>
                                </ul>
                            </div>
                        </div>
                        <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-gray-950"></div>
                        <div class="w-full md:w-1/2 md:pl-8"></div>
                    </div>

                    <!-- Experience Item 4 -->
                    <div class="flex flex-col md:flex-row items-start md:items-center w-full">
                        <div class="w-full md:w-1/2 md:pr-8"></div>
                        <div class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-gray-950"></div>
                        <div class="w-full md:w-1/2 md:pl-8">
                            <div class="experience-card">
                                <h3 class="text-xl font-bold text-white mb-1">Full Stack Developer</h3>
                                <p class="text-purple-400 mb-2">StartUp Ventures</p>
                                <p class="text-gray-500 text-sm mb-3">2018 - 2020</p>
                                <ul class="text-gray-400 text-sm space-y-1">
                                    <li>• Built responsive web applications from scratch</li>
                                    <li>• Integrated third-party APIs and payment gateways</li>
                                    <li>• Maintained and optimized database performance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications Section -->
    <section id="certifications" class="py-20 bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">Certifications & Achievements</h2>
                <div class="section-divider"></div>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">
                    Professional certifications and recognitions
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <!-- Certification Placeholder 1 -->
                <div class="cert-card">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                                <path d="M3 8a2 2 0 012-2v10h8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-1">AWS Certified Developer</h3>
                            <p class="text-gray-400 text-sm mb-1">Amazon Web Services</p>
                            <p class="text-gray-500 text-xs">2023</p>
                        </div>
                    </div>
                </div>

                <!-- Certification Placeholder 2 -->
                <div class="cert-card">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-pink-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-pink-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                                <path d="M3 8a2 2 0 012-2v10h8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-1">Certified Scrum Master</h3>
                            <p class="text-gray-400 text-sm mb-1">Scrum Alliance</p>
                            <p class="text-gray-500 text-xs">2022</p>
                        </div>
                    </div>
                </div>

                <!-- Certification Placeholder 3 -->
                <div class="cert-card">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"/>
                                <path d="M3 8a2 2 0 012-2v10h8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-1">Laravel Certified</h3>
                            <p class="text-gray-400 text-sm mb-1">Laravel LLC</p>
                            <p class="text-gray-500 text-xs">2021</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-center text-gray-500 mt-8 text-sm">
                * Placeholder certifications - Replace with your actual certifications
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="section-title">Get In Touch</h2>
                <div class="section-divider"></div>
                <p class="text-gray-400 mt-4 max-w-2xl mx-auto">
                    Have a project in mind or want to collaborate? Feel free to reach out!
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-12 max-w-5xl mx-auto">
                <!-- Contact Info -->
                <div>
                    <h3 class="text-2xl font-bold text-white mb-6">Contact Information</h3>

                    <div class="space-y-6">
                        <!-- Email -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-purple-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Email</p>
                                <a href="mailto:adityasase@gmail.com" class="text-white hover:text-purple-400 transition-colors">
                                    adityasase@gmail.com
                                </a>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-green-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm mb-1">WhatsApp</p>
                                <a href="https://wa.me/6281249971861" target="_blank" class="text-white hover:text-purple-400 transition-colors">
                                    +62 812-4997-1861
                                </a>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-blue-600/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Availability</p>
                                <p class="text-white">Available for remote work</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="mt-8">
                        <p class="text-gray-400 text-sm mb-4">Follow me on social media</p>
                        <div class="flex gap-4">
                            <a href="https://www.linkedin.com/in/sase-aditya-237285169" target="_blank" class="contact-social-link">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="https://www.instagram.com/sase_aditya/" target="_blank" class="contact-social-link">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            <a href="https://wa.me/6281249971861" target="_blank" class="contact-social-link">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div>
                    <h3 class="text-2xl font-bold text-white mb-6">Send a Message</h3>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-600/20 border border-green-600 rounded-lg text-green-400">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label for="name" class="block text-gray-400 text-sm mb-2">Your Name</label>
                            <input type="text" id="name" name="name" required
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-purple-500 transition-colors"
                                   placeholder="John Doe">
                            @error('name')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-gray-400 text-sm mb-2">Your Email</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-purple-500 transition-colors"
                                   placeholder="john@example.com">
                            @error('email')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-gray-400 text-sm mb-2">Your Message</label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-purple-500 transition-colors resize-none"
                                      placeholder="Tell me about your project..."></textarea>
                            @error('message')
                                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:from-purple-700 hover:to-pink-700 transition-all duration-300 shadow-lg hover:shadow-purple-500/50">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 bg-gray-900 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-400">
                    &copy; {{ date('Y') }} Sase Aditya. All rights reserved.
                </p>
                <p class="text-gray-500 text-sm mt-2">
                    Built with Laravel & Tailwind CSS
                </p>
            </div>
        </div>
    </footer>

    <style>
        .nav-link {
            position: relative;
            color: rgb(209 213 219);
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, rgb(192 132 252), rgb(244 114 182));
            transition: width 0.3s ease;
        }
        .nav-link:hover {
            color: white;
            transform: scale(1.05);
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link-active {
            color: white !important;
        }
        .nav-link-active::after {
            width: 100% !important;
        }
        .nav-btn-contact {
            padding: 0.5rem 1rem;
            background: linear-gradient(to right, rgb(147 51 234), rgb(219 39 119));
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(147, 51, 234, 0.3);
        }
        .nav-btn-contact:hover {
            background: linear-gradient(to right, rgb(126 34 206), rgb(190 24 93));
            box-shadow: 0 20px 25px -5px rgba(147, 51, 234, 0.5);
            transform: scale(1.05);
        }
        .mobile-nav-link {
            display: block;
            padding: 0.5rem 0.75rem;
            color: rgb(209 213 219);
            border-radius: 0.375rem;
            transition: all 0.3s ease;
        }
        .mobile-nav-link:hover {
            color: white;
            background-color: rgb(31 41 55);
            transform: translateX(0.5rem);
        }
        .mobile-nav-btn-contact {
            display: block;
            padding: 0.5rem 0.75rem;
            margin: 0.5rem;
            margin-top: 0.5rem;
            background: linear-gradient(to right, rgb(147 51 234), rgb(219 39 119));
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(147, 51, 234, 0.3);
        }
        .mobile-nav-btn-contact:hover {
            background: linear-gradient(to right, rgb(126 34 206), rgb(190 24 93));
            box-shadow: 0 20px 25px -5px rgba(147, 51, 234, 0.5);
        }
        .btn-primary {
            padding: 0.75rem 2rem;
            background: linear-gradient(to right, rgb(147 51 234), rgb(219 39 119));
            color: white;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }
        .btn-primary:hover {
            background: linear-gradient(to right, rgb(126 34 206), rgb(190 24 93));
            box-shadow: 0 20px 25px -5px rgba(147, 51, 234, 0.5);
            transform: scale(1.05);
        }
        .btn-secondary {
            padding: 0.75rem 2rem;
            border: 2px solid rgb(168 85 247);
            color: rgb(192 132 252);
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: rgb(168 85 247);
            color: white;
            transform: scale(1.05);
            box-shadow: 0 20px 25px -5px rgba(168, 85, 247, 0.3);
        }
        .social-link {
            width: 3rem;
            height: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background-color: rgba(31, 41, 55, 0.5);
            color: rgb(156 163 175);
            transition: all 0.3s ease;
        }
        .social-link:hover {
            color: white;
            background: linear-gradient(to right, rgb(147 51 234), rgb(219 39 119));
            transform: scale(1.1) rotate(6deg);
            box-shadow: 0 20px 25px -5px rgba(147, 51, 234, 0.5);
        }
        .section-title {
            @apply text-4xl md:text-5xl font-bold text-white;
        }
        .section-divider {
            @apply w-20 h-1 bg-gradient-to-r from-purple-600 to-pink-600 mx-auto mt-4;
        }
        .skill-card {
            @apply bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border border-gray-700 hover:border-purple-500 transition-all duration-300 hover:transform hover:scale-105;
        }
        .skill-tag {
            @apply px-3 py-1 bg-gray-700/50 text-gray-300 rounded-full text-sm hover:bg-purple-600/30 hover:text-purple-300 transition-colors;
        }
        .project-card {
            @apply bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border border-gray-700 hover:border-purple-500 transition-all duration-300 hover:transform hover:scale-105;
        }
        .tech-tag {
            @apply px-2 py-1 bg-gray-700 text-gray-300 rounded text-xs;
        }
        .experience-card {
            @apply bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border border-gray-700 max-w-md;
        }
        .cert-card {
            @apply bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border border-gray-700 hover:border-purple-500 transition-all duration-300;
        }
        .contact-social-link {
            @apply w-12 h-12 bg-gray-800 hover:bg-purple-600 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all duration-300;
        }
    </style>

</body>
</html>

