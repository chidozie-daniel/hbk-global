<?php session_start(); $currentPage = 'home'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>HBK Global Services | Study Abroad | Medical Travel | Cargo Logistics</title>
    <meta name="description" content="HBK Global Services connects Uganda to the world — study abroad in Canada & UK, medical travel to India, travel & visa services, and cargo logistics. Trusted since 2015.">
    <meta name="keywords" content="HBK Global, study abroad Uganda, medical travel India, cargo Uganda, student visa, travel agency Kampala">
    <meta property="og:title" content="HBK Global Services — Your Bridge to Global Opportunities">
    <meta property="og:description" content="Study abroad, medical travel, visa services & cargo logistics — connecting Uganda to the world.">
    <meta property="og:url" content="https://hbkglobalservices.com">
    <meta property="og:locale" content="en_UG">
    <?php include 'includes/head.php'; ?>
</head>
<body class="font-body text-gray-700 bg-white">

<?php include 'includes/nav.php'; ?>

<!-- Hero Section -->
<section id="hero" class="relative overflow-hidden min-h-screen flex items-center">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1600&h=900&fit=crop" alt="" class="w-full h-full object-cover" loading="eager" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-r from-hbk-navy/95 via-hbk-navy/80 to-hbk-navy/60"></div>
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-10 sm:py-20 w-full">
        <div class="max-w-3xl">
            <div class="reveal inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-hbk-gold px-5 py-2 rounded-full text-sm font-medium mb-8 border border-white/10">
                <i class="fas fa-star-of-life text-xs"></i>
                <span>Trusted Since 2015</span>
            </div>
            <h1 class="reveal font-heading text-4xl sm:text-5xl lg:text-7xl font-bold leading-tight text-white">
                Your Bridge to <span class="text-hbk-gold">Global</span> Opportunities
            </h1>
            <p class="reveal text-white/80 mt-6 text-base sm:text-lg lg:text-xl max-w-2xl leading-relaxed">
                HBK Global Services connects Uganda to the world — from top universities in Canada and the UK to world-class medical treatment in India, seamless travel, and reliable cargo delivery.
            </p>
            <div class="reveal flex flex-wrap gap-4 mt-10">
                <a href="#services" class="btn bg-hbk-gold text-hbk-navy px-6 py-3 sm:px-8 sm:py-3.5 rounded-xl font-bold hover:bg-yellow-400 transition shadow-lg shadow-hbk-gold/25 inline-flex items-center">
                    Explore Services <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <a href="#contact" class="btn border-2 border-white/30 text-white px-6 py-3 sm:px-8 sm:py-3.5 rounded-xl font-semibold hover:bg-white/10 transition inline-flex items-center backdrop-blur-sm">
                    <i class="fas fa-calendar-alt mr-2"></i>Book Consultation
                </a>
            </div>
        </div>
        <!-- Stats Bar -->
        <div class="reveal reveal-delay-3 mt-12 lg:mt-20 grid grid-cols-3 gap-4 sm:gap-8 max-w-3xl pt-8 border-t border-white/10">
            <div>
                <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-hbk-gold font-heading stat-counter" data-target="30" data-suffix="+">0</div>
                <div class="text-white/60 text-xs sm:text-sm mt-1">Partner <span class="hidden sm:inline">Universities</span><span class="sm:hidden">Unis</span></div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-hbk-gold font-heading stat-counter" data-target="15" data-suffix="+">0</div>
                <div class="text-white/60 text-xs sm:text-sm mt-1"><span class="hidden sm:inline">Hospitals in</span> India</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl lg:text-5xl font-bold text-hbk-gold font-heading stat-counter" data-target="2000" data-suffix="+">0</div>
                <div class="text-white/60 text-xs sm:text-sm mt-1"><span class="hidden sm:inline">Happy</span> Clients</div>
            </div>
        </div>
    </div>
</section>

<!-- Step-by-Step Success Path -->
<section class="py-16 bg-white border-b border-gray-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-6 md:gap-12">
            <div class="reveal step-card flex gap-6 items-start">
                <div class="step-number">01</div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-hbk-slate rounded-2xl flex items-center justify-center mb-4 border border-gray-100 shadow-sm">
                        <i class="fas fa-comments text-hbk-navy text-2xl"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-hbk-navy">Free Inquiry</h3>
                    <p class="text-gray-500 text-sm mt-2">Reach out via WhatsApp or our form to share your goals and get initial expert advice.</p>
                </div>
            </div>
            <div class="reveal reveal-delay-1 step-card flex gap-6 items-start">
                <div class="step-number">02</div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-hbk-slate rounded-2xl flex items-center justify-center mb-4 border border-gray-100 shadow-sm">
                        <i class="fas fa-file-contract text-hbk-navy text-2xl"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-hbk-navy">Deep Consultation</h3>
                    <p class="text-gray-500 text-sm mt-2">We review your documents, select the best institution or hospital, and plan your journey.</p>
                </div>
            </div>
            <div class="reveal reveal-delay-2 step-card flex gap-6 items-start">
                <div class="step-number">03</div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-hbk-gold/10 rounded-2xl flex items-center justify-center mb-4 border border-hbk-gold/20 shadow-sm">
                        <i class="fas fa-plane-arrival text-hbk-gold text-2xl"></i>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-hbk-navy">Successful Start</h3>
                    <p class="text-gray-500 text-sm mt-2">Visa approval, travel coordination, and settled arrival. Your global future begins here.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-12 sm:py-24 bg-hbk-slate">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-16">
            <span class="text-hbk-gold font-semibold text-sm uppercase tracking-wider">What We Offer</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-3">Comprehensive Global Services</h2>
            <p class="text-gray-600 max-w-2xl mx-auto mt-4">Four pillars, one mission — making international opportunities accessible to everyone.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="/study" class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 reveal reveal-delay-1">
                <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=400&h=250&fit=crop" alt="Study Abroad" class="w-full h-44 object-cover" loading="lazy"></div>
                <div class="p-5 card-body">
                    <h3 class="font-heading text-lg font-bold text-hbk-navy">Study Abroad</h3>
                    <p class="text-gray-500 text-sm mt-1.5">Admissions, scholarships, visas, accommodation — end-to-end support for your education journey.</p>
                    <span class="card-cta text-hbk-navy">Learn More <i class="fas fa-arrow-right text-xs"></i></span>
                </div>
            </a>
            <a href="/medical" class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 reveal reveal-delay-2">
                <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=400&h=250&fit=crop" alt="Medical Travel" class="w-full h-44 object-cover" loading="lazy"></div>
                <div class="p-5 card-body">
                    <h3 class="font-heading text-lg font-bold text-hbk-navy">Medical Travel</h3>
                    <p class="text-gray-500 text-sm mt-1.5">World-class treatment in India, specialist referrals, medical visas, and travel coordination.</p>
                    <span class="card-cta text-hbk-navy">Learn More <i class="fas fa-arrow-right text-xs"></i></span>
                </div>
            </a>
            <a href="/travel" class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 reveal reveal-delay-3">
                <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=400&h=250&fit=crop" alt="Travel & Visa" class="w-full h-44 object-cover" loading="lazy"></div>
                <div class="p-5 card-body">
                    <h3 class="font-heading text-lg font-bold text-hbk-navy">Travel & Visa</h3>
                    <p class="text-gray-500 text-sm mt-1.5">Flight bookings, tourist visas, travel insurance, and airport transfers — seamless travel.</p>
                    <span class="card-cta text-hbk-navy">Learn More <i class="fas fa-arrow-right text-xs"></i></span>
                </div>
            </a>
            <a href="/cargo" class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 reveal reveal-delay-4">
                <div class="overflow-hidden"><img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=400&h=250&fit=crop" alt="Cargo Services" class="w-full h-44 object-cover" loading="lazy"></div>
                <div class="p-5 card-body">
                    <h3 class="font-heading text-lg font-bold text-hbk-navy">Cargo & Parcel</h3>
                    <p class="text-gray-500 text-sm mt-1.5">Uganda–India parcel delivery, student luggage, document shipping — reliable and tracked.</p>
                    <span class="card-cta text-hbk-navy">Learn More <i class="fas fa-arrow-right text-xs"></i></span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section id="why-us" class="relative py-12 sm:py-24 bg-hbk-navy overflow-hidden">
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 75% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
    <div class="absolute top-0 left-1/4 w-64 h-64 bg-hbk-gold/5 rounded-full blur-3xl"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-16 items-center">
            <div>
                <span class="text-hbk-gold font-semibold text-sm uppercase tracking-wider">Why HBK Global</span>
                <h2 class="font-heading text-2xl sm:text-4xl lg:text-5xl font-bold text-white mt-3 leading-tight">We Don't Just Promise — We Deliver</h2>
                <div class="w-20 h-1 bg-hbk-gold mt-6 mb-6"></div>
                <p class="text-white/70 text-base sm:text-lg mb-6 sm:mb-10 leading-relaxed">Every year, hundreds of students, patients, and families trust us with their most important journeys. Our success comes from a simple formula: expertise, empathy, and execution.</p>
                <div class="grid sm:grid-cols-2 gap-6 mb-10">
                    <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition">
                        <div class="text-3xl lg:text-4xl font-bold text-hbk-gold font-heading mb-1 stat-counter" data-target="95" data-suffix="%">0%</div>
                        <p class="text-white/60 text-xs mt-1">Client Satisfaction Rate</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition">
                        <div class="text-3xl lg:text-4xl font-bold text-hbk-gold font-heading mb-1">48 <span class="text-xl font-normal">Hrs</span></div>
                        <p class="text-white/60 text-xs mt-1">Initial Response Time</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition">
                        <div class="text-3xl lg:text-4xl font-bold text-hbk-gold font-heading mb-1 stat-counter" data-target="30" data-suffix="+">0+</div>
                        <p class="text-white/60 text-xs mt-1">Partner Universities</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm rounded-2xl p-6 border border-white/10 hover:bg-white/10 transition">
                        <div class="text-3xl lg:text-4xl font-bold text-hbk-gold font-heading mb-1 stat-counter" data-target="15" data-suffix="+">0+</div>
                        <p class="text-white/60 text-xs mt-1">Partner Hospitals</p>
                    </div>
                </div>
                <div class="space-y-4 max-w-lg">
                    <div class="flex items-center gap-4 bg-white/5 rounded-xl px-6 py-4 border border-white/10">
                        <div class="w-10 h-10 bg-hbk-gold/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-handshake text-hbk-gold"></i></div>
                        <div><h4 class="font-heading font-bold text-white text-sm">Integrity First</h4><p class="text-white/60 text-xs">Honest advice, no hidden fees</p></div>
                    </div>
                    <div class="flex items-center gap-4 bg-white/5 rounded-xl px-6 py-4 border border-white/10">
                        <div class="w-10 h-10 bg-hbk-gold/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-bolt text-hbk-gold"></i></div>
                        <div><h4 class="font-heading font-bold text-white text-sm">Speed & Precision</h4><p class="text-white/60 text-xs">Fast, accurate processing</p></div>
                    </div>
                    <div class="flex items-center gap-4 bg-white/5 rounded-xl px-6 py-4 border border-white/10">
                        <div class="w-10 h-10 bg-hbk-gold/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-headset text-hbk-gold"></i></div>
                        <div><h4 class="font-heading font-bold text-white text-sm">24/7 Support</h4><p class="text-white/60 text-xs">Always here when you need us</p></div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4 relative">
                <div class="absolute -top-10 -right-10 w-64 h-64 bg-hbk-gold/10 rounded-full blur-3xl"></div>
                <div class="space-y-4">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=300&fit=crop" class="rounded-2xl shadow-2xl w-full h-64 object-cover reveal" alt="HBK Team Consultation">
                    <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400&h=300&fit=crop" class="rounded-2xl shadow-2xl w-full h-64 object-cover mt-4 reveal reveal-delay-3" alt="Medical Coordination">
                </div>
                <div class="space-y-4 pt-12">
                    <img src="https://images.unsplash.com/photo-1571260899304-425eee4c7efc?w=400&h=300&fit=crop" class="rounded-2xl shadow-2xl w-full h-64 object-cover reveal reveal-delay-2" alt="Student Success">
                    <img src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?w=400&h=300&fit=crop" class="rounded-2xl shadow-2xl w-full h-64 object-cover -mt-4 reveal reveal-delay-4" alt="India">
                </div>
                <div class="absolute -bottom-6 -right-6 bg-hbk-navy border-l-4 border-hbk-gold rounded-xl shadow-2xl p-5 z-20 hidden sm:block">
                    <div class="font-heading text-3xl font-bold text-hbk-gold leading-none">48-Hour</div>
                    <div class="font-heading text-lg font-bold text-white mt-0.5">Response</div>
                    <div class="text-white/50 text-xs mt-1">Every inquiry answered</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section id="testimonials" class="py-12 sm:py-24 bg-hbk-navy text-white overflow-hidden border-t border-hbk-gold/20">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-hbk-gold font-semibold text-sm uppercase tracking-wider">Testimonials</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold mt-3">What Our Clients Say</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="relative">
            <div id="testimonial-track" class="flex transition-transform duration-500 ease-in-out">
                <div class="w-full flex-shrink-0 px-4">
                    <div class="bg-white/10 backdrop-blur-sm p-6 sm:p-10 rounded-2xl border border-white/10 max-w-2xl mx-auto">
                        <i class="fas fa-quote-left text-hbk-gold text-3xl sm:text-4xl mb-4 sm:mb-6 opacity-50"></i>
                        <p class="text-base sm:text-lg">HBK made my dream of studying in Canada a reality. They handled my visa application perfectly and I got approval in record time. The team was with me every step of the way.</p>
                        <div class="mt-8 flex items-center gap-4">
                            <div class="w-12 h-12 bg-hbk-gold rounded-full flex items-center justify-center text-hbk-navy font-bold font-heading text-lg" aria-hidden="true">MK</div>
                            <div><div class="font-heading font-bold text-lg">Mary K.</div><div class="text-sm text-white/60">Student, University of Toronto</div></div>
                        </div>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 px-4">
                    <div class="bg-white/10 backdrop-blur-sm p-10 rounded-2xl border border-white/10 max-w-2xl mx-auto">
                        <i class="fas fa-quote-left text-hbk-gold text-4xl mb-6 opacity-50"></i>
                        <p class="text-base sm:text-lg">My father needed urgent surgery in India. HBK arranged everything — visa, hospital admission, travel, and accommodation. Their compassion and efficiency gave us peace of mind.</p>
                        <div class="mt-6 sm:mt-8 flex items-center gap-4">
                            <div class="w-12 h-12 bg-hbk-gold rounded-full flex items-center justify-center text-hbk-navy font-bold font-heading text-lg" aria-hidden="true">JO</div>
                            <div><div class="font-heading font-bold text-lg">James O.</div><div class="text-sm text-white/60">Family Member</div></div>
                        </div>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 px-4">
                    <div class="bg-white/10 backdrop-blur-sm p-10 rounded-2xl border border-white/10 max-w-2xl mx-auto">
                        <i class="fas fa-quote-left text-hbk-gold text-4xl mb-6 opacity-50"></i>
                        <p class="text-base sm:text-lg">I regularly send parcels to my daughter in India. HBK's cargo service is reliable, fast, and fairly priced. Tracking is easy and delivery is always on time.</p>
                        <div class="mt-6 sm:mt-8 flex items-center gap-4">
                            <div class="w-12 h-12 bg-hbk-gold rounded-full flex items-center justify-center text-hbk-navy font-bold font-heading text-lg" aria-hidden="true">GN</div>
                            <div><div class="font-heading font-bold text-lg">Grace N.</div><div class="text-sm text-white/60">Regular Client</div></div>
                        </div>
                    </div>
                </div>
                <div class="w-full flex-shrink-0 px-4">
                    <div class="bg-white/10 backdrop-blur-sm p-10 rounded-2xl border border-white/10 max-w-2xl mx-auto">
                        <i class="fas fa-quote-left text-hbk-gold text-4xl mb-6 opacity-50"></i>
                        <p class="text-base sm:text-lg">The team at HBK helped me secure a full scholarship to study in the UK. I couldn't have done it without their guidance and expertise throughout the application process.</p>
                        <div class="mt-6 sm:mt-8 flex items-center gap-4">
                            <div class="w-12 h-12 bg-hbk-gold rounded-full flex items-center justify-center text-hbk-navy font-bold font-heading text-lg" aria-hidden="true">DP</div>
                            <div><div class="font-heading font-bold text-lg">Daniel P.</div><div class="text-sm text-white/60">Scholar, University of Manchester</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-center gap-3 mt-10" id="testimonial-dots">
                <button class="w-3 h-3 rounded-full bg-hbk-gold transition-all duration-300 testimonial-dot active" aria-label="Testimonial 1" data-index="0"></button>
                <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-white/50 transition-all duration-300 testimonial-dot" aria-label="Testimonial 2" data-index="1"></button>
                <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-white/50 transition-all duration-300 testimonial-dot" aria-label="Testimonial 3" data-index="2"></button>
                <button class="w-3 h-3 rounded-full bg-white/30 hover:bg-white/50 transition-all duration-300 testimonial-dot" aria-label="Testimonial 4" data-index="3"></button>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-12 sm:py-24 bg-hbk-slate bg-texture">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-10 sm:mb-16">
            <span class="text-hbk-gold font-semibold text-sm uppercase tracking-wider">Got Questions?</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-3">Frequently Asked Questions</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <?php
        $faqCategories = [
            ['icon' => 'fa-graduation-cap', 'title' => 'Study Abroad', 'faqs' => [
                ['q' => 'Which countries do you help students apply to?', 'a' => 'We help students apply to universities and colleges in Canada, the United Kingdom, the United States, Australia, and several European countries. Our partner network spans 30+ institutions across these destinations.'],
                ['q' => 'Do you help with student visas?', 'a' => 'Yes, we provide end-to-end student visa support including document preparation, application review, interview coaching, and follow-up with the embassy.'],
                ['q' => 'Are scholarships available for international students?', 'a' => 'Many of our partner universities offer scholarships, grants, and bursaries for international students. We help identify the best opportunities for your profile and assist with scholarship applications.'],
            ]],
            ['icon' => 'fa-hospital-user', 'title' => 'Medical Travel', 'faqs' => [
                ['q' => 'What is medical travel and how does it work?', 'a' => 'Medical travel involves traveling to another country for medical treatment. We coordinate the entire process — from specialist referrals and hospital bookings in India to medical visas, travel arrangements, and accommodation.'],
                ['q' => 'Do you arrange medical visas?', 'a' => 'Yes, we arrange medical visas for patients traveling to India for treatment, including obtaining referral letters, hospital confirmation, and all supporting documents.'],
            ]],
            ['icon' => 'fa-passport', 'title' => 'Travel & Visa', 'faqs' => [
                ['q' => 'Do you book flights and travel insurance?', 'a' => 'Absolutely. We offer flight bookings, travel insurance, and airport transfer services for all our clients — whether traveling for study, medical treatment, or a family visit.'],
            ]],
            ['icon' => 'fa-box', 'title' => 'Cargo & Parcel', 'faqs' => [
                ['q' => 'Can I send parcels to my family or students in India?', 'a' => 'Yes! Our cargo service specializes in Uganda–India parcel delivery. We handle documents, personal effects, student luggage, and care packages with reliable tracking and competitive pricing.'],
                ['q' => 'How are your service charges calculated?', 'a' => 'Our charges are transparent and depend on the service. Study abroad fees vary by destination, cargo is calculated by weight and volume, and travel services are based on itinerary. We provide detailed quotes with no hidden fees.'],
            ]],
        ];
        foreach ($faqCategories as $cat):
        ?>
        <div class="mb-10 sm:mb-16">
            <div class="flex items-center gap-3 mb-6">
                <i class="fas <?= $cat['icon'] ?> text-hbk-gold text-2xl"></i>
                <h3 class="font-heading text-xl font-bold text-hbk-navy"><?= $cat['title'] ?></h3>
            </div>
            <div class="space-y-4">
                <?php foreach ($cat['faqs'] as $faq): ?>
                <details class="border rounded-xl p-4">
                    <summary class="font-heading font-semibold"><?= htmlspecialchars($faq['q']) ?></summary>
                    <p class="mt-3 text-gray-600 pl-2"><?= htmlspecialchars($faq['a']) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-16 sm:py-32 bg-white border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-16 items-start">
            <div class="lg:col-span-4 border-l-2 border-hbk-gold pl-8 reveal">
                <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.2em]">Contact</span>
                <h2 class="font-heading text-2xl sm:text-4xl lg:text-5xl font-bold text-hbk-navy mt-4 leading-tight">Let's start a conversation.</h2>
                <p class="text-gray-500 mt-8 text-lg leading-relaxed max-w-sm">Bridging ambition with opportunity through expert guidance in education, healthcare, and global logistics.</p>
                <div class="mt-8 sm:mt-12 flex gap-6">
                    <a href="#" class="text-hbk-navy hover:text-hbk-gold transition"><i class="fab fa-facebook-f text-lg"></i></a>
                    <a href="#" class="text-hbk-navy hover:text-hbk-gold transition"><i class="fab fa-instagram text-lg"></i></a>
                    <a href="#" class="text-hbk-navy hover:text-hbk-gold transition"><i class="fab fa-whatsapp text-lg"></i></a>
                </div>
            </div>
            <div class="lg:col-span-3 space-y-8 sm:space-y-12 reveal reveal-delay-1">
                <div>
                    <p class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest mb-2">Direct Reach</p>
                    <a href="tel:+256XXXXXXXXX" class="block font-heading text-xl font-bold text-hbk-navy hover:text-hbk-gold transition">+256 7877 04399</a>
                    <a href="mailto:info@hbkglobalservices.com" class="block text-gray-500 mt-1 hover:text-hbk-navy transition">info@hbkglobalservices.com</a>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-hbk-gold uppercase tracking-widest mb-2">Physical Presence</p>
                    <p class="font-heading text-xl font-bold text-hbk-navy">Kampala,<br>Mbarara,Uganda</p>
                    <p class="text-gray-500 mt-1">Centrally located for accessibility.</p>
                </div>
                <div class="pt-4">
                    <div class="inline-flex items-center gap-3 bg-hbk-slate px-4 py-2 rounded-full border border-gray-100">
                        <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span></span>
                        <span class="text-[11px] font-bold text-hbk-navy uppercase tracking-wider">Typically replies in 2h</span>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5 reveal reveal-delay-2">
                <form class="space-y-10" data-contact>
                    <div class="relative group">
                        <input type="text" id="name" name="name" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                        <label for="name" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Full Name</label>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                        <div class="relative group">
                            <input type="email" id="email" name="email" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                            <label for="email" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Email</label>
                        </div>
                        <div class="relative group">
                            <input type="tel" id="phone" name="phone" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                            <label for="phone" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Phone</label>
                        </div>
                    </div>
                    <div class="relative group" id="service-dropdown">
                        <input type="hidden" id="service" name="service" required>
                        <button type="button" onclick="toggleServiceDropdown()"
                            class="w-full bg-transparent border-b-2 border-gray-100 py-3 text-left focus:outline-none focus:border-hbk-navy transition-colors flex justify-between items-center"
                            id="service-btn">
                            <span id="service-label" class="text-gray-400 text-sm">Service Interest</span>
                            <i class="fas fa-chevron-down text-hbk-gold text-xs transition-transform duration-300" id="service-chevron"></i>
                        </button>
                        <ul id="service-menu" class="hidden absolute z-20 left-0 right-0 bg-white border border-gray-100 shadow-lg mt-1 divide-y divide-gray-50">
                            <li data-value="study"   class="service-option px-5 py-3.5 text-sm text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy cursor-pointer transition-colors">Study Abroad</li>
                            <li data-value="medical" class="service-option px-5 py-3.5 text-sm text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy cursor-pointer transition-colors">Medical Travel</li>
                            <li data-value="travel"  class="service-option px-5 py-3.5 text-sm text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy cursor-pointer transition-colors">Travel & Visa</li>
                            <li data-value="cargo"   class="service-option px-5 py-3.5 text-sm text-gray-700 hover:bg-hbk-slate hover:text-hbk-navy cursor-pointer transition-colors">Cargo & Parcel</li>
                        </ul>
                    </div>
                    <div class="relative group">
                        <textarea id="message" name="message" rows="3" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors resize-none"></textarea>
                        <label for="message" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Your Message</label>
                    </div>
                    <button type="submit" class="group relative inline-flex items-center gap-4 text-hbk-navy font-bold uppercase text-xs tracking-[0.3em] hover:text-hbk-gold transition-colors">
                        <span>Send Message</span>
                        <span class="w-12 h-[1px] bg-hbk-navy group-hover:w-16 group-hover:bg-hbk-gold transition-all"></span>
                    </button>
                </form>
                <div class="form-success hidden text-center py-12">
                    <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
                    <h3 class="font-heading text-2xl font-bold text-hbk-navy uppercase tracking-wider">Success</h3>
                    <p class="text-gray-500 mt-2">Our team will reach out shortly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
