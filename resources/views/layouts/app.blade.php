<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Mahasiswa') - UBHINUS</title>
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
                        navy: {
                            900: '#0F172A',
                            800: '#1E293B',
                            600: '#475569',
                            500: '#64748B',
                        },
                        brand: {
                            50: '#EFF4FF',
                            100: '#D1E0FF',
                            600: '#155EEF',
                            700: '#004EEB',
                        },
                    },
                },
            },
        };
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            background-color: #F4F8FF;
            color: #0F172A;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F4F8FF] text-slate-900 antialiased">
    <div class="min-h-screen flex bg-gradient-to-br from-[#F4F8FF] via-[#F9FBFF] to-[#EEF4FF]">

        <div id="sidebar-backdrop"
             class="fixed inset-0 z-30 bg-slate-900/30 hidden lg:hidden"
             onclick="toggleSidebar(false)"></div>

        @include('components.sidebar')

        <div class="relative flex-1 flex flex-col min-w-0 overflow-x-hidden">
            <!-- Top-Right Decorative Waves -->
            <div class="pointer-events-none absolute top-0 right-0 z-0 w-[300px] sm:w-[440px] lg:w-[520px] select-none" aria-hidden="true">
                <svg viewBox="0 0 520 220" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                    <circle cx="430" cy="40" r="140" stroke="#DBEAFE" stroke-width="14" opacity="0.45"/>
                    <path d="M120 0C185 48 265 42 340 82C415 122 465 155 520 170V0H120Z" fill="url(#app_tr_light)" opacity="0.5"/>
                    <path d="M220 0C280 42 345 45 415 88C465 118 495 132 520 140V0H220Z" fill="url(#app_tr_mid)" opacity="0.8"/>
                    <path d="M330 0C380 35 435 42 485 75C502 86 512 94 520 100V0H330Z" fill="url(#app_tr_dark)"/>
                    <defs>
                        <linearGradient id="app_tr_dark" x1="340" y1="0" x2="520" y2="100" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#155EEF"/>
                            <stop offset="1" stop-color="#0047AB"/>
                        </linearGradient>
                        <linearGradient id="app_tr_mid" x1="230" y1="0" x2="510" y2="140" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#60A5FA"/>
                            <stop offset="1" stop-color="#2563EB"/>
                        </linearGradient>
                        <linearGradient id="app_tr_light" x1="140" y1="0" x2="510" y2="165" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#DBEAFE"/>
                            <stop offset="1" stop-color="#93C5FD"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            @include('components.header')

            <main class="relative z-10 flex-1 px-4 sm:px-6 lg:px-8 pb-8 pt-2 max-w-7xl w-full mx-auto">
                @include('components.alert')
                @yield('content')
            </main>
        </div>
    </div>

    @include('components.delete-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function toggleSidebar(open) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;

            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function toggleDropdown(id) {
            const target = document.getElementById(id);
            if (!target) return;

            document.querySelectorAll('[data-dropdown-menu]').forEach((el) => {
                if (el.id !== id) {
                    el.classList.add('hidden');
                }
            });

            target.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            if (!event.target.closest('[data-dropdown-wrapper]')) {
                document.querySelectorAll('[data-dropdown-menu]').forEach((el) => {
                    el.classList.add('hidden');
                });
            }
        });

        function openDeleteModal(actionUrl, itemName, description) {
            const modal = document.getElementById('delete-confirm-modal');
            const form = document.getElementById('delete-confirm-form');
            const nameEl = document.getElementById('delete-confirm-name');
            const descEl = document.getElementById('delete-confirm-desc');

            if (!modal || !form) return;

            form.action = actionUrl;
            if (nameEl) nameEl.textContent = itemName || 'data ini';
            if (descEl && description) descEl.textContent = description;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-confirm-modal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    @stack('scripts')
</body>
</html>
    