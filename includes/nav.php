    <!-- Preloader -->
    <div id="preloader">
        <div class="flex flex-col items-center w-full max-w-[280px] mx-auto text-center px-6">
            <div class="w-16 h-16 bg-white/10 rounded-xl flex items-center justify-center loader-logo border border-white/10 mb-5">
                <i class="fas fa-globe-africa text-hbk-gold text-3xl"></i>
            </div>
            <p class="text-white font-heading font-bold text-xl mb-1">HBK <span class="text-hbk-gold">Global</span></p>
            <div class="h-0.5 w-full bg-white/10 rounded-full overflow-hidden mt-5">
                <div class="h-full bg-hbk-gold animate-[loading_1.8s_ease-in-out_infinite]"></div>
            </div>
            <p class="text-white/40 text-xs mt-4 tracking-widest uppercase">Connecting your world</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-sm border-b border-gray-100 sticky top-0 z-50" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="flex items-center space-x-2" aria-label="HBK Global Home">
                    <div class="w-10 h-10 bg-hbk-navy rounded-lg flex items-center justify-center">
                        <i class="fas fa-globe-africa text-white text-xl"></i>
                    </div>
                    <span class="font-heading text-2xl font-bold text-hbk-navy">HBK <span class="text-hbk-gold">Global</span></span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="nav-link <?= $currentPage === 'home' ? 'text-hbk-navy font-semibold active' : 'text-gray-600 hover:text-hbk-navy transition' ?>" data-section="home">Home</a>
                    <a href="/#why-us" class="nav-link text-gray-600 hover:text-hbk-navy transition" data-section="why-us">Why Us</a>
                    <a href="/#faq" class="nav-link text-gray-600 hover:text-hbk-navy transition" data-section="faq">FAQs</a>
                    <a href="/#contact" class="nav-link text-gray-600 hover:text-hbk-navy transition" data-section="contact">Contact</a>
                    <!-- Services Dropdown -->
                    <div class="relative group">
                        <button class="nav-link flex flex-col items-start gap-0 <?= $currentPage === 'services' ? 'text-hbk-navy font-semibold active' : 'text-gray-600 hover:text-hbk-navy transition' ?>">
                            <span class="flex items-center gap-1">Services <i class="fas fa-chevron-down text-[10px] transition-transform duration-300 group-hover:rotate-180"></i></span>
                            <?php if (!empty($currentServiceLabel)): ?>
                            <span class="text-[10px] font-normal text-hbk-gold tracking-wide leading-none -mt-0.5"><?= $currentServiceLabel ?></span>
                            <?php endif; ?>
                        </button>
                        <div class="absolute top-full left-1/2 -translate-x-1/2 pt-3 hidden group-hover:block">
                            <div class="bg-white border border-gray-100 shadow-xl w-52 divide-y divide-gray-50">
                                <a href="/study"   class="flex items-center gap-3 px-5 py-3.5 text-sm transition <?= ($currentService ?? '') === 'study'   ? 'bg-hbk-slate text-hbk-navy font-semibold' : 'text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy' ?>"><i class="fas fa-graduation-cap text-hbk-gold w-4"></i> Study Abroad</a>
                                <a href="/medical" class="flex items-center gap-3 px-5 py-3.5 text-sm transition <?= ($currentService ?? '') === 'medical' ? 'bg-hbk-slate text-hbk-navy font-semibold' : 'text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy' ?>"><i class="fas fa-hospital-user text-hbk-gold w-4"></i> Medical Travel</a>
                                <a href="/travel"  class="flex items-center gap-3 px-5 py-3.5 text-sm transition <?= ($currentService ?? '') === 'travel'  ? 'bg-hbk-slate text-hbk-navy font-semibold' : 'text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy' ?>"><i class="fas fa-passport text-hbk-gold w-4"></i> Travel & Visa</a>
                                <a href="/cargo"   class="flex items-center gap-3 px-5 py-3.5 text-sm transition <?= ($currentService ?? '') === 'cargo'   ? 'bg-hbk-slate text-hbk-navy font-semibold' : 'text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy' ?>"><i class="fas fa-box text-hbk-gold w-4"></i> Cargo & Parcel</a>
                            </div>
                        </div>
                    </div>
                    <a href="/about" class="nav-link <?= $currentPage === 'about' ? 'text-hbk-navy font-semibold active' : 'text-gray-600 hover:text-hbk-navy transition' ?>" data-section="about">About</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="/#contact" class="bg-hbk-navy text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded font-medium hover:bg-hbk-indigo transition shadow-md inline-flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm flex-shrink-0">
                        <i class="fas fa-headset"></i>Get Support
                    </a>
                    <?php if (isset($_SESSION['user'])): ?>
                    <a href="/<?= $_SESSION['user']['role'] === 'admin' ? 'admin' : 'client' ?>/" class="hidden md:flex items-center gap-2 border border-gray-200 rounded px-3 py-2 hover:bg-gray-50 transition text-sm">
                        <?php if ($_SESSION['user']['avatar']): ?>
                        <img src="<?= htmlspecialchars($_SESSION['user']['avatar']) ?>" class="w-6 h-6 rounded-full" alt="">
                        <?php else: ?>
                        <i class="fas fa-user-circle text-hbk-navy"></i>
                        <?php endif; ?>
                        <span class="text-hbk-navy font-medium text-xs"><?= htmlspecialchars(explode(' ', $_SESSION['user']['name'])[0]) ?></span>
                    </a>
                    <?php else: ?>
                    <a href="/auth/login.php" class="hidden md:inline-flex items-center gap-1.5 border border-gray-200 rounded px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm font-medium text-hbk-navy hover:bg-gray-50 transition">
                        <i class="fas fa-user text-xs"></i> Sign In
                    </a>
                    <?php endif; ?>
                    <button id="menu-toggle" class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu" aria-expanded="false">
                        <i id="menu-icon" class="fas fa-bars text-hbk-navy text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Full-Screen Mobile Menu (outside nav to avoid backdrop-blur containing block) -->
    <div id="mobile-menu" class="fixed inset-0 bg-hbk-navy z-[60] flex flex-col p-8 transition-all duration-500 -translate-x-full overflow-y-auto">
        <div class="flex justify-between items-center mb-12">
            <div class="w-10 h-10 bg-hbk-gold rounded-lg flex items-center justify-center">
                <i class="fas fa-globe-africa text-hbk-navy text-xl"></i>
            </div>
            <button id="menu-close" class="text-white text-3xl w-10 h-10 flex items-center justify-center">&times;</button>
        </div>
        <div class="space-y-6">
            <a href="/" class="block text-3xl font-heading font-bold <?= $currentPage === 'home' ? 'text-hbk-gold' : 'text-white/60 hover:text-white transition' ?>">Home</a>
            <a href="/#services" class="block text-3xl font-heading font-bold <?= $currentPage === 'services' ? 'text-hbk-gold' : 'text-white/60 hover:text-white transition' ?>">Services</a>
            <div class="pl-6 space-y-3 border-l border-white/10">
                <a href="/study" class="block text-lg text-white/50 hover:text-hbk-gold transition flex items-center gap-3"><i class="fas fa-graduation-cap text-hbk-gold"></i> Study Abroad</a>
                <a href="/medical" class="block text-lg text-white/50 hover:text-hbk-gold transition flex items-center gap-3"><i class="fas fa-hospital-user text-hbk-gold"></i> Medical Travel</a>
                <a href="/travel" class="block text-lg text-white/50 hover:text-hbk-gold transition flex items-center gap-3"><i class="fas fa-passport text-hbk-gold"></i> Travel & Visa</a>
                <a href="/cargo" class="block text-lg text-white/50 hover:text-hbk-gold transition flex items-center gap-3"><i class="fas fa-box text-hbk-gold"></i> Cargo & Parcel</a>
            </div>
            <a href="/#why-us" class="block text-3xl font-heading font-bold text-white/60 hover:text-white transition">Why Us</a>
            <a href="/#faq" class="block text-3xl font-heading font-bold text-white/60 hover:text-white transition">FAQs</a>
            <a href="/#contact" class="block text-3xl font-heading font-bold text-white/60 hover:text-white transition">Contact</a>
            <a href="/about" class="block text-3xl font-heading font-bold <?= $currentPage === 'about' ? 'text-hbk-gold' : 'text-white/60 hover:text-white transition' ?>">About</a>
        </div>
        <div class="mt-auto pt-12">
            <a href="/#contact" class="block text-center bg-hbk-gold text-hbk-navy py-3 sm:py-4 rounded font-bold shadow-xl">Get Support</a>
        </div>
    </div>
