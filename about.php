<?php session_start(); $currentPage = 'about'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>About Us | HBK Global Services</title>
    <meta name="description" content="Learn about HBK Global Services — founded in 2015 to connect Uganda to global education, healthcare, travel, and cargo opportunities.">
    <meta property="og:title" content="About Us | HBK Global Services">
    <meta property="og:description" content="A decade of bridging Uganda to the world with integrity, expertise, and heart.">
    <meta property="og:url" content="https://hbkglobalservices.com/about">
    <?php include 'includes/head.php'; ?>
</head>
<body class="font-body text-gray-700 bg-white">

<?php include 'includes/nav.php'; ?>

<section class="relative bg-hbk-navy text-white py-20 sm:py-28 overflow-hidden">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1544148103-0773bf10d330?w=1600&h=900&fit=crop" alt="" class="w-full h-full object-cover" loading="eager" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-r from-hbk-navy/95 via-hbk-navy/80 to-hbk-navy/40"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl font-bold leading-tight max-w-4xl reveal">
            About <span class="text-hbk-gold">HBK Global</span> Services
        </h1>
        <div class="w-24 h-1.5 bg-hbk-gold mt-8 mb-10 rounded-full reveal reveal-delay-1"></div>
        <p class="max-w-2xl text-lg sm:text-xl lg:text-2xl opacity-90 leading-relaxed reveal reveal-delay-2">
            Bridging the gap between ambition and global opportunity since 2015.
        </p>
    </div>
</section>

<nav class="bg-white border-b border-gray-100 py-3" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-sm text-gray-500">
        <a href="/" class="hover:text-hbk-navy transition">Home</a>
        <span class="mx-2">/</span>
        <span class="text-hbk-navy font-medium">About Us</span>
    </div>
</nav>

<!-- Meet the Founder -->
<section class="bg-hbk-slate bg-texture">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-12 sm:pt-24 pb-12 sm:pb-16 text-center">
        <span class="text-hbk-gold font-semibold text-sm uppercase tracking-wider">Meet the Founder</span>
        <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-3">The Person Behind HBK</h2>
        <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
    </div>
    <div class="grid lg:grid-cols-2">
        <img src="/CEO.jpeg" alt="Anthony Kabira" class="w-full h-80 lg:h-[560px] object-cover object-top">
        <div class="bg-white px-10 py-14 lg:px-20 lg:py-24 flex flex-col justify-center">
            <h3 class="font-heading text-3xl sm:text-4xl font-bold text-hbk-navy">Anthony Kabira</h3>
            <p class="text-hbk-gold text-sm font-semibold uppercase tracking-wider mt-2">Founder, Director & Coordinator</p>
            <div class="w-12 h-0.5 bg-hbk-gold mt-6 mb-6"></div>
            <p class="text-gray-600 leading-relaxed text-lg">With over a decade of experience in international education, medical travel, and global logistics, Anthony founded HBK Global to bridge the gap between Ugandan ambition and worldwide opportunity.</p>
        </div>
    </div>
</section>

