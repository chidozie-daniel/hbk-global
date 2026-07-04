/* HBK Global – Tailwind CDN config
   Must be loaded BEFORE cdn.tailwindcss.com via an inline script or this file.
   The CDN checks window.tailwind.config before it initializes.
*/
window.tailwind = {
    config: {
        theme: {
            extend: {
                fontFamily: {
                    'heading': ['Sora', 'sans-serif'],
                    'body':    ['Bricolage Grotesque', 'sans-serif'],
                },
                colors: {
                    'hbk-navy':   '#0A1A3F',
                    'hbk-indigo': '#2D3B6F',
                    'hbk-gold':   '#C6A43F',
                    'hbk-slate':  '#F8F9FC',
                },
            }
        }
    }
};
