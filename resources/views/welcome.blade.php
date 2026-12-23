@extends('layouts.app')

@section('title', 'Полотно — Избранное')

@section('content')
    <div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full">
        <!-- Introduction -->
        <section class="flex flex-col lg:flex-row items-start justify-between gap-6 w-full ">
            <div class="flex flex-col gap-[12px]">
                <span class="text-[10px] text-[#75786f] tracking-wider uppercase">Коллекция № 01</span>
                <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Избранное</h1>
            </div>
            <div class="flex flex-col gap-[12px] max-w-[322px]">
                <div class="text-[13px] text-[#adada5] leading-[1.65]">
                    <p>Свет, тишина и повседневность.</p>
                    <p>Выбор редакции — лучшие работы недели.</p>
                </div>
                <span class="text-[11px] text-[#75786f]">{{ $featuredPictures->count() }} произведений</span>
            </div>
        </section>

        <!-- Gallery Grid -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[20px] w-full">
            @foreach ($featuredPictures->chunk(2) as $columnIndex => $columnPictures)
                <div class="flex flex-col gap-[20px]">
                    @foreach ($columnPictures as $index => $picture)
                        <div class="painting-card relative h-[{{ $index == 0 ? '401px' : '263px' }}] rounded-[4px] overflow-hidden group cursor-pointer"
                             data-picture-id="{{ $picture->picture_preset_id }}"
                             wire:click="openPictureModal({{ $picture->picture_preset_id }})">
                            <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="painting-overlay absolute inset-0 bg-gradient-to-b from-transparent from-45% to-black/70 opacity-0 transition-opacity duration-300 flex flex-col justify-end p-5">
                                <p class="serif text-[20px] text-white mb-1">{{ $picture->title }}</p>
                                <div class="flex items-center justify-between text-[11px] text-white/90">
                                    <span>{{ $picture->user->name }} · {{ $picture->created_at->year }}</span>
                                    <img src="{{ asset('storage/assets/images/arrow.svg') }}" alt="link" class="w-4 h-4">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </section>
    </div>
@endsection
