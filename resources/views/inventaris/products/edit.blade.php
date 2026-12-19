@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
@include('inventaris._menu')
<h1 class="judul mb-6 text-2xl font-bold">Edit Produk</h1>

<form action="{{ route('inventaris.products.update', $product) }}" method="POST" enctype="multipart/form-data"
      class="rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    @include('inventaris.products._form')
</form>
@endsection