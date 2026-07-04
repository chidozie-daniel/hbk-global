<?php session_start(); $currentPage = 'services'; $currentService = 'study'; $currentServiceLabel = 'Study Abroad'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Study Abroad | HBK Global Services</title>
    <meta name="description" content="Study abroad in Canada, UK, USA, Australia and more. HBK Global handles admissions, scholarships, student visas, and accommodation — end to end.">
    <meta property="og:title" content="Study Abroad | HBK Global Services">
    <meta property="og:description" content="Your journey to top universities starts here. 30+ partner universities across Canada, UK, USA and Australia.">
    <meta property="og:url" content="https://hbkglobalservices.com/study">
    <?php include 'includes/head.php'; ?>
</head>
<body class="font-body text-gray-700 bg-white">

<?php include 'includes/nav.php'; ?>

<section class="bg-gradient-to-r from-hbk-navy to-hbk-indigo text-white py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <h1 class="font-heading text-3xl sm:text-5xl font-bold">Study Abroad</h1>
        <div class="w-20 h-1 bg-hbk-gold mt-4 mb-6"></div>
        <p class="max-w-2xl text-lg opacity-90">Your journey to top universities around the world starts here.</p>
    </div>
</section>

<nav class="bg-white border-b border-gray-100 py-3" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-sm text-gray-500">
        <a href="/" class="hover:text-hbk-navy transition">Home</a>
        <span class="mx-2">/</span>
        <span class="text-hbk-navy font-medium">Study Abroad</span>
    </div>
</nav>

<section class="py-12 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">What We Offer</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-file-alt text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Admissions Support</h3><p class="text-sm text-gray-500">University selection, application help, and full document preparation from start to finish.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-dollar-sign text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Scholarships</h3><p class="text-sm text-gray-500">Expert guidance on merit-based and need-based funding opportunities at partner institutions.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-passport text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Student Visas</h3><p class="text-sm text-gray-500">End-to-end student visa application support with high success rates across all major destinations.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-home text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Accommodation</h3><p class="text-sm text-gray-500">Help finding safe, affordable housing close to your campus before you arrive.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-university text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Partner Universities</h3><p class="text-sm text-gray-500">30+ partner universities across Canada, UK, USA, Australia, and Europe to choose from.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-users text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading text-xl font-bold mb-2">Pre-departure Support</h3><p class="text-sm text-gray-500">Orientation sessions, travel tips, and cultural guidance so you arrive fully prepared.</p></div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">How It Works</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">01</span>
                <i class="fas fa-search text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Apply</h3>
                <p class="text-sm text-gray-500">Fill in your details and academic goals. We assess your profile and shortlist the best-fit universities.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">02</span>
                <i class="fas fa-file-signature text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Get Admitted</h3>
                <p class="text-sm text-gray-500">We handle your applications, follow up with universities, and secure your offer letter.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">03</span>
                <i class="fas fa-passport text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Visa & Travel</h3>
                <p class="text-sm text-gray-500">We process your student visa, book flights, and arrange accommodation before departure.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">04</span>
                <i class="fas fa-graduation-cap text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Arrive & Thrive</h3>
                <p class="text-sm text-gray-500">Settle in confidently with our pre-departure orientation and ongoing student support.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-hbk-slate">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">Study Destinations</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <?php foreach([
                ['🇨🇦', 'Canada', 'Post-graduation work permit, world-ranked universities'],
                ['🇬🇧', 'United Kingdom', 'Russell Group universities, Graduate Route visa'],
                ['🇺🇸', 'United States', 'Ivy League & top research universities'],
                ['🇦🇺', 'Australia', 'QS top-100 institutions, student-friendly policies'],
                ['🇩🇪', 'Germany', 'Low tuition fees, strong engineering programs'],
            ] as [$flag, $country, $note]): ?>
            <div class="bg-white p-6 rounded-2xl text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><?= $flag ?></div>
                <h3 class="font-heading font-bold text-hbk-navy mb-1"><?= $country ?></h3>
                <p class="text-xs text-gray-500"><?= $note ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-hbk-navy py-16">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
            <h2 class="font-heading text-2xl sm:text-3xl font-bold text-white">Ready to start your application?</h2>
            <p class="text-white/60 mt-2">Our admissions team responds within 48 hours.</p>
        </div>
        <a href="#" onclick="document.querySelector('form[data-form=study]').scrollIntoView({behavior:'smooth'});return false;" class="shrink-0 bg-hbk-gold text-hbk-navy font-bold px-8 py-3 rounded-xl hover:bg-yellow-400 transition">Apply Now</a>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white border-t border-gray-50">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.2em]">Apply Now</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-4">Start Your Global Future</h2>
            <p class="text-gray-500 mt-4 max-w-xl mx-auto text-lg">Provide your academic details and preferences below to begin your application process.</p>
        </div>
        <form class="space-y-10" data-form="study">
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
                    <select id="country" name="country" required class="w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors text-hbk-navy appearance-none">
                        <option value="" disabled selected>Preferred Country</option>
                        <option>Canada</option><option>United Kingdom</option><option>USA</option><option>Australia</option><option>Germany</option>
                    </select>
                </div>
                <div class="relative group">
                    <select id="level" name="level" required class="w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors text-hbk-navy appearance-none">
                        <option value="" disabled selected>Level of Study</option>
                        <option>Bachelor's Degree</option><option>Master's Degree</option><option>PhD</option><option>Diploma / Certificate</option>
                    </select>
                </div>
            </div>
            <div class="relative group">
                <textarea id="message" name="message" rows="3" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors resize-none"></textarea>
                <label for="message" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Tell us about your academic goals...</label>
            </div>
            <button type="submit" class="group relative inline-flex items-center gap-4 text-hbk-navy font-bold uppercase text-xs tracking-[0.3em] hover:text-hbk-gold transition-colors">
                <span>Submit Application</span>
                <span class="w-12 h-[1px] bg-hbk-navy group-hover:w-16 group-hover:bg-hbk-gold transition-all"></span>
            </button>
        </form>
        <div class="form-success hidden text-center py-12">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
            <h3 class="font-heading text-2xl font-bold text-hbk-navy uppercase tracking-wider">Application Received</h3>
            <p class="text-gray-500 mt-2">Expect a follow-up from our admissions team within 48 hours.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
