@extends('layouts.app')

@section('content')
<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-12 text-center">
                <div class="text-6xl font-bold text-blue-600 mb-4">404</div>
                <h1 class="text-3xl font-bold text-gray-800 mb-4">Halaman Tidak Ditemukan</h1>
                <p class="text-gray-600 mb-8">Maaf, halaman yang Anda cari tidak tersedia.</p>
                <a href="{{ url('/dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
@endsection
