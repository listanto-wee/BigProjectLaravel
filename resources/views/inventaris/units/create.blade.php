{{-- Halaman tambah unit, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Tambah Unit')

@section('content')
{{-- Judul halaman dan nama produk yang akan ditambah unitnya --}}
<h1 class="judul mb-1 text-2xl font-bold">Tambah Unit</h1>
<p class="mb-6 text-sm text-slate-500">Produk: {{ $product->name }}</p>

{{-- Form dikirim ke method store() di ProductUnitController --}}
<form action="{{ route('inventaris.units.store', $product) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    {{-- Token keamanan Laravel untuk mencegah serangan CSRF --}}
    @csrf
    {{-- Ambil isian form dari file _form.blade.php --}}
    @include('inventaris.units._form')
</form>
@endsection