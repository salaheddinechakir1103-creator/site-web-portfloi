<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salah Eddine Chakir | Développeur Web & Mobile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1', // Indigo
                        secondary: '#ec4899', // Pink
                        accent: '#8b5cf6', // Violet
                        dark: '#0f172a',
                        darker: '#020617',
                        github: '#24292e',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'blob': 'blob 7s infinite',
                        'spin-slow': 'spin 8s linear infinite',
                        'bounce-slow': 'bounce 3s infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            background-color: #020617;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-attachment: fixed;
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .glass-nav {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
            transition: 0.5s;
        }

        .glass-card:hover::before {
            left: 100%;
        }

        .glass-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(99, 102, 241, 0.5); /* Primary color */
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3);
        }
        
        .blob-bg {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.4;
            animation: blob 10s infinite;
        }

        /* Typing Effect */
        .typing-container {
            display: inline-block;
        }
        .typing-text {
            border-right: 4px solid #6366f1;
            white-space: nowrap;
            overflow: hidden;
            animation: blink-caret 0.75s step-end infinite;
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #6366f1 }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #020617; 
        }
        ::-webkit-scrollbar-thumb {
            background: #6366f1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #4f46e5; 
        }

        /* Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(to right, #6366f1, #ec4899);
            z-index: 100;
            transition: width 0.1s;
        }
    </style>
</head>
<body class="bg-darker text-gray-200 font-sans antialiased overflow-x-hidden selection:bg-primary selection:text-white" 
      x-data="{ 
          mobileMenuOpen: false, 
          typeValue: '', 
          typeStatus: false, 
          typeArray: ['Développeur Web', 'Développeur Mobile', 'Full Stack Laravel/React', 'Créateur de Solutions'], 
          typeCharIndex: 0, 
          typeArrayIndex: 0, 
          typeSpeed: 100,
          scrolled: false,
          scrollProgress: 0
      }" 
      x-init="
          window.addEventListener('scroll', () => {
              scrolled = window.scrollY > 20;
              const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
              const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
              scrollProgress = (winScroll / height) * 100;
          });
          setInterval(() => {
              if(!typeStatus) {
                  if(typeCharIndex < typeArray[typeArrayIndex].length) {
                      typeValue += typeArray[typeArrayIndex].charAt(typeCharIndex);
                      typeCharIndex++;
                  } else {
                      typeStatus = true;
                      setTimeout(() => {
                          typeStatus = true; 
                      }, 2000);
                  }
              } else {
                  if(typeCharIndex > 0) {
                      typeValue = typeArray[typeArrayIndex].substring(0, typeCharIndex - 1);
                      typeCharIndex--;
                  } else {
                      typeStatus = false;
                      typeArrayIndex++;
                      if(typeArrayIndex >= typeArray.length) typeArrayIndex = 0;
                  }
              }
          }, 100);
      " 
      onload="AOS.init({duration: 1000, once: true, offset: 100});">

    <!-- Scroll Progress -->
    <div class="scroll-progress" :style="'width: ' + scrollProgress + '%'"></div>

    <!-- Decorative Background Blobs -->
    <div class="blob-bg bg-primary w-96 h-96 rounded-full top-0 left-0 -translate-x-1/2 -translate-y-1/2"></div>
    <div class="blob-bg bg-secondary w-96 h-96 rounded-full bottom-0 right-0 translate-x-1/2 translate-y-1/2" style="animation-delay: -5s;"></div>
    <div class="blob-bg bg-accent w-80 h-80 rounded-full top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20" style="animation-delay: -2s;"></div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300" :class="{ 'glass-nav py-2': scrolled, 'bg-transparent py-4': !scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex-shrink-0 flex items-center gap-2 group cursor-pointer">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-primary/50 group-hover:rotate-12 transition-transform duration-300">
                        SC
                    </div>
                    <span class="text-2xl font-bold text-white tracking-tight">
                        Salah<span class="text-primary">Eddine</span>
                    </span>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#home" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors relative group">
                            Accueil
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        <a href="#about" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors relative group">
                            À propos
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        <a href="#skills" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors relative group">
                            Compétences
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        <a href="#github-projects" class="hover:text-primary px-3 py-2 rounded-md text-sm font-medium transition-colors relative group">
                            <i class="fab fa-github mr-1"></i> Projets
                            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
                        </a>
                        <a href="#contact" class="bg-gradient-to-r from-primary to-accent hover:from-accent hover:to-primary text-white px-6 py-2.5 rounded-full text-sm font-medium transition-all shadow-lg hover:shadow-primary/50 transform hover:-translate-y-0.5 border border-white/10">
                            Me contacter
                        </a>
                    </div>
                </div>
                <div class="-mr-2 flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-white/10 focus:outline-none transition-colors">
                        <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden glass border-b border-gray-700/50 backdrop-blur-xl absolute w-full">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#home" @click="mobileMenuOpen = false" class="text-gray-300 hover:text-white hover:bg-white/5 block px-3 py-2 rounded-md text-base font-medium transition-colors">Accueil</a>
                <a href="#about" @click="mobileMenuOpen = false" class="text-gray-300 hover:text-white hover:bg-white/5 block px-3 py-2 rounded-md text-base font-medium transition-colors">À propos</a>
                <a href="#skills" @click="mobileMenuOpen = false" class="text-gray-300 hover:text-white hover:bg-white/5 block px-3 py-2 rounded-md text-base font-medium transition-colors">Compétences</a>
                <a href="#github-projects" @click="mobileMenuOpen = false" class="text-gray-300 hover:text-white hover:bg-white/5 block px-3 py-2 rounded-md text-base font-medium transition-colors">Projets GitHub</a>
                <a href="#contact" @click="mobileMenuOpen = false" class="text-primary hover:text-white hover:bg-white/5 block px-3 py-2 rounded-md text-base font-medium transition-colors">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center relative z-10">
            <div class="md:w-1/2 text-center md:text-left z-10" data-aos="fade-right" data-aos-duration="1200">
                <div class="inline-flex items-center gap-2 px-4 py-2 mb-8 text-xs font-bold tracking-wider text-primary uppercase bg-primary/10 rounded-full border border-primary/20 backdrop-blur-sm animate-bounce-slow">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    Open to Work
                </div>
                <h1 class="text-5xl md:text-7xl font-bold leading-tight mb-6 tracking-tight">
                    Je suis <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-secondary to-accent typing-text" x-text="typeValue"></span>
                    <span class="animate-blink border-r-4 border-primary ml-1"></span>
                </h1>
                <p class="text-xl text-gray-400 mb-8 max-w-lg mx-auto md:mx-0 leading-relaxed">
                    Développeur passionné créant des expériences <span class="text-white font-semibold">Web & Mobile</span> modernes et performantes.
                    Expertise en <span class="text-primary">Laravel</span>, <span class="text-secondary">React</span> et <span class="text-accent">Flutter</span>.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="bg-[#24292e] hover:bg-black text-white px-8 py-4 rounded-xl font-bold transition-all shadow-lg hover:shadow-gray-900/50 flex items-center justify-center gap-3 transform hover:-translate-y-1 hover:scale-105">
                        <i class="fab fa-github text-2xl"></i> 
                        <span>Mon GitHub</span>
                    </a>
                    <a href="#contact" class="glass hover:bg-white/10 text-white px-8 py-4 rounded-xl font-bold transition-all flex items-center justify-center border border-white/10 hover:border-white/20 transform hover:-translate-y-1 hover:scale-105">
                        Me contacter
                    </a>
                </div>
                
                <div class="mt-12 flex items-center justify-center md:justify-start gap-8">
                    <i class="fab fa-laravel text-4xl text-gray-500 hover:text-[#FF2D20] transition-colors transform hover:scale-125 duration-300 cursor-pointer" title="Laravel"></i>
                    <i class="fab fa-react text-4xl text-gray-500 hover:text-[#61DAFB] transition-colors transform hover:scale-125 duration-300 cursor-pointer" title="React"></i>
                    <i class="fab fa-android text-4xl text-gray-500 hover:text-[#3DDC84] transition-colors transform hover:scale-125 duration-300 cursor-pointer" title="Android/Flutter"></i>
                    <i class="fab fa-apple text-4xl text-gray-500 hover:text-white transition-colors transform hover:scale-125 duration-300 cursor-pointer" title="iOS"></i>
                    <i class="fas fa-database text-4xl text-gray-500 hover:text-green-500 transition-colors transform hover:scale-125 duration-300 cursor-pointer" title="Database"></i>
                </div>
            </div>
            
            <!-- Abstract 3D-like Element -->
            <div class="md:w-1/2 mt-12 md:mt-0 relative z-10 flex justify-center" data-aos="fade-left" data-aos-duration="1200">
                <div class="relative w-80 h-80 md:w-96 md:h-96 animate-float">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary to-accent rounded-full blur-3xl opacity-20 animate-pulse-slow"></div>
                    <div class="relative z-10 w-full h-full glass-card rounded-2xl p-6 border border-white/10 transform rotate-6 hover:rotate-0 transition-all duration-700 shadow-2xl shadow-primary/20">
                        <div class="flex gap-2 mb-6">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="space-y-4 font-mono text-sm leading-relaxed">
                            <div class="flex"><span class="text-purple-400">const</span> <span class="text-yellow-300 ml-2">developer</span> = <span class="text-white ml-2">{</span></div>
                            <div class="pl-4"><span class="text-blue-300">name</span>: <span class="text-green-300">"Salah Eddine"</span>,</div>
                            <div class="pl-4"><span class="text-blue-300">role</span>: <span class="text-green-300">"Full Stack Dev et Mobile Dev"</span>,</div>
                            <div class="pl-4"><span class="text-blue-300">skills</span>: [</div>
                            <div class="pl-8"><span class="text-green-300">"Laravel"</span>, <span class="text-green-300">"React"</span>,<span class="text-green-300">"php"</span>,<span class="text-green-300">"js"</span>,</div>
                            <div class="pl-8"><span class="text-green-300">"Flutter"</span>, <span class="text-green-300">"dart"</span>, <span class="text-green-300">"java"</span>, <span class="text-green-300">"python"</span>,</div>
                            <div class="pl-4">],</div>
                            <div class="pl-4"><span class="text-blue-300">github</span>: <span class="text-green-300">"@salaheddinechakir1103"</span></div>
                            <div class="text-white">};</div>
                            <div class="mt-4 flex"><span class="text-purple-400">await</span> <span class="text-blue-400 ml-2">hire</span>(<span class="text-yellow-300">developer</span>);</div>
                        </div>
                    </div>
                    <!-- Floating Icons -->
                    <div class="absolute -top-10 -right-10 w-20 h-20 glass rounded-xl flex items-center justify-center animate-bounce-slow" style="animation-delay: 1s;">
                        <i class="fab fa-laravel text-4xl text-[#FF2D20]"></i>
                    </div>
                    <div class="absolute -bottom-5 -left-10 w-16 h-16 glass rounded-xl flex items-center justify-center animate-bounce-slow" style="animation-delay: 2s;">
                        <i class="fab fa-react text-3xl text-[#61DAFB]"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-primary font-bold tracking-wider uppercase text-sm">Qui suis-je ?</span>
                <h2 class="text-3xl md:text-5xl font-bold mt-2 mb-4">À Propos de Moi</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 text-gray-300 text-lg leading-relaxed" data-aos="fade-right">
                    <p>
                        Bonjour ! Je suis <span class="text-white font-bold text-xl">Salah Eddine Chakir</span>, un développeur passionné basé à <span class="text-primary font-bold">Fès, Maroc</span>.
                    </p>
                    <p>
                        Avec une solide expertise en développement <span class="text-secondary font-bold">Web et Mobile</span>, je transforme des idées complexes en solutions digitales élégantes. Ma stack technique de prédilection inclut 
                        <span class="text-white bg-primary/20 px-2 py-1 rounded">Laravel</span>, 
                        <span class="text-white bg-secondary/20 px-2 py-1 rounded">React</span> et 
                        <span class="text-white bg-accent/20 px-2 py-1 rounded">Flutter</span>.
                    </p>
                    <p>
                        Que ce soit pour une application mobile native, une plateforme web complexe ou une API robuste, je m'engage à livrer un code propre, performant et maintenable.
                    </p>
                    <div class="flex gap-4 pt-4">
                        <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="w-12 h-12 rounded-full glass flex items-center justify-center text-white hover:bg-white/20 transition-all transform hover:scale-110 hover:rotate-12 border border-white/5"><i class="fab fa-github text-2xl"></i></a>
                        <a href="#" class="w-12 h-12 rounded-full glass flex items-center justify-center text-blue-400 hover:bg-white/20 transition-all transform hover:scale-110 hover:rotate-12 border border-white/5"><i class="fab fa-linkedin-in text-2xl"></i></a>
                        <a href="https://wa.me/212644313603" target="_blank" class="w-12 h-12 rounded-full glass flex items-center justify-center text-green-400 hover:bg-white/20 transition-all transform hover:scale-110 hover:rotate-12 border border-white/5"><i class="fab fa-whatsapp text-2xl"></i></a>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4" data-aos="fade-left">
                    <div class="glass-card p-6 rounded-2xl group text-center hover:bg-white/5 border-t-4 border-primary">
                        <div class="w-14 h-14 mx-auto bg-primary/20 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-layer-group text-2xl text-primary"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-1">Full Stack</h3>
                        <p class="text-gray-400 text-xs">Web Apps complètes</p>
                    </div>
                    <div class="glass-card p-6 rounded-2xl group text-center hover:bg-white/5 border-t-4 border-secondary">
                        <div class="w-14 h-14 mx-auto bg-secondary/20 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-mobile-alt text-2xl text-secondary"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-1">Mobile Dev</h3>
                        <p class="text-gray-400 text-xs">iOS & Android</p>
                    </div>
                    <div class="glass-card p-6 rounded-2xl group text-center hover:bg-white/5 border-t-4 border-accent">
                        <div class="w-14 h-14 mx-auto bg-accent/20 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-database text-2xl text-accent"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-1">Backend</h3>
                        <p class="text-gray-400 text-xs">API & Database</p>
                    </div>
                    <div class="glass-card p-6 rounded-2xl group text-center hover:bg-white/5 border-t-4 border-green-500">
                        <div class="w-14 h-14 mx-auto bg-green-500/20 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-magic text-2xl text-green-500"></i>
                        </div>
                        <h3 class="text-lg font-bold mb-1">UI / UX</h3>
                        <p class="text-gray-400 text-xs">Design Moderne</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-20 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-primary/5 to-transparent pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-secondary font-bold tracking-wider uppercase text-sm">Expertise</span>
                <h2 class="text-3xl md:text-5xl font-bold mt-2 mb-4">Mes Compétences</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-secondary to-primary mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Skill Category: Backend -->
                <div class="glass-card p-8 rounded-2xl hover:border-primary/50 transition-colors" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center">
                            <i class="fas fa-server text-primary"></i>
                        </div>
                        Backend
                    </h3>
                    <div class="space-y-6">
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-primary transition-colors"><i class="fab fa-laravel text-red-500"></i> Laravel</span>
                                <span class="text-sm text-gray-400">95%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-primary to-secondary h-full rounded-full group-hover:animate-pulse" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-primary transition-colors"><i class="fab fa-java text-orange-500"></i> Java</span>
                                <span class="text-sm text-gray-400">85%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-primary to-secondary h-full rounded-full group-hover:animate-pulse" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-primary transition-colors"><i class="fas fa-database text-blue-400"></i> MySQL / MongoDB</span>
                                <span class="text-sm text-gray-400">90%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-primary to-secondary h-full rounded-full group-hover:animate-pulse" style="width: 90%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skill Category: Frontend -->
                <div class="glass-card p-8 rounded-2xl hover:border-secondary/50 transition-colors" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-secondary/20 flex items-center justify-center">
                            <i class="fas fa-code text-secondary"></i>
                        </div>
                        Frontend
                    </h3>
                    <div class="space-y-6">
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-secondary transition-colors"><i class="fab fa-react text-blue-400"></i> React.js</span>
                                <span class="text-sm text-gray-400">85%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-secondary to-accent h-full rounded-full group-hover:animate-pulse" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-secondary transition-colors"><i class="fab fa-js text-yellow-400"></i> JavaScript</span>
                                <span class="text-sm text-gray-400">90%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-secondary to-accent h-full rounded-full group-hover:animate-pulse" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-secondary transition-colors"><i class="fab fa-css3-alt text-blue-500"></i> Tailwind CSS</span>
                                <span class="text-sm text-gray-400">95%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-secondary to-accent h-full rounded-full group-hover:animate-pulse" style="width: 95%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skill Category: Mobile -->
                <div class="glass-card p-8 rounded-2xl hover:border-accent/50 transition-colors" data-aos="fade-up" data-aos-delay="300">
                    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-accent/20 flex items-center justify-center">
                            <i class="fas fa-mobile-alt text-accent"></i>
                        </div>
                        Mobile
                    </h3>
                    <div class="space-y-6">
                        <div class="group">
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium flex items-center gap-2 group-hover:text-accent transition-colors"><i class="fab fa-android text-green-500"></i> Flutter / Dart</span>
                                <span class="text-sm text-gray-400">85%</span>
                            </div>
                            <div class="w-full bg-gray-700/50 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-accent to-primary h-full rounded-full group-hover:animate-pulse" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="mt-6 p-4 bg-white/5 rounded-xl border border-white/5 relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-white/10 to-transparent rounded-bl-full"></div>
                            <p class="text-sm text-gray-300 italic relative z-10">
                                "La mobilité est l'avenir. Je crée des applications fluides, réactives et centrées sur l'utilisateur pour iOS et Android."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GitHub Projects Section -->
    <section id="github-projects" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16" data-aos="fade-up">
                <div class="text-center md:text-left w-full md:w-auto">
                    <span class="text-accent font-bold tracking-wider uppercase text-sm">Portfolio</span>
                    <h2 class="text-3xl md:text-5xl font-bold mt-2 mb-2"><i class="fab fa-github"></i> Projets GitHub</h2>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-primary to-accent rounded-full md:mx-0 mx-auto"></div>
                </div>
                <a href="https://github.com/salaheddinechakir1103-creator?tab=repositories" target="_blank" class="hidden md:inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition-all group">
                    <span>Voir tous les dépôts</span>
                    <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- GitHub Repo Card 1 -->
                <div class="glass-card p-8 rounded-2xl group relative overflow-hidden flex flex-col h-full" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:rotate-12 group-hover:scale-110 duration-500">
                        <i class="fab fa-github text-9xl"></i>
                    </div>
                    <div class="flex items-center gap-3 mb-4 text-primary">
                        <i class="fas fa-book-bookmark text-xl"></i>
                        <span class="font-bold text-lg">Portfolio-Laravel</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                        Mon portfolio personnel développé avec Laravel, Alpine.js et Tailwind CSS. Design moderne Glassmorphism.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-red-500/10 text-red-400 text-xs rounded border border-red-500/20">Laravel</span>
                        <span class="px-2 py-1 bg-blue-500/10 text-blue-400 text-xs rounded border border-blue-500/20">Tailwind</span>
                    </div>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700/50">
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1 hover:text-yellow-400 transition-colors"><i class="far fa-star"></i> 5</span>
                            <span class="flex items-center gap-1 hover:text-blue-400 transition-colors"><i class="fas fa-code-branch"></i> 2</span>
                        </div>
                        <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="text-sm font-medium hover:text-primary transition-colors flex items-center gap-1 group/link">
                            Voir le code <i class="fas fa-external-link-alt text-xs transform group-hover/link:translate-x-1 group-hover/link:-translate-y-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- GitHub Repo Card 2 -->
                <div class="glass-card p-8 rounded-2xl group relative overflow-hidden flex flex-col h-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:rotate-12 group-hover:scale-110 duration-500">
                        <i class="fab fa-github text-9xl"></i>
                    </div>
                    <div class="flex items-center gap-3 mb-4 text-secondary">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        <span class="font-bold text-lg">E-Commerce-Flutter</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                        Application mobile e-commerce complète avec backend Laravel API. Intégration paiement et notifications.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-blue-500/10 text-blue-400 text-xs rounded border border-blue-500/20">Flutter</span>
                        <span class="px-2 py-1 bg-green-500/10 text-green-400 text-xs rounded border border-green-500/20">API REST</span>
                    </div>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700/50">
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1 hover:text-yellow-400 transition-colors"><i class="far fa-star"></i> 12</span>
                            <span class="flex items-center gap-1 hover:text-blue-400 transition-colors"><i class="fas fa-code-branch"></i> 4</span>
                        </div>
                        <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="text-sm font-medium hover:text-secondary transition-colors flex items-center gap-1 group/link">
                            Voir le code <i class="fas fa-external-link-alt text-xs transform group-hover/link:translate-x-1 group-hover/link:-translate-y-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- GitHub Repo Card 3 -->
                <div class="glass-card p-8 rounded-2xl group relative overflow-hidden flex flex-col h-full" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity transform group-hover:rotate-12 group-hover:scale-110 duration-500">
                        <i class="fab fa-github text-9xl"></i>
                    </div>
                    <div class="flex items-center gap-3 mb-4 text-accent">
                        <i class="fas fa-tasks text-xl"></i>
                        <span class="font-bold text-lg">Task-Manager-React</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                        Gestionnaire de tâches moderne avec React, Redux et Firebase. Drag & Drop et collaboration temps réel.
                    </p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-yellow-500/10 text-yellow-400 text-xs rounded border border-yellow-500/20">React</span>
                        <span class="px-2 py-1 bg-orange-500/10 text-orange-400 text-xs rounded border border-orange-500/20">Firebase</span>
                    </div>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-700/50">
                        <div class="flex items-center gap-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1 hover:text-yellow-400 transition-colors"><i class="far fa-star"></i> 8</span>
                            <span class="flex items-center gap-1 hover:text-blue-400 transition-colors"><i class="fas fa-code-branch"></i> 1</span>
                        </div>
                        <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="text-sm font-medium hover:text-accent transition-colors flex items-center gap-1 group/link">
                            Voir le code <i class="fas fa-external-link-alt text-xs transform group-hover/link:translate-x-1 group-hover/link:-translate-y-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-12 text-center md:hidden">
                <a href="https://github.com/salaheddinechakir1103-creator?tab=repositories" target="_blank" class="inline-flex items-center gap-2 text-primary hover:text-white transition-colors px-6 py-3 rounded-full bg-white/5 border border-white/10">
                    Voir tous les dépôts <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-darker relative overflow-hidden">
        <!-- Grid Background -->
        <div class="absolute inset-0 bg-grid-slate-900/[0.04] bg-[bottom_1px_center] dark:bg-grid-slate-400/[0.05] [mask-image:linear-gradient(0deg,transparent,black)]"></div>
        <div class="absolute -left-20 top-20 w-72 h-72 bg-primary/20 rounded-full blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -right-20 bottom-20 w-72 h-72 bg-secondary/20 rounded-full blur-3xl opacity-20 animate-blob" style="animation-delay: 2s;"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-primary font-bold tracking-wider uppercase text-sm">Contact</span>
                <h2 class="text-3xl md:text-5xl font-bold mt-2 mb-4">Me Contacter</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full mb-6"></div>
                <p class="text-gray-400 text-lg">
                    Un projet en tête ? Discutons-en et voyons comment je peux vous aider.
                </p>
            </div>

            <div class="glass-card p-8 md:p-12 rounded-3xl shadow-2xl" data-aos="zoom-in">
                <form class="space-y-6" x-data="{ 
                    name: '', 
                    email: '', 
                    subject: '', 
                    message: '',
                    sendToWhatsapp() {
                        if(!this.name || !this.message) {
                            alert('Veuillez remplir au moins votre nom et votre message.');
                            return;
                        }
                        let text = `*Nouveau message du Portfolio*%0A%0A`;
                        text += `*Nom:* ${this.name}%0A`;
                        text += `*Email:* ${this.email}%0A`;
                        text += `*Sujet:* ${this.subject}%0A`;
                        text += `*Message:*%0A${this.message}`;
                        
                        window.open(`https://wa.me/212644313603?text=${text}`, '_blank');
                    }
                }">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="group">
                            <label class="block text-sm font-medium text-gray-400 mb-2 group-focus-within:text-primary transition-colors">Nom</label>
                            <input type="text" x-model="name" class="w-full bg-black/30 border border-gray-700 rounded-xl px-4 py-4 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder-gray-600" placeholder="Votre nom">
                        </div>
                        <div class="group">
                            <label class="block text-sm font-medium text-gray-400 mb-2 group-focus-within:text-primary transition-colors">Email</label>
                            <input type="email" x-model="email" class="w-full bg-black/30 border border-gray-700 rounded-xl px-4 py-4 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder-gray-600" placeholder="votre@email.com">
                        </div>
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-400 mb-2 group-focus-within:text-primary transition-colors">Sujet</label>
                        <input type="text" x-model="subject" class="w-full bg-black/30 border border-gray-700 rounded-xl px-4 py-4 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder-gray-600" placeholder="Le sujet de votre message">
                    </div>
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-400 mb-2 group-focus-within:text-primary transition-colors">Message</label>
                        <textarea rows="5" x-model="message" class="w-full bg-black/30 border border-gray-700 rounded-xl px-4 py-4 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder-gray-600" placeholder="Votre message..."></textarea>
                    </div>
                    <div class="text-center pt-4">
                        <button type="button" @click="sendToWhatsapp()" class="w-full md:w-auto bg-gradient-to-r from-primary to-secondary hover:from-primary/90 hover:to-secondary/90 text-white font-bold py-4 px-12 rounded-xl shadow-lg hover:shadow-primary/30 transition-all transform hover:-translate-y-1 hover:scale-105 flex items-center justify-center gap-2 mx-auto">
                            <span>Envoyer via WhatsApp</span>
                            <i class="fab fa-whatsapp"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#020617] border-t border-white/5 py-12 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-center md:text-left">
                <h3 class="text-2xl font-bold text-white mb-2">Salah<span class="text-primary">Eddine</span></h3>
                <p class="text-gray-500 text-sm">
                    &copy; 2024. Créé avec passion et du code.
                </p>
            </div>
            
            <div class="flex gap-6">
                <a href="https://github.com/salaheddinechakir1103-creator" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-white transition-all transform hover:scale-110">
                    <i class="fab fa-github"></i>
                </a>
                <a href="https://www.linkedin.com/in/salah-eddine-chakir-944865383?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-blue-600 hover:text-white transition-all transform hover:scale-110">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://wa.me/212644313603" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-green-500 hover:text-white transition-all transform hover:scale-110">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button x-data="{ show: false }" 
            @scroll.window="show = window.pageYOffset > 500" 
            x-show="show" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-10"
            @click="window.scrollTo({top: 0, behavior: 'smooth'})" 
            class="fixed bottom-8 right-8 bg-primary hover:bg-primary/80 text-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-110 z-50">
        <i class="fas fa-arrow-up"></i>
    </button>

</body>
</html>
