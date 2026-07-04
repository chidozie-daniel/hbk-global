    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='40' fill='none' stroke='%230A1A3F' stroke-width='6'/><ellipse cx='50' cy='50' rx='20' ry='40' fill='none' stroke='%230A1A3F' stroke-width='4'/><line x1='10' y1='50' x2='90' y2='50' stroke='%230A1A3F' stroke-width='4'/><line x1='50' y1='10' x2='50' y2='90' stroke='%230A1A3F' stroke-width='4'/></svg>">
    <meta name="robots" content="index, follow">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { heading: ['Sora','sans-serif'], body: ['Bricolage Grotesque','sans-serif'] }, colors: { 'hbk-navy': '#0A1A3F', 'hbk-indigo': '#2D3B6F', 'hbk-gold': '#C6A43F', 'hbk-slate': '#F8F9FC' } } } }
    </script>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=Bricolage+Grotesque:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: clip; }
        body { font-size: 17px; line-height: 1.65; overflow-x: clip; margin: 0; padding: 0; }
        img, video, svg { max-width: 100%; height: auto; }
        @media (max-width: 768px) { body { font-size: 16px; } }
        #back-to-top { transition: all 0.3s ease; }

        /* Preloader */
        #preloader { position: fixed; inset: 0; background: #0A1A3F; display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 9999; transition: opacity 0.5s ease, visibility 0.5s ease; padding: 1rem; overflow: hidden; }
        #preloader.fade-out { opacity: 0; visibility: hidden; }
        .loader-logo { animation: pulse 2s infinite ease-in-out; }
        @keyframes pulse { 0%, 100% { opacity: 0.5; transform: scale(0.95); } 50% { opacity: 1; transform: scale(1.05); } }
        @keyframes loading { 0% { transform: translateX(-100%); } 100% { transform: translateX(200%); } }

        /* Nav */
        .nav-link { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 500; position: relative; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: -4px; left: 0; background-color: #C6A43F; transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .dropdown-group:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-menu { opacity: 0; visibility: hidden; transform: translateY(10px); transition: all 0.3s ease; }

        /* Service Cards */
        .service-card { display: flex; flex-direction: column; transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1); text-decoration: none; color: inherit; }
        @media (hover: hover) {
            .service-card:hover { transform: translateY(-8px); box-shadow: 0 24px 48px -8px rgba(10, 26, 63, 0.18); }
            .service-card:hover img { transform: scale(1.08); }
            .service-card:hover .card-cta { gap: 10px; }
        }
        .service-card img { transition: transform 0.5s ease; }
        .card-body { flex: 1; display: flex; flex-direction: column; }
        .card-cta { display: inline-flex; align-items: center; gap: 6px; margin-top: auto; padding-top: 1rem; font-size: 0.875rem; font-weight: 600; color: #0A1A3F; transition: gap 0.3s ease; }

        /* Step cards */
        .step-card { position: relative; overflow: hidden; }
        .step-number { position: absolute; top: -20px; left: 20px; font-size: 4rem; font-weight: 800; color: rgba(198, 164, 63, 0.1); line-height: 1; z-index: 0; }
        @media (max-width: 640px) { .step-number { font-size: 3rem; top: -14px; left: 12px; } }

        /* Testimonials */
        .testimonial-dot { position: relative; overflow: hidden; }
        .testimonial-dot.active::before { content: ''; position: absolute; top: 0; left: 0; height: 100%; width: 0; background: rgba(255, 255, 255, 0.5); animation: dotProgress 5s linear forwards; }
        @keyframes dotProgress { from { width: 0; } to { width: 100%; } }

        /* Texture */
        .bg-texture { position: relative; }
        .bg-texture::before { content: ""; position: absolute; inset: 0; opacity: 0.03; pointer-events: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23000000' fill-opacity='0.4'%3E%3Cpath opacity='.5' d='M96 95h4v1h-4v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9zm-1 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }

        /* Magnetic */
        .magnetic-icon { display: inline-block; transition: transform 0.2s cubic-bezier(0.33, 1, 0.68, 1); }

        /* Reveal */
        .reveal { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease-out, transform 0.5s ease-out; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .reveal-delay-1 { transition-delay: 0.08s; }
        .reveal-delay-2 { transition-delay: 0.16s; }
        .reveal-delay-3 { transition-delay: 0.24s; }
        .reveal-delay-4 { transition-delay: 0.32s; }

        /* Team */
        .team-card { transition: transform 0.3s ease; }
        .team-card:hover { transform: translateY(-5px); }

        /* Details/Summary (FAQ) */
        details summary::-webkit-details-marker { display: none; }
        details summary { cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; }
        details summary::after { content: '\f078'; font-family: 'Font Awesome 6 Free'; font-weight: 900; font-size: 0.75rem; color: #b8962e; transition: transform 0.3s ease; flex-shrink: 0; margin-left: 1rem; }
        details[open] summary::after { transform: rotate(180deg); }
    </style>
