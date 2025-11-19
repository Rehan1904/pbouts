@extends('layouts.app')

@section('title', 'Semua Staycation')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Daftar Staycation</h1>
    <p class="text-gray-600">Kelola properti staycation Anda</p>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($staycations as $staycation)
    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition duration-300">
        <div class="relative h-48">
            @if($staycation->image)
                <img src="{{ asset('storage/' . $staycation->image) }}" 
                     alt="{{ $staycation->name }}" 
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                    <i class="fas fa-home text-white text-4xl"></i>
                </div>
            @endif
            <div class="absolute top-3 right-3">
                <span class="bg-white px-3 py-1 rounded-full text-sm font-semibold text-green-600">
                    {{ $staycation->formatted_price }}/malam
                </span>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $staycation->name }}</h3>
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($staycation->description, 100) }}</p>
            
            <div class="flex items-center text-gray-500 text-sm mb-3">
                <i class="fas fa-map-marker-alt mr-2"></i>
                <span>{{ $staycation->location }}</span>
            </div>

            <div class="flex justify-between text-sm text-gray-600 mb-4">
                <div class="flex items-center">
                    <i class="fas fa-users mr-1"></i>
                    <span>{{ $staycation->capacity }} tamu</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-bed mr-1"></i>
                    <span>{{ $staycation->bedrooms }} kamar</span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-bath mr-1"></i>
                    <span>{{ $staycation->bathrooms }} mandi</span>
                </div>
            </div>

            <div class="flex space-x-2">
                <a href="{{ route('staycations.show', $staycation) }}" 
                   class="flex-1 bg-blue-500 text-white text-center py-2 rounded-lg hover:bg-blue-600 transition duration-300 text-sm">
                    <i class="fas fa-eye mr-1"></i>Detail
                </a>
                <a href="{{ route('staycations.edit', $staycation) }}" 
                   class="flex-1 bg-green-500 text-white text-center py-2 rounded-lg hover:bg-green-600 transition duration-300 text-sm">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
                <form action="{{ route('staycations.destroy', $staycation) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition duration-300 text-sm"
                            onclick="return confirm('Yakin ingin menghapus?')">
                        <i class="fas fa-trash mr-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="md:col-span-3 text-center py-12">
        <i class="fas fa-home text-gray-400 text-6xl mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-600 mb-2">Belum Ada Staycation</h3>
        <p class="text-gray-500 mb-6">Mulai dengan menambahkan properti staycation pertama Anda</p>
        <a href="{{ route('staycations.create') }}" 
           class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition duration-300">
            <i class="fas fa-plus mr-2"></i>Tambah Staycation Pertama
        </a>
    </div>
    @endforelse
</div>
@endsection