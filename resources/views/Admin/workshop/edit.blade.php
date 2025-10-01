@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Page Title -->
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-gray-900">Edit Workshop</h1>
            <div class="mt-2 h-1 w-24 bg-yellow-500 mx-auto rounded"></div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
            <form action="{{ route('workshop.update', $workshop['id']) }}" method="POST" enctype="multipart/form-data" id="editWorkshopForm">
                @csrf
                @method('PUT')
                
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
                                   value="{{ old('title', $workshop['title'] ?? 'Pengenalan Generative AI') }}"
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
                                      required>{{ old('description', $workshop['description'] ?? 'Workshop ini dirancang untuk memberikan pemahaman dasar mengenai Generative AI, termasuk konsep, teknologi di baliknya, serta aplikasinya dalam berbagai bidang. Peserta akan mendapatkan teori sekaligus praktik untuk mengembangkan ide kreatif menggunakan AI.') }}</textarea>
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
                                   value="{{ old('speaker', $workshop['speaker'] ?? 'Hasdi Putra, M.T - Dosen Sistem Informasi Universitas Andalas') }}">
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
                                   value="{{ old('location', $workshop['location'] ?? 'Lantai 5 Aula Perpustakaan UNAND') }}"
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
                                       value="{{ old('max_participants', $workshop['max_participants'] ?? 80) }}"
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
                                       value="{{ old('date', isset($workshop['date']) ? \Carbon\Carbon::parse($workshop['date'])->format('Y-m-d') : '2025-09-20') }}"
                                       required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                     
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
                                <input type="text" 
                                       id="time" 
                                       name="time" 
                                       class="w-full px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent"
                                       value="{{ old('time', $workshop['time'] ?? '09.00 - 12.00') }}"
                                       placeholder="09.00 - 12.00"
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
                                @php
                                    $materials = old('materials', $workshop['materials'] ?? [
                                        'Konsep Dasar Generative AI',
                                        'Jenis AI', 
                                        'Pemanfaatan AI'
                                    ]);
                                @endphp
                                
                                @foreach($materials as $index => $material)
                                <div class="flex items-center space-x-2 {{ $index > 0 ? 'material-item' : '' }}">
                                    <input type="text" 
                                           name="materials[]" 
                                           class="flex-1 px-4 py-3 border border-yellow-400 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-transparent" 
                                           value="{{ $material }}"
                                           placeholder="{{ $index == 0 ? 'Contoh: Konsep Dasar Generative AI' : 'Materi workshop' }}">
                                    @if($index == 0)
                                        <button type="button" 
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-3 rounded-lg font-medium"
                                                onclick="addMaterial()">
                                            Tambah
                                        </button>
                                    @else
                                        <button type="button" 
                                                class="bg-red-500 hover:bg-red-600 text-white p-3 rounded-lg"
                                                onclick="removeMaterial(this)">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Upload Sampul Workshop -->
                        <div>
                            <label for="cover_image" class="block text-sm font-semibold text-gray-700 mb-2">
                                Upload Sampul Workshop
                            </label>
                            <div class="border-2 border-dashed border-yellow-400 rounded-lg p-6">
                                <!-- Current Image Preview -->
                                @if(isset($workshop['cover_image']) && $workshop['cover_image'])
                                <div class="mb-4" id="currentImagePreview">
                                    <p class="text-sm text-gray-600 mb-2">Gambar saat ini:</p>
                                    <div class="relative inline-block">
                                        <img src="{{ $workshop['cover_image'] }}" alt="Current workshop image" class="w-24 h-16 object-cover rounded border">
                                        <button type="button" 
                                                onclick="removeCurrentImage()" 
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600">
                                            ×
                                        </button>
                                    </div>
                                </div>
                                @else
                                <!-- Default Preview with AI Theme -->
                                <div class="mb-4" id="defaultImagePreview">
                                    <p class="text-sm text-gray-600 mb-2">Preview:</p>
                                    <div class="w-24 h-16 bg-gradient-to-br from-purple-900 via-purple-800 to-blue-900 rounded flex items-center justify-center">
                                        <span class="text-white text-xs font-medium">AI</span>
                                    </div>
                                </div>
                                @endif
                                
                                <input type="file" 
                                       id="cover_image" 
                                       name="cover_image" 
                                       class="hidden" 
                                       accept="image/*"
                                       onchange="handleFileSelect(this)">
                                <label for="cover_image" class="cursor-pointer block text-center">
                                    <div class="text-gray-600">
                                        <span class="bg-gray-200 px-3 py-1 rounded text-sm">Choose file</span>
                                        <span class="ml-2 text-sm" id="fileName">{{ isset($workshop['cover_image']) && $workshop['cover_image'] ? 'Current image selected' : 'No file chosen' }}</span>
                                    </div>
                                </label>
                                
                                <!-- Hidden input untuk mark image removal -->
                                <input type="hidden" name="remove_image" id="removeImageFlag" value="0">
                            </div>
                            @error('cover_image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('workshop.detail') }}"
                            class="px-8 py-3 bg-gray-400 hover:bg-gray-500 text-white rounded-lg font-medium">
                        Batal
                    </a>
                    <a href="{{ route('workshop.detail') }}"  
                            class="px-8 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium">
                        Konfirmasi
                    </a>
                </div>
            </form>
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
        
        // Hide current/default image preview when new file selected
        const currentPreview = document.getElementById('currentImagePreview');
        const defaultPreview = document.getElementById('defaultImagePreview');
        if (currentPreview) currentPreview.style.display = 'none';
        if (defaultPreview) defaultPreview.style.display = 'none';
    } else {
        fileName.textContent = 'No file chosen';
        
        // Show previews again if no file selected
        const currentPreview = document.getElementById('currentImagePreview');
        const defaultPreview = document.getElementById('defaultImagePreview');
        if (currentPreview) currentPreview.style.display = 'block';
        if (defaultPreview) defaultPreview.style.display = 'block';
    }
}

function removeCurrentImage() {
    document.getElementById('removeImageFlag').value = '1';
    document.getElementById('currentImagePreview').style.display = 'none';
    document.getElementById('fileName').textContent = 'Current image will be removed';
}

// Form validation
document.getElementById('editWorkshopForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const description = document.getElementById('description').value.trim();
    const location = document.getElementById('location').value.trim();
    const date = document.getElementById('date').value;
    const maxParticipants = document.getElementById('max_participants').value;
    
    if (!title || !description || !location || !date || !maxParticipants) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi.');
        return false;
    }
    
    if (parseInt(maxParticipants) < 1) {
        e.preventDefault();
        alert('Kuota peserta minimal 1 orang.');
        return false;
    }
    
    // Check if date is not in the past
    const selectedDate = new Date(date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        e.preventDefault();
        alert('Tanggal workshop tidak boleh di masa lalu.');
        return false;
    }
    
    return true;
});
</script>

@endsection