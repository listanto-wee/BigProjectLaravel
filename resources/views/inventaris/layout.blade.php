<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventaris') | U-SEWA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --biru: #2A3FD6;        /* biru utama logo */
            --biru-tua: #1F2FA8;
            --biru-muda: #E8ECFF;   /* aksen */
        }
        .btn { background: var(--biru); color: #fff; }
        .btn:hover { background: var(--biru-tua); }
        .judul { color: var(--biru); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-60 shrink-0 text-white p-5" style="background: var(--biru)">
        <div class="mb-8">
            <img src="{{ asset('images/inventaris/logo.png') }}" alt="U-SEWA" class="h-10"
                 onerror="this.replaceWith(Object.assign(document.createElement('div'),{textContent:'U-SEWA',className:'text-2xl font-bold'}))">
        </div>
        <nav class="space-y-1 text-sm">
            <a href="{{ route('inventaris.products.index') }}"
               class="block rounded-lg px-3 py-2 {{ request()->routeIs('inventaris.products.*', 'inventaris.units.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
                Produk &amp; Unit
            </a>
            <a href="{{ route('inventaris.maintenance.index') }}"
               class="block rounded-lg px-3 py-2 {{ request()->routeIs('inventaris.maintenance.*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
                Maintenance
            </a>
            <a href="/dashboard" class="block rounded-lg px-3 py-2 mt-6 text-white/80 hover:bg-white/10">
                ← Kembali ke Dashboard
            </a>
        </nav>
    </aside>

    {{-- Konten --}}
    <main class="flex-1 p-8">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>