{{-- Halaman tambah produk, memakai layout inventaris --}}
@extends('inventaris.layout')
@section('title', 'Tambah Produk')

@section('content')
{{-- Judul halaman --}}
<h1 class="judul mb-6 text-2xl font-bold">Tambah Produk</h1>

{{-- Form dikirim ke method store() di ProductController --}}
{{-- enctype wajib ada agar file foto bisa diunggah --}}
<form action="{{ route('inventaris.products.store') }}" method="POST" enctype="multipart/form-data"
      class="rounded-xl bg-white p-6 shadow-sm">
    {{-- Token keamanan Laravel untuk mencegah serangan CSRF --}}
    @csrf
    {{-- Ambil isian form dari file _form.blade.php --}}
    @include('inventaris.products._form')
</form>
@endsection