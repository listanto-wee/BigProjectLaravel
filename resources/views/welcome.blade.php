{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>U-SEWA — Sistem Manajemen Persewaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            300: '#93C5FD',
                            600: '#1D37E8',
                            700: '#1529C4',
                            800: '#11209B',
                            950: '#0A125C',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800">
    <div class="min-h-screen flex">
        {{-- Sidebar U-SEWA --}}
        <aside class="w-64 bg-brand-600 text-white flex flex-col shadow-md">
            <div class="p-6 flex items-center gap-3 border-b border-brand-700">
                <div class="w-9 h-9 rounded-lg bg-white text-brand-600 font-extrabold text-xl flex items-center justify-center shadow-sm">
                    U
                </div>
                <div>
                    <div class="text-lg font-bold tracking-wide leading-tight">U-SEWA</div>
                    <div class="text-[11px] text-brand-100">Rental System</div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-2 text-sm">
                <a href="{{ url('/welcome') }}"
                   class="block px-4 py-2.5 rounded-lg text-brand-50 hover:bg-brand-700 transition">
                    Dashboard / Katalog
                </a>
                <a href="{{ route('customers.index') }}"
                   class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('customers.*') ? 'bg-white text-brand-700 font-semibold shadow-sm' : 'text-brand-50 hover:bg-brand-700' }}">
                    Pelanggan
                </a>
            </nav>

            <div class="p-4 border-t border-brand-700">
                <a href="{{ url('/logout') }}"
                   class="block text-center px-4 py-2 bg-brand-950 hover:bg-brand-800 text-white rounded-lg text-sm font-medium transition">
                    Keluar
                </a>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>