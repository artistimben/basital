@extends('layouts.admin')

@section('header', 'Ödeme yöntemi düzenle')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.payment-options.index') }}" class="text-blue-400 hover:text-blue-300 text-sm">← Ödeme yöntemleri</a>
</div>

<div class="bg-gray-800 rounded-lg border border-gray-700 shadow-lg p-6 max-w-3xl">
    <form action="{{ route('admin.payment-options.update', $option) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.payment-options._form', ['option' => $option])
        <div class="flex gap-3 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                Güncelle
            </button>
            <a href="{{ route('admin.payment-options.index') }}" class="bg-gray-600 hover:bg-gray-500 text-white font-semibold px-6 py-2 rounded-lg transition">
                İptal
            </a>
        </div>
    </form>
</div>
@endsection