<!-- Our Story Section (Institutional/Intellectual Redesign) -->
<section class="py-24 sm:py-32 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-24">
            
            <!-- Left Column: The Anchor -->
            <div class="lg:col-span-5">
                <div class="sticky top-32">
                    <span class="text-hbk-gold font-semibold text-xs uppercase tracking-[0.2em] mb-4 block">Institutional History</span>
                    <h2 class="font-heading text-4xl sm:text-5xl font-bold text-hbk-navy leading-[1.1]">The HBK <br>Foundation.</h2>
                    <div class="w-12 h-1 bg-hbk-gold mt-8 mb-8"></div>
                    <p class="text-lg text-gray-600 leading-relaxed max-w-md">
                        Our journey is defined by a decade of structural integrity, bridging the gap between local ambition and global standards.
                    </p>
                    <div class="mt-12 hidden lg:block">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=400&fit=crop" class="rounded-2xl grayscale hover:grayscale-0 transition-all duration-700 opacity-50 hover:opacity-100 shadow-sm" alt="HBK HQ">
                    </div>
                </div>
            </div>

            <!-- Right Column: The Logic/Timeline -->
            <div class="lg:col-span-7 relative">
                <!-- Vertical Timeline Line -->
                <div class="absolute left-0 top-0 w-px h-full bg-gray-100 hidden sm:block">
                    <div class="absolute top-0 left-0 w-px h-32 bg-gradient-to-b from-hbk-gold to-transparent"></div>
                </div>

                <div class="space-y-16 sm:pl-12">
                    <!-- Proposition 01 -->
                    <div class="relative reveal">
                        <div class="absolute -left-[53px] top-0 w-10 h-10 bg-white border border-gray-100 rounded-full hidden sm:flex items-center justify-center z-10">
                            <span class="text-[10px] font-bold text-hbk-gold">01</span>
                        </div>
                        <div class="pb-12 border-b border-gray-50">
                            <span class="text-hbk-gold font-bold font-heading text-xl mb-2 block">2015 — The Thesis</span>
                            <h3 class="text-2xl font-bold text-hbk-navy mb-4">Accessibility as a Right</h3>
                            <p class="text-gray-500 leading-relaxed text-base">
                                Founded on the principle that global education should not be a privilege for the few. We established a rigorous framework for admissions and visa success that remains our foundation today.
                            </p>
                        </div>
                    </div>

                    <!-- Proposition 02 -->
                    <div class="relative reveal reveal-delay-1">
                        <div class="absolute -left-[53px] top-0 w-10 h-10 bg-white border border-gray-100 rounded-full hidden sm:flex items-center justify-center z-10">
                            <span class="text-[10px] font-bold text-hbk-gold">02</span>
                        </div>
                        <div class="pb-12 border-b border-gray-50">
                            <span class="text-hbk-gold font-bold font-heading text-xl mb-2 block">2020 — Integration</span>
                            <h3 class="text-2xl font-bold text-hbk-navy mb-4">Global Health & Logistics</h3>
                            <p class="text-gray-500 leading-relaxed text-base">
                                Recognizing the critical need for world-class healthcare, we integrated medical travel and international logistics into our ecosystem, connecting Uganda directly to specialist care in India.
                            </p>
                        </div>
                    </div>

                    <!-- Proposition 03 -->
                    <div class="relative reveal reveal-delay-2">
                        <div class="absolute -left-[53px] top-0 w-10 h-10 bg-white border border-gray-100 rounded-full hidden sm:flex items-center justify-center z-10">
                            <span class="text-[10px] font-bold text-hbk-gold">03</span>
                        </div>
                        <div>
                            <span class="text-hbk-gold font-bold font-heading text-xl mb-2 block">Present — Authority</span>
                            <h3 class="text-2xl font-bold text-hbk-navy mb-4">A Decade of Excellence</h3>
                            <p class="text-gray-500 leading-relaxed text-base">
                                Today, HBK Global stands as a beacon of trust. With over 10 years of experience, we have moved from a service provider to an essential global mobility partner for hundreds of families.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Mission & Vision Section (Institutional Charter Redesign) -->
<section class="py-24 sm:py-32 bg-hbk-slate relative overflow-hidden">
    <!-- Subtle Background Texture -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url(\"data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230A1A3F' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E\");"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 border-t border-b border-hbk-navy/10 py-16 gap-12 lg:gap-0 relative">
            
            <!-- Center Divider Line (Desktop) -->
            <div class="absolute left-1/2 top-0 w-px h-full bg-hbk-navy/10 hidden lg:block"></div>

            <!-- Our Mission (Article I) -->
            <div class="lg:pr-16 flex flex-col items-center lg:items-start text-center lg:text-left reveal">
                <div class="flex items-center gap-4 mb-8">
                    <span class="w-10 h-10 rounded-full border border-hbk-navy/20 flex items-center justify-center text-[10px] font-bold text-hbk-navy">I</span>
                    <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.3em]">The Mandate</span>
                </div>
                <h3 class="font-heading text-4xl font-bold text-hbk-navy mb-8">Our Mission.</h3>
                <p class="text-xl text-gray-600 leading-relaxed font-light italic border-l-4 border-hbk-gold pl-6 py-2">
                    "To empower the people of Uganda with the expertise and integrity required to navigate the complexities of global mobility, healthcare, and education."
                </p>
                <p class="mt-8 text-sm text-gray-500 max-w-md leading-relaxed">
                    We operate with a commitment to transparency, ensuring that every consultation is backed by rigorous research and institutional honesty.
                </p>
            </div>

            <!-- Our Vision (Article II) -->
            <div class="lg:pl-16 flex flex-col items-center lg:items-start text-center lg:text-left reveal reveal-delay-2">
                <div class="flex items-center gap-4 mb-8">
                    <span class="w-10 h-10 rounded-full border border-hbk-navy/20 flex items-center justify-center text-[10px] font-bold text-hbk-navy">II</span>
                    <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.3em]">The Horizon</span>
                </div>
                <h3 class="font-heading text-4xl font-bold text-hbk-navy mb-8">Our Vision.</h3>
                <p class="text-xl text-gray-600 leading-relaxed font-light italic border-l-4 border-hbk-gold pl-6 py-2">
                    "To be recognized as the standard-bearer for global service in East Africa—setting the benchmark for ethical consultancy and global connection."
                </p>
                <p class="mt-8 text-sm text-gray-500 max-w-md leading-relaxed">
                    Our vision is built on the long-term goal of fostering a generation of Ugandans who are globally competitive, healthy, and seamlessly connected.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Core Values Section (Strategic Framework Redesign) -->
