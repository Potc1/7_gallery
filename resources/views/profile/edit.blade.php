@extends('layouts.app')

@section('title', 'Редактирование профиля')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Редактирование профиля</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Настройте вашу публичную страницу и аккаунт</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <p class="text-green-700 dark:text-green-400">{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Avatar Section -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-user-circle text-indigo-500"></i> Аватар
                </h2>
                
                <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                    <div class="relative">
                        @if ($user->page && ($user->page->info['avatar'] ?? false))
                            <img src="{{ asset('storage/' . $user->page->info['avatar']) }}" 
                                 alt="Текущий аватар" 
                                 id="avatar-preview"
                                 class="h-32 w-32 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700">
                        @else
                            <div id="avatar-preview" class="h-32 w-32 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center border-4 border-gray-200 dark:border-gray-700">
                                <span class="text-4xl font-serif text-white">{{ Str::ucfirst($user->name[0]) }}</span>
                            </div>
                        @endif
                        
                        @if ($user->page && ($user->page->info['avatar'] ?? false))
                            <button type="button" 
                                    onclick="removeAvatar()" 
                                    class="absolute -bottom-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 transition-colors shadow-lg"
                                    title="Удалить аватар">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        @endif
                    </div>
                    
                    <div class="flex-1">
                        <label for="avatar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Загрузить новый аватар
                        </label>
                        <input type="file" 
                               name="avatar" 
                               id="avatar" 
                               accept="image/*"
                               onchange="previewAvatar(this)"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900/30 dark:file:text-indigo-300">
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Рекомендуемый размер: 400x400px. Максимум: 2МБ. Форматы: JPG, PNG, WebP.
                        </p>
                        @error('avatar')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Account Info Section -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-user text-indigo-500"></i> Данные аккаунта
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Имя <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" required
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">@</span>
                            <input type="text" name="username" id="username" required
                                   value="{{ old('username', $user->username) }}"
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                   pattern="[a-zA-Z0-9_-]+"
                                   title="Только латинские буквы, цифры, _ и -">
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Только латинские буквы, цифры, _ и -</p>
                        @error('username')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" required
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Новый пароль (оставьте пустым, чтобы не менять)</label>
                        <input type="password" name="password" id="password"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Подтверждение пароля</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Profile Info Section -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-info-circle text-indigo-500"></i> Публичный профиль
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label for="slogan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Слоган / Короткое описание</label>
                        <input type="text" name="slogan" id="slogan" maxlength="255"
                               value="{{ old('slogan', $user->page->info['slogan'] ?? '') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Отображается под именем на вашей странице</p>
                    </div>

                    <div>
                        <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">О себе / Биография</label>
                        <textarea name="bio" id="bio" rows="5" maxlength="2000"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none">{{ old('bio', $user->page->info['bio'] ?? '') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Максимум 2000 символов. Поддерживается Markdown.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Локация</label>
                            <input type="text" name="location" id="location" maxlength="255"
                                   value="{{ old('location', $user->page->info['location'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                   placeholder="Например: Москва, Россия">
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Веб-сайт</label>
                            <input type="url" name="website" id="website" maxlength="255"
                                   value="{{ old('website', $user->page->info['website'] ?? '') }}"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                   placeholder="https://example.com">
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Социальные сети</label>
                        <div class="space-y-3" id="social-links">
                            @php
                                $social = $user->page->info['social'] ?? [];
                                $platforms = ['instagram', 'twitter', 'facebook', 'linkedin', 'github', 'behance', 'dribbble', 'youtube', 'telegram'];
                                $hasSocial = !empty($social);
                            @endphp
                            
                            @foreach ($platforms as $platform)
                                <div class="flex items-center gap-3">
                                    <label for="social_{{ $platform }}" class="w-24 text-sm text-gray-600 dark:text-gray-400 text-right capitalize">{{ $platform }}</label>
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">@</span>
                                        <input type="text" 
                                               name="social[{{ $platform }}]" 
                                               id="social_{{ $platform }}" 
                                               maxlength="255"
                                               value="{{ old('social.' . $platform, $social[$platform] ?? '') }}"
                                               class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                               placeholder="username">
                                    </div>
                                </div>
                            @endforeach
                            
                            @if (!$hasSocial)
                                <p class="text-xs text-gray-500 dark:text-gray-400">Заполните только нужные поля. Вводите только имя пользователя (без @).</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-4 pt-4">
                <a href="{{ url()->previous() }}" 
                   class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Отмена
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Сохранить изменения
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function previewAvatar(input) {
        const preview = document.getElementById('avatar-preview');
        const file = input.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    // Replace div with img
                    const img = document.createElement('img');
                    img.id = 'avatar-preview';
                    img.src = e.target.result;
                    img.alt = 'Предпросмотр аватара';
                    img.className = 'h-32 w-32 rounded-full object-cover border-4 border-gray-200 dark:border-gray-700';
                    preview.parentNode.replaceChild(img, preview);
                }
                
                // Show remove button
                let removeBtn = document.querySelector('[onclick="removeAvatar()"]');
                if (!removeBtn) {
                    removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.onclick = removeAvatar;
                    removeBtn.className = 'absolute -bottom-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full p-2 transition-colors shadow-lg';
                    removeBtn.title = 'Удалить аватар';
                    removeBtn.innerHTML = '<i class="fas fa-trash text-sm"></i>';
                    preview.parentNode.appendChild(removeBtn);
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function removeAvatar() {
        if (confirm('Удалить текущий аватар?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('profile.avatar.remove') }}';
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            
            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            
            form.appendChild(csrf);
            form.appendChild(method);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endpush