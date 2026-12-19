@extends('layouts.app')
@section('title', 'Edit Unit')

@section('content')
@include('inventaris._menu')
<h1 class="judul mb-1 text-2xl font-bold">Edit Unit</h1>
<p class="mb-6 text-sm text-slate-500">Produk: {{ $product->name }}</p>

<form action="{{ route('inventaris.units.update', $unit) }}" method="POST"
      class="rounded-xl bg-white p-6 shadow-sm">
    @csrf
    @method('PUT')
    @include('inventaris.units._form')
</form>
@endsection