<!doctype html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Infyne.in — Where Ideas Transform Into Digital Reality</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            fontFamily: {
              'mono': ['JetBrains Mono', 'Fira Code', 'Monaco', 'monospace'],
            },
            animation: {
              'float': 'float 6s ease-in-out infinite',
              'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            }
          }
        }
      }
    </script>
    <style>
      @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(3deg); }
      }
      .pattern-light {
        background: linear-gradient(45deg, transparent 30%, rgba(16, 185, 129, 0.05) 50%, transparent 70%);
        background-size: 40px 40px;
        animation: slide 25s linear infinite;
      }
      .pattern-dark {
        background: linear-gradient(45deg, transparent 30%, rgba(34, 197, 94, 0.1) 50%, transparent 70%);
        background-size: 20px 20px;
        animation: slide 20s linear infinite;
      }
      @keyframes slide {
        0% { background-position: 0 0; }
        100% { background-position: 100px 100px; }
      }
      .glass-effect {
        backdrop-filter: blur(20px);
      }
    </style>
  </head>

  <body class="bg-gray-50 dark:bg-slate-900 text-gray-900 dark:text-white overflow-x-hidden transition-colors duration-300">
    <!-- Theme Toggle Button -->
    <button id="theme-toggle" class="fixed top-20 right-6 z-50 p-3 bg-white/80 dark:bg-slate-800/80 backdrop-blur rounded-full border border-gray-200 dark:border-slate-700 shadow-lg hover:shadow-xl transition-all duration-200">
      <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
      </svg>
      <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 2L13.09 8.26L20 9L14 14.74L15.18 21.02L10 17.77L4.82 21.02L6 14.74L0 9L6.91 8.26L10 2Z"></path>
      </svg>
    </button>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-40 glass-effect bg-white/80 dark:bg-slate-900/80 border-b border-gray-200/60 dark:border-emerald-500/20 transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">
          <div class="flex items-center space-x-3">
            <div class="relative">
              <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-xl flex items-center justify-center font-black text-white transform rotate-12 hover:rotate-0 transition-transform duration-300 shadow-lg">
                i
              </div>
              <div class="absolute -top-1 -right-1 w-3 h-3 bg-orange-400 rounded-full animate-pulse"></div>
            </div>
            <span class="text-xl font-black bg-gradient-to-r from-emerald-600 to-cyan-600 dark:from-emerald-400 dark:to-cyan-400 bg-clip-text text-transparent">
              infyne.in
            </span>
          </div>
          
          <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
            <a href="#lab" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">/lab</a>
            <a href="#stack" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">/stack</a>
            <a href="#work" class="text-gray-700 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">/work</a>
            <button class="px-6 py-2.5 bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-xl font-semibold text-white hover:shadow-xl hover:shadow-emerald-500/25 transform hover:scale-105 transition-all duration-200">
              → Start Project
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center relative overflow-hidden pattern-light dark:pattern-dark">
      <div class="absolute inset-0 bg-gradient-to-br from-white via-gray-50 to-emerald-50/30 dark:from-slate-900 dark:via-slate-800 dark:to-emerald-900/20 transition-colors duration-300"></div>
      
      <!-- Floating code elements -->
      <div class="absolute top-24 left-10 text-emerald-600 dark:text-emerald-400 font-mono text-sm opacity-40 animate-float">
        &lt;innovation/&gt;
      </div>
      <div class="absolute top-40 right-20 text-cyan-600 dark:text-cyan-400 font-mono text-sm opacity-40 animate-float" style="animation-delay: 2s;">
        function() { return solutions; }
      </div>
      <div class="absolute bottom-40 left-20 text-orange-600 dark:text-orange-400 font-mono text-sm opacity-40 animate-float" style="animation-delay: 4s;">
        while(dreaming) { code(); }
      </div>

      <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div>
            <div class="inline-flex items-center space-x-2 px-4 py-2 bg-emerald-100 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 rounded-full text-emerald-700 dark:text-emerald-400 text-sm font-medium mb-8 transition-colors duration-300">
              <div class="w-2 h-2 bg-emerald-500 dark:bg-emerald-400 rounded-full animate-pulse"></div>
              <span>Currently crafting digital magic</span>
            </div>
            
            <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-8">
              <span class="text-gray-900 dark:text-white transition-colors duration-300">We don't just</span><br/>
              <span class="bg-gradient-to-r from-emerald-600 via-cyan-600 to-blue-600 dark:from-emerald-400 dark:via-cyan-400 dark:to-blue-400 bg-clip-text text-transparent">
                build software
              </span><br/>
              <span class="text-gray-600 dark:text-slate-300 text-3xl lg:text-4xl font-semibold transition-colors duration-300">
                We architect digital experiences
              </span>
            </h1>
            
            <p class="text-xl text-gray-700 dark:text-slate-300 leading-relaxed mb-10 max-w-xl transition-colors duration-300">
              From <strong class="text-gray-900 dark:text-white font-semibold">restaurant revolution</strong> to <strong class="text-gray-900 dark:text-white font-semibold">hospital harmony</strong>, 
              we transform chaos into elegant systems that just <em class="text-emerald-600 dark:text-emerald-400 font-medium">work</em>.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 mb-10">
              <button class="group px-8 py-4 bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-xl font-semibold text-white hover:shadow-xl hover:shadow-emerald-500/30 transform hover:scale-105 transition-all duration-200">
                Explore Our Lab
                <span class="inline-block ml-2 group-hover:translate-x-1 transition-transform">→</span>
              </button>
              <button class="px-8 py-4 border-2 border-gray-300 dark:border-slate-600 rounded-xl font-semibold text-gray-700 dark:text-white hover:border-emerald-500 dark:hover:border-emerald-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-all duration-200">
                View Case Studies
              </button>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 pt-8 border-t border-gray-200 dark:border-slate-700 transition-colors duration-300">
              <div>
                <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 transition-colors duration-300">5+</div>
                <div class="text-gray-600 dark:text-slate-400 text-sm font-medium transition-colors duration-300">Industries Mastered</div>
              </div>
              <div>
                <div class="text-2xl font-black text-cyan-600 dark:text-cyan-400 transition-colors duration-300">99.9%</div>
                <div class="text-gray-600 dark:text-slate-400 text-sm font-medium transition-colors duration-300">Uptime Promise</div>
              </div>
              <div>
                <div class="text-2xl font-black text-orange-500 dark:text-orange-400 transition-colors duration-300">24/7</div>
                <div class="text-gray-600 dark:text-slate-400 text-sm font-medium transition-colors duration-300">Support Matrix</div>
              </div>
            </div>
          </div>
          
          <!-- Terminal -->
          <div class="relative">
            <div class="bg-gray-900 rounded-2xl border border-gray-200 dark:border-slate-700 shadow-2xl p-6 font-mono text-sm transition-colors duration-300">
              <div class="flex items-center space-x-2 mb-4">
                <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                <span class="text-gray-400 ml-4">infyne-lab:~$</span>
              </div>
              <div class="space-y-2">
                <div class="text-emerald-400">$ ls -la /projects</div>
                <div class="text-gray-300">drwxr-xr-x dinelix/ <span class="text-cyan-400"># Restaurant Management</span></div>
                <div class="text-gray-300">drwxr-xr-x stonelix/ <span class="text-cyan-400"># Crusher Operations</span></div>
                <div class="text-gray-300">drwxr-xr-x hoptlix/ <span class="text-cyan-400"># Hospital Systems</span></div>
                <div class="text-gray-300">drwxr-xr-x transolix/ <span class="text-cyan-400"># Transport Logic</span></div>
                <div class="text-gray-300">drwxr-xr-x storelix/ <span class="text-cyan-400"># Storage Solutions</span></div>
                <div class="text-emerald-400 mt-4">$ cat mission.txt</div>
                <div class="text-gray-300">Building tomorrow's software today...</div>
                <div class="text-emerald-400 animate-pulse">█</div>
              </div>
            </div>
            
            <!-- Floating badges -->
            <div class="absolute -top-4 -right-4 px-4 py-2 bg-emerald-500 text-white rounded-full text-sm font-semibold shadow-lg animate-float">
              React
            </div>
            <div class="absolute top-12 -left-6 px-4 py-2 bg-cyan-500 text-white rounded-full text-sm font-semibold shadow-lg animate-float" style="animation-delay: 1s;">
              Node.js
            </div>
            <div class="absolute -bottom-4 left-8 px-4 py-2 bg-orange-500 text-white rounded-full text-sm font-semibold shadow-lg animate-float" style="animation-delay: 3s;">
              Cloud
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Products Lab -->
    <section id="lab" class="py-24 bg-white dark:bg-slate-800 relative transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20">
          <h2 class="text-4xl font-black mb-4">
            <span class="text-gray-700 dark:text-slate-300 transition-colors duration-300">The</span> 
            <span class="bg-gradient-to-r from-emerald-600 to-cyan-600 dark:from-emerald-400 dark:to-cyan-400 bg-clip-text text-transparent">Lab</span>
          </h2>
          <p class="text-xl text-gray-600 dark:text-slate-400 max-w-2xl mx-auto transition-colors duration-300">
            Where industry challenges meet elegant engineering solutions
          </p>
        </div>

        <!-- Product Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Dinelix -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-emerald-200 dark:hover:border-emerald-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-emerald-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-100 dark:from-emerald-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-green-500 dark:from-emerald-400 dark:to-green-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">🍽️</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Dinelix</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Restaurant chaos → Seamless service. From order to bill, we've reimagined dining operations.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">POS</span>
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">Inventory</span>
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">Analytics</span>
              </div>
              <button class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Explore Dinelix →
              </button>
            </div>
          </div>

          <!-- Stonelix -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-cyan-200 dark:hover:border-cyan-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-cyan-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-100 dark:from-cyan-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-blue-500 dark:from-cyan-400 dark:to-blue-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">⚡</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Stonelix</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Quarry precision meets digital intelligence. Production tracking that scales with ambition.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-cyan-100 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-400 rounded-full text-xs font-medium transition-colors duration-300">Production</span>
                <span class="px-3 py-1 bg-cyan-100 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-400 rounded-full text-xs font-medium transition-colors duration-300">Dispatch</span>
                <span class="px-3 py-1 bg-cyan-100 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-400 rounded-full text-xs font-medium transition-colors duration-300">Compliance</span>
              </div>
              <button class="text-cyan-600 dark:text-cyan-400 hover:text-cyan-700 dark:hover:text-cyan-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Explore Stonelix →
              </button>
            </div>
          </div>

          <!-- Hoptlix -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-blue-200 dark:hover:border-blue-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-blue-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-100 dark:from-blue-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-500 dark:from-blue-400 dark:to-indigo-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">🏥</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Hoptlix</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Healthcare harmony through intelligent systems. EMR that actually enhances patient care.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 rounded-full text-xs font-medium transition-colors duration-300">EMR</span>
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 rounded-full text-xs font-medium transition-colors duration-300">Pharmacy</span>
                <span class="px-3 py-1 bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 rounded-full text-xs font-medium transition-colors duration-300">Labs</span>
              </div>
              <button class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Explore Hoptlix →
              </button>
            </div>
          </div>

          <!-- Transolix -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-orange-200 dark:hover:border-orange-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-orange-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-100 dark:from-orange-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-red-500 dark:from-orange-400 dark:to-red-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">🚛</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Transolix</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Fleet management reimagined. Real-time visibility across your entire transport network.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 rounded-full text-xs font-medium transition-colors duration-300">Fleet</span>
                <span class="px-3 py-1 bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 rounded-full text-xs font-medium transition-colors duration-300">Tracking</span>
                <span class="px-3 py-1 bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400 rounded-full text-xs font-medium transition-colors duration-300">Routes</span>
              </div>
              <button class="text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Explore Transolix →
              </button>
            </div>
          </div>

          <!-- Storelix -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-violet-200 dark:hover:border-violet-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-violet-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-violet-100 dark:from-violet-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-violet-500 to-purple-500 dark:from-violet-400 dark:to-purple-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">📦</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Storelix</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Warehouse wisdom meets intelligent automation. Storage solutions that scale seamlessly.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-400 rounded-full text-xs font-medium transition-colors duration-300">WMS</span>
                <span class="px-3 py-1 bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-400 rounded-full text-xs font-medium transition-colors duration-300">Inventory</span>
                <span class="px-3 py-1 bg-violet-100 dark:bg-violet-500/20 text-violet-700 dark:text-violet-400 rounded-full text-xs font-medium transition-colors duration-300">Audits</span>
              </div>
              <button class="text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Explore Storelix →
              </button>
            </div>
          </div>

          <!-- Custom Build -->
          <div class="group bg-white dark:bg-gradient-to-br dark:from-slate-700 dark:to-slate-800 rounded-3xl p-8 border border-gray-100 dark:border-slate-600 hover:border-emerald-200 dark:hover:border-emerald-500/50 hover:shadow-2xl dark:hover:shadow-none hover:shadow-emerald-500/10 transform hover:-translate-y-3 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-100 dark:from-emerald-500/20 to-transparent rounded-full -mr-16 -mt-16"></div>
            <div class="relative z-10">
              <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-cyan-500 dark:from-emerald-400 dark:to-cyan-500 rounded-2xl flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform">
                <span class="text-2xl">⚡</span>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Custom Build</h3>
              <p class="text-gray-600 dark:text-slate-300 mb-6 leading-relaxed transition-colors duration-300">Your vision, our expertise. Bespoke solutions crafted with precision and passion.</p>
              <div class="flex flex-wrap gap-2 mb-6">
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">Web</span>
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">Mobile</span>
                <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-full text-xs font-medium transition-colors duration-300">Cloud</span>
              </div>
              <button class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 font-semibold group-hover:translate-x-2 transition-all duration-200">
                Let's Build →
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section id="stack" class="py-24 bg-gray-50 dark:bg-slate-900 transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-20">
          <h2 class="text-4xl font-black mb-4 text-gray-900 dark:text-white transition-colors duration-300">Full-Stack Expertise</h2>
          <p class="text-xl text-gray-600 dark:text-slate-400 max-w-2xl mx-auto transition-colors duration-300">
            From strategy to deployment, we handle every layer of your digital transformation
          </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              💡
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Digital Solutions</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">Discovery, roadmapping, and solution architecture for measurable outcomes.</p>
          </div>
          
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              ⚙️
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Technology & Software</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">Modern web, mobile, data, and integrations with best-practice DevOps.</p>
          </div>
          
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-purple-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              🎨
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Design</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">Brand, UX/UI, design systems, and design-to-dev handoff.</p>
          </div>
          
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              📈
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Marketing</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">Messaging, content, SEO/SEM, and analytics for growth loops.</p>
          </div>
          
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              🛠️
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Custom Development</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">From prototypes to enterprise builds with SLAs and documentation.</p>
          </div>
          
          <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 border border-gray-100 dark:border-slate-600 hover:shadow-xl dark:hover:shadow-none transition-all duration-300">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-6 text-white text-xl">
              🔧
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 transition-colors duration-300">Support</h3>
            <p class="text-gray-600 dark:text-slate-300 leading-relaxed transition-colors duration-300">Monitoring, incident response, and iterative improvements.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-br from-emerald-500 via-cyan-500 to-blue-500 relative overflow-hidden">
      <div class="absolute inset-0 bg-white/10 backdrop-blur-3xl"></div>
      <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="4"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
      
      <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
        <h2 class="text-5xl font-black mb-6 text-white">
          Ready to <span class="text-emerald-100">transform</span> your business?
        </h2>
        
        <p class="text-xl text-emerald-50 mb-12 max-w-2xl mx-auto">
          Let's architect something extraordinary together. Share your vision, and we'll craft the digital foundation to make it reality.
        </p>
        
        <div class="bg-white/90 dark:bg-slate-800/90 backdrop-blur rounded-3xl p-10 border border-white/20 dark:border-slate-600/20 shadow-2xl transition-colors duration-300">
          <div class="grid md:grid-cols-2 gap-10 items-center">
            <div class="text-left">
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 transition-colors duration-300">Start the Conversation</h3>
              <p class="text-gray-700 dark:text-slate-300 mb-6 transition-colors duration-300">Tell us about your challenge, and we'll show you the possibilities.</p>
              <div class="space-y-3">
                <div class="flex items-center space-x-3 text-gray-700 dark:text-slate-300 transition-colors duration-300">
                  <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                  <span>Free consultation & strategy session</span>
                </div>
                <div class="flex items-center space-x-3 text-gray-700 dark:text-slate-300 transition-colors duration-300">
                  <div class="w-2 h-2 bg-cyan-500 rounded-full"></div>
                  <span>Custom roadmap & timeline</span>
                </div>
                <div class="flex items-center space-x-3 text-gray-700 dark:text-slate-300 transition-colors duration-300">
                  <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                  <span>Transparent pricing & scope</span>
                </div>
              </div>
            </div>
            
            <div class="space-y-4">
              <input type="email" placeholder="your.email@company.com" class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-gray-200 dark:border-slate-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 dark:focus:ring-emerald-500 transition-all">
              <textarea placeholder="What's your biggest challenge right now?" rows="4" class="w-full px-4 py-3 bg-white dark:bg-slate-700 border border-gray-200 dark:border-slate-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200 dark:focus:ring-emerald-500 transition-all resize-none"></textarea>
              <button class="w-full px-8 py-4 bg-gradient-to-r from-emerald-600 to-cyan-600 rounded-xl font-bold text-white hover:shadow-xl hover:shadow-emerald-500/25 transform hover:scale-105 transition-all duration-200">
                Let's Build Something Amazing
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-gray-100 dark:border-slate-700 py-16 transition-colors duration-300">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-10">
          <div class="md:col-span-2">
            <div class="flex items-center space-x-3 mb-6">
              <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-500 rounded-xl flex items-center justify-center font-black text-white transform rotate-12">
                i
              </div>
              <span class="text-xl font-black bg-gradient-to-r from-emerald-600 to-cyan-600 dark:from-emerald-400 dark:to-cyan-400 bg-clip-text text-transparent">
                infyne.in
              </span>
            </div>
            <p class="text-gray-600 dark:text-slate-400 mb-8 max-w-md leading-relaxed transition-colors duration-300">
              Where innovative ideas transform into powerful digital realities. We don't just build software—we architect experiences.
            </p>
            <div class="flex space-x-4">
              <a href="#" class="w-10 h-10 bg-gray-100 dark:bg-slate-800 rounded-xl flex items-center justify-center text-gray-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
              </a>
              <a href="#" class="w-10 h-10 bg-gray-100 dark:bg-slate-800 rounded-xl flex items-center justify-center text-gray-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/20 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 10.95-.111-.937-.199-2.403.04-3.44.219-.937 1.406-5.957 1.406-5.957s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.277.32.032.889-.12 1.073-.402 1.042-.46 1.17-.519 1.442-.096.448-.49.642-.898.463-2.713-1.256-4.413-5.201-4.413-8.379 0-6.826 4.96-13.067 14.276-13.067 7.5 0 13.318 5.347 13.318 12.493 0 7.455-4.697 13.436-11.209 13.436-2.188 0-4.249-1.139-4.952-2.49l-1.336 5.093c-.482 1.866-1.806 4.2-2.684 5.624C9.696 23.439 10.83 24.001 12.017 24.001c6.624 0 11.99-5.367 11.99-11.987C24.007 5.367 18.641.001.001 12.017.001z"/></svg>
              </a>
            </div>
          </div>
          
          <div>
            <h4 class="font-bold text-gray-900 dark:text-white mb-4 transition-colors duration-300">Products</h4>
            <ul class="space-y-3 text-gray-600 dark:text-slate-400 transition-colors duration-300">
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Dinelix</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Stonelix</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Hoptlix</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Transolix</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Storelix</a></li>
            </ul>
          </div>
          
          <div>
            <h4 class="font-bold text-gray-900 dark:text-white mb-4 transition-colors duration-300">Services</h4>
            <ul class="space-y-3 text-gray-600 dark:text-slate-400 transition-colors duration-300">
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Custom Development</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">UI/UX Design</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Digital Marketing</a></li>
              <li><a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Technology Consulting</a></li>
            </ul>
          </div>
        </div>
        
        <div class="border-t border-gray-100 dark:border-slate-700 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center transition-colors duration-300">
          <p class="text-gray-600 dark:text-slate-400 text-sm transition-colors duration-300">© 2025 Infyne.in. Crafted with passion and precision.</p>
          <div class="flex space-x-6 text-sm text-gray-600 dark:text-slate-400 mt-4 md:mt-0 transition-colors duration-300">
            <a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Privacy</a>
            <a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Terms</a>
            <a href="#" class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Support</a>
          </div>
        </div>
      </div>
    </footer>

    <script>
      // Theme Management System
      const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
      const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

      // Change the icons inside the button based on previous settings
      if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        themeToggleLightIcon.classList.remove('hidden');
        document.documentElement.classList.add('dark');
      } else {
        themeToggleDarkIcon.classList.remove('hidden');
        document.documentElement.classList.remove('dark');
      }

      const themeToggleBtn = document.getElementById('theme-toggle');

      themeToggleBtn.addEventListener('click', function() {
        // Toggle icons inside button
        themeToggleDarkIcon.classList.toggle('hidden');
        themeToggleLightIcon.classList.toggle('hidden');

        // If set via local storage previously
        if (localStorage.getItem('color-theme')) {
          if (localStorage.getItem('color-theme') === 'light') {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
          } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
          }
        // If NOT set via local storage previously
        } else {
          if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
          } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
          }
        }
      });

      // Smooth scrolling for anchor links
      document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
          anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
              behavior: 'smooth'
            });
          });
        });

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
          if (!localStorage.getItem('color-theme')) {
            if (e.matches) {
              document.documentElement.classList.add('dark');
              themeToggleLightIcon.classList.remove('hidden');
              themeToggleDarkIcon.classList.add('hidden');
            } else {
              document.documentElement.classList.remove('dark');
              themeToggleLightIcon.classList.add('hidden');
              themeToggleDarkIcon.classList.remove('hidden');
            }
          }
        });
      });
    </script>
  </body>
</html>
