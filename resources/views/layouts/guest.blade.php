<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - SIM UBHINUS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#EFF4FF',
                            600: '#155EEF',
                            700: '#004EEB',
                        },
                    },
                },
            },
        };
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="relative min-h-screen overflow-x-hidden bg-gradient-to-br from-[#F4F8FF] via-[#F9FBFF] to-[#EEF4FF] text-slate-900 font-sans antialiased flex items-center justify-center p-4">
    <!-- Top-Left Decorative Waves -->
    <div class="pointer-events-none fixed top-0 left-0 z-0 w-[340px] sm:w-[460px] md:w-[540px] select-none" aria-hidden="true">
        <svg viewBox="0 0 540 280" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <path d="M0 0H430C380 45 310 52 245 85C175 120 140 185 65 215C38 226 15 232 0 235V0Z" fill="url(#tl_wave_light)" opacity="0.45"/>
            <path d="M0 0H330C275 42 215 62 155 112C95 162 55 182 0 190V0Z" fill="url(#tl_wave_mid)" opacity="0.78"/>
            <path d="M0 0H235C185 45 135 65 88 108C45 148 22 160 0 166V0Z" fill="url(#tl_wave_dark)"/>
            <path d="M0 245C48 232 95 202 145 152C205 92 275 72 365 42C415 25 455 12 488 0" stroke="#BFDBFE" stroke-width="1.5" stroke-linecap="round" opacity="0.7"/>
            <defs>
                <linearGradient id="tl_wave_dark" x1="0" y1="0" x2="220" y2="160" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0047AB"/>
                    <stop offset="1" stop-color="#155EEF"/>
                </linearGradient>
                <linearGradient id="tl_wave_mid" x1="0" y1="0" x2="320" y2="180" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#2563EB"/>
                    <stop offset="1" stop-color="#60A5FA"/>
                </linearGradient>
                <linearGradient id="tl_wave_light" x1="0" y1="0" x2="420" y2="220" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#93C5FD"/>
                    <stop offset="1" stop-color="#DBEAFE"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Bottom-Right Decorative Waves -->
    <div class="pointer-events-none fixed bottom-0 right-0 z-0 w-[360px] sm:w-[500px] md:w-[600px] select-none" aria-hidden="true">
        <svg viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
            <circle cx="485" cy="215" r="155" stroke="#DBEAFE" stroke-width="14" opacity="0.55"/>
            <circle cx="515" cy="245" r="105" stroke="#EFF6FF" stroke-width="10" opacity="0.8"/>
            <path d="M120 320C185 268 265 265 345 225C435 180 485 112 600 95V320H120Z" fill="url(#br_wave_light)" opacity="0.55"/>
            <path d="M210 320C275 275 350 278 425 235C495 195 540 155 600 142V320H210Z" fill="url(#br_wave_mid)" opacity="0.85"/>
            <path d="M315 320C375 282 435 285 495 250C545 220 572 195 600 185V320H315Z" fill="url(#br_wave_dark)"/>
            <defs>
                <linearGradient id="br_wave_dark" x1="330" y1="320" x2="600" y2="190" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0047AB"/>
                    <stop offset="1" stop-color="#1D4ED8"/>
                </linearGradient>
                <linearGradient id="br_wave_mid" x1="220" y1="320" x2="590" y2="150" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#2563EB"/>
                    <stop offset="1" stop-color="#60A5FA"/>
                </linearGradient>
                <linearGradient id="br_wave_light" x1="140" y1="320" x2="590" y2="110" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#93C5FD"/>
                    <stop offset="1" stop-color="#E0ECFF"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <div class="relative z-10 w-full max-w-[440px]">
        @yield('content')
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
