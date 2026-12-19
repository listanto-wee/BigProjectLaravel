@extends('inventaris.layout')
@section('title', 'Tambah Unit')

@section('content')
<h1 class="judul mb-1 text-2xl font-bold">Tambah Unit</h1>
<p class="mb-6 text-sm text-slate-500">Produk: {{ $product->name }}</p>

<form action="{{ route('inventaris.units.store', $product) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @include('inventaris.units._form')
</form>
@endsection