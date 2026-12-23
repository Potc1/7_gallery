@extends('layouts.app')

@section('title', 'Полотно — Войти')

@section('content')
<div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full max-w-md mx-auto">
    <div class="flex flex-col gap-[12px] text-center">
        <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Войти</h1>
        <p class="text-[13px] text-[#adada5]">Введите ваши данные для входа в аккаунт</p>
    </div>

    @if (session('status'))
        <div class="bg-green-900/30 border border-green-700 text-green-300 px-4 py-3 rounded">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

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
            <label for="password" class="block text-[13px] text-[#adada5] mb-1">Пароль</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('password')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 text-[13px] text-[#adada5]">
                <input type="checkbox" name="remember" class="w-4 h-4 accent-[#adada5]">
                Запомнить меня
            </label>
            <a href="{{ route('password.request') }}" class="text-[13px] text-[#adada5] hover:text-white transition-colors">
                Забыли пароль?
            </a>
        </div>

        <button type="submit" class="w-full py-2 bg-[#f2f0ea] text-[#111211] text-[13px] font-medium rounded-[4px] hover:bg-white/90 transition-colors">
            Войти
        </button>
    </form>

    <p class="text-center text-[13px] text-[#adada5]">
        Нет аккаунта? <a href="{{ route('register') }}" class="text-white hover:underline">Зарегистрироваться</a>
    </p>
</div>
@endsection
