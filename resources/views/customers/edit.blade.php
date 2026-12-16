{{-- resources/views/customers/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit Pelanggan — {{ $customer->name }}</h1>

    <form action="{{ route('customers.update', $customer) }}" method="POST" class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
        @csrf
        @method('PUT')
        @include('customers.form')
    </form>
</div>
@endsection