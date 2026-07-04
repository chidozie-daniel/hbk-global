    <footer class="bg-hbk-navy text-white/80 py-8 sm:py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">
            <div class="flex justify-center space-x-4 sm:space-x-8 mb-6 flex-wrap gap-y-2">
                <a href="/" class="hover:text-white transition">Home</a>
                <a href="/about" class="hover:text-white transition">About</a>
                <a href="/#services" class="hover:text-white transition">Services</a>
                <a href="/#faq" class="hover:text-white transition">FAQs</a>
                <a href="/#contact" class="hover:text-white transition">Contact</a>
                <a href="#" class="hover:text-white transition">Privacy Policy</a>
                <a href="#" class="hover:text-white transition">Terms of Service</a>
            </div>
            <div class="flex justify-center gap-4 mb-6">
                <a href="#" aria-label="Facebook" class="w-9 h-9 bg-white/10 rounded flex items-center justify-center hover:bg-hbk-gold transition"><i class="fab fa-facebook-f text-white text-sm"></i></a>
                <a href="#" aria-label="Instagram" class="w-9 h-9 bg-white/10 rounded flex items-center justify-center hover:bg-hbk-gold transition"><i class="fab fa-instagram text-white text-sm"></i></a>
                <a href="#" aria-label="LinkedIn" class="w-9 h-9 bg-white/10 rounded flex items-center justify-center hover:bg-hbk-gold transition"><i class="fab fa-linkedin-in text-white text-sm"></i></a>
                <a href="#" aria-label="WhatsApp" class="w-9 h-9 bg-white/10 rounded flex items-center justify-center hover:bg-hbk-gold transition"><i class="fab fa-whatsapp text-white text-sm"></i></a>
            </div>
            <p class="text-sm">© <?= date('Y') ?> HBK Global Services. All rights reserved.</p>
            <p class="text-xs mt-2 opacity-60">Bridging Uganda to the world — education, healthcare, travel, and logistics.</p>
        </div>
    </footer>

    <!-- Back to Top -->
    <button id="back-to-top" class="fixed bottom-4 sm:bottom-8 right-4 sm:right-8 w-10 h-10 bg-hbk-navy text-white rounded shadow-lg flex items-center justify-center hover:bg-hbk-indigo transition-all duration-300 z-50 opacity-0 invisible translate-y-4" aria-label="Back to top">
        <i class="fas fa-arrow-up text-sm"></i>
    </button>

    <!-- WhatsApp Float -->
    <a href="https://wa.me/256XXXXXXXXX" target="_blank" rel="noopener" class="fixed bottom-4 sm:bottom-8 left-4 sm:left-8 w-11 h-11 sm:w-12 sm:h-12 bg-green-500 text-white rounded shadow-lg flex items-center justify-center hover:bg-green-600 z-50 transition" aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp text-xl"></i>
    </a>

    <script src="/hbk.js?v=<?= filemtime(__DIR__ . '/../hbk.js') ?>"></script>
