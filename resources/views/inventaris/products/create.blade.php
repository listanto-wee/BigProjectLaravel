@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
@include('inventaris._menu')
<h1 class="judul mb-6 text-2xl font-bold">Tambah Produk</h1>

<form action="{{ route('inventaris.products.store') }}" method="POST" enctype="multipart/form-data"
      class="rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @include('inventaris.products._form')
</form>
@endsection