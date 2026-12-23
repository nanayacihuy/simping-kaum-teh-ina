{{-- Isi <head>: Tailwind dan gaya umum. --}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#FAF6F0">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: { cream: '#FAF6F0', sand: '#EFE6D8', terra: '#C84B31', cocoa: '#2C1E16', warmgray: '#5C4D43' },
                fontFamily: { display: ['Playfair Display', 'serif'], sans: ['Plus Jakarta Sans', 'sans-serif'] }
            }
        }
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
    body { background: #FAF6F0; color: #2C1E16; font-family: 'Plus Jakarta Sans', sans-serif; }
    img { display: block; max-width: 100%; }

    /* "clip" tetap memotong sisi kanan, tapi header/sidebar sticky tidak rusak (beda dengan "hidden") */
    body.overflow-x-hidden, .overflow-x-clip { overflow-x: clip; }

    /* Gambar hero mengambang pelan naik turun */
    @keyframes melayang {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animasi-melayang { animation: melayang 4s ease-in-out infinite; }
    @media (prefers-reduced-motion: reduce) { .animasi-melayang { animation: none; } }
</style>
