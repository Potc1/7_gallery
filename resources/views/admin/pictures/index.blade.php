<x-admin-layout title="Управление изображениями">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Все изображения</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Модерация и управление всеми изображениями на сайте</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 mb-6">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label for="search" class="sr-only">Поиск</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" id="search" 
                           value="{{ request('search') }}" 
                           placeholder="Поиск по заголовку, описанию, автору..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>
            
            <select name="visibility" class="w-full sm:w-40 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Все видимости</option>
                <option value="public" {{ request('visibility') === 'public' ? 'selected' : '' }}>Публичные</option>
                <option value="private" {{ request('visibility') === 'private' ? 'selected' : '' }}>Приватные</option>
            </select>
            
            <select name="user_id" class="w-full sm:w-48 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <option value="">Все авторы</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} (@{{ $user->username }})
                    </option>
                @endforeach
            </select>
            
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors whitespace-nowrap">
                <i class="fas fa-filter mr-2"></i>Фильтр
            </button>
            
            @if(request()->hasAny(['search', 'visibility', 'user_id']))
                <a href="{{ route('admin.pictures.index') }}" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors whitespace-nowrap">
                    <i class="fas fa-times mr-2"></i>Сброс
                </a>
            @endif
        </form>
    </div>

    <!-- Pictures Grid -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        @if($pictures->isEmpty())
            <div class="p-12 text-center">
                <i class="fas fa-images text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Изображений не найдено</h3>
                <p class="text-gray-500 dark:text-gray-400">Попробуйте изменить параметры фильтра</p>
            </div>
        @else
            <div class="p-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                    @foreach($pictures as $picture)
                        <div class="group relative bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden aspect-square">
                            <a href="{{ route('admin.pictures.show', $picture) }}">
                                <img src="{{ asset('storage/' . $picture->picture_path) }}" 
                                     alt="{{ $picture->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                            </a>
                            
                            <!-- Overlay with actions -->
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.pictures.show', $picture) }}" 
                                       class="p-2 bg-white/90 dark:bg-gray-800/90 rounded-lg hover:bg-white dark:hover:bg-gray-700 transition-colors"
                                       title="Просмотр">
                                        <i class="fas fa-eye text-gray-700 dark:text-gray-300"></i>
                                    </a>
                                    <form action="{{ route('admin.pictures.destroy', $picture) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Удалить это изображение?')"
                                                class="p-2 bg-white/90 dark:bg-gray-800/90 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors"
                                                title="Удалить">
                                            <i class="fas fa-trash text-gray-700 dark:text-gray-300"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Visibility badge -->
                            <div class="absolute top-2 left-2">
                                <span class="px-2 py-1 text-xs font-medium rounded
                                    @if($picture->visibility === 'public') bg-green-600 text-white
                                    @else bg-yellow-600 text-white @endif">
                                    {{ $picture->visibility === 'public' ? 'Public' : 'Private' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $pictures->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
