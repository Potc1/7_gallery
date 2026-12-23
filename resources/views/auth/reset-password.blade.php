@extends('layouts.app')

@section('title', 'Полотно — Сброс пароля')

@section('content')
<div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full max-w-md mx-auto">
    <div class="flex flex-col gap-[12px] text-center">
        <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Новый пароль</h1>
        <p class="text-[13px] text-[#adada5]">Введите новый пароль для вашего аккаунта</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-[13px] text-[#adada5] mb-1">Email</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('email')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-[13px] text-[#adada5] mb-1">Новый пароль</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('password')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-[13px] text-[#adada5] mb-1">Подтвердите пароль</label>
            <input type="password" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('password_confirmation')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full py-2 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors">
            Сбросить пароль
        </button>
    </form>

    <p class="text-center text-[13px] text-[#adada5]">
        <a href="{{ route('login') }}" class="text-white hover:underline">Вернуться к входу</a>
    </p>
</div>
@endsection
