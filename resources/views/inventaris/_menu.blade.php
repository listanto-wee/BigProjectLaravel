<style>
    :root {
        --biru: #2A3FD6;
        --biru-tua: #1F2FA8;
        --biru-muda: #E8ECFF;
    }
    .btn { background: var(--biru); color: #fff; }
    .btn:hover { background: var(--biru-tua); }
    .judul { color: var(--biru); }
</style>

@php
    $tabProduk = request()->routeIs('inventaris.products.*', 'inventaris.units.*');
    $tabMaint  = request()->routeIs('inventaris.maintenance.*');
@endphp

<div class="mb-6 flex gap-2 border-b border-slate-200">
    <a href="{{ route('inventaris.products.index') }}"
       class="-mb-px border-b-2 px-4 py-2 text-sm font-medium"
       style="{{ $tabProduk ? 'border-color: var(--biru); color: var(--biru);' : 'border-color: transparent; color: #64748b;' }}">
        Produk &amp; Unit
    </a>
    <a href="{{ route('inventaris.maintenance.index') }}"
       class="-mb-px border-b-2 px-4 py-2 text-sm font-medium"
       style="{{ $tabMaint ? 'border-color: var(--biru); color: var(--biru);' : 'border-color: transparent; color: #64748b;' }}">
        Maintenance
    </a>
</div>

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