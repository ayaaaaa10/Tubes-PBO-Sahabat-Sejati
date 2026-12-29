<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sahabat-sejati.jpg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    display: ['"Bricolage Grotesque"', '"Plus Jakarta Sans"', 'sans-serif'],
                },
            },
        },
    };
</script>
<style>
    body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background-color: #F8FAFC; color: #0F172A; }
    h1, h2, h3, .font-display { font-family: 'Bricolage Grotesque', 'Plus Jakarta Sans', sans-serif; }
    .tabular-nums { font-variant-numeric: tabular-nums; }
    select { -webkit-appearance: none; appearance: none; background-image: none; }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
