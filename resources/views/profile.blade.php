@extends('layouts.app')

@section('title', 'Полотно — {{ $author->name }}')

@section('content')
    <div class="author flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full">
        <section class="author__profile flex flex-col lg:flex-row items-start justify-between gap-6 w-full">
            <div class="author-profile__container flex flex-col lg:flex-row items-start justify-start gap-6 w-full">
                <div class="relative h-[100px] w-[100px] rounded-[100px] overflow-hidden group cursor-pointer">
                    @if ($author->page && ($author->page->info['avatar'] ?? false))
                        <img src="{{ asset($author->page->info['avatar']) }}" alt="{{ $author->name }}" class="absolute inset-0 w-full h-full object-cover">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-[#353731] to-[#191A18] flex items-center justify-center">
                            <span class="serif text-[32px] text-[#adada5]">{{ Str::ucfirst($author->name[0]) }}</span>
                        </div>
                    @endif
                </div>
                <div class="flex flex-col gap-[12px]">
                    <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">{{ $author->name }}</h1>
                    <span class="text-[10px] text-[#75786f] tracking-wider uppercase">
                        {{ $author->page->info['slogan'] ?? $author->page->info['description'] ?? 'Художник нашей галереи' }}
                    </span>
                </div>
            </div>
            <div class="flex flex-row self-end items-end gap-[12px] max-w-[322px] h-[full]">
                <span class="text-[11px] text-[#75786f]">{{ $pictures->count() }} Произведений</span>
                @if ($author->page)
                    <a href="{{ route('gallery', ['author' => $author->id]) }}" class="text-[11px] text-[#adada5] hover:text-white transition-colors">
                        Все работы
                    </a>
                @endif
            </div>
        </section>

        @if ($author->page && $author->page->info)
        <section class="author__info border border-[#353731] rounded-sm p-6 bg-[#191A18]">
            <h2 class="serif text-[20px] mb-4">О художнике</h2>
            <div class="prose prose-invert max-w-none text-[13px] text-[#adada5] leading-relaxed">
                @if ($author->page->info['description'] ?? false) 
                <p>{{ $author->page->info['description'] }}</p>
                @endif
                @if ($author->page->info['location'] ?? false)
                    <p class="mt-2"><strong>Локация:</strong> {{ $author->page->info['location'] }}</p>
                @endif
                @if ($author->page->info['website'] ?? false)
                    <p class="mt-2"><strong>Сайт:</strong> <a href="{{ $author->page->info['website'] }}" target="_blank" class="text-white hover:underline">{{ $author->page->info['website'] }}</a></p>
                @endif
                @if ($author->page->info['social'] ?? false)
                    <div class="mt-2 flex gap-4">
                        @foreach ($author->page->info['social'] as $platform => $handle)
                            <a href="https://{{ $platform }}.com/{{ ltrim($handle, '@') }}" target="_blank" class="text-[#adada5] hover:text-white transition-colors">
                                {{ Str::ucfirst($platform) }}: {{ $handle }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        <section class="author-content__work grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[40px] w-full">
            @forelse ($pictures as $picture)
                <div class="painting-card relative h-[400px] rounded-[4px] overflow-hidden group cursor-pointer" 
                     data-picture-id="{{ $picture->picture_preset_id }}">
                    <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="painting-overlay absolute inset-0 bg-gradient-to-b from-transparent from-45% to-black/70 opacity-0 transition-opacity duration-300 flex flex-col justify-end p-5">
                        <p class="painting-card__name serif text-[20px] text-white mb-1">{{ $picture->title }}</p>
                        <div class="link-container flex items-center justify-between text-[11px] text-white/90">
                            <a href="#" class="link-container__link flex w-[100%] items-center justify-between text-[11px] text-white/90">
                                <span class="link-container__text">{{ $author->name }} · {{ $picture->created_at->year }}</span>
                                <img src="{{ asset('storage/assets/images/arrow.svg') }}" alt="link" class="w-4 h-4">
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-[#adada5] py-12">
                    У этого автора пока нет опубликованных работ
                </div>
            @endforelse
        </section>
    </div>
@endsection
