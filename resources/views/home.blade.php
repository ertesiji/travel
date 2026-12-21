<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanderlust — International Travel Guides, Destinations &amp; Tips</title>
    <meta name="description" content="Discover curated international travel guides, hidden destinations, luxury escapes, budget itineraries, and insider tourism tips.">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <!-- Custom Travel Favicon (Inline SVG) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%230d9488'/%3E%3Cstop offset='100%25' stop-color='%230284c7'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Ccircle cx='32' cy='32' r='18' fill='none' stroke='white' stroke-width='3.5' opacity='0.9'/%3E%3Cpath d='M32 16l6 16-6 16-6-16z' fill='%23fbbf24'/%3E%3Ccircle cx='32' cy='32' r='3' fill='%230f172a'/%3E%3C/svg%3E">

    <!-- Structured Data: Google News & E-E-A-T Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "NewsMediaOrganization",
        "name": "Wanderlust",
        "url": "https://wanderlust.travel",
        "logo": "https://placehold.co/250x60/0d9488/ffffff?text=Wanderlust",
        "description": "International travel publication featuring curated destination guides, sustainable tourism, and expert itineraries."
    }
    </script>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Phosphor Icons / SVG Inline fallback -->
    <style>
        /* Custom scrollbar & snap utilities */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        #readingProgress { transition: width 0.1s ease-out; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 font-sans antialiased transition-colors duration-200 min-h-screen flex flex-col">

    <!-- Reading Progress Bar (Tampil saat di halaman detail) -->
    <div id="readingProgress" class="fixed top-0 left-0 h-1 bg-gradient-to-r from-teal-500 via-sky-500 to-amber-500 z-[60] w-0"></div>

    <!-- Header / Navbar Sticky (BERANDA & DETAIL ARTIKEL) -->
    <header id="portalHeader" class="sticky top-0 z-50 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo (Custom SVG Compass) -->
                <button onclick="resetFilters()" class="flex items-center gap-2.5 text-left group shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-600 to-sky-600 flex items-center justify-center shadow-md shadow-teal-500/25">
                        <svg class="w-5 h-5" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="32" cy="32" r="22" stroke="white" stroke-width="4" opacity="0.9"/>
                            <path d="M32 13L40 32L32 51L24 32L32 13Z" fill="#FBBF24"/>
                            <circle cx="32" cy="32" r="3.5" fill="#0F172A"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block font-display font-extrabold text-lg tracking-tight leading-none text-slate-900 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition">Wanderlust</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-teal-600 dark:text-teal-400 mt-0.5">Global Travel</span>
                    </div>
                </button>

                <!-- Search Desktop -->
                <div class="hidden md:flex flex-1 max-w-md relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="searchInput" type="text" placeholder="Search destinations, guides, Bali, Kyoto, Alps..." class="w-full pl-10 pr-4 py-2 text-sm rounded-xl bg-slate-100 dark:bg-slate-800 border border-transparent focus:border-teal-500 focus:bg-white dark:focus:bg-slate-900 outline-none transition">
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2">
                    <button onclick="openLaravelModal()" class="hidden lg:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/></svg>
                        Laravel
                    </button>

                    <button onclick="openBookmarksModal()" class="relative p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Saved Guides">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        <span id="bookmarkCount" class="hidden absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-teal-600 text-white text-[10px] font-bold flex items-center justify-center">0</span>
                    </button>

                    <button onclick="toggleDarkMode()" class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Toggle Theme">
                        <svg id="iconSun" class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <svg id="iconMoon" class="w-4 h-4 block dark:hidden text-slate-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    </button>

                    <button onclick="navigate('admin')" id="navAdminBtn" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-teal-600 text-white hover:bg-teal-700 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                        <span class="hidden sm:inline">Admin</span>
                    </button>
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div class="md:hidden pb-3">
                <div class="relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="searchInputMobile" type="text" placeholder="Search destinations, guides, tips..." class="w-full pl-10 pr-4 py-2 text-sm rounded-xl bg-slate-100 dark:bg-slate-800 border border-transparent focus:border-teal-500 outline-none">
                </div>
            </div>
        </div>
    </header>

    <!-- Header Khusus Dashboard Admin (TERPISAH DARI BERANDA) -->
    <header id="adminHeader" class="hidden sticky top-0 z-50 bg-slate-900 text-white border-b border-slate-800 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-3">
                    <button onclick="toggleAdminSidebar(true)" class="lg:hidden p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition" aria-label="Buka Sidebar Admin">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center font-display font-extrabold text-sm">A</div>
                        <div>
                            <span class="block font-display font-extrabold text-sm sm:text-base tracking-tight leading-none">WartaPro CMS</span>
                            <span class="hidden sm:flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-widest text-emerald-400 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Admin Console
                            </span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="openArticleFormModal()" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white transition">+ Tulis Artikel</button>
                    <button onclick="toggleDarkMode()" class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition" title="Ganti Tema">
                        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        <svg class="w-4 h-4 block dark:hidden text-slate-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    </button>
                    <button onclick="navigate('home')" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl border border-slate-700 bg-slate-800/80 hover:bg-slate-700 text-slate-100 transition">
                        ← <span class="hidden sm:inline">Lihat Portal</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- ===================================================== -->
    <!-- VIEW 1: BERANDA PORTAL (RESPONSIVE & HIGH-CTR)        -->
    <!-- ===================================================== -->
    <main id="view-home" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-10">
        <!-- Category Filter Pills -->
        <div id="categoryBar" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1"></div>

        <!-- Hero Featured Section -->
        <section id="heroSection"></section>

        <!-- Carousel Berita Pilihan -->
        <section class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight">Editor's Picks</h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Swipe to explore our top-rated destinations this week.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button onclick="scrollCarousel(-1)" class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition" aria-label="Scroll Left">←</button>
                    <button onclick="scrollCarousel(1)" class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition" aria-label="Scroll Right">→</button>
                </div>
            </div>
            <div id="featuredCarousel" class="flex gap-4 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-2"></div>
        </section>

        <!-- Multi-Layout Explorer (Grid / List / Editorial) -->
        <section class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight">Explore Latest Guides</h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Switch layout mode for the best reading experience.</p>
                </div>
                <div class="inline-flex p-1 rounded-xl bg-slate-200/70 dark:bg-slate-800 self-start sm:self-auto">
                    <button data-mode="grid" onclick="setLayoutMode('grid')" class="layout-mode-btn px-3 py-1.5 rounded-lg text-xs font-bold transition">Grid</button>
                    <button data-mode="list" onclick="setLayoutMode('list')" class="layout-mode-btn px-3 py-1.5 rounded-lg text-xs font-bold transition">List</button>
                    <button data-mode="editorial" onclick="setLayoutMode('editorial')" class="layout-mode-btn px-3 py-1.5 rounded-lg text-xs font-bold transition">Editorial</button>
                </div>
            </div>
            <div id="multiLayoutContainer"></div>
        </section>

        <!-- Fokus Redaksi 3-Kolom -->
        <section class="space-y-4">
            <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight">Explore by Region &amp; Style</h2>
            <div id="topicColumns" class="grid grid-cols-1 md:grid-cols-3 gap-6"></div>
        </section>

        <!-- Trending Artikel (Gaya List) -->
        <section id="trendingListSection" class="space-y-4"></section>

        <!-- Artikel Populer (Gaya Grid 3 Kolom) -->
        <section id="popularGridSection" class="space-y-4"></section>
    </main>

    <!-- ===================================================== -->
    <!-- VIEW 2: HALAMAN DETAIL ARTIKEL MANDIRI                -->
    <!-- ===================================================== -->
    <main id="view-article" class="hidden flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">
        <div id="articleDetailContainer"></div>
    </main>

    <!-- ===================================================== -->
    <!-- VIEW 4: HALAMAN EDITORIAL (ADSENSE & GOOGLE NEWS)     -->
    <!-- ===================================================== -->
    <main id="view-page" class="hidden flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">
        <div id="editorialPageContainer"></div>
    </main>

    <!-- ===================================================== -->
    <!-- VIEW 3: DASHBOARD ADMIN PREMIUM (SIDEBAR 8 TAB)       -->
    <!-- ===================================================== -->
    <main id="view-admin" class="hidden flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Mobile Sidebar Backdrop -->
        <div id="adminSidebarBackdrop" onclick="toggleAdminSidebar(false)" class="hidden fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-xs lg:hidden"></div>

        <div class="flex flex-col lg:flex-row gap-6 relative">
            <!-- Sidebar Admin (Drawer di Mobile, Tetap di Desktop) -->
            <aside id="adminSidebar" class="fixed lg:static inset-y-0 left-0 z-50 lg:z-auto w-72 lg:w-64 shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out p-4 lg:p-0 bg-slate-50 dark:bg-slate-950 lg:bg-transparent">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-3 shadow-xl lg:shadow-sm h-full lg:h-auto lg:sticky lg:top-20 flex flex-col gap-4 overflow-y-auto">
                    <div class="px-3 pt-2 pb-1 flex items-center justify-between">
                        <div>
                            <h2 class="font-display font-extrabold text-base tracking-tight">WartaPro Admin</h2>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Enterprise Editorial Panel</p>
                        </div>
                        <button onclick="toggleAdminSidebar(false)" class="lg:hidden p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500" aria-label="Tutup Menu">✕</button>
                    </div>
                    <nav id="adminSidebarNav" class="flex flex-col gap-1 flex-1">
                        <button data-tab="overview" onclick="setAdminTab('overview'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            Ringkasan
                        </button>
                        <button data-tab="articles" onclick="setAdminTab('articles'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                            Artikel
                        </button>
                        <button data-tab="analytics" onclick="setAdminTab('analytics'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            Analitik per Artikel
                        </button>
                        <button data-tab="categories" onclick="setAdminTab('categories'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
                            Kategori &amp; Tag
                        </button>
                        <button data-tab="media" onclick="setAdminTab('media'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                            Media Library
                        </button>
                        <button data-tab="comments" onclick="setAdminTab('comments'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            Komentar
                        </button>
                        <button data-tab="authors" onclick="setAdminTab('authors'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Penulis &amp; Tim
                        </button>
                        <button data-tab="settings" onclick="setAdminTab('settings'); toggleAdminSidebar(false);" class="admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                            Pengaturan
                        </button>
                    </nav>
                    <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                        <button onclick="toggleAdminSidebar(false); navigate('home');" class="w-full px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition">← Kembali ke Portal</button>
                    </div>
                </div>
            </aside>

            <!-- Konten Utama Tab Admin -->
            <section class="flex-1 min-w-0 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <button onclick="toggleAdminSidebar(true)" class="lg:hidden mt-0.5 p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Buka Sidebar Admin">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div>
                            <h1 id="adminTabTitle" class="font-display text-2xl font-extrabold tracking-tight">Ringkasan Dashboard</h1>
                            <p id="adminTabSubtitle" class="text-sm text-slate-500 dark:text-slate-400">Statistik utama dan performa redaksi WartaPro.</p>
                        </div>
                    </div>
                    <button onclick="openArticleFormModal()" class="px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition shadow-sm self-start sm:self-auto">+ Artikel Baru</button>
                </div>

                <div id="adminTabContent" class="space-y-6"></div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-6 border-b border-slate-200 dark:border-slate-800">
                <div class="md:col-span-5 space-y-2.5">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-teal-600 to-sky-600 flex items-center justify-center">
                            <svg class="w-4 h-4" viewBox="0 0 64 64" fill="none"><circle cx="32" cy="32" r="22" stroke="white" stroke-width="4"/><path d="M32 13L40 32L32 51L24 32L32 13Z" fill="#FBBF24"/></svg>
                        </div>
                        <span class="font-display font-extrabold text-lg">Wanderlust</span>
                    </div>
                    <p class="text-xs leading-relaxed text-slate-500 dark:text-slate-400 max-w-sm">
                        Independent international travel magazine delivering verified destination guides, sustainable tourism insights, and curated itineraries worldwide.
                    </p>
                </div>
                <div class="md:col-span-4 space-y-2">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">Editorial &amp; Transparency</h4>
                    <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500 dark:text-slate-400">
                        <button onclick="openEditorialPage('about')" class="hover:text-teal-600 transition">About Us</button>
                        <button onclick="openEditorialPage('editorial')" class="hover:text-teal-600 transition">Editorial Policy</button>
                        <button onclick="openEditorialPage('contact')" class="hover:text-teal-600 transition">Contact Us</button>
                    </div>
                </div>
                <div class="md:col-span-3 space-y-2">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">Legal &amp; Policies</h4>
                    <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-slate-500 dark:text-slate-400">
                        <button onclick="openEditorialPage('privacy')" class="hover:text-teal-600 transition">Privacy Policy</button>
                        <button onclick="openEditorialPage('terms')" class="hover:text-teal-600 transition">Terms of Service</button>
                        <button onclick="openEditorialPage('disclaimer')" class="hover:text-teal-600 transition">Disclaimer</button>
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
                <p>© 2026 <strong class="text-slate-900 dark:text-white">Wanderlust</strong>. International Travel Portal — High-SEO &amp; Google News Ready.</p>
                <div class="flex items-center gap-4">
                    <button onclick="openLaravelModal()" class="hover:text-teal-600 transition">Laravel Structure</button>
                    <button onclick="navigate('admin')" class="hover:text-teal-600 transition">Admin Dashboard</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===================================================== -->
    <!-- MODALS (Laravel Info, Bookmarks, Admin Form)          -->
    <!-- ===================================================== -->
    <div id="genericModal" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-800 sticky top-0 bg-white dark:bg-slate-900">
                <h3 id="modalTitle" class="font-display font-bold text-lg">Modal</h3>
                <button onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-500">✕</button>
            </div>
            <div id="modalBody" class="p-6"></div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed bottom-6 right-6 z-[80] px-4 py-3 rounded-xl bg-slate-900 dark:bg-indigo-600 text-white text-sm font-medium shadow-xl"></div>

    <!-- ===================================================== -->
    <!-- JAVASCRIPT APPLICATION LOGIC                          -->
    <!-- ===================================================== -->
    <script>
        const STORAGE_KEY = 'wanderlust_articles_v1';
        const BOOKMARK_KEY = 'wanderlust_bookmarks_v1';

        const defaultArticles = [
            {
                id: 1,
                title: "The Ultimate 7-Day Bali Itinerary: Hidden Beaches, Temples & Ubud Rice Terraces",
                category: "Asia",
                excerpt: "Discover how to balance iconic sunrise hikes, tranquil cliffside resorts, and authentic Balinese cuisine across one unforgettable week.",
                content: [
                    "Bali remains one of the world's most captivating islands, offering emerald rice terraces in Ubud, dramatic ocean cliffs in Uluwatu, and vibrant coastal cafés in Canggu.",
                    "Start your mornings early at Tegallalang or Tirta Empul to beat the midday crowds and enjoy soft golden light for photography.",
                    "For a balanced pace, split your stay between the lush cultural highlands of Ubud and the breezy southern peninsula near Uluwatu."
                ],
                author: "Elena Rostova",
                authorImg: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80",
                date: "Dec 20, 2026",
                readTime: "6 min read",
                image: "https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=80",
                views: 14280,
                seoScore: 98,
                status: "Published",
                featured: true
            },
            {
                id: 2,
                title: "Autumn in Kyoto: 10 Timeless Temples & Quiet Bamboo Groves to Visit",
                category: "Asia",
                excerpt: "Plan your dream trip to Japan's cultural capital with insider tips on avoiding crowds during peak maple foliage season.",
                content: [
                    "Every November, Kyoto's historic wooden temples are framed by brilliant crimson and gold maple leaves.",
                    "Exploring secondary neighborhoods like Sakyo-ku reveals serene gardens where you can hear nothing but wind and trickling water.",
                    "Reserve your shinkansen tickets and boutique ryokan stays at least four months in advance for the best rates."
                ],
                author: "Marcus Chen",
                authorImg: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80",
                date: "Dec 19, 2026",
                readTime: "5 min read",
                image: "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1000&q=80",
                views: 11150,
                seoScore: 96,
                status: "Published",
                featured: false
            },
            {
                id: 3,
                title: "Swiss Alps Scenic Rail Guide: Glacier Express vs Bernina Express",
                category: "Europe",
                excerpt: "A complete side-by-side comparison of Europe's most breathtaking panoramic train journeys across snow-capped peaks.",
                content: [
                    "Traveling through Switzerland by rail transforms transit into the highlight of your entire European holiday.",
                    "The Bernina Express connects snowy glaciers with palm-lined Italian valleys in just four hours, while the Glacier Express delivers a luxurious eight-hour alpine cruise.",
                    "Investing in a Swiss Travel Pass often pays for itself within three scenic journeys plus museum admissions."
                ],
                author: "Liam O'Connor",
                authorImg: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80",
                date: "Dec 18, 2026",
                readTime: "7 min read",
                image: "https://images.unsplash.com/photo-1530122037265-a5f1f91d3b99?auto=format&fit=crop&w=1000&q=80",
                views: 9890,
                seoScore: 95,
                status: "Published",
                featured: false
            },
            {
                id: 4,
                title: "Santorini Beyond Oia: Quiet Villages, Volcanic Wineries & Best Sunsets",
                category: "Europe",
                excerpt: "Skip the congested sunset alleys and uncover authentic Cycladic charm in Pyrgos, Megalochori, and coastal tavernas.",
                content: [
                    "While Oia's blue domes are iconic, Santorini's inland villages offer panoramic caldera views with a fraction of the crowds.",
                    "Visit a family-owned vineyard to sample crisp Assyrtiko wine grown in volcanic ash soil."
                ],
                author: "Sophia Martinez",
                authorImg: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=100&q=80",
                date: "Dec 17, 2026",
                readTime: "4 min read",
                image: "https://images.unsplash.com/photo-1570077188670-e3a8d69ac5ff?auto=format&fit=crop&w=1000&q=80",
                views: 8420,
                seoScore: 94,
                status: "Published",
                featured: false
            },
            {
                id: 5,
                title: "Chasing the Northern Lights in Iceland: A First-Timer's Winter Packing List",
                category: "Adventure",
                excerpt: "Everything you need to know about Ring Road winter driving, thermal layers, and photographing the Aurora Borealis.",
                content: [
                    "Iceland's dramatic waterfalls, black-sand beaches, and dancing green auroras make it a bucket-list winter adventure.",
                    "Always dress in three breathable layers: merino wool base, insulated mid-layer, and a windproof outer shell."
                ],
                author: "Liam O'Connor",
                authorImg: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80",
                date: "Dec 16, 2026",
                readTime: "5 min read",
                image: "https://images.unsplash.com/photo-1504893524553-b855bce32c67?auto=format&fit=crop&w=1000&q=80",
                views: 7640,
                seoScore: 93,
                status: "Published",
                featured: false
            },
            {
                id: 6,
                title: "Eco-Luxury Stays in Patagonia: Trekking Torres del Paine Responsibly",
                category: "Adventure",
                excerpt: "Experience dramatic granite spires and turquoise glacial lakes while supporting local conservation efforts.",
                content: [
                    "Patagonia rewards slow, mindful travelers with some of the purest air and wildest landscapes on Earth.",
                    "Booking certified eco-lodges helps preserve native trails and wildlife corridors for future generations."
                ],
                author: "Elena Rostova",
                authorImg: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80",
                date: "Dec 15, 2026",
                readTime: "6 min read",
                image: "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1000&q=80",
                views: 6410,
                seoScore: 92,
                status: "Published",
                featured: false
            }
        ];

        let articles = JSON.parse(localStorage.getItem(STORAGE_KEY)) || defaultArticles;
        let bookmarks = JSON.parse(localStorage.getItem(BOOKMARK_KEY)) || [];
        let activeCategory = "All";
        let searchQuery = "";
        let layoutMode = "grid";
        let currentArticleId = null;
        let adminTab = "overview";

        let adminComments = JSON.parse(localStorage.getItem('wartapro_comments_v1')) || [
            { id: 101, author: "Andi Wijaya", article: "Strategi Optimasi Laravel 11...", text: "Tips eager loading-nya sangat membantu memangkas waktu load!", status: "Approved", date: "20 Des 2026" },
            { id: 102, author: "Nadia Putri", article: "Blueprint High-CTR...", text: "Menunggu pembahasan studi kasus A/B testing berikutnya.", status: "Pending", date: "21 Des 2026" },
            { id: 103, author: "Rizky Pratama", article: "Membangun Asisten Redaksi...", text: "Apakah ini bisa diintegrasikan dengan queue Laravel?", status: "Pending", date: "21 Des 2026" }
        ];

        let adminSettings = JSON.parse(localStorage.getItem('wartapro_settings_v1')) || {
            siteName: "WartaPro",
            tagline: "Portal Artikel & Media Digital Premium",
            defaultStatus: "Published",
            maintenance: false,
            seoPrefix: "WartaPro — ",
            showTrendingList: true,
            trendingListCount: 4,
            showPopularGrid: true,
            popularGridCount: 3
        };
        if (adminSettings.showTrendingList === undefined) adminSettings.showTrendingList = true;
        if (!adminSettings.trendingListCount) adminSettings.trendingListCount = 4;
        if (adminSettings.showPopularGrid === undefined) adminSettings.showPopularGrid = true;
        if (!adminSettings.popularGridCount) adminSettings.popularGridCount = 3;

        function showToast(msg) {
            const toast = document.getElementById('toast');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.remove('hidden');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => toast.classList.add('hidden'), 2600);
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('wartapro_theme', isDark ? 'dark' : 'light');
        }

        function updateBookmarkBadge() {
            const badge = document.getElementById('bookmarkCount');
            if (!badge) return;
            badge.textContent = bookmarks.length;
            badge.classList.toggle('hidden', bookmarks.length === 0);
        }

        function navigate(view) {
            const homeView = document.getElementById('view-home');
            const articleView = document.getElementById('view-article');
            const pageView = document.getElementById('view-page');
            const adminView = document.getElementById('view-admin');
            const portalHeader = document.getElementById('portalHeader');
            const adminHeader = document.getElementById('adminHeader');

            if (homeView) homeView.classList.add('hidden');
            if (articleView) articleView.classList.add('hidden');
            if (pageView) pageView.classList.add('hidden');
            if (adminView) adminView.classList.add('hidden');

            if (view === 'admin' && adminView) {
                if (portalHeader) portalHeader.classList.add('hidden');
                if (adminHeader) adminHeader.classList.remove('hidden');
                adminView.classList.remove('hidden');
                renderAdmin();
            } else if (view === 'article' && articleView) {
                if (portalHeader) portalHeader.classList.remove('hidden');
                if (adminHeader) adminHeader.classList.add('hidden');
                articleView.classList.remove('hidden');
            } else if (view === 'page' && pageView) {
                if (portalHeader) portalHeader.classList.remove('hidden');
                if (adminHeader) adminHeader.classList.add('hidden');
                pageView.classList.remove('hidden');
            } else if (homeView) {
                if (portalHeader) portalHeader.classList.remove('hidden');
                if (adminHeader) adminHeader.classList.add('hidden');
                homeView.classList.remove('hidden');
                if (typeof renderAllHome === 'function') renderAllHome();
            }
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openEditorialPage(slug) {
            const pages = {
                about: {
                    title: 'Tentang Kami (About Us)',
                    subtitle: 'Profil Redaksi, Misi, dan Komitmen E-E-A-T WartaPro',
                    body: `
                        <p><strong>WartaPro</strong> adalah portal media dan artikel digital independen yang berfokus pada perkembangan <strong>Teknologi, SEO, Kecerdasan Buatan (AI), dan Pengembangan Web</strong>.</p>
                        <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white pt-2">Misi Kami</h3>
                        <p>Menyajikan panduan praktis, analisis data, dan berita teknologi yang akurat, mudah dipahami, serta bebas dari informasi menyesatkan bagi pembaca di Indonesia.</p>
                        <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white pt-2">Tim Redaksi</h3>
                        <ul class="list-disc pl-5 space-y-1">
                            <li><strong>Budi Santoso</strong> — Pemimpin Redaksi &amp; Spesialis Arsitektur Laravel</li>
                            <li><strong>Siti Rahmawati</strong> — Editor SEO &amp; Strategi Konten Organik</li>
                            <li><strong>Dimas Pratama</strong> — Penulis Teknologi &amp; Riset AI</li>
                        </ul>
                    `
                },
                editorial: {
                    title: 'Pedoman Redaksi (Editorial Policy)',
                    subtitle: 'Standar Jurnalisme, Verifikasi Fakta, dan Koreksi Berita',
                    body: `
                        <p>Sesuai standar <strong>Google News</strong>, setiap artikel yang diterbitkan di WartaPro melalui proses editorial berikut:</p>
                        <ul class="list-disc pl-5 space-y-1.5">
                            <li><strong>Verifikasi Fakta:</strong> Seluruh data, angka, dan kutipan diverifikasi dari sumber primer atau dokumentasi resmi.</li>
                            <li><strong>Independensi Editorial:</strong> Konten berbayar atau sponsor selalu diberi label yang jelas dan tidak memengaruhi objektivitas berita.</li>
                            <li><strong>Kebijakan Koreksi:</strong> Jika ditemukan kekeliruan fakta, redaksi akan memperbarui artikel secara transparan dan mencantumkan catatan koreksi di bagian bawah artikel.</li>
                        </ul>
                    `
                },
                contact: {
                    title: 'Hubungi Kami (Contact Us)',
                    subtitle: 'Layanan Redaksi, Kerja Sama, dan Pengaduan Konten',
                    body: `
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3 text-sm">
                                <p><strong>Alamat Redaksi:</strong><br>Jl. Teknologi Raya No. 88, Kemangkon, Jawa Tengah, Indonesia</p>
                                <p><strong>Email Redaksi:</strong><br>redaksi@wartapro.id</p>
                                <p><strong>Jam Operasional:</strong><br>Senin – Jumat, 08:30 – 17:00 WIB</p>
                            </div>
                            <form onsubmit="event.preventDefault(); showToast('Pesan Anda telah dikirim ke tim redaksi!'); this.reset();" class="space-y-3">
                                <input required type="text" placeholder="Nama Lengkap" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500">
                                <input required type="email" placeholder="Alamat Email" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500">
                                <textarea required rows="3" placeholder="Tulis pesan atau koreksi artikel..." class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500"></textarea>
                                <button type="submit" class="px-5 py-2 text-xs font-bold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition">Kirim Pesan</button>
                            </form>
                        </div>
                    `
                },
                privacy: {
                    title: 'Kebijakan Privasi (Privacy Policy)',
                    subtitle: 'Kepatuhan Perlindungan Data & Standar Google AdSense',
                    body: `
                        <p>Privasi pengunjung adalah prioritas utama kami. Dokumen ini menjelaskan jenis informasi yang dikumpulkan dan digunakan oleh WartaPro.</p>
                        <h3 class="font-display font-bold text-lg text-slate-900 dark:text-white pt-2">Cookie &amp; Iklan Pihak Ketiga (Google AdSense)</h3>
                        <p>Google sebagai vendor pihak ketiga menggunakan cookie untuk menayangkan iklan di situs ini. Penggunaan cookie DART memungkinkan Google menampilkan iklan kepada pengunjung berdasarkan kunjungan mereka ke situs kami dan situs lainnya di internet.</p>
                        <p>Pengunjung dapat memilih untuk menonaktifkan penggunaan cookie DART melalui pengaturan iklan Google.</p>
                    `
                },
                terms: {
                    title: 'Syarat & Ketentuan (Terms of Service)',
                    subtitle: 'Aturan Penggunaan Layanan WartaPro',
                    body: `
                        <p>Dengan mengakses situs WartaPro, Anda menyetujui untuk menggunakan konten kami hanya untuk tujuan informasi dan pembelajaran yang sah.</p>
                        <p>Dilarang menyalin atau memublikasikan ulang seluruh isi artikel tanpa izin tertulis dari redaksi WartaPro.</p>
                    `
                },
                disclaimer: {
                    title: 'Disclaimer (Penyangkalan)',
                    subtitle: 'Batasan Tanggung Jawab Informasi',
                    body: `
                        <p>Seluruh informasi yang diterbitkan di WartaPro disajikan dengan itikad baik dan untuk tujuan edukasi umum. WartaPro tidak memberikan jaminan mutlak atas kelengkapan dan keakuratan informasi yang berubah sewaktu-waktu.</p>
                    `
                }
            };

            const p = pages[slug] || pages.about;
            const container = document.getElementById('editorialPageContainer');
            if (container) {
                container.innerHTML = `
                    <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        <button onclick="navigate('home')" class="inline-flex items-center gap-1 hover:text-indigo-600 font-semibold transition">
                            <i class="bi bi-house-door"></i> Beranda
                        </button>
                        <i class="bi bi-chevron-right text-[10px] opacity-60"></i>
                        <span class="text-indigo-600 dark:text-indigo-400 font-semibold">${p.title}</span>
                    </nav>
                    <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-10 shadow-sm space-y-5">
                        <div class="pb-4 border-b border-slate-200 dark:border-slate-800">
                            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight">${p.title}</h1>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">${p.subtitle}</p>
                        </div>
                        <div class="space-y-4 text-sm sm:text-base leading-relaxed text-slate-700 dark:text-slate-300">
                            ${p.body}
                        </div>
                    </article>
                `;
            }
            navigate('page');
        }

        function resetFilters() {
            activeCategory = "Semua";
            searchQuery = "";
            const dInput = document.getElementById('searchInput');
            const mInput = document.getElementById('searchInputMobile');
            if (dInput) dInput.value = "";
            if (mInput) mInput.value = "";
            navigate('home');
        }

        function renderTrendingList() {
            const sec = document.getElementById('trendingListSection');
            if (!sec) return;
            if (!adminSettings.showTrendingList) {
                sec.classList.add('hidden');
                sec.innerHTML = '';
                return;
            }
            sec.classList.remove('hidden');
            const count = Number(adminSettings.trendingListCount) || 4;
            const list = [...articles].sort((a, b) => (b.views || 0) - (a.views || 0)).slice(0, count);
            sec.innerHTML = `
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-200 dark:border-slate-800">
                        <div>
                            <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight">Trending Artikel</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Daftar artikel dengan performa baca tertinggi minggu ini.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 text-[11px] font-bold uppercase">Live Ranking</span>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        ${list.map((a, idx) => `
                            <article onclick="openArticle(${a.id})" class="py-4 first:pt-1 last:pb-1 flex items-center gap-4 cursor-pointer group">
                                <span class="font-display text-2xl sm:text-3xl font-extrabold text-slate-200 dark:text-slate-700 w-9 shrink-0 text-center">0${idx + 1}</span>
                                <img src="${a.image}" alt="${a.title}" class="hidden sm:block w-24 h-16 object-cover rounded-xl shrink-0" onerror="this.src='https://placehold.co/200x140/1e293b/ffffff?text=Trend'">
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex items-center gap-2 text-[10px] font-bold uppercase">
                                        <span class="text-indigo-600 dark:text-indigo-400">${a.category}</span>
                                        <span class="text-slate-400">• ${a.date}</span>
                                    </div>
                                    <h3 class="font-display font-bold text-sm sm:text-base leading-snug line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">${a.title}</h3>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="block text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white">${(a.views || 0).toLocaleString()}</span>
                                    <span class="block text-[10px] text-slate-500">views</span>
                                </div>
                            </article>
                        `).join('')}
                    </div>
                </div>
            `;
        }

        function renderPopularGrid() {
            const sec = document.getElementById('popularGridSection');
            if (!sec) return;
            if (!adminSettings.showPopularGrid) {
                sec.classList.add('hidden');
                sec.innerHTML = '';
                return;
            }
            sec.classList.remove('hidden');
            const count = Number(adminSettings.popularGridCount) || 3;
            const list = [...articles].sort((a, b) => (b.seoScore || 0) - (a.seoScore || 0) || (b.views || 0) - (a.views || 0)).slice(0, count);
            sec.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight">Artikel Populer</h2>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Tampilan grid 3 kolom pilihan dengan skor SEO &amp; CTR terbaik.</p>
                    </div>
                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">Grid 3 Kolom</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    ${list.map(a => `
                        <article onclick="openArticle(${a.id})" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden cursor-pointer group hover:border-indigo-400 transition shadow-sm flex flex-col">
                            <div class="relative h-48 overflow-hidden">
                                <img src="${a.image}" alt="${a.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/600x400/1e293b/ffffff?text=Populer'">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-indigo-600 text-white text-[10px] font-bold uppercase">${a.category}</span>
                                <span class="absolute top-3 right-3 px-2 py-1 rounded-full bg-slate-950/75 text-amber-400 text-[10px] font-bold">SEO ${a.seoScore || 92}</span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col gap-2">
                                <h3 class="font-display font-bold text-base leading-snug line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">${a.title}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 flex-1">${a.excerpt}</p>
                                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                                    <span>${a.author || 'Redaksi'}</span>
                                    <span class="font-semibold">${(a.views || 0).toLocaleString()} views</span>
                                </div>
                            </div>
                        </article>
                    `).join('')}
                </div>
            `;
        }

        function renderAllHome() {
            renderCategories();
            renderHero();
            renderCarousel();
            renderMultiLayout();
            renderTopicColumns();
            renderTrendingList();
            renderPopularGrid();
        }

        function saveArticles() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(articles));
        }

        function getFilteredArticles() {
            return articles.filter(a => {
                const matchCat = activeCategory === "All" || a.category === activeCategory;
                const q = searchQuery.trim().toLowerCase();
                const matchSearch = !q || a.title.toLowerCase().includes(q) || a.excerpt.toLowerCase().includes(q) || a.category.toLowerCase().includes(q);
                return matchCat && matchSearch;
            });
        }

        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function setCategory(cat) {
            activeCategory = cat;
            renderCategories();
            renderMultiLayout();
        }

        function setLayoutMode(mode) {
            layoutMode = mode;
            renderMultiLayout();
        }

        function scrollCarousel(dir) {
            const el = document.getElementById('featuredCarousel');
            if (el) el.scrollBy({ left: dir * 340, behavior: 'smooth' });
        }

        function renderCategories() {
            const bar = document.getElementById('categoryBar');
            if (!bar) return;
            const cats = ["All", ...new Set(articles.map(a => a.category))];
            bar.innerHTML = cats.map(cat => {
                const active = activeCategory === cat;
                return `<button onclick="setCategory('${cat}')" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition ${active ? 'bg-teal-600 text-white shadow-sm' : 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:border-teal-400'}">${cat}</button>`;
            }).join('');
        }

        function renderHero() {
            const hero = document.getElementById('heroSection');
            if (!hero || !articles.length) return;
            const featured = articles.find(a => a.featured) || articles[0];
            const sideList = articles.filter(a => a.id !== featured.id).slice(0, 3);
            hero.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <article onclick="openArticle(${featured.id})" class="lg:col-span-8 group relative rounded-3xl overflow-hidden bg-slate-900 min-h-[340px] sm:min-h-[400px] flex items-end cursor-pointer shadow-lg">
                        <img src="${featured.image}" alt="${featured.title}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500 opacity-85" onerror="this.src='https://placehold.co/1200x700/1e293b/ffffff?text=WartaPro'">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent"></div>
                        <div class="relative p-6 sm:p-8 space-y-3 text-white">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                <span class="px-3 py-1 rounded-full bg-indigo-600 uppercase tracking-wide">${featured.category}</span>
                                <span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-sm">Featured</span>
                                <span class="text-slate-200">${featured.date} • ${featured.readTime || '5 mnt baca'}</span>
                            </div>
                            <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight group-hover:text-indigo-300 transition">${featured.title}</h1>
                            <p class="text-sm text-slate-200 line-clamp-2 max-w-2xl">${featured.excerpt}</p>
                        </div>
                    </article>
                    <div class="lg:col-span-4 flex flex-col justify-between gap-4">
                        <div class="flex items-center justify-between">
                            <h2 class="font-display font-extrabold text-sm uppercase tracking-wider text-slate-500 dark:text-slate-400">Sorotan Trending</h2>
                        </div>
                        <div class="flex-1 flex flex-col gap-3">
                            ${sideList.map((a, idx) => `
                                <article onclick="openArticle(${a.id})" class="flex-1 p-3.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-indigo-400 transition cursor-pointer flex gap-3 items-center group shadow-sm">
                                    <span class="font-display text-2xl font-extrabold text-slate-200 dark:text-slate-700 w-7 shrink-0 text-center">0${idx + 1}</span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <span class="text-[10px] font-bold uppercase text-indigo-600 dark:text-indigo-400">${a.category}</span>
                                        <h3 class="font-bold text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">${a.title}</h3>
                                        <p class="text-[11px] text-slate-500">${(a.views || 0).toLocaleString()} views • SEO ${a.seoScore || 92}</p>
                                    </div>
                                </article>
                            `).join('')}
                        </div>
                    </div>
                </div>
            `;
        }

        function renderCarousel() {
            const el = document.getElementById('featuredCarousel');
            if (!el) return;
            el.innerHTML = articles.map(a => `
                <article onclick="openArticle(${a.id})" class="snap-start shrink-0 w-[82vw] sm:w-[320px] bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden cursor-pointer group hover:shadow-md transition flex flex-col">
                    <div class="relative h-44 overflow-hidden">
                        <img src="${a.image}" alt="${a.title}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/600x400/1e293b/ffffff?text=Artikel'">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-950/75 text-white text-[10px] font-bold uppercase">${a.category}</span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col gap-2">
                        <h3 class="font-display font-bold text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition">${a.title}</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 flex-1">${a.excerpt}</p>
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-500">
                            <span>${a.author || 'Redaksi'}</span>
                            <span>${a.readTime || '5 mnt'}</span>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        function renderMultiLayout() {
            const container = document.getElementById('multiLayoutContainer');
            if (!container) return;

            document.querySelectorAll('.layout-mode-btn').forEach(btn => {
                const active = btn.dataset.mode === layoutMode;
                btn.className = `layout-mode-btn px-3 py-1.5 rounded-lg text-xs font-bold transition ${active ? 'bg-white dark:bg-slate-900 text-indigo-600 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900'}`;
            });

            const list = getFilteredArticles();
            if (!list.length) {
                container.innerHTML = `<div class="p-10 text-center rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-sm text-slate-500">Tidak ada artikel yang cocok dengan pencarian Anda.</div>`;
                return;
            }

            if (layoutMode === 'grid') {
                container.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    ${list.map(a => `
                        <article onclick="openArticle(${a.id})" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden cursor-pointer group hover:border-indigo-400 transition shadow-sm flex flex-col">
                            <img src="${a.image}" alt="${a.title}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/600x400/1e293b/ffffff?text=Artikel'">
                            <div class="p-5 flex-1 flex flex-col gap-2.5">
                                <div class="flex items-center justify-between text-[11px] font-bold">
                                    <span class="text-indigo-600 dark:text-indigo-400 uppercase">${a.category}</span>
                                    <span class="text-slate-400">${a.date}</span>
                                </div>
                                <h3 class="font-display font-bold text-base leading-snug line-clamp-2 group-hover:text-indigo-600 transition">${a.title}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-3 flex-1">${a.excerpt}</p>
                                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                                    <span>${a.author || 'Redaksi'}</span>
                                    <span class="font-semibold text-emerald-600 dark:text-emerald-400">SEO ${a.seoScore || 92}</span>
                                </div>
                            </div>
                        </article>
                    `).join('')}
                </div>`;
            } else if (layoutMode === 'list') {
                container.innerHTML = `<div class="space-y-4">
                    ${list.map(a => `
                        <article onclick="openArticle(${a.id})" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 flex flex-col sm:flex-row gap-4 cursor-pointer group hover:border-indigo-400 transition shadow-sm">
                            <img src="${a.image}" alt="${a.title}" class="w-full sm:w-48 h-40 sm:h-32 object-cover rounded-xl shrink-0" onerror="this.src='https://placehold.co/400x260/1e293b/ffffff?text=Artikel'">
                            <div class="flex-1 flex flex-col justify-between gap-2 min-w-0">
                                <div class="space-y-1.5">
                                    <div class="flex items-center gap-2 text-[11px] font-bold">
                                        <span class="px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 uppercase">${a.category}</span>
                                        <span class="text-slate-400">${a.date} • ${a.readTime || '5 mnt'}</span>
                                    </div>
                                    <h3 class="font-display font-bold text-lg leading-snug group-hover:text-indigo-600 transition">${a.title}</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2">${a.excerpt}</p>
                                </div>
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>Oleh ${a.author || 'Redaksi'}</span>
                                    <span>${(a.views || 0).toLocaleString()} views</span>
                                </div>
                            </div>
                        </article>
                    `).join('')}
                </div>`;
            } else {
                const lead = list[0];
                const rest = list.slice(1);
                container.innerHTML = `<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <article onclick="openArticle(${lead.id})" class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden cursor-pointer group hover:border-indigo-400 transition shadow-sm flex flex-col">
                        <img src="${lead.image}" alt="${lead.title}" class="w-full h-64 sm:h-80 object-cover group-hover:scale-105 transition duration-300" onerror="this.src='https://placehold.co/800x500/1e293b/ffffff?text=Editorial'">
                        <div class="p-6 space-y-3 flex-1">
                            <span class="px-3 py-1 rounded-full bg-indigo-600 text-white text-[11px] font-bold uppercase">${lead.category}</span>
                            <h3 class="font-display text-2xl font-extrabold leading-tight group-hover:text-indigo-600 transition">${lead.title}</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">${lead.excerpt}</p>
                        </div>
                    </article>
                    <div class="lg:col-span-5 flex flex-col gap-3">
                        ${rest.map(a => `
                            <article onclick="openArticle(${a.id})" class="p-3.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-indigo-400 cursor-pointer flex gap-3 items-center group transition">
                                <img src="${a.image}" alt="${a.title}" class="w-24 h-20 object-cover rounded-xl shrink-0" onerror="this.src='https://placehold.co/200x160/1e293b/ffffff?text=News'">
                                <div class="min-w-0 space-y-1">
                                    <span class="text-[10px] font-bold uppercase text-indigo-600 dark:text-indigo-400">${a.category}</span>
                                    <h4 class="font-bold text-sm leading-snug line-clamp-2 group-hover:text-indigo-600 transition">${a.title}</h4>
                                    <p class="text-[11px] text-slate-400">${a.date}</p>
                                </div>
                            </article>
                        `).join('')}
                    </div>
                </div>`;
            }
        }

        function renderTopicColumns() {
            const container = document.getElementById('topicColumns');
            if (!container) return;
            const topics = ['Asia', 'Europe', 'Adventure'];
            container.innerHTML = topics.map(topic => {
                const items = articles.filter(a => a.category === topic).slice(0, 3);
                return `
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4 shadow-sm">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-200 dark:border-slate-800">
                            <h3 class="font-display font-extrabold text-base">${topic}</h3>
                            <button onclick="setCategory('${topic}'); window.scrollTo({top: 400, behavior:'smooth'});" class="text-xs font-bold text-teal-600 dark:text-teal-400 hover:underline">View all</button>
                        </div>
                        <div class="divide-y divide-slate-100 dark:divide-slate-800">
                            ${items.length ? items.map(a => `
                                <article onclick="openArticle(${a.id})" class="py-3 first:pt-0 last:pb-0 cursor-pointer group">
                                    <h4 class="font-bold text-sm leading-snug group-hover:text-teal-600 dark:group-hover:text-teal-400 transition">${a.title}</h4>
                                    <p class="text-[11px] text-slate-500 mt-1">${a.date} • ${a.readTime || '5 min read'}</p>
                                </article>
                            `).join('') : '<p class="text-xs text-slate-500">No guides in this region yet.</p>'}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderAllHome() {
            renderCategories();
            renderHero();
            renderCarousel();
            renderMultiLayout();
            renderTopicColumns();
        }

        function toggleBookmark(id) {
            if (bookmarks.includes(id)) {
                bookmarks = bookmarks.filter(b => b !== id);
                showToast('Artikel dihapus dari bookmark.');
            } else {
                bookmarks.push(id);
                showToast('Artikel disimpan ke bookmark!');
            }
            localStorage.setItem(BOOKMARK_KEY, JSON.stringify(bookmarks));
            updateBookmarkBadge();
            if (currentArticleId === id) openArticle(id);
        }

        function openArticle(id) {
            const article = articles.find(a => a.id === id);
            if (!article) return;
            currentArticleId = id;
            const isSaved = bookmarks.includes(id);
            const paragraphs = Array.isArray(article.content) ? article.content : [article.content || article.excerpt];
            const related = articles.filter(a => a.id !== id).slice(0, 3);
            const shareUrl = encodeURIComponent(window.location.href);
            const shareTitle = encodeURIComponent(article.title);

            const container = document.getElementById('articleDetailContainer');
            if (container) {
                container.innerHTML = `
                    <nav aria-label="Breadcrumb" class="mb-5 flex items-center gap-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        <button onclick="navigate('home')" class="inline-flex items-center gap-1 hover:text-indigo-600 font-semibold transition shrink-0">
                            <i class="bi bi-house-door"></i> Beranda
                        </button>
                        <i class="bi bi-chevron-right text-[10px] opacity-60 shrink-0"></i>
                        <span class="text-indigo-600 dark:text-indigo-400 font-semibold shrink-0">${article.category}</span>
                        <i class="bi bi-chevron-right text-[10px] opacity-60 shrink-0"></i>
                        <span class="truncate text-slate-700 dark:text-slate-300">${article.title}</span>
                    </nav>
                    <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
                        <div class="w-full aspect-[16/9] max-h-[440px] overflow-hidden bg-slate-100 dark:bg-slate-800">
                            <img src="${article.image}" alt="${article.title}" class="w-full h-full object-cover" onerror="this.src='https://placehold.co/1200x675/1e293b/ffffff?text=WartaPro'">
                        </div>
                        <div class="p-6 sm:p-10 space-y-6">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <span class="px-3 py-1 rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-bold uppercase">${article.category}</span>
                                <div class="flex items-center gap-2">
                                    <button onclick="toggleBookmark(${article.id})" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border ${isSaved ? 'bg-indigo-600 text-white border-indigo-600' : 'border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800'} transition" title="${isSaved ? 'Hapus dari Bookmark' : 'Simpan Artikel'}">
                                        <i class="bi ${isSaved ? 'bi-bookmark-fill' : 'bi-bookmark'}"></i>
                                        <span>${isSaved ? 'Tersimpan' : 'Simpan'}</span>
                                    </button>
                                    <button onclick="shareSystem('${article.title.replace(/'/g, "\'")}', window.location.href)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Bagikan Artikel">
                                        <i class="bi bi-share"></i>
                                        <span>Bagikan</span>
                                    </button>
                                </div>
                            </div>
                            <h1 class="font-display text-2xl sm:text-4xl font-extrabold leading-tight tracking-tight">${article.title}</h1>
                            <div class="flex items-center gap-3 pb-6 border-b border-slate-200 dark:border-slate-800">
                                <img src="${article.authorImg || 'https://placehold.co/100x100/4f46e5/ffffff?text=W'}" alt="${article.author || 'Redaksi'}" class="w-10 h-10 rounded-full object-cover">
                                <div class="text-xs">
                                    <p class="font-bold text-slate-900 dark:text-white">${article.author || 'Redaksi WartaPro'}</p>
                                    <p class="text-slate-500">${article.date} • ${article.readTime || '5 mnt baca'} • ${(article.views || 0).toLocaleString()} views</p>
                                </div>
                            </div>
                            <div class="space-y-4 text-base leading-relaxed text-slate-700 dark:text-slate-300">
                                <p class="font-medium text-lg text-slate-900 dark:text-white">${article.excerpt}</p>
                                ${paragraphs.map(p => `<p>${p}</p>`).join('')}
                            </div>

                            <!-- Tombol Share Media Sosial di Bawah Artikel -->
                            <div class="pt-6 mt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-display font-bold text-sm text-slate-900 dark:text-white">Bagikan Artikel Ini</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Sebarkan wawasan bermanfaat ke jaringan Anda.</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=${shareUrl}" target="_blank" rel="noopener" title="Bagikan ke Facebook" class="w-9 h-9 rounded-xl bg-[#1877F2]/10 text-[#1877F2] hover:bg-[#1877F2] hover:text-white flex items-center justify-center transition">
                                        <i class="bi bi-facebook text-base"></i>
                                    </a>
                                    <a href="https://wa.me/?text=${shareTitle}%20${shareUrl}" target="_blank" rel="noopener" title="Bagikan ke WhatsApp" class="w-9 h-9 rounded-xl bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white flex items-center justify-center transition">
                                        <i class="bi bi-whatsapp text-base"></i>
                                    </a>
                                    <a href="https://t.me/share/url?url=${shareUrl}&text=${shareTitle}" target="_blank" rel="noopener" title="Bagikan ke Telegram" class="w-9 h-9 rounded-xl bg-[#26A5E4]/10 text-[#26A5E4] hover:bg-[#26A5E4] hover:text-white flex items-center justify-center transition">
                                        <i class="bi bi-telegram text-base"></i>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?text=${shareTitle}&url=${shareUrl}" target="_blank" rel="noopener" title="Bagikan ke X" class="w-9 h-9 rounded-xl bg-slate-900/10 dark:bg-white/10 text-slate-900 dark:text-white hover:bg-slate-900 hover:text-white dark:hover:bg-white dark:hover:text-slate-900 flex items-center justify-center transition">
                                        <i class="bi bi-twitter-x text-sm"></i>
                                    </a>
                                    <a href="https://www.threads.net/intent/post?text=${shareTitle}%20${shareUrl}" target="_blank" rel="noopener" title="Bagikan ke Threads" class="w-9 h-9 rounded-xl bg-slate-900/10 dark:bg-white/10 text-slate-900 dark:text-white hover:bg-slate-900 hover:text-white dark:hover:bg-white dark:hover:text-slate-900 flex items-center justify-center transition">
                                        <i class="bi bi-threads text-base"></i>
                                    </a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=${shareUrl}" target="_blank" rel="noopener" title="Bagikan ke LinkedIn" class="w-9 h-9 rounded-xl bg-[#0A66C2]/10 text-[#0A66C2] hover:bg-[#0A66C2] hover:text-white flex items-center justify-center transition">
                                        <i class="bi bi-linkedin text-base"></i>
                                    </a>
                                    <button onclick="shareSystem('${article.title.replace(/'/g, "\'")}', window.location.href)" title="Share via Sistem" class="w-9 h-9 rounded-xl bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-600 hover:text-white flex items-center justify-center transition">
                                        <i class="bi bi-share-fill text-sm"></i>
                                    </button>
                                    <button onclick="copyText(window.location.href, 'Tautan artikel berhasil disalin!')" title="Salin Tautan" class="inline-flex items-center gap-1.5 h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold transition">
                                        <i class="bi bi-link-45deg text-base"></i>
                                        <span>Salin Link</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                    <section id="articleCommentsSection" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm mt-6 space-y-3.5"></section>
                    <section class="space-y-4 mt-8">
                        <h2 class="font-display text-xl font-extrabold">Artikel Terkait</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            ${related.map(r => `
                                <div onclick="openArticle(${r.id})" class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-indigo-400 cursor-pointer space-y-2 transition">
                                    <span class="text-[10px] font-bold uppercase text-indigo-600 dark:text-indigo-400">${r.category}</span>
                                    <h3 class="font-bold text-sm line-clamp-2">${r.title}</h3>
                                </div>
                            `).join('')}
                        </div>
                    </section>
                `;
            }
            navigate('article');
            renderArticleComments(id);
        }

        const ARTICLE_COMMENTS_KEY = 'wartapro_article_comments_v1';
        const EMOJIS_KEY = 'wartapro_emojis_v1';
        const STICKERS_KEY = 'wartapro_stickers_v1';
        const DEFAULT_EMOJIS = ['😀','😍','🔥','👏','🎉','🙌','😂','🤔','💯','🚀','❤️','✨'];
        const DEFAULT_STICKERS = [
            { label: 'Mantap!', icon: '🔥', bg: 'from-amber-400 to-rose-500' },
            { label: 'Setuju!', icon: '💯', bg: 'from-emerald-400 to-teal-500' },
            { label: 'Keren!', icon: '🚀', bg: 'from-indigo-500 to-violet-600' },
            { label: 'Top!', icon: '👏', bg: 'from-sky-400 to-blue-600' }
        ];
        let IG_EMOJIS = JSON.parse(localStorage.getItem(EMOJIS_KEY)) || [...DEFAULT_EMOJIS];
        let IG_STICKERS = JSON.parse(localStorage.getItem(STICKERS_KEY)) || [...DEFAULT_STICKERS];
        let activeEmojiCat = 'smileys';
        let emojiSearchQuery = '';
        const WA_EMOJI_CATEGORIES = {
            custom: { icon: 'bi-star-fill', label: 'Kustom Admin' },
            smileys: {
                icon: 'bi-emoji-smile', label: 'Wajah & Emosi',
                emojis: ['😀','😃','😄','😁','😆','😅','🤣','😂','🙂','🙃','😉','😊','😇','🥰','😍','🤩','😘','😗','☺️','😚','😋','😛','😜','🤪','😝','🤑','🤗','🤭','🤫','🤔','🤐','🤨','😐','😑','😶','😏','😒','🙄','😬','🤥','😌','😔','😪','🤤','😴','😷','🤒','🤕','🤢','🤮','🤧','🥵','🥶','🥴','😵','🤯','🤠','🥳','😎','🤓','🧐','😕','😟','🙁','☹️','😮','😯','😲','😳','🥺','😦','😧','😨','😰','😥','😢','😭','😱','😖','😣','😞','😓','😩','😫','🥱','😤','😡','😠','🤬']
            },
            gestures: {
                icon: 'bi-hand-thumbs-up', label: 'Tangan & Gestur',
                emojis: ['👍','👎','👌','✌️','🤞','🤟','🤘','🤙','👈','👉','👆','👇','☝️','👋','🤚','🖐️','✋','🖖','👏','🙌','👐','🤲','🤝','🙏','✍️','💪','🦾','🧠','👀','👁️','🫀','🫶','🫡','🫵']
            },
            hearts: {
                icon: 'bi-heart-fill', label: 'Hati & Simbol',
                emojis: ['❤️','🧡','💛','💚','💙','💜','🖤','🤍','🤎','💔','❣️','💕','💞','💓','💗','💖','💘','💝','🔥','✨','⭐','🌟','💫','💥','💯','✅','❌','⚡','🎉','🎊','🏆','🎯']
            },
            objects: {
                icon: 'bi-laptop', label: 'Aktivitas & Benda',
                emojis: ['🚀','💡','💻','📱','📷','🎬','🎵','🎧','📚','📝','📌','📎','🔗','☕','🍕','🍔','🍜','🍰','⚽','🏀','🎮','✈️','🚗','🏠','🌍','⏰','📅','💰','📈','🛡️']
            }
        };
        let articleCommentsMap = JSON.parse(localStorage.getItem(ARTICLE_COMMENTS_KEY)) || {};
        let pendingCommentImage = null;
        let pendingCommentSticker = null;
        let activeCommentPicker = null; // 'emoji' | 'sticker' | null

        function getArticleComments(articleId) {
            if (!articleCommentsMap[articleId]) {
                articleCommentsMap[articleId] = [
                    {
                        id: 1,
                        author: "nadia_putri",
                        avatar: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80",
                        text: "Pembahasannya daging banget! Langsung dipraktikkan di proyek Laravel saya 🔥",
                        image: null,
                        sticker: null,
                        time: "2 jam lalu",
                        likes: 12,
                        liked: false
                    },
                    {
                        id: 2,
                        author: "rizky.dev",
                        avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80",
                        text: "Setuju banget soal struktur heading dan internal link 🙌",
                        image: null,
                        sticker: { label: 'Keren!', icon: '🚀', bg: 'from-indigo-500 to-violet-600' },
                        time: "45 mnt lalu",
                        likes: 5,
                        liked: false
                    }
                ];
            }
            return articleCommentsMap[articleId];
        }

        function saveArticleComments() {
            localStorage.setItem(ARTICLE_COMMENTS_KEY, JSON.stringify(articleCommentsMap));
        }

        function renderArticleComments(articleId) {
            const container = document.getElementById('articleCommentsSection');
            if (!container) return;
            const list = getArticleComments(articleId);

            container.innerHTML = `
                <div class="flex items-center justify-between pb-2.5 border-b border-slate-200 dark:border-slate-800">
                    <div class="flex items-center gap-2">
                        <i class="bi bi-chat-heart text-indigo-600 dark:text-indigo-400 text-base"></i>
                        <h3 class="font-display font-bold text-sm sm:text-base">Komentar <span class="text-slate-400 font-normal text-xs">(${list.length})</span></h3>
                    </div>
                </div>

                <!-- Daftar Komentar -->
                <div class="space-y-2.5 max-h-[360px] overflow-y-auto pr-1">
                    ${list.map(c => `
                        <div class="flex items-start gap-2.5 group">
                            <img src="${c.avatar}" alt="${c.author}" class="w-7 h-7 rounded-full object-cover shrink-0 ring-1 ring-slate-200 dark:ring-slate-700" onerror="this.src='https://placehold.co/80x80/4f46e5/ffffff?text=U'">
                            <div class="flex-1 min-w-0 space-y-0.5">
                                <p class="text-xs sm:text-[13px] leading-snug text-slate-800 dark:text-slate-200">
                                    <span class="font-bold mr-1 text-slate-900 dark:text-white">${c.author}</span>${c.text ? c.text : ''}
                                </p>
                                ${c.sticker ? `
                                    ${c.sticker.image ? `
                                        <img src="${c.sticker.image}" alt="${c.sticker.label}" title="${c.sticker.label}" class="mt-1 w-20 h-20 object-contain rounded-xl">
                                    ` : `
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-gradient-to-r ${c.sticker.bg} text-white font-display font-bold text-xs shadow-sm mt-0.5">
                                            <span class="text-sm">${c.sticker.icon}</span>
                                            <span>${c.sticker.label}</span>
                                        </div>
                                    `}
                                ` : ''}
                                ${c.image ? `
                                    <img src="${c.image}" alt="Lampiran komentar" class="mt-1 max-w-[180px] w-full rounded-xl border border-slate-200 dark:border-slate-700 object-cover">
                                ` : ''}
                                <div class="flex items-center gap-3 text-[10px] font-semibold text-slate-400">
                                    <span>${c.time}</span>
                                    <span id="comment-likes-${c.id}">${c.likes > 0 ? c.likes + ' suka' : ''}</span>
                                    <button onclick="replyToComment('${c.author}')" class="hover:text-slate-700 dark:hover:text-slate-200 transition">Balas</button>
                                </div>
                            </div>
                            <button onclick="toggleCommentLike(${articleId}, ${c.id})" class="p-1 shrink-0 text-sm transition ${c.liked ? 'text-rose-500 scale-110' : 'text-slate-400 hover:text-rose-500'}" aria-label="Suka komentar">
                                <i class="bi ${c.liked ? 'bi-heart-fill' : 'bi-heart'}"></i>
                            </button>
                        </div>
                    `).join('')}
                </div>

                <!-- Preview Lampiran Sebelum Kirim -->
                <div id="commentAttachmentPreview" class="${(pendingCommentImage || pendingCommentSticker) ? 'flex' : 'hidden'} items-center gap-2.5 p-2 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700">
                    ${pendingCommentImage ? `<img src="${pendingCommentImage}" class="w-11 h-11 rounded-lg object-cover">` : ''}
                    ${pendingCommentSticker ? (pendingCommentSticker.image
                        ? `<div class="inline-flex items-center gap-1.5"><img src="${pendingCommentSticker.image}" class="w-10 h-10 object-contain rounded-lg"><span class="text-[11px] font-bold">${pendingCommentSticker.label}</span></div>`
                        : `<div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-gradient-to-r ${pendingCommentSticker.bg} text-white font-bold text-[11px]"><span>${pendingCommentSticker.icon}</span>${pendingCommentSticker.label}</div>`
                    ) : ''}
                    <button type="button" onclick="clearCommentAttachment(${articleId})" class="ml-auto px-2 py-1 rounded-lg text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30">Hapus</button>
                </div>

                <!-- Picker Smiley / Emoji (Gaya WhatsApp) -->
                <div id="emojiPickerBox" class="${activeCommentPicker === 'emoji' ? 'flex' : 'hidden'} flex-col gap-2 p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center justify-between gap-1 border-b border-slate-200 dark:border-slate-700 pb-2">
                        <div class="flex items-center gap-1 overflow-x-auto no-scrollbar">
                            ${Object.entries(WA_EMOJI_CATEGORIES).map(([key, cat]) => `
                                <button type="button" onclick="setEmojiCategory(${articleId}, '${key}')" title="${cat.label}" class="px-2.5 py-1.5 rounded-lg text-sm transition shrink-0 ${activeEmojiCat === key ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white dark:hover:bg-slate-700'}">
                                    <i class="bi ${cat.icon}"></i>
                                </button>
                            `).join('')}
                        </div>
                    </div>
                    <input type="text" value="${emojiSearchQuery}" oninput="filterWaEmojis(this.value)" placeholder="Cari kategori (cth: kustom, hati)..." class="w-full px-3 py-1.5 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 outline-none focus:border-indigo-500">
                    <div id="waEmojiGrid" class="grid grid-cols-8 sm:grid-cols-10 gap-1 max-h-44 overflow-y-auto pr-1">
                        ${(activeEmojiCat === 'custom' ? IG_EMOJIS : (WA_EMOJI_CATEGORIES[activeEmojiCat]?.emojis || [])).map(e => `<button type="button" onclick="insertCommentEmoji('${e}')" class="w-8 h-8 rounded-lg hover:bg-white dark:hover:bg-slate-700 text-xl flex items-center justify-center transition hover:scale-110">${e}</button>`).join('')}
                    </div>
                </div>

                <!-- Picker Sticker -->
                <div id="stickerPickerBox" class="${activeCommentPicker === 'sticker' ? 'grid' : 'hidden'} grid-cols-2 sm:grid-cols-4 gap-1.5 p-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    ${IG_STICKERS.map((s, idx) => s.image ? `
                        <button type="button" onclick="selectCommentSticker(${articleId}, ${idx})" title="${s.label}" class="flex flex-col items-center justify-center gap-1 p-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:border-indigo-400 transition">
                            <img src="${s.image}" alt="${s.label}" class="w-12 h-12 object-contain">
                            <span class="text-[10px] font-semibold truncate w-full text-center">${s.label}</span>
                        </button>
                    ` : `
                        <button type="button" onclick="selectCommentSticker(${articleId}, ${idx})" class="flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg bg-gradient-to-r ${s.bg} text-white font-bold text-[11px] hover:opacity-90 transition">
                            <span>${s.icon}</span><span>${s.label}</span>
                        </button>
                    `).join('')}
                </div>

                <!-- Form Input Komentar -->
                <form onsubmit="submitArticleComment(event, ${articleId})" class="flex items-center gap-1.5 pt-2.5 border-t border-slate-200 dark:border-slate-800">
                    <button type="button" onclick="toggleCommentPicker(${articleId}, 'emoji')" class="p-1.5 rounded-lg text-slate-500 hover:text-amber-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0" title="Tambah Smiley">
                        <i class="bi bi-emoji-smile text-base"></i>
                    </button>
                    <button type="button" onclick="toggleCommentPicker(${articleId}, 'sticker')" class="p-1.5 rounded-lg text-slate-500 hover:text-indigo-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0" title="Pilih Stiker">
                        <i class="bi bi-sticky text-base"></i>
                    </button>
                    <label class="p-1.5 rounded-lg text-slate-500 hover:text-emerald-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition shrink-0 cursor-pointer" title="Unggah Gambar">
                        <i class="bi bi-image text-base"></i>
                        <input type="file" accept="image/*" class="hidden" onchange="handleCommentImageUpload(event, ${articleId})">
                    </label>
                    <input id="commentTextInput" type="text" placeholder="Tulis komentar..." class="flex-1 min-w-0 px-3 py-1.5 text-xs sm:text-[13px] rounded-full bg-slate-100 dark:bg-slate-800 border border-transparent focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-900 outline-none transition">
                    <button type="submit" class="px-2.5 py-1.5 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 transition shrink-0">Kirim</button>
                </form>
            `;
        }

        function toggleCommentPicker(articleId, type) {
            activeCommentPicker = activeCommentPicker === type ? null : type;
            const eBox = document.getElementById('emojiPickerBox');
            const sBox = document.getElementById('stickerPickerBox');
            if (eBox) eBox.className = `${activeCommentPicker === 'emoji' ? 'flex' : 'hidden'} flex-col gap-2 p-2.5 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm`;
            if (sBox) sBox.className = `${activeCommentPicker === 'sticker' ? 'grid' : 'hidden'} grid-cols-2 sm:grid-cols-4 gap-2 p-3 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700`;
        }

        function setEmojiCategory(articleId, catKey) {
            activeEmojiCat = catKey;
            const currentText = document.getElementById('commentTextInput')?.value || '';
            renderArticleComments(articleId);
            const newInput = document.getElementById('commentTextInput');
            if (newInput) newInput.value = currentText;
        }

        function filterWaEmojis(q) {
            emojiSearchQuery = (q || '').trim().toLowerCase();
            const grid = document.getElementById('waEmojiGrid');
            if (!grid) return;
            let list = [];
            if (!emojiSearchQuery) {
                list = activeEmojiCat === 'custom' ? IG_EMOJIS : (WA_EMOJI_CATEGORIES[activeEmojiCat]?.emojis || []);
            } else {
                Object.entries(WA_EMOJI_CATEGORIES).forEach(([key, cat]) => {
                    if (cat.label.toLowerCase().includes(emojiSearchQuery) || key.includes(emojiSearchQuery)) {
                        list = list.concat(key === 'custom' ? IG_EMOJIS : cat.emojis);
                    }
                });
                if (!list.length) {
                    list = [...IG_EMOJIS, ...WA_EMOJI_CATEGORIES.smileys.emojis, ...WA_EMOJI_CATEGORIES.hearts.emojis];
                }
            }
            grid.innerHTML = [...new Set(list)].map(e => `<button type="button" onclick="insertCommentEmoji('${e}')" class="w-8 h-8 rounded-lg hover:bg-white dark:hover:bg-slate-700 text-xl flex items-center justify-center transition hover:scale-110">${e}</button>`).join('');
        }

        function insertCommentEmoji(emoji) {
            const input = document.getElementById('commentTextInput');
            if (!input) return;
            input.value += emoji;
            input.focus();
        }

        function selectCommentSticker(articleId, idx) {
            pendingCommentSticker = IG_STICKERS[idx];
            activeCommentPicker = null;
            const currentText = document.getElementById('commentTextInput')?.value || '';
            renderArticleComments(articleId);
            const newInput = document.getElementById('commentTextInput');
            if (newInput) newInput.value = currentText;
        }

        function handleCommentImageUpload(e, articleId) {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                pendingCommentImage = reader.result;
                const currentText = document.getElementById('commentTextInput')?.value || '';
                renderArticleComments(articleId);
                const newInput = document.getElementById('commentTextInput');
                if (newInput) newInput.value = currentText;
            };
            reader.readAsDataURL(file);
        }

        function clearCommentAttachment(articleId) {
            pendingCommentImage = null;
            pendingCommentSticker = null;
            const currentText = document.getElementById('commentTextInput')?.value || '';
            renderArticleComments(articleId);
            const newInput = document.getElementById('commentTextInput');
            if (newInput) newInput.value = currentText;
        }

        function replyToComment(username) {
            const input = document.getElementById('commentTextInput');
            if (!input) return;
            input.value = `@${username} `;
            input.focus();
        }

        function toggleCommentLike(articleId, commentId) {
            const list = getArticleComments(articleId);
            const c = list.find(x => x.id === commentId);
            if (!c) return;
            c.liked = !c.liked;
            c.likes += c.liked ? 1 : -1;
            saveArticleComments();
            renderArticleComments(articleId);
        }

        function submitArticleComment(e, articleId) {
            e.preventDefault();
            const input = document.getElementById('commentTextInput');
            const text = (input?.value || '').trim();
            if (!text && !pendingCommentImage && !pendingCommentSticker) {
                showToast('Tulis komentar atau pilih emoji/stiker/gambar.');
                return;
            }
            const list = getArticleComments(articleId);
            list.push({
                id: Date.now(),
                author: "pembaca_wartapro",
                avatar: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80",
                text,
                image: pendingCommentImage,
                sticker: pendingCommentSticker,
                time: "Baru saja",
                likes: 0,
                liked: false
            });
            pendingCommentImage = null;
            pendingCommentSticker = null;
            activeCommentPicker = null;
            saveArticleComments();
            renderArticleComments(articleId);
            showToast('Komentar berhasil dikirim!');
        }

        function openArticleFormModal(id = null) {
            const a = id ? articles.find(x => x.id === id) : null;
            document.getElementById('modalTitle').textContent = a ? 'Edit Artikel' : 'Tambah Artikel Baru';
            document.getElementById('modalBody').innerHTML = `
                <form onsubmit="saveArticleForm(event, ${id || 'null'})" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold mb-1">Judul Artikel</label>
                        <input id="fTitle" required value="${a ? a.title : ''}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">Kategori</label>
                            <input id="fCategory" required value="${a ? a.category : 'Teknologi'}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Status</label>
                            <select id="fStatus" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                                <option ${(a ? a.status : adminSettings.defaultStatus) === 'Published' ? 'selected' : ''}>Published</option>
                                <option ${(a ? a.status : adminSettings.defaultStatus) === 'Draft' ? 'selected' : ''}>Draft</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold mb-1">Ringkasan (Excerpt)</label>
                        <textarea id="fExcerpt" rows="2" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">${a ? a.excerpt : ''}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold mb-1">URL Gambar</label>
                            <input id="fImage" value="${a ? a.image : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1000&q=80'}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Skor SEO (0-100)</label>
                            <input id="fSeo" type="number" min="0" max="100" value="${a ? (a.seoScore || 92) : 95}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 text-xs font-bold rounded-xl border border-slate-300 dark:border-slate-700">Batal</button>
                        <button type="submit" class="px-5 py-2 text-xs font-bold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">Simpan Artikel</button>
                    </div>
                </form>
            `;
            document.getElementById('genericModal').classList.remove('hidden');
        }

        function saveArticleForm(e, id) {
            e.preventDefault();
            const data = {
                title: document.getElementById('fTitle').value.trim(),
                category: document.getElementById('fCategory').value.trim(),
                status: document.getElementById('fStatus').value,
                excerpt: document.getElementById('fExcerpt').value.trim(),
                image: document.getElementById('fImage').value.trim(),
                seoScore: Number(document.getElementById('fSeo').value) || 92
            };
            if (id) {
                const idx = articles.findIndex(x => x.id === id);
                if (idx !== -1) articles[idx] = { ...articles[idx], ...data };
                showToast('Artikel berhasil diperbarui!');
            } else {
                articles.unshift({
                    id: Date.now(),
                    ...data,
                    content: [data.excerpt, "Konten artikel ini dapat dikembangkan lebih lanjut dari Dashboard Admin."],
                    author: "Redaksi WartaPro",
                    authorImg: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=100&q=80",
                    date: "21 Des 2026",
                    readTime: "4 mnt baca",
                    views: 1,
                    featured: false
                });
                showToast('Artikel baru ditambahkan!');
            }
            saveArticles();
            closeModal();
            renderAdmin();
            renderAllHome();
        }

        function deleteArticle(id) {
            articles = articles.filter(a => a.id !== id);
            saveArticles();
            renderAdmin();
            renderAllHome();
            showToast('Artikel dihapus.');
        }

        function setAdminTab(tab) {
            adminTab = tab;
            renderAdmin();
        }
        function renderAdmin() {
            const meta = {
                overview: { title: "Ringkasan Dashboard", sub: "Statistik utama dan performa redaksi WartaPro." },
                articles: { title: "Manajemen Artikel", sub: "Tambah, edit, hapus, dan atur status publikasi artikel." },
                analytics: { title: "Analitik per Artikel", sub: "Pantau views, CTR, bounce rate, dan skor SEO tiap artikel." },
                categories: { title: "Kategori & Tag", sub: "Distribusi konten berdasarkan topik unggulan." },
                media: { title: "Media Library", sub: "Kelola aset gambar artikel dan salin tautan cepat." },
                comments: { title: "Moderasi Komentar", sub: "Setujui atau hapus komentar pembaca." },
                authors: { title: "Penulis & Tim", sub: "Performa kontributor berdasarkan artikel dan total views." },
                settings: { title: "Pengaturan Portal", sub: "Konfigurasi SEO, identitas situs, dan sistem." }
            }[adminTab] || { title: "Dashboard Admin", sub: "" };

            document.getElementById('adminTabTitle').textContent = meta.title;
            document.getElementById('adminTabSubtitle').textContent = meta.sub;

            document.querySelectorAll('.admin-tab-btn').forEach(btn => {
                const active = btn.dataset.tab === adminTab;
                btn.className = `admin-tab-btn flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition text-left ${active ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800'}`;
            });

            const container = document.getElementById('adminTabContent');
            if (!container) return;

            const totalViews = articles.reduce((sum, a) => sum + (a.views || 0), 0);
            const avgSeo = articles.length ? Math.round(articles.reduce((sum, a) => sum + (a.seoScore || 90), 0) / articles.length) : 0;
            const publishedCount = articles.filter(a => (a.status || 'Published') === 'Published').length;

            if (adminTab === 'overview') {
                const days = [
                    { d: 'Sen', v: 42 }, { d: 'Sel', v: 68 }, { d: 'Rab', v: 55 },
                    { d: 'Kam', v: 84 }, { d: 'Jum', v: 76 }, { d: 'Sab', v: 92 }, { d: 'Min', v: 100 }
                ];
                container.innerHTML = `
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        ${[
                            { label: 'Total Artikel', val: articles.length, sub: `${publishedCount} Published` },
                            { label: 'Total Views', val: totalViews.toLocaleString(), sub: '+18.4% minggu ini' },
                            { label: 'Rata-rata SEO', val: `${avgSeo}/100`, sub: 'High-CTR Ready' },
                            { label: 'Komentar Pending', val: adminComments.filter(c => c.status === 'Pending').length, sub: 'Perlu moderasi' }
                        ].map(s => `
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm">
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">${s.label}</p>
                                <p class="font-display text-2xl font-extrabold mt-1">${s.val}</p>
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-1">${s.sub}</p>
                            </div>
                        `).join('')}
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <div class="lg:col-span-7 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 space-y-4">
                            <h3 class="font-display font-bold text-base">Tren Trafik 7 Hari Terakhir</h3>
                            <div class="h-48 flex items-end justify-between gap-2 pt-4">
                                ${days.map(item => `
                                    <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end">
                                        <div class="w-full rounded-t-xl bg-gradient-to-t from-indigo-600 to-violet-500 transition-all" style="height: ${item.v}%"></div>
                                        <span class="text-[11px] font-semibold text-slate-500">${item.d}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        <div class="lg:col-span-5 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 space-y-3">
                            <h3 class="font-display font-bold text-base">Artikel Terpopuler</h3>
                            <div class="divide-y divide-slate-200 dark:divide-slate-800">
                                ${[...articles].sort((a, b) => (b.views || 0) - (a.views || 0)).slice(0, 4).map(a => `
                                    <div onclick="openArticle(${a.id})" class="py-3 flex items-center justify-between gap-3 cursor-pointer group">
                                        <div class="min-w-0">
                                            <div class="text-xs font-bold truncate group-hover:text-indigo-600">${a.title}</div>
                                            <div class="text-[11px] text-slate-500">${a.category} • SEO ${a.seoScore || 92}</div>
                                        </div>
                                        <span class="text-xs font-bold text-indigo-600 shrink-0">${(a.views || 0).toLocaleString()}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                `;
            } else if (adminTab === 'articles') {
                container.innerHTML = `
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                            <h3 class="font-display font-bold text-base">Daftar Artikel (${articles.length})</h3>
                            <span class="text-xs text-slate-500">Tersimpan di localStorage</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500 dark:text-slate-400">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Judul</th>
                                        <th class="px-5 py-3 font-semibold">Kategori</th>
                                        <th class="px-5 py-3 font-semibold">Status</th>
                                        <th class="px-5 py-3 font-semibold">SEO</th>
                                        <th class="px-5 py-3 font-semibold">Views</th>
                                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    ${articles.map(a => `
                                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                            <td class="px-5 py-3.5 font-semibold max-w-xs truncate">${a.title}</td>
                                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">${a.category}</span></td>
                                            <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full text-xs font-bold ${(a.status || 'Published') === 'Published' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-700'}">${a.status || 'Published'}</span></td>
                                            <td class="px-5 py-3.5 font-bold">${a.seoScore || 92}</td>
                                            <td class="px-5 py-3.5">${(a.views || 0).toLocaleString()}</td>
                                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                                <button onclick="openArticle(${a.id})" class="text-xs font-semibold text-slate-600 dark:text-slate-300 hover:underline">Lihat</button>
                                                <button onclick="openArticleFormModal(${a.id})" class="text-xs font-semibold text-indigo-600 hover:underline">Edit</button>
                                                <button onclick="deleteArticle(${a.id})" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            } else if (adminTab === 'analytics') {
                container.innerHTML = `
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-slate-200 dark:border-slate-800">
                            <h3 class="font-display font-bold text-base">Performa Analitik Detail per Artikel</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 dark:bg-slate-800/60 text-xs uppercase text-slate-500 dark:text-slate-400">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Artikel</th>
                                        <th class="px-5 py-3 font-semibold">Views</th>
                                        <th class="px-5 py-3 font-semibold">CTR Est.</th>
                                        <th class="px-5 py-3 font-semibold">Bounce Rate</th>
                                        <th class="px-5 py-3 font-semibold">Avg. Read</th>
                                        <th class="px-5 py-3 font-semibold">SEO Bar</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                    ${articles.map((a, idx) => {
                                        const ctr = (4.2 + ((idx * 0.7) % 3.8)).toFixed(1);
                                        const bounce = (32 + ((idx * 5) % 18));
                                        const seo = a.seoScore || 92;
                                        return `
                                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                                <td class="px-5 py-3.5 font-semibold max-w-xs truncate">${a.title}</td>
                                                <td class="px-5 py-3.5 font-bold">${(a.views || 0).toLocaleString()}</td>
                                                <td class="px-5 py-3.5 text-emerald-600 dark:text-emerald-400 font-bold">${ctr}%</td>
                                                <td class="px-5 py-3.5">${bounce}%</td>
                                                <td class="px-5 py-3.5">${a.readTime || '5 mnt'}</td>
                                                <td class="px-5 py-3.5 w-36">
                                                    <div class="flex items-center gap-2">
                                                        <div class="flex-1 h-2 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden"><div class="h-full bg-indigo-600" style="width:${seo}%"></div></div>
                                                        <span class="text-xs font-bold">${seo}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        `;
                                    }).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            } else if (adminTab === 'categories') {
                const cats = [...new Set(articles.map(a => a.category))];
                container.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    ${cats.map(cat => {
                        const list = articles.filter(a => a.category === cat);
                        const views = list.reduce((s, a) => s + (a.views || 0), 0);
                        return `
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">${cat}</span>
                                    <span class="text-xs font-semibold text-slate-500">${list.length} artikel</span>
                                </div>
                                <p class="font-display text-xl font-extrabold pt-2">${views.toLocaleString()} <span class="text-xs font-medium text-slate-500">views</span></p>
                            </div>
                        `;
                    }).join('')}
                </div>`;
            } else if (adminTab === 'media') {
                container.innerHTML = `<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    ${articles.map(a => `
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden">
                            <img src="${a.image}" alt="${a.title}" class="w-full h-32 object-cover" onerror="this.src='https://placehold.co/400x240/1e293b/ffffff?text=Media'">
                            <div class="p-3 space-y-2">
                                <p class="text-xs font-semibold truncate">${a.title}</p>
                                <button onclick="copyText('${a.image}')" class="w-full py-1.5 text-[11px] font-bold rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-indigo-600 hover:text-white transition">Salin URL</button>
                            </div>
                        </div>
                    `).join('')}
                </div>`;
            } else if (adminTab === 'comments') {
                container.innerHTML = `<div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-200 dark:divide-slate-800">
                    ${adminComments.length ? adminComments.map(c => `
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm">${c.author}</span>
                                    <span class="text-[11px] px-2 py-0.5 rounded-full font-bold ${c.status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">${c.status}</span>
                                    <span class="text-xs text-slate-400">${c.date}</span>
                                </div>
                                <p class="text-xs text-slate-500">di: ${c.article}</p>
                                <p class="text-sm text-slate-700 dark:text-slate-300">${c.text}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                ${c.status !== 'Approved' ? `<button onclick="approveComment(${c.id})" class="px-3 py-1.5 text-xs font-bold rounded-lg bg-emerald-600 text-white">Setujui</button>` : ''}
                                <button onclick="deleteComment(${c.id})" class="px-3 py-1.5 text-xs font-bold rounded-lg border border-rose-300 text-rose-600">Hapus</button>
                            </div>
                        </div>
                    `).join('') : '<div class="p-8 text-center text-sm text-slate-500">Tidak ada komentar.</div>'}
                </div>`;
            } else if (adminTab === 'authors') {
                const authors = [...new Set(articles.map(a => a.author || 'Redaksi WartaPro'))];
                container.innerHTML = `<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    ${authors.map(name => {
                        const list = articles.filter(a => (a.author || 'Redaksi WartaPro') === name);
                        const views = list.reduce((s, a) => s + (a.views || 0), 0);
                        return `
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center gap-4">
                                <img src="${list[0]?.authorImg || 'https://placehold.co/100x100/4f46e5/ffffff?text=W'}" class="w-12 h-12 rounded-full object-cover" alt="${name}">
                                <div>
                                    <h4 class="font-display font-bold text-sm">${name}</h4>
                                    <p class="text-xs text-slate-500">${list.length} artikel • ${views.toLocaleString()} views</p>
                                </div>
                            </div>
                        `;
                    }).join('')}
                </div>`;
            } else if (adminTab === 'settings') {
                container.innerHTML = `
                    <form onsubmit="saveAdminSettings(event)" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-4 max-w-2xl">
                        <div>
                            <label class="block text-xs font-bold mb-1">Nama Portal</label>
                            <input id="sSiteName" value="${adminSettings.siteName}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-bold mb-1">Tagline SEO</label>
                            <input id="sTagline" value="${adminSettings.tagline}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold mb-1">Default Status Artikel Baru</label>
                                <select id="sDefaultStatus" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                                    <option ${adminSettings.defaultStatus === 'Published' ? 'selected' : ''}>Published</option>
                                    <option ${adminSettings.defaultStatus === 'Draft' ? 'selected' : ''}>Draft</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold mb-1">Prefix Judul SEO</label>
                                <input id="sSeoPrefix" value="${adminSettings.seoPrefix}" class="w-full px-3.5 py-2 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent">
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-4">
                            <h4 class="font-display font-bold text-sm">Pengaturan Tata Letak Beranda</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                                    <label class="flex items-center gap-2.5 text-xs font-bold cursor-pointer">
                                        <input id="sShowTrendingList" type="checkbox" ${adminSettings.showTrendingList ? 'checked' : ''} class="w-4 h-4 rounded accent-indigo-600">
                                        Tampilkan Trending (List)
                                    </label>
                                    <div>
                                        <label class="block text-[11px] text-slate-500 mb-1">Jumlah Artikel Trending</label>
                                        <input id="sTrendingListCount" type="number" min="2" max="10" value="${adminSettings.trendingListCount}" class="w-full px-3 py-1.5 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent">
                                    </div>
                                </div>
                                <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-700 space-y-3">
                                    <label class="flex items-center gap-2.5 text-xs font-bold cursor-pointer">
                                        <input id="sShowPopularGrid" type="checkbox" ${adminSettings.showPopularGrid ? 'checked' : ''} class="w-4 h-4 rounded accent-indigo-600">
                                        Tampilkan Populer (Grid 3 Kolom)
                                    </label>
                                    <div>
                                        <label class="block text-[11px] text-slate-500 mb-1">Jumlah Artikel Populer</label>
                                        <input id="sPopularGridCount" type="number" min="3" max="9" value="${adminSettings.popularGridCount}" class="w-full px-3 py-1.5 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-transparent">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                            <button type="button" onclick="resetDemoData()" class="px-4 py-2 text-xs font-bold rounded-xl border border-rose-300 text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition">Reset Data Demo</button>
                            <button type="submit" class="px-5 py-2 text-xs font-bold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition">Simpan Pengaturan</button>
                        </div>
                    </form>

                    <!-- Pengaturan Emoji & Stiker Komentar -->
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 space-y-6 max-w-2xl">
                        <div>
                            <h4 class="font-display font-bold text-base">Pengaturan Emoji &amp; Stiker Komentar</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Kelola daftar emoji dan stiker yang tersedia untuk pembaca di kolom komentar.</p>
                        </div>

                        <!-- Kelola Emoji -->
                        <div class="space-y-3">
                            <label class="block text-xs font-bold">Daftar Emoji (${IG_EMOJIS.length})</label>
                            <div class="flex flex-wrap gap-1.5">
                                ${IG_EMOJIS.map((em, idx) => `
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-base">
                                        ${em}
                                        <button type="button" onclick="removeAdminEmoji(${idx})" class="text-[11px] text-rose-500 hover:text-rose-700 font-bold ml-0.5" title="Hapus">×</button>
                                    </span>
                                `).join('')}
                            </div>
                            <div class="flex gap-2">
                                <input id="newEmojiInput" type="text" placeholder="Ketik/tempel emoji baru (mis. 😎)" class="flex-1 px-3 py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500">
                                <button type="button" onclick="addAdminEmoji()" class="px-4 py-1.5 text-xs font-bold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition">+ Emoji</button>
                            </div>
                        </div>

                        <!-- Kelola Stiker -->
                        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="block text-xs font-bold">Daftar Stiker (${IG_STICKERS.length})</label>
                                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition cursor-pointer">
                                    <i class="bi bi-cloud-upload"></i> Upload / Bulk Upload Stiker
                                    <input id="bulkStickerUpload" type="file" accept="image/*" multiple class="hidden" onchange="handleBulkStickerUpload(event)">
                                </label>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400">Pilih 1 atau banyak gambar (PNG/WebP/GIF). Nama stiker akan dibuat otomatis dari nama file (contoh: <code>kucing_lucu.png</code> → <strong>Kucing Lucu</strong>).</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                ${IG_STICKERS.map((s, idx) => `
                                    <div class="flex items-center justify-between gap-2 p-2 rounded-xl border border-slate-200 dark:border-slate-700">
                                        ${s.image ? `
                                            <div class="inline-flex items-center gap-2 min-w-0">
                                                <img src="${s.image}" alt="${s.label}" class="w-10 h-10 object-contain rounded-lg bg-slate-100 dark:bg-slate-800 p-0.5 shrink-0">
                                                <span class="text-xs font-bold truncate">${s.label}</span>
                                            </div>
                                        ` : `
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gradient-to-r ${s.bg} text-white font-bold text-xs">
                                                <span>${s.icon}</span><span>${s.label}</span>
                                            </div>
                                        `}
                                        <button type="button" onclick="removeAdminSticker(${idx})" class="px-2 py-1 text-[11px] font-bold text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition shrink-0">Hapus</button>
                                    </div>
                                `).join('')}
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                <input id="newStickerIcon" type="text" placeholder="Ikon (mis. 🎯)" class="sm:col-span-3 px-3 py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500">
                                <input id="newStickerLabel" type="text" placeholder="Label (mis. Mantul!)" class="sm:col-span-4 px-3 py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-transparent outline-none focus:border-indigo-500">
                                <select id="newStickerBg" class="sm:col-span-3 px-2.5 py-1.5 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900">
                                    <option value="from-indigo-500 to-violet-600">Indigo - Violet</option>
                                    <option value="from-amber-400 to-rose-500">Amber - Rose</option>
                                    <option value="from-emerald-400 to-teal-500">Emerald - Teal</option>
                                    <option value="from-sky-400 to-blue-600">Sky - Blue</option>
                                    <option value="from-fuchsia-500 to-pink-500">Fuchsia - Pink</option>
                                </select>
                                <button type="button" onclick="addAdminSticker()" class="sm:col-span-2 px-3 py-1.5 text-xs font-bold rounded-xl bg-indigo-600 text-white hover:bg-indigo-700 transition">+ Stiker</button>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        function addAdminEmoji() {
            const val = (document.getElementById('newEmojiInput')?.value || '').trim();
            if (!val) { showToast('Masukkan emoji terlebih dahulu.'); return; }
            IG_EMOJIS.push(val);
            localStorage.setItem(EMOJIS_KEY, JSON.stringify(IG_EMOJIS));
            renderAdmin();
            showToast('Emoji ditambahkan!');
        }

        function removeAdminEmoji(idx) {
            IG_EMOJIS.splice(idx, 1);
            localStorage.setItem(EMOJIS_KEY, JSON.stringify(IG_EMOJIS));
            renderAdmin();
            showToast('Emoji dihapus.');
        }

        function addAdminSticker() {
            const icon = (document.getElementById('newStickerIcon')?.value || '').trim() || '⭐';
            const label = (document.getElementById('newStickerLabel')?.value || '').trim();
            const bg = document.getElementById('newStickerBg')?.value || 'from-indigo-500 to-violet-600';
            if (!label) { showToast('Masukkan label stiker.'); return; }
            IG_STICKERS.push({ icon, label, bg });
            localStorage.setItem(STICKERS_KEY, JSON.stringify(IG_STICKERS));
            renderAdmin();
            showToast('Stiker baru ditambahkan!');
        }

        function removeAdminSticker(idx) {
            IG_STICKERS.splice(idx, 1);
            localStorage.setItem(STICKERS_KEY, JSON.stringify(IG_STICKERS));
            renderAdmin();
            showToast('Stiker dihapus.');
        }

        function autoNameFromFilename(filename) {
            const clean = filename
                .replace(/\.[^/.]+$/, '') // hapus ekstensi file
                .replace(/[_-]+/g, ' ')   // ubah _ dan - jadi spasi
                .replace(/\s+/g, ' ')
                .trim();
            if (!clean) return `Stiker ${IG_STICKERS.length + 1}`;
            return clean.replace(/\b\w/g, c => c.toUpperCase());
        }

        function handleBulkStickerUpload(e) {
            const files = Array.from(e.target.files || []);
            if (!files.length) return;
            let loaded = 0;
            files.forEach((file, i) => {
                const reader = new FileReader();
                reader.onload = () => {
                    const label = autoNameFromFilename(file.name);
                    IG_STICKERS.push({
                        label,
                        image: reader.result,
                        icon: '',
                        bg: 'from-indigo-500 to-violet-600'
                    });
                    loaded++;
                    if (loaded === files.length) {
                        localStorage.setItem(STICKERS_KEY, JSON.stringify(IG_STICKERS));
                        renderAdmin();
                        showToast(`${files.length} stiker berhasil diunggah dengan nama otomatis!`);
                    }
                };
                reader.readAsDataURL(file);
            });
            e.target.value = '';
        }

        function copyText(text, message = 'URL gambar disalin!') {
            const dummy = document.createElement('input');
            document.body.appendChild(dummy);
            dummy.value = text;
            dummy.select();
            document.execCommand('copy');
            document.body.removeChild(dummy);
            showToast(message);
        }

        function shareSystem(title, url) {
            if (navigator.share) {
                navigator.share({ title, url }).catch(() => {});
            } else {
                copyText(url, 'Tautan artikel berhasil disalin!');
            }
        }

        function approveComment(id) {
            const c = adminComments.find(x => x.id === id);
            if (c) c.status = 'Approved';
            localStorage.setItem('wartapro_comments_v1', JSON.stringify(adminComments));
            renderAdmin();
            showToast('Komentar disetujui.');
        }

        function deleteComment(id) {
            adminComments = adminComments.filter(x => x.id !== id);
            localStorage.setItem('wartapro_comments_v1', JSON.stringify(adminComments));
            renderAdmin();
            showToast('Komentar dihapus.');
        }

        function saveAdminSettings(e) {
            e.preventDefault();
            adminSettings = {
                siteName: document.getElementById('sSiteName').value.trim(),
                tagline: document.getElementById('sTagline').value.trim(),
                defaultStatus: document.getElementById('sDefaultStatus').value,
                seoPrefix: document.getElementById('sSeoPrefix').value,
                showTrendingList: document.getElementById('sShowTrendingList').checked,
                trendingListCount: Number(document.getElementById('sTrendingListCount').value) || 4,
                showPopularGrid: document.getElementById('sShowPopularGrid').checked,
                popularGridCount: Number(document.getElementById('sPopularGridCount').value) || 3
            };
            localStorage.setItem('wartapro_settings_v1', JSON.stringify(adminSettings));
            renderAllHome();
            showToast('Pengaturan portal & tata letak berhasil disimpan!');
        }

        function resetDemoData() {
            localStorage.removeItem(STORAGE_KEY);
            articles = [...defaultArticles];
            renderAdmin();
            showToast('Data demo berhasil dikembalikan.');
        }

        function openBookmarksModal() {
            const list = articles.filter(a => bookmarks.includes(a.id));
            document.getElementById('modalTitle').textContent = `Bookmark Tersimpan (${list.length})`;
            document.getElementById('modalBody').innerHTML = list.length ? `
                <div class="space-y-3">
                    ${list.map(a => `
                        <div onclick="closeModal(); openArticle(${a.id});" class="p-3 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-indigo-400 cursor-pointer flex items-center justify-between gap-3">
                            <div>
                                <div class="text-[10px] font-bold uppercase text-indigo-600">${a.category}</div>
                                <div class="font-bold text-sm">${a.title}</div>
                            </div>
                            <span class="text-xs text-slate-400 shrink-0">Baca →</span>
                        </div>
                    `).join('')}
                </div>
            ` : '<p class="text-sm text-slate-500">Belum ada artikel yang disimpan.</p>';
            document.getElementById('genericModal').classList.remove('hidden');
        }

        function openLaravelModal() {
            document.getElementById('modalTitle').textContent = 'Panduan Integrasi Laravel 11';
            document.getElementById('modalBody').innerHTML = `
                <div class="space-y-4 text-sm">
                    <p class="text-slate-600 dark:text-slate-300">Gunakan struktur route dan caching berikut saat memindahkan template ini ke proyek Laravel 11 Anda:</p>
                    <pre class="p-4 rounded-xl bg-slate-950 text-slate-100 text-xs overflow-x-auto"><code>// routes/web.php
use App\Http\Controllers\ArticleController;

Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('article.show');
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class);
});</code></pre>
                </div>
            `;
            document.getElementById('genericModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('genericModal').classList.add('hidden');
        }

        window.addEventListener('scroll', () => {
            const articleView = document.getElementById('view-article');
            const progressBar = document.getElementById('readingProgress');
            if (!articleView || !progressBar || articleView.classList.contains('hidden')) return;
            const winScroll = document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = height > 0 ? (winScroll / height) * 100 : 0;
            progressBar.style.width = `${scrolled}%`;
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('wartapro_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
            const onSearch = (e) => {
                searchQuery = e.target.value;
                renderMultiLayout();
            };
            const dInput = document.getElementById('searchInput');
            const mInput = document.getElementById('searchInputMobile');
            if (dInput) dInput.addEventListener('input', onSearch);
            if (mInput) mInput.addEventListener('input', onSearch);

            updateBookmarkBadge();
            renderAllHome();
        });
    </script>
</body>
</html>