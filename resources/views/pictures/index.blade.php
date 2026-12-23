@extends('layouts.app')

@section('title', 'Полотно — Мои работы')

@section('content')
    <div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full">
        <section class="flex flex-col lg:flex-row items-end justify-between gap-6 w-full">
            <div class="flex flex-col gap-[12px]">
                <span class="text-[10px] text-[#75786f] tracking-wider uppercase">Личный кабинет</span>
                <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Мои работы</h1>
            </div>
            <a href="{{ route('pictures.create') }}" 
               class="px-4 py-2 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors self-end">
                Загрузить новую работу
            </a>
        </section>

        @if (session('success'))
            <div class="bg-green-900/30 border border-green-700 text-green-300 px-4 py-3 rounded-[4px] text-[13px]">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[30px] w-full">
            @forelse ($pictures as $picture)
                <div class="painting-card relative h-[400px] rounded-[4px] overflow-hidden group">
                    <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="painting-overlay absolute inset-0 bg-gradient-to-b from-transparent from-45% to-black/70 opacity-0 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <p class="serif text-[20px] text-white mb-1">{{ $picture->title }}</p>
                        <div class="flex items-center justify-between text-[11px] text-white/90">
                            <span class="flex items-center gap-2">
                                @if ($picture->visibility === 'public')
                                    <span class="px-2 py-0.5 bg-green-900/50 text-green-300 text-[10px] rounded">Публично</span>
                                @else
                                    <span class="px-2 py-0.5 bg-yellow-900/50 text-yellow-300 text-[10px] rounded">Приватно</span>
                                @endif
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('pictures.edit', $picture) }}" class="text-white/90 hover:text-white transition-colors text-[11px]">Редактировать</a>
                                <form action="{{ route('pictures.destroy', $picture) }}" method="POST" class="inline" onsubmit="return confirm('Удалить эту работу?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors text-[11px] bg-transparent border-none cursor-pointer">Удалить</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-[#adada5] py-12">
                    <p class="serif text-[24px] mb-4">У вас пока нет работ</p>
                    <a href="{{ route('pictures.create') }}" class="px-4 py-2 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors inline-block">
                        Загрузить первую работу
                    </a>
                </div>
            @endforelse
        </section>

        <!-- Pagination -->
        @if ($pictures->hasPages())
        <div class="flex justify-center gap-2 mt-8">
            {{ $pictures->links('pagination::dark-tailwind') }}
        </div>
        @endif
    </div>
@endsection