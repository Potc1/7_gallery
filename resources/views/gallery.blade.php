@extends('layouts.app')

@section('title', 'Полотно — Галерея')

@section('content')
    <div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full">
        <section class="flex flex-col lg:flex-row items-end justify-between gap-6 w-full">
            <div class="flex flex-col gap-[12px]">
                <span class="text-[10px] text-[#75786f] tracking-wider uppercase">
                    Общий архив
                </span>
                <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">
                    Галерея
                </h1>
            </div>

            <div class="flex flex-col gap-[12px] max-w-[322px]">
                <div class="text-[13px] text-[#adada5] leading-[1.65]">
                    <p>Все произведения, собранные в нашем цифровом пространстве.</p>
                    <p>Исследуйте разнообразие взглядов и техник.</p>
                </div>

                <span class="text-[11px] text-[#75786f]">
                    {{ $pictures->total() }} работ
                </span>
            </div>
        </section>

        <!-- Фильтрация по автору -->
        @if ($authors->count() > 0)
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('gallery') }}"
                   class="px-3 py-1 text-[12px] text-[#adada5] border border-[#353731] rounded hover:border-white hover:text-white transition-colors {{ !request('author') ? 'border-white text-white' : '' }}">
                    Все авторы
                </a>

                @foreach ($authors as $author)
                    <a href="{{ route('gallery', ['author' => $author->id]) }}"
                       class="px-3 py-1 text-[12px] text-[#adada5] border border-[#353731] rounded hover:border-white hover:text-white transition-colors {{ request('author') == $author->id ? 'border-white text-white' : '' }}">
                        {{ $author->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[30px] w-full">
            @forelse ($pictures as $picture)
                <div>
                    <div class="painting-card relative h-[400px] rounded-[4px] overflow-hidden group cursor-pointer"
                         data-picture-id="{{ $picture->picture_preset_id }}"
                         onclick="toggleModal('modal-{{ $loop->index }}', true)">
                        <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="painting-overlay absolute inset-0 bg-gradient-to-b from-transparent from-45% to-black/70 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                            <p class="serif text-[20px] text-white mb-1">{{ $picture->title }}</p>
                            <div class="flex items-center justify-between text-[11px] text-white/90">
                                <a href="{{ route('authors.show', $picture->user->id) }}"
                                   onclick="event.stopPropagation()"
                                   class="flex w-[100%] items-center justify-between text-[11px] text-white/90 hover:text-white transition-colors">
                                    <span>{{ $picture->user->name }} · {{ $picture->created_at->year }}</span>
                                    <img src="{{ asset('storage/assets/images/arrow.svg') }}" alt="link" class="w-4 h-4">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div id="modal-{{ $loop->index }}"
                         data-modal
                         role="dialog"
                         aria-modal="true"
                         aria-labelledby="modal-title-{{ $loop->index }}"
                         class="hidden fixed inset-0 w-full h-full z-50 items-center justify-center p-5">
                        <div class="painting-card__overlay absolute inset-0 bg-neutral-900 opacity-50 cursor-pointer" onclick="toggleModal('modal-{{ $loop->index }}', false)"></div>
                        <div class="relative flex flex-col gap-[8px] lg:gap-[16px] lg:flex-row h-auto max-h-[90vh] overflow-y-auto p-5 rounded-[10px] border-[1px] border-solid border-[#353731] bg-[#191A18] items-center lg:justify-center max-w-[900px] w-full">
                            <button type="button"
                                    aria-label="Закрыть"
                                    onclick="toggleModal('modal-{{ $loop->index }}', false)"
                                    class="absolute top-3 right-3 z-10 flex items-center justify-center w-8 h-8 rounded-full bg-[#191A18] text-[#adada5] hover:text-white transition-colors cursor-pointer">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 6L6 18"/>
                                    <path d="M6 6L18 18"/>
                                </svg>
                            </button>
                            <img src="{{ asset('storage/' . $picture->picture_path) }}" alt="{{ $picture->title }}" class="w-full lg:w-[55%] max-w-[500px] max-h-[300px] lg:max-h-[500px] object-contain rounded-[4px]">
                            <div class="painting-card__content w-full min-w-0 bg-[#191A18] flex flex-col gap-[4px] lg:gap-[8px] justify-end p-5 lg:justify-center">
                                <div class="flex flex-col gap-[4px] lg:gap-[8px] border-[1px] border-solid border-[#353731] items-center justify-between text-[11px] text-white/90 p-3">
                                    <p id="modal-title-{{ $loop->index }}" class="serif text-[20px] text-white mb-1 text-center"> {{ $picture->title }} </p>
                                    <span class="flex w-[100%] items-center justify-center text-[11px] text-white/90">
                                        <span>
                                            {{ $picture->user->name }} · {{ $picture->created_at->year }}
                                        </span>
                                    </span>
                                </div>
                                <div class="painting-card__description">
                                    <p class="text-[12px] lg:text-[16px] text-[#adada5] leading-[1.65] break-words">
                                        {{ $picture->description ?? 'Описание отсутствует' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <div class="col-span-full text-center text-[#adada5] py-12">
                    Произведений не найдено
                </div>
            @endforelse
        </section>

        <!-- Пагинация -->
        @if ($pictures->hasPages())
            <div class="flex justify-center gap-2 mt-8">
                {{ $pictures->links('pagination::dark-tailwind') }}
            </div>
        @endif
    </div>

    <script>
        function toggleModal(modalId, isActive) {
            const modal = document.getElementById(modalId);

            if (!modal) return;

            modal.classList.toggle('hidden', !isActive);
            modal.classList.toggle('flex', isActive);

            document.body.classList.toggle('overflow-hidden', isActive);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                const activeModal = document.querySelector('[data-modal]:not(.hidden)');

                if (activeModal) {
                    toggleModal(activeModal.id, false);
                }
            }
        });
    </script>
@endsection