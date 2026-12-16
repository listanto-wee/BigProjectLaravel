{{-- resources/views/customers/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Tambah Pelanggan</h1>

    <form action="{{ route('customers.store') }}" method="POST" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        @csrf
        @include('customers.form')
    </form>
</div>
@endsection