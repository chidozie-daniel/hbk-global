// Shared UI components for all HBK Global pages

document.addEventListener('DOMContentLoaded', function () {

    // --- Page Preloader ---
    const preloader = document.getElementById('preloader');
    if (preloader) {
        const hidePreloader = () => {
            preloader.classList.add('fade-out');
            setTimeout(() => { preloader.style.display = 'none'; }, 500);
        };

        if (document.readyState === 'complete') {
            hidePreloader();
        } else {
            window.addEventListener('load', hidePreloader);
        }
        
        // Fallback: Force hide after 3 seconds in case of slow assets
        setTimeout(hidePreloader, 3000);
    }

    // --- Full-Screen Mobile Menu ---
    const menuToggle = document.getElementById('menu-toggle');
    const menuClose = document.getElementById('menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.style.transform = 'translateX(0)';
            document.body.style.overflow = 'hidden'; // Prevent scroll
        });
        
        if (menuClose) {
            menuClose.addEventListener('click', () => {
                mobileMenu.style.transform = 'translateX(-100%)';
                document.body.style.overflow = '';
            });
        }

        // Close menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.style.transform = 'translateX(-100%)';
                document.body.style.overflow = '';
            });
        });
    }

    // --- Smooth Scroll with Nav Offset ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const navHeight = 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });
            }
        });
    });

    // --- Scroll-Spy for Nav Underline ---
    (function() {
        const navLinks = document.querySelectorAll('.nav-link[data-section]');
        if (!navLinks.length) return;

        // Check if we are on the home page (has hero section)
        const isHomePage = !!document.getElementById('hero');

        const sections = [];
        navLinks.forEach(link => {
            const section = link.getAttribute('data-section');
            if (section === 'home') {
                sections.push({ id: 'home', el: document.getElementById('hero'), link: link });
            } else {
                const el = document.getElementById(section);
                if (el) sections.push({ id: section, el: el, link: link });
            }
        });

        function setActive(sectionId) {
            navLinks.forEach(link => {
                link.classList.remove('active', 'text-hbk-navy', 'font-semibold');
                link.classList.add('text-gray-600', 'hover:text-hbk-navy', 'transition');
            });
            const active = sections.find(s => s.id === sectionId);
            if (active) {
                active.link.classList.add('active', 'text-hbk-navy', 'font-semibold');
                active.link.classList.remove('text-gray-600');
            }
        }

        // Only run scroll-spy logic if we are on the home page
        if (isHomePage) {
            // Click handler: immediately highlight on click
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const section = this.getAttribute('data-section');
                    setActive(section);
                });
            });

            // Scroll-spy: check which section is in view on scroll
            let lastActive = 'home';
            window.addEventListener('scroll', function() {
                const scrollPos = window.scrollY + 120;

                if (scrollPos < 300) {
                    setActive('home');
                    lastActive = 'home';
                    return;
                }

                for (let i = sections.length - 1; i >= 0; i--) {
                    const s = sections[i];
                    if (s.el && s.id !== 'home') {
                        if (s.el.offsetTop <= scrollPos) {
                            setActive(s.id);
                            lastActive = s.id;
                            return;
                        }
                    }
                }

                setActive(lastActive);
            }, { passive: true });

            // Run once on load
            window.dispatchEvent(new Event('scroll'));
        }
    })();

    // --- Back-to-Top Button ---
    const bttBtn = document.getElementById('back-to-top');
    if (bttBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                bttBtn.classList.remove('opacity-0', 'invisible', 'translate-y-4');
                bttBtn.classList.add('opacity-100', 'visible', 'translate-y-0');
            } else {
                bttBtn.classList.add('opacity-0', 'invisible', 'translate-y-4');
                bttBtn.classList.remove('opacity-100', 'visible', 'translate-y-0');
            }
        });
        bttBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // --- Testimonial Carousel ---
    (function() {
        const track = document.getElementById('testimonial-track');
        if (!track) return;
        
        const dots = document.querySelectorAll('.testimonial-dot');
        const totalSlides = dots.length;
        let currentIndex = 0;
        let autoplayInterval;
        
        function updateDots(index) {
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
                dot.style.backgroundColor = (i === index) ? '#C6A43F' : 'rgba(255,255,255,0.2)';
            });
        }

        function goToSlide(index) {
            currentIndex = index;
            track.style.transform = `translateX(-${index * 100}%)`;
            updateDots(index);
        }
        
        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            goToSlide(currentIndex);
        }
        
        function startAutoplay() {
            stopAutoplay();
            autoplayInterval = setInterval(nextSlide, 5000);
        }
        
        function stopAutoplay() {
            if (autoplayInterval) clearInterval(autoplayInterval);
        }
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                goToSlide(index);
                startAutoplay();
            });
        });
        
        track.addEventListener('mouseenter', stopAutoplay);
        track.addEventListener('mouseleave', startAutoplay);
        
        goToSlide(0);
        startAutoplay();
    })();

    // --- Intersection Observer for Animations & Counters ---
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                if (entry.target.classList.contains('stat-counter')) {
                    startCounter(entry.target);
                }
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.reveal, .stat-counter').forEach(el => revealObserver.observe(el));

    function startCounter(el) {
        const target = parseInt(el.getAttribute('data-target'));
        const suffix = el.getAttribute('data-suffix') || '';
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                el.innerText = target + suffix;
                clearInterval(timer);
            } else {
                el.innerText = Math.floor(current) + suffix;
            }
        }, 30);
    }

    // --- Form Success UI ---
    document.querySelectorAll('form[data-success]').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const msg = form.nextElementSibling;
            if (msg && msg.classList.contains('form-success')) {
                form.style.display = 'none';
                msg.classList.remove('hidden');
            }
        });
    });

    // --- Contact Form AJAX Submit ---
    const contactForm = document.querySelector('form[data-contact]');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = contactForm.querySelector('button[type="submit"]');
            const originalText = btn.querySelector('span').textContent;
            btn.querySelector('span').textContent = 'Sending...';
            btn.disabled = true;

            const data = new FormData(contactForm);
            try {
                const res = await fetch('/HBK%20global/includes/contact_handler.php', { method: 'POST', body: data });
                const json = await res.json();
                if (json.success) {
                    const msg = contactForm.nextElementSibling;
                    if (msg && msg.classList.contains('form-success')) {
                        contactForm.style.display = 'none';
                        msg.classList.remove('hidden');
                    }
                } else {
                    btn.querySelector('span').textContent = 'Failed — try again';
                    btn.disabled = false;
                }
            } catch {
                btn.querySelector('span').textContent = originalText;
                btn.disabled = false;
            }
        });
    }

    // --- Service Page Forms AJAX Submit ---
    const handlers = { study: 'study_handler', medical: 'medical_handler', travel: 'travel_handler', cargo: 'cargo_handler' };
    document.querySelectorAll('form[data-form]').forEach(form => {
        const key = form.dataset.form;
        if (!handlers[key]) return;
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const span = btn.querySelector('span');
            const original = span.textContent;
            span.textContent = 'Sending...';
            btn.disabled = true;
            try {
                const res = await fetch(`/HBK%20global/includes/${handlers[key]}.php`, { method: 'POST', body: new FormData(form) });
                const json = await res.json();
                if (json.success) {
                    const msg = form.nextElementSibling;
                    if (msg && msg.classList.contains('form-success')) {
                        form.style.display = 'none';
                        msg.classList.remove('hidden');
                    }
                } else {
                    span.textContent = 'Failed — try again';
                    btn.disabled = false;
                }
            } catch {
                span.textContent = original;
                btn.disabled = false;
            }
        });
    });

    // --- Magnetic Social Icons (Desktop only) ---
    if (window.innerWidth > 1024) {
        document.querySelectorAll('.magnetic-icon').forEach(btn => {
            btn.addEventListener('mousemove', (e) => {
                const position = btn.getBoundingClientRect();
                const x = e.pageX - position.left - position.width / 2;
                const y = e.pageY - position.top - position.height / 2;
                btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
            });
            btn.addEventListener('mouseout', () => {
                btn.style.transform = 'translate(0, 0)';
            });
        });
    }

    // --- Testimonial Touch Swipe (Mobile) ---
    (function() {
        const track = document.getElementById('testimonial-track');
        if (!track) return;

        let startX = 0;
        let endX = 0;

        track.addEventListener('touchstart', e => {
            startX = e.touches[0].clientX;
        }, { passive: true });

        track.addEventListener('touchend', e => {
            endX = e.changedTouches[0].clientX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            const threshold = 50;
            const dots = document.querySelectorAll('.testimonial-dot');
            const total = dots.length;
            const current = Array.from(dots).findIndex(d => d.classList.contains('active'));

            if (startX - endX > threshold) {
                // Swipe Left -> Next
                const next = (current + 1) % total;
                dots[next].click();
            } else if (endX - startX > threshold) {
                // Swipe Right -> Prev
                const prev = (current - 1 + total) % total;
                dots[prev].click();
            }
        }
    })();

    // Service Interest custom dropdown
    const serviceDropdown = document.getElementById('service-dropdown');
    if (serviceDropdown) {
        window.toggleServiceDropdown = function() {
            const menu = document.getElementById('service-menu');
            const chevron = document.getElementById('service-chevron');
            menu.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        };

        document.querySelectorAll('.service-option').forEach(function(item) {
            item.addEventListener('click', function() {
                document.getElementById('service').value = this.dataset.value;
                document.getElementById('service-label').textContent = this.textContent;
                document.getElementById('service-label').classList.remove('text-gray-400');
                document.getElementById('service-label').classList.add('text-hbk-navy');
                document.getElementById('service-menu').classList.add('hidden');
                document.getElementById('service-chevron').classList.remove('rotate-180');
            });
        });

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('service-dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                document.getElementById('service-menu').classList.add('hidden');
                document.getElementById('service-chevron').classList.remove('rotate-180');
            }
        });
    }

});
