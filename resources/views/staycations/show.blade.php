@extends('layouts.app')

@section('title', $staycation->name)

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Gambar -->
        <div class="relative h-96">
            @if($staycation->image)
                <img src="{{ asset('storage/' . $staycation->image) }}" 
                     alt="{{ $staycation->name }}" 
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                    <i class="fas fa-home text-white text-6xl"></i>
                </div>
            @endif
            <div class="absolute top-6 right-6">
                <span class="bg-white px-4 py-2 rounded-full text-lg font-bold text-green-600 shadow-lg">
                    {{ $staycation->formatted_price }}/malam
                </span>
            </div>
        </div>

        <!-- Konten -->
        <div class="p-8">
            <!-- Header -->
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $staycation->name }}</h1>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span class="text-lg">{{ $staycation->location }}</span>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('staycations.edit', $staycation) }}" 
                       class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition duration-300">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('staycations.destroy', $staycation) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition duration-300"
                                onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="fas fa-trash mr-2"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Tentang Properti Ini</h2>
                <p class="text-gray-600 leading-relaxed">{{ $staycation->description }}</p>
            </div>

            <!-- Detail Properti -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-50 rounded-lg p-6 text-center">
                    <i class="fas fa-users text-3xl text-blue-500 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">Kapasitas Tamu</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $staycation->capacity }} Orang</p>
                </div>
                <div class="bg-green-50 rounded-lg p-6 text-center">
                    <i class="fas fa-bed text-3xl text-green-500 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">Kamar Tidur</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $staycation->bedrooms }} Kamar</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-6 text-center">
                    <i class="fas fa-bath text-3xl text-purple-500 mb-3"></i>
                    <h3 class="font-semibold text-gray-800">Kamar Mandi</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ $staycation->bathrooms }} Kamar</p>
                </div>
            </div>

            <!-- Fasilitas -->
            @php
                $amenitiesArray = is_array($staycation->amenities) ? $staycation->amenities : [];
            @endphp
            @if(!empty($amenitiesArray))
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Fasilitas</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($amenitiesArray as $amenity)
                    <div class="flex items-center space-x-2 bg-gray-50 rounded-lg p-3">
                        <i class="fas fa-check text-green-500"></i>
                        <span class="text-gray-700">{{ $amenity }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Status -->
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Status Ketersediaan</h3>
                        <p class="text-gray-600">Properti ini saat ini 
                            <span class="font-semibold {{ $staycation->is_available ? 'text-green-600' : 'text-red-600' }}">
                                {{ $staycation->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </span>
                        </p>
                    </div>
                    <div class="w-4 h-4 rounded-full {{ $staycation->is_available ? 'bg-green-500' : 'bg-red-500' }}"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-6">
        <a href="{{ route('staycations.index') }}" 
           class="inline-flex items-center text-blue-600 hover:text-blue-800 transition duration-300">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Staycation
        </a>
    </div>
</div>
@endsection