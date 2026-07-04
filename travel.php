<?php session_start(); $currentPage = 'services'; $currentService = 'travel'; $currentServiceLabel = 'Travel & Visa'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Travel & Visa Services | HBK Global Services</title>
    <meta name="description" content="Flight bookings, tourist visas for UK, USA, Schengen & more, travel insurance, and airport transfers. Seamless travel arranged from Uganda.">
    <meta property="og:title" content="Travel & Visa Services | HBK Global Services">
    <meta property="og:description" content="Seamless travel arrangements and visa support for your journey anywhere in the world.">
    <meta property="og:url" content="https://hbkglobalservices.com/travel">
    <?php include 'includes/head.php'; ?>
</head>
<body class="font-body text-gray-700 bg-white">

<?php include 'includes/nav.php'; ?>

<section class="bg-gradient-to-r from-hbk-navy to-hbk-indigo text-white py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <h1 class="font-heading text-3xl sm:text-5xl font-bold">Travel & Visa Services</h1>
        <div class="w-20 h-1 bg-hbk-gold mt-4 mb-6"></div>
        <p class="max-w-2xl text-lg opacity-90">Seamless travel arrangements and visa support for your journey anywhere in the world.</p>
    </div>
</section>

<nav class="bg-white border-b border-gray-100 py-3" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-sm text-gray-500">
        <a href="/" class="hover:text-hbk-navy transition">Home</a>
        <span class="mx-2">/</span>
        <span class="text-hbk-navy font-medium">Travel & Visa</span>
    </div>
</nav>

<section class="py-12 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">What We Offer</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-plane-departure text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Flight Bookings</h3><p class="text-sm text-gray-500">Best fares on international and domestic flights, sourced and booked on your behalf.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-passport text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Tourist Visas</h3><p class="text-sm text-gray-500">Visa assistance for UK, USA, Schengen, UAE, and more — complete documentation handled.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-shield-alt text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Travel Insurance</h3><p class="text-sm text-gray-500">Comprehensive coverage for medical emergencies, luggage loss, and trip cancellation.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-car text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Airport Transfers</h3><p class="text-sm text-gray-500">Safe, reliable pick-up and drop-off at any airport — available 24/7.</p></div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-16 bg-hbk-navy">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid sm:grid-cols-3 gap-8 text-center">
            <div class="p-6 border border-white/10 rounded-2xl">
                <i class="fas fa-tag text-hbk-gold text-3xl mb-3"></i>
                <h3 class="font-heading font-bold text-white text-lg mb-1">Best Fares</h3>
                <p class="text-white/60 text-sm">We compare across airlines and booking platforms to secure the lowest available rates.</p>
            </div>
            <div class="p-6 border border-white/10 rounded-2xl">
                <i class="fas fa-bolt text-hbk-gold text-3xl mb-3"></i>
                <h3 class="font-heading font-bold text-white text-lg mb-1">Fast Processing</h3>
                <p class="text-white/60 text-sm">Visa applications handled promptly with accurate documentation to avoid delays.</p>
            </div>
            <div class="p-6 border border-white/10 rounded-2xl">
                <i class="fas fa-headset text-hbk-gold text-3xl mb-3"></i>
                <h3 class="font-heading font-bold text-white text-lg mb-1">Dedicated Support</h3>
                <p class="text-white/60 text-sm">A dedicated agent guides you from inquiry through to safe arrival at your destination.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-hbk-slate bg-texture">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">Visa Services Available For</h2>
        <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4 mb-12"></div>
        <div class="flex flex-wrap justify-center gap-4">
            <?php foreach(['United Kingdom','United States','Canada','Schengen (Europe)','United Arab Emirates','Turkey','Saudi Arabia','Qatar','India','Thailand'] as $c): ?>
            <span class="bg-white px-6 py-2.5 rounded-full shadow text-hbk-navy font-medium hover:shadow-md transition"><?= $c ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white border-t border-gray-50">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.2em]">Travel Inquiry</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-4">Seamless Journeys Begin Here</h2>
            <p class="text-gray-500 mt-4 max-w-xl mx-auto text-lg">Tell us where you're headed and what support you need. We'll handle the complexities for you.</p>
        </div>
        <form class="space-y-10" data-form="travel">
            <div class="relative group">
                <input type="text" id="name" name="name" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                <label for="name" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Full Name</label>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <input type="email" id="email" name="email" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="email" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Email Address</label>
                </div>
                <div class="relative group">
                    <input type="tel" id="phone" name="phone" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="phone" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Phone Number</label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <select id="service" name="service" required class="w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors text-hbk-navy appearance-none">
                        <option value="" disabled selected>Select Service</option>
                        <option>Flight Booking</option><option>Tourist Visa</option><option>Travel Insurance</option><option>Airport Transfer</option>
                    </select>
                </div>
                <div class="relative group">
                    <input type="text" id="destination" name="destination" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="destination" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Destination Country</label>
                </div>
            </div>
            <div class="relative group">
                <textarea id="message" name="message" rows="3" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors resize-none"></textarea>
                <label for="message" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Travel dates or special requests...</label>
            </div>
            <button type="submit" class="group relative inline-flex items-center gap-4 text-hbk-navy font-bold uppercase text-xs tracking-[0.3em] hover:text-hbk-gold transition-colors">
                <span>Submit Request</span>
                <span class="w-12 h-[1px] bg-hbk-navy group-hover:w-16 group-hover:bg-hbk-gold transition-all"></span>
            </button>
        </form>
        <div class="form-success hidden text-center py-12">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
            <h3 class="font-heading text-2xl font-bold text-hbk-navy uppercase tracking-wider">Request Received</h3>
            <p class="text-gray-500 mt-2">A travel specialist will contact you with options and quotes shortly.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