<section class="py-24 sm:py-32 bg-white relative">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        
        <div class="flex flex-col lg:flex-row justify-between items-end mb-16 gap-6">
            <div class="max-w-2xl">
                <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.3em] mb-4 block">Institutional Ethics</span>
                <h2 class="font-heading text-4xl sm:text-5xl font-bold text-hbk-navy">What We Stand For.</h2>
            </div>
            <p class="text-gray-500 max-w-sm text-sm leading-relaxed border-l-2 border-hbk-gold pl-6">
                Our values are the structural pillars that ensure every journey we facilitate is governed by rigor and heart.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 border-t border-l border-gray-100">
            <!-- Value 01 -->
            <div class="p-8 lg:p-12 border-r border-b border-gray-100 group hover:bg-hbk-slate transition-colors duration-500 reveal">
                <div class="text-5xl font-heading font-light text-hbk-navy/10 group-hover:text-hbk-gold/30 transition-colors mb-6">01</div>
                <h4 class="font-heading font-bold text-xl text-hbk-navy mb-4 flex items-center gap-3">
                    Integrity <i class="fas fa-shield-alt text-hbk-gold text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </h4>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">We provide honest, unbiased advice. We never accept hidden commissions or compromise our transparency for profit.</p>
                <div class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Practice: Radical Honesty</div>
            </div>

            <!-- Value 02 -->
            <div class="p-8 lg:p-12 border-r border-b border-gray-100 group hover:bg-hbk-slate transition-colors duration-500 reveal reveal-delay-1">
                <div class="text-5xl font-heading font-light text-hbk-navy/10 group-hover:text-hbk-gold/30 transition-colors mb-6">02</div>
                <h4 class="font-heading font-bold text-xl text-hbk-navy mb-4 flex items-center gap-3">
                    Empathy <i class="fas fa-heart text-hbk-gold text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </h4>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">We recognize the weight of the journeys we manage. Every student and patient is treated with deep personal care.</p>
                <div class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Practice: Person-First Care</div>
            </div>

            <!-- Value 03 -->
            <div class="p-8 lg:p-12 border-r border-b border-gray-100 group hover:bg-hbk-slate transition-colors duration-500 reveal reveal-delay-2">
                <div class="text-5xl font-heading font-light text-hbk-navy/10 group-hover:text-hbk-gold/30 transition-colors mb-6">03</div>
                <h4 class="font-heading font-bold text-xl text-hbk-navy mb-4 flex items-center gap-3">
                    Excellence <i class="fas fa-bolt text-hbk-gold text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </h4>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">We do not accept mediocrity. Our documentation and logistics processes are refined to the highest global standards.</p>
                <div class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Practice: Rigorous Quality</div>
            </div>

            <!-- Value 04 -->
            <div class="p-8 lg:p-12 border-r border-b border-gray-100 group hover:bg-hbk-slate transition-colors duration-500 reveal reveal-delay-3">
                <div class="text-5xl font-heading font-light text-hbk-navy/10 group-hover:text-hbk-gold/30 transition-colors mb-6">04</div>
                <h4 class="font-heading font-bold text-xl text-hbk-navy mb-4 flex items-center gap-3">
                    Global Mindset <i class="fas fa-globe text-hbk-gold text-xs opacity-0 group-hover:opacity-100 transition-opacity"></i>
                </h4>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">We think beyond borders. We are constantly expanding our partner network to provide limitless opportunities for Ugandans.</p>
                <div class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Practice: Borderless Vision</div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
