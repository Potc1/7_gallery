<x-admin-layout title="Пользователь: {{ $user->name }}">
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">@{{ $user->username }} • {{ $user->email }}</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    <i class="fas fa-edit mr-2"></i>Редактировать
                </a>
                @if($user->id !== Auth::id())
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Вы уверены, что хотите удалить этого пользователя?')"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Удалить
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Profile Info -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 text-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128&background=6366f1&color=fff" 
                         alt="{{ $user->name }}" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $user->name }}</h3>
                    <p class="text-gray-500 dark:text-gray-400">@{{ $user->username }}</p>
                    
                    <div class="mt-4 space-y-2">
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full
                            @if($user->properties?->role === 'admin') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                            @elseif($user->properties?->role === 'editor') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                            @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                            {{ ucfirst($user->properties?->role ?? 'user') }}
                        </span>
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full
                            @if($user->properties?->status === 'active') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                            @else bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif">
                            {{ $user->properties?->status === 'active' ? 'Активен' : 'Неактивен' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3">Контакты</h4>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">ID</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $user->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Зарегистрирован</dt>
                            <dd class="text-gray-900 dark:text-white">{{ $user->created_at->format('d.m.Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Последний вход</dt>
                            <dd class="text-gray-900 dark:text-white">
                                {{ $user->last_login_at ? $user->last_login_at->format('d.m.Y H:i') : 'Никогда' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h4 class="font-medium text-gray-900 dark:text-white mb-3">Статистика</h4>
                    <dl class="grid grid-cols-2 gap-3">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Фотографий</dt>
                            <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->pictures_count }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Страниц</dt>
                            <dd class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->accessible_pages_count }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Публичных фото</dt>
                            <dd class="text-2xl font-bold text-green-600 dark:text-green-400">
                                {{ $user->pictures()->public()->count() }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Приватных фото</dt>
                            <dd class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                                {{ $user->pictures()->private()->count() }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- User's Pictures -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Фотографии пользователя</h2>
                <a href="{{ route('admin.pictures.index', ['user_id' => $user->id]) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    Все <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700 p-4">
                @if($user->pictures->isEmpty())
                    <p class="text-center text-gray-500 dark:text-gray-400 py-8">У пользователя нет фотографий</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($user->pictures->take(10) as $picture)
                            <a href="{{ route('admin.pictures.show', $picture) }}" class="group">
                                <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 relative">
                                    <img src="{{ asset('storage/' . $picture->picture_path) }}" 
                                         alt="{{ $picture->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <i class="fas fa-search-plus text-white text-xl"></i>
                                    </div>
                                    @if($picture->visibility === 'private')
                                        <span class="absolute top-2 right-2 px-2 py-1 text-xs bg-yellow-600 text-white rounded">Приватно</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm font-medium text-gray-900 dark:text-white truncate">{{ $picture->title }}</p>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>
