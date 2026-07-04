<?php session_start(); $currentPage = 'services'; $currentService = 'cargo'; $currentServiceLabel = 'Cargo & Parcel'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Cargo & Parcel Services | HBK Global Services</title>
    <meta name="description" content="Reliable Uganda–India parcel delivery. Ship student luggage, documents, and personal effects with tracking and competitive pricing.">
    <meta property="og:title" content="Cargo & Parcel Services | HBK Global Services">
    <meta property="og:description" content="Reliable, affordable parcel delivery between Uganda and India. Standard and express options available.">
    <meta property="og:url" content="https://hbkglobalservices.com/cargo">
    <?php include 'includes/head.php'; ?>
</head>
<body class="font-body text-gray-700 bg-white">

<?php include 'includes/nav.php'; ?>

<section class="bg-gradient-to-r from-hbk-navy to-hbk-indigo text-white py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <h1 class="font-heading text-3xl sm:text-5xl font-bold">Cargo & Parcel Services</h1>
        <div class="w-20 h-1 bg-hbk-gold mt-4 mb-6"></div>
        <p class="max-w-2xl text-lg opacity-90">Reliable, affordable parcel delivery between Uganda and India.</p>
    </div>
</section>

<nav class="bg-white border-b border-gray-100 py-3" aria-label="Breadcrumb">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-sm text-gray-500">
        <a href="/" class="hover:text-hbk-navy transition">Home</a>
        <span class="mx-2">/</span>
        <span class="text-hbk-navy font-medium">Cargo & Parcel</span>
    </div>
</nav>

<section class="py-12 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">What We Ship</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-box text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading font-bold text-lg mb-2">General Parcels</h3><p class="text-sm text-gray-500">Gifts, clothing, electronics, and everyday items shipped safely.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-suitcase text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading font-bold text-lg mb-2">Student Luggage</h3><p class="text-sm text-gray-500">Extra bags, books, and personal items for students heading to India.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-file-alt text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading font-bold text-lg mb-2">Documents</h3><p class="text-sm text-gray-500">Passports, certificates, legal contracts — handled with care.</p></div>
            <div class="p-8 border rounded-2xl hover:shadow-lg transition"><i class="fas fa-truck text-hbk-gold text-4xl mb-4"></i><h3 class="font-heading font-bold text-lg mb-2">Personal Effects</h3><p class="text-sm text-gray-500">Household items and small furniture shipped on request.</p></div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy">How Shipping Works</h2>
            <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4"></div>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">01</span>
                <i class="fas fa-clipboard-list text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Submit Inquiry</h3>
                <p class="text-sm text-gray-500">Fill in the shipping form with sender, receiver, and parcel details.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">02</span>
                <i class="fas fa-calculator text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Get a Quote</h3>
                <p class="text-sm text-gray-500">Our team calculates pricing based on weight, dimensions, and delivery speed.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">03</span>
                <i class="fas fa-box-open text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Drop Off & Ship</h3>
                <p class="text-sm text-gray-500">Drop your parcel at our Kampala office. We handle customs clearance and dispatch.</p>
            </div>
            <div class="relative p-8 bg-hbk-slate rounded-2xl">
                <span class="absolute top-4 right-4 text-6xl font-bold text-hbk-gold/10 font-heading leading-none">04</span>
                <i class="fas fa-map-marker-alt text-hbk-gold text-2xl mb-4"></i>
                <h3 class="font-heading font-bold text-lg mb-2">Delivered in India</h3>
                <p class="text-sm text-gray-500">Your parcel is delivered to the receiver's door with tracking updates throughout.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 sm:py-24 bg-hbk-slate">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="mb-12">
            <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.2em]">Before You Ship</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-3">Shipping Requirements</h2>
            <div class="w-20 h-1 bg-hbk-gold mt-4"></div>
        </div>
        <?php foreach([
            ['01', 'ID Proof',             'Valid government-issued ID is required for both the sender and receiver before any shipment is accepted and processed.'],
            ['02', 'Parcel Details',        'A clear written description of contents, quantity, and declared value must be provided for customs and insurance purposes.'],
            ['03', 'Weight & Dimensions',   'Accurate weight in kilograms and box dimensions in centimetres are required to calculate the correct shipping price.'],
            ['04', 'Prohibited Items',      'No liquids, flammable goods, perishables, weapons, or illegal substances. Non-compliant parcels will be rejected at intake.'],
            ['05', 'Fragile Items',         'Items marked fragile must be securely packed with bubble wrap or foam padding. Mark the outer box clearly on all sides.'],
        ] as [$num, $label, $desc]): ?>
        <div class="grid grid-cols-[60px_1fr_2fr] gap-6 items-start py-8 border-t border-gray-200 last:border-b">
            <span class="font-heading text-3xl font-bold text-hbk-gold/30 leading-none pt-1"><?= $num ?></span>
            <h3 class="font-heading font-bold text-hbk-navy text-lg"><?= $label ?></h3>
            <p class="text-gray-500"><?= $desc ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white bg-texture">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
        <h2 class="font-heading text-3xl font-bold text-hbk-navy">How Charges Are Calculated</h2>
        <div class="w-20 h-1 bg-hbk-gold mx-auto mt-4 mb-8"></div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
            <div class="p-6 bg-hbk-slate rounded-2xl"><i class="fas fa-weight-hanging text-hbk-gold text-3xl mb-3"></i><h3 class="font-heading font-bold">Weight</h3><p class="text-sm">Base rate per kg (discounts for bulk)</p></div>
            <div class="p-6 bg-hbk-slate rounded-2xl"><i class="fas fa-cube text-hbk-gold text-3xl mb-3"></i><h3 class="font-heading font-bold">Dimensions</h3><p class="text-sm">Volumetric weight for large light items</p></div>
            <div class="p-6 bg-hbk-slate rounded-2xl"><i class="fas fa-tachometer-alt text-hbk-gold text-3xl mb-3"></i><h3 class="font-heading font-bold">Speed</h3><p class="text-sm">Standard (7–10 days) or Express (3–5 days)</p></div>
        </div>
        <p class="mt-8 text-gray-500 italic">Contact us for a personalized quote based on your specific shipment.</p>
    </div>
</section>

<section class="py-12 sm:py-24 bg-white border-t border-gray-50">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-hbk-gold font-bold text-xs uppercase tracking-[0.2em]">Shipping Inquiry</span>
            <h2 class="font-heading text-2xl sm:text-4xl font-bold text-hbk-navy mt-4">Send Your Parcel Securely</h2>
            <p class="text-gray-500 mt-4 max-w-xl mx-auto text-lg">Provide shipping details below and our logistics team will provide a personalized quote and timeline.</p>
        </div>
        <form class="space-y-10" data-form="cargo">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <input type="text" id="sender_name" name="sender_name" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="sender_name" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Your Full Name (Sender)</label>
                </div>
                <div class="relative group">
                    <input type="text" id="receiver_name" name="receiver_name" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="receiver_name" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Receiver Full Name</label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <input type="email" id="email" name="email" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="email" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Your Email Address</label>
                </div>
                <div class="relative group">
                    <input type="tel" id="sender_phone" name="sender_phone" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="sender_phone" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Sender Phone</label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <input type="tel" id="receiver_phone" name="receiver_phone" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="receiver_phone" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Receiver Phone (India)</label>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-10">
                <div class="relative group">
                    <input type="text" id="receiver_address" name="receiver_address" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors">
                    <label for="receiver_address" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Receiver Address (India)</label>
                </div>
                <div class="relative group">
                    <select id="speed" name="speed" required class="w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors text-hbk-navy appearance-none">
                        <option value="" disabled selected>Delivery Speed</option>
                        <option>Standard (7-10 days)</option>
                        <option>Express (3-5 days)</option>
                    </select>
                </div>
            </div>
            <div class="relative group">
                <textarea id="message" name="message" rows="3" required placeholder=" " class="peer w-full bg-transparent border-b-2 border-gray-100 py-3 focus:outline-none focus:border-hbk-navy transition-colors resize-none"></textarea>
                <label for="message" class="absolute left-0 top-3 text-gray-400 pointer-events-none transition-all duration-300 peer-focus:-top-4 peer-focus:text-xs peer-focus:text-hbk-navy peer-[:not(:placeholder-shown)]:-top-4 peer-[:not(:placeholder-shown)]:text-xs">Parcel contents, weight, and special instructions...</label>
            </div>
            <button type="submit" class="group relative inline-flex items-center gap-4 text-hbk-navy font-bold uppercase text-xs tracking-[0.3em] hover:text-hbk-gold transition-colors">
                <span>Submit Shipping Request</span>
                <span class="w-12 h-[1px] bg-hbk-navy group-hover:w-16 group-hover:bg-hbk-gold transition-all"></span>
            </button>
        </form>
        <div class="form-success hidden text-center py-12">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-4"></i>
            <h3 class="font-heading text-2xl font-bold text-hbk-navy uppercase tracking-wider">Inquiry Received</h3>
            <p class="text-gray-500 mt-2">A logistics coordinator will contact you with pricing and pickup details.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>
