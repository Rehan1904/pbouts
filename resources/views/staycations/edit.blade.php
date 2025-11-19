@extends('layouts.app')

@section('title', 'Edit ' . $staycation->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Staycation</h1>
            <p class="text-gray-600">Update informasi properti staycation</p>
        </div>

        <form action="{{ route('staycations.update', $staycation) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Properti *</label>
                    <input type="text" name="name" value="{{ old('name', $staycation->name) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="Masukkan nama properti">
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi *</label>
                    <textarea name="description" rows="4" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                              placeholder="Deskripsikan properti Anda...">{{ old('description', $staycation->description) }}</textarea>
                </div>

                <!-- Lokasi -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                    <input type="text" name="location" value="{{ old('location', $staycation->location) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="Masukkan lokasi properti">
                </div>

                <!-- Harga -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Malam (Rp) *</label>
                    <input type="number" name="price_per_night" step="1000" value="{{ old('price_per_night', $staycation->price_per_night) }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="0">
                </div>

                <!-- Kapasitas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kapasitas Tamu *</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $staycation->capacity) }}" required min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="Jumlah tamu">
                </div>

                <!-- Kamar Tidur -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kamar Tidur *</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $staycation->bedrooms) }}" required min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="Jumlah kamar">
                </div>

                <!-- Kamar Mandi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kamar Mandi *</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $staycation->bathrooms) }}" required min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           placeholder="Jumlah kamar mandi">
                </div>

                <!-- Gambar Saat Ini -->
                @if($staycation->image)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini</label>
                    <div class="w-48 h-32 rounded-lg overflow-hidden border">
                        <img src="{{ asset('storage/' . $staycation->image) }}" 
                             alt="Current image" class="w-full h-full object-cover">
                    </div>
                </div>
                @endif

                <!-- Gambar Baru -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Baru (Opsional)</label>
                    <input type="file" name="image" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300"
                           accept="image/*">
                    <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar</p>
                </div>

                <!-- Fasilitas -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Fasilitas</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @php
                            $amenities = ['WiFi', 'Kolam Renang', 'AC', 'Dapur', 'Parkir', 'TV', 'Taman', 'BBQ', 'Breakfast', 'Laundry'];
                            // Pastikan $staycation->amenities adalah array
                            $currentAmenities = is_array($staycation->amenities) ? $staycation->amenities : [];
                        @endphp
                        @foreach($amenities as $amenity)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="amenities[]" value="{{ $amenity }}"
                                   {{ in_array($amenity, $currentAmenities) ? 'checked' : '' }}
                                   class="rounded text-blue-500 focus:ring-blue-500">
                            <span class="text-gray-700 text-sm">{{ $amenity }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Ketersediaan -->
                <div class="md:col-span-2">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="is_available" value="1"
                               {{ $staycation->is_available ? 'checked' : '' }}
                               class="rounded text-blue-500 focus:ring-blue-500">
                        <span class="text-gray-700 font-medium">Tersedia untuk booking</span>
                    </label>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex space-x-4 pt-6">
                <a href="{{ route('staycations.index') }}" 
                   class="flex-1 bg-gray-500 text-white text-center py-3 rounded-lg hover:bg-gray-600 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 transition duration-300">
                    <i class="fas fa-save mr-2"></i>Update Staycation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection