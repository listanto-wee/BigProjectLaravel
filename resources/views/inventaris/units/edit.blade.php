{{-- Halaman edit unit, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Edit Unit')

@section('content')
{{-- Judul halaman dan nama produk pemilik unit --}}
<h1 class="judul mb-1 text-2xl font-bold">Edit Unit</h1>
<p class="mb-6 text-sm text-slate-500">Produk: {{ $product->name }}</p>

{{-- Form dikirim ke method update() di ProductUnitController --}}
<form action="{{ route('inventaris.units.update', $unit) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    {{-- Token keamanan Laravel untuk mencegah serangan CSRF --}}
    @csrf
    {{-- Form HTML tidak mendukung PUT, jadi ditiru dengan @method --}}
    @method('PUT')
    {{-- Ambil isian form dari file _form.blade.php --}}
    @include('inventaris.units._form')
</form>
@endsection