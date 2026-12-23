@extends('layouts.app')

@section('title', 'Полотно — Редактирование: {{ $picture->title }}')

@section('content')
    <div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full max-w-3xl mx-auto">
        <section class="flex flex-col gap-[12px]">
            <span class="text-[10px] text-[#75786f] tracking-wider uppercase">Личный кабинет</span>
            <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Редактировать работу</h1>
        </section>

        @if ($errors->any())
            <div class="bg-red-900/30 border border-red-700 text-red-300 px-4 py-3 rounded-[4px] text-[13px]">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pictures.update', $picture) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
            @csrf
            @method('PUT')

            <!-- Current Image -->
            <div>
                <label class="block text-[13px] text-[#adada5] mb-2">Текущее изображение</label>
                <div class="relative h-[300px] rounded-[4px] overflow-hidden">
                    <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="absolute inset-0 w-full h-full object-cover">
                </div>
                <p class="mt-1 text-[11px] text-[#75786f]">Оставьте пустым, чтобы сохранить текущее изображение</p>
            </div>

            <!-- New Image Upload -->
            <div>
                <label for="image" class="block text-[13px] text-[#adada5] mb-2">Новое изображение</label>
                <div class="relative">
                    <input type="file" name="image" id="image" accept="image/*"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           onchange="previewImage(this)">
                    <div id="drop-zone" class="border-2 border-dashed border-[#353731] rounded-[4px] p-8 text-center hover:border-[#f2f0ea] transition-colors cursor-pointer">
                        <svg class="mx-auto h-12 w-12 text-[#75786f]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        <p class="mt-2 text-[13px] text-[#adada5]">Перетащите файл сюда или нажмите для выбора</p>
                        <p class="text-[11px] text-[#75786f] mt-1">PNG, JPG, WEBP до 10 МБ</p>
                    </div>
                    <div id="preview-container" class="hidden mt-4 relative h-[300px] rounded-[4px] overflow-hidden">
                        <img id="preview-image" src="#" alt="Предпросмотр" class="absolute inset-0 w-full h-full object-cover">
                        <button type="button" onclick="removeImage()" class="absolute top-2 right-2 w-8 h-8 bg-black/50 text-white rounded-full hover:bg-black/70 transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                @error('image')
                    <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title -->
            <div>
                <label for="title" class="block text-[13px] text-[#adada5] mb-2">Название <span class="text-red-400">*</span></label>
                <input type="text" name="title" id="title" required
                       value="{{ old('title', $picture->title) }}"
                       class="w-full px-4 py-3 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-white focus:outline-none transition-colors"
                       placeholder="Название работы">
                @error('title')
                    <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-[13px] text-[#adada5] mb-2">Описание</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-4 py-3 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-white focus:outline-none transition-colors resize-none"
                          placeholder="Описание работы (необязательно)">{{ old('description', $picture->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Visibility -->
            <div>
                <label class="block text-[13px] text-[#adada5] mb-2">Видимость <span class="text-red-400">*</span></label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="visibility" value="public" {{ old('visibility', $picture->visibility) === 'public' ? 'checked' : '' }} required
                               class="w-4 h-4 text-[#f2f0ea] border-[#353731] bg-[#191A18] focus:ring-2 focus:ring-[#f2f0ea]">
                        <span class="text-[13px] text-white">Публично</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="visibility" value="private" {{ old('visibility', $picture->visibility) === 'private' ? 'checked' : '' }}
                               class="w-4 h-4 text-[#f2f0ea] border-[#353731] bg-[#191A18] focus:ring-2 focus:ring-[#f2f0ea]">
                        <span class="text-[13px] text-white">Приватно</span>
                    </label>
                </div>
                <p class="mt-1 text-[11px] text-[#75786f]">Публичные работы видны в галерее всем посетителям</p>
                @error('visibility')
                    <p class="mt-1 text-[11px] text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4 pt-4">
                <a href="{{ route('pictures.index') }}" class="px-6 py-3 text-[13px] text-[#adada5] border border-[#353731] rounded-[4px] hover:border-white hover:text-white transition-colors text-center">
                    Отмена
                </a>
                <button type="submit" class="px-6 py-3 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors flex-1">
                    Сохранить изменения
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        const file = input.files[0];
        const dropZone = document.getElementById('drop-zone');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                dropZone.classList.add('hidden');
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        const input = document.getElementById('image');
        const dropZone = document.getElementById('drop-zone');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        input.value = '';
        previewImage.src = '#';
        dropZone.classList.remove('hidden');
        previewContainer.classList.add('hidden');
    }

    // Drag and drop
    const dropZone = document.getElementById('drop-zone');
    const input = document.getElementById('image');

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-white');
    });

    dropZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-white');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-white');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            previewImage(input);
        }
    });

    dropZone.addEventListener('click', () => input.click());
</script>
@endpush