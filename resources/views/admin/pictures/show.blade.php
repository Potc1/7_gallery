<x-admin-layout title="Изображение: {{ $picture->title }}">
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $picture->title }}</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">
                    Автор: <a href="{{ route('admin.users.show', $picture->user) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">{{ $picture->user->name }}</a>
                </p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.pictures.index') }}" 
                   class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Назад
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Image Preview -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <img src="{{ asset('storage/' . $picture->picture_path) }}" 
                         alt="{{ $picture->title }}" 
                         class="w-full h-auto">
                </div>
                
                <!-- Description -->
                @if($picture->description)
                    <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Описание</h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $picture->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Info Panel -->
            <div class="space-y-6">
                <!-- Basic Info -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Информация</h3>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">ID</dt>
                            <dd class="text-gray-900 dark:text-white font-mono">{{ $picture->picture_preset_id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Автор</dt>
                            <dd class="text-gray-900 dark:text-white">
                                <a href="{{ route('admin.users.show', $picture->user) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                    {{ $picture->user->name }} (@{{ $picture->user->username }})
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Видимость</dt>
                            <dd>
                                <span class="inline-flex px-2 py-1 text-sm font-medium rounded-full
                                    @if($picture->visibility === 'public') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                    @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                    {{ $picture->visibility === 'public' ? 'Публично' : 'Приватно' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Создано</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $picture->created_at->format('d.m.Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Обновлено</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $picture->updated_at->format('d.m.Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Страниц</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $picture->pages_count }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Действия</h3>
                    <div class="space-y-3">
                        <form action="{{ route('admin.pictures.destroy', $picture) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Вы уверены, что хотите удалить это изображение? Это действие необратимо.')"
                                    class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center">
                                <i class="fas fa-trash mr-2"></i>Удалить изображение
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Edit Form -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Редактировать</h3>
                    <form action="{{ route('admin.pictures.update', $picture) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Заголовок <span class="text-red-500">*</span></label>
                            <input type="text" name="title" id="title" required
                                   value="{{ old('title', $picture->title) }}"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Описание</label>
                            <textarea name="description" id="description" rows="3"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('description', $picture->description) }}</textarea>
                        </div>
                        
                        <div>
                            <label for="visibility" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Видимость <span class="text-red-500">*</span></label>
                            <select name="visibility" id="visibility" required
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                                <option value="public" {{ old('visibility', $picture->visibility) === 'public' ? 'selected' : '' }}>Публично</option>
                                <option value="private" {{ old('visibility', $picture->visibility) === 'private' ? 'selected' : '' }}>Приватно</option>
                            </select>
                        </div>
                        
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>Сохранить изменения
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Associated Pages -->
        @if($picture->pages->count() > 0)
            <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Связанные страницы</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($picture->pages as $page)
                        <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($page->user->name) }}&background=6366f1&color=fff" 
                                     alt="{{ $page->user->name }}" class="w-8 h-8 rounded-full">
                                <div class="ml-3">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $page->user->name }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">@{{ $page->user->username }} • Страница ID: {{ $page->page_id }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.pages.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                Управление
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
