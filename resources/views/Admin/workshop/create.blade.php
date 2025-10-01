@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Page Title -->
            <div class="text-center mb-12">
                <h1 class="text-3xl font-bold text-gray-900">Form Pembuatan Workshop</h1>
                <div class="mt-2 h-1 w-24 bg-yellow-500 mx-auto rounded"></div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
                <form action="{{ route('workshop.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div class="space-y-6">
                            <!-- Judul Workshop -->
                            <div>
                                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Judul Workshop
                                </label>
                                <input type="text" 
                                    id="title" 
                                    name="title" 
                                    class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                    placeholder="Judul Workshop"
                                    value="{{ old('title') }}"
                                    required>
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Deskripsi Workshop -->
                            <div>
                                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Deskripsi Workshop
                                </label>
                                <textarea id="description" 
                                        name="description" 
                                        rows="4" 
                                        class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                        placeholder="Deskripsi Workshop"
                                        required>{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Pemateri -->
                            <div>
                                <label for="speaker" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Pemateri
                                </label>
                                <input type="text" 
                                    id="speaker" 
                                    name="speaker" 
                                    class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                    placeholder="Nama Pemateri"
                                    value="{{ old('speaker') }}">
                                @error('speaker')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lokasi -->
                            <div>
                                <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Lokasi
                                </label>
                                <input type="text" 
                                    id="location" 
                                    name="location" 
                                    class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                    placeholder="Contoh: Lantai 5 Aula Perpustakaan UNAND"
                                    value="{{ old('location') }}"
                                    required>
                                @error('location')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Kuota Peserta -->
                            <div>
                                <label for="max_participants" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kuota Peserta
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                        id="max_participants" 
                                        name="max_participants" 
                                        class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                        placeholder="Masukkan Angka"
                                        value="{{ old('max_participants') }}"
                                        min="1"
                                        required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('max_participants')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-6">
                            <!-- Tanggal -->
                            <div>
                                <label for="date" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Tanggal
                                </label>
                                <div class="relative">
                                    <input type="date" 
                                        id="date" 
                                        name="date" 
                                        class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                                        value="{{ old('date') }}"
                                        required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Waktu -->
                            <div>
                                <label for="time" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Waktu
                                </label>
                                <div class="relative">
                                    <input type="time" 
                                        id="time" 
                                        name="time" 
                                        class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent "
                                        value="{{ old('time') }}"
                                        required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                @error('time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Materi -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Materi
                                </label>
                                <div class="space-y-3" id="materiContainer">
                                    <div class="flex items-center space-x-2">
                                        <input type="text" 
                                            name="materials[]" 
                                            class="flex-1 px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                            placeholder="Contoh: Konsep Dasar Generative AI"
                                            value="{{ old('materials.0') }}">
                                        <button type="button" 
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-3 rounded-lg font-medium"
                                                onclick="addMaterial()">
                                            Tambah
                                        </button>
                                    </div>
                                    @if(old('materials'))
                                        @foreach(old('materials') as $index => $material)
                                            @if($index > 0)
                                            <div class="flex items-center space-x-2 material-item">
                                                <input type="text" 
                                                    name="materials[]" 
                                                    class="flex-1 px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                                    placeholder="Materi workshop"
                                                    value="{{ $material }}">
                                                <button type="button" 
                                                        class="bg-red-500 hover:bg-red-600 text-white p-3 rounded-lg"
                                                        onclick="removeMaterial(this)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>

                            <!-- Upload Sampul Workshop -->
                            <div>
                                <label for="cover_image" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Upload Sampul Workshop
                                </label>
                                <div class="border-2 border-dashed border-yellow-400 rounded-lg p-6  ">
                                    <input type="file" 
                                        id="cover_image" 
                                        name="cover_image" 
                                        class="hidden" 
                                        accept="image/*"
                                        onchange="handleFileSelect(this)">
                                    <label for="cover_image" class="cursor-pointer block text-center">
                                        <div class="text-gray-600">
                                            <span class="bg-gray-200 px-3 py-1 rounded text-sm">Choose file</span>
                                            <span class="ml-2 text-sm" id="fileName">No file chosen</span>
                                        </div>
                                    </label>
                                </div>
                                @error('cover_image')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                        <button type="button" 
                                onclick="window.history.back()" 
                                class="px-8 py-3 bg-gray-400 hover:bg-gray-500 text-white rounded-lg font-medium">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                            Buat Workshop
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function addMaterial() {
    const container = document.getElementById('materiContainer');
    const div = document.createElement('div');
    div.className = 'flex items-center space-x-2 material-item';
    div.innerHTML = `
        <input type="text" 
               name="materials[]" 
               class="flex-1 px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent bg-yellow-50" 
               placeholder="Materi workshop">
        <button type="button" 
                class="bg-red-500 hover:bg-red-600 text-white p-3 rounded-lg"
                onclick="removeMaterial(this)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    `;
    container.appendChild(div);
}

function removeMaterial(button) {
    button.parentElement.remove();
}

function handleFileSelect(input) {
    const fileName = document.getElementById('fileName');
    if (input.files.length > 0) {
        fileName.textContent = input.files[0].name;
    } else {
        fileName.textContent = 'No file chosen';
    }
}
</script>
@endsection