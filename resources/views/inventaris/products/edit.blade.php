{{-- Halaman edit produk, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Edit Produk')

@section('content')
{{-- Judul halaman --}}
<h1 class="judul mb-6 text-2xl font-bold">Edit Produk</h1>

{{-- Form dikirim ke method update() di ProductController --}}
{{-- enctype wajib ada agar file foto bisa diunggah --}}
<form action="{{ route('inventaris.products.update', $product) }}" method="POST" enctype="multipart/form-data"
      class="rounded-xl bg-white p-6 shadow-sm">
    {{-- Token keamanan Laravel untuk mencegah serangan CSRF --}}
    @csrf
    {{-- Form HTML tidak mendukung PUT, jadi ditiru dengan @method --}}
    @method('PUT')
    {{-- Ambil isian form dari file _form.blade.php --}}
    @include('inventaris.products._form')
</form>
@endsection