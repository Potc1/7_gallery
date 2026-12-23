<x-admin-layout title="Дашборд">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Users -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего пользователей</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_users'] }}</p>
                    <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>{{ $stats['active_users'] }} активных
                    </p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <i class="fas fa-users text-2xl text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
        </div>

        <!-- Total Pictures -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего изображений</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_pictures'] }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Публичных: {{ $stats['public_pictures'] }} | Приватных: {{ $stats['private_pictures'] }}
                    </p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <i class="fas fa-images text-2xl text-green-600 dark:text-green-400"></i>
                </div>
            </div>
        </div>

        <!-- Total Pages -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Всего страниц</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['total_pages'] }}</p>
                    <p class="text-sm text-green-600 dark:text-green-400 mt-1">
                        <i class="fas fa-eye mr-1"></i>{{ $stats['visible_pages'] }} видимых
                    </p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                    <i class="fas fa-file-alt text-2xl text-purple-600 dark:text-purple-400"></i>
                </div>
            </div>
        </div>

        <!-- Roles Distribution -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Роли пользователей</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">
                        {{ $stats['admins'] }} админов, {{ $stats['editors'] }} редакторов
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Остальные: {{ $stats['total_users'] - $stats['admins'] - $stats['editors'] }} обычных
                    </p>
                </div>
                <div class="w-14 h-14 rounded-xl bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                    <i class="fas fa-user-shield text-2xl text-yellow-600 dark:text-yellow-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Недавние пользователи</h2>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    Все <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($recentUsers as $user)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff" 
                                 alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                            <div class="ml-3">
                                <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">@{{ $user->username }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                @if($user->properties?->role === 'admin') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                @elseif($user->properties?->role === 'editor') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif">
                                {{ $user->properties?->role ?? 'user' }}
                            </span>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ $user->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Pictures -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Недавние изображения</h2>
                <a href="{{ route('admin.pictures.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                    Все <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($recentPictures as $picture)
                    <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <div class="flex items-center">
                            <img src="{{ asset('storage/' . $picture->picture_path) }}" 
                                 alt="{{ $picture->title }}" class="w-10 h-10 rounded-lg object-cover">
                            <div class="ml-3">
                                <p class="font-medium text-gray-900 dark:text-white truncate max-w-xs">{{ $picture->title }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">by {{ $picture->user->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                @if($picture->visibility === 'public') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                {{ $picture->visibility === 'public' ? 'Публично' : 'Приватно' }}
                            </span>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ $picture->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Быстрые действия</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.create') }}" 
               class="p-4 bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition-colors text-center">
                <i class="fas fa-user-plus text-2xl text-indigo-600 dark:text-indigo-400 mb-2 block"></i>
                <span class="font-medium text-indigo-800 dark:text-indigo-200">Добавить пользователя</span>
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="p-4 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors text-center">
                <i class="fas fa-users text-2xl text-blue-600 dark:text-blue-400 mb-2 block"></i>
                <span class="font-medium text-blue-800 dark:text-blue-200">Управление пользователями</span>
            </a>
            <a href="{{ route('admin.pictures.index') }}" 
               class="p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/50 transition-colors text-center">
                <i class="fas fa-images text-2xl text-green-600 dark:text-green-400 mb-2 block"></i>
                <span class="font-medium text-green-800 dark:text-green-200">Модерация изображений</span>
            </a>
            <a href="{{ route('admin.pages.index') }}" 
               class="p-4 bg-purple-50 dark:bg-purple-900/30 border border-purple-200 dark:border-purple-800 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/50 transition-colors text-center">
                <i class="fas fa-file-alt text-2xl text-purple-600 dark:text-purple-400 mb-2 block"></i>
                <span class="font-medium text-purple-800 dark:text-purple-200">Управление страницами</span>
            </a>
        </div>
    </div>
</x-admin-layout>
