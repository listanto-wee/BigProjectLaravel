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
        <x-sidebar />

        {{-- Konten Utama --}}
        <main class="flex-1 p-6">
            @yield('content')
            <h1>Haluqqq</h1>
        </main>
    </div>
</body>
</html>