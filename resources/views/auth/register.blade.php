@extends('layouts.app')

@section('title', 'Полотно — Регистрация')

@section('content')
<div class="flex flex-col gap-[40px] pb-[32px] pt-[48px] px-6 lg:px-[64px] w-full max-w-md mx-auto">
    <div class="flex flex-col gap-[12px] text-center">
        <h1 class="serif text-[40px] lg:text-[60px] leading-[1.1]">Регистрация</h1>
        <p class="text-[13px] text-[#adada5]">Создайте аккаунт, чтобы публиковать работы</p>
    </div>

    @if (session('success'))
        <div class="bg-green-900/30 border border-green-700 text-green-300 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
        @csrf

        <div>
            <label for="name" class="block text-[13px] text-[#adada5] mb-1">Имя</label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('name')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="block text-[13px] text-[#adada5] mb-1">Имя пользователя</label>
            <input type="text" 
                   id="username" 
                   name="username" 
                   value="{{ old('username') }}" 
                   required 
                   class="w-full px-4 py-2 bg-[#191A18] border border-[#353731] rounded-[4px] text-white placeholder-[#75786f] focus:border-[#adada5] focus:outline-none transition-colors">
            @error('username')
                <p class="text-red-400 text-[12px] mt-1">{{ $message }}</p>
            @enderror
            <p class="text-[11px] text-[#75786f] mt-1">Только латиница, цифры, _ и -</p>
        </div>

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
            Зарегистрироваться
        </button>
    </form>

    <p class="text-center text-[13px] text-[#adada5]">
        Уже есть аккаунт? <a href="{{ route('login') }}" class="text-white hover:underline">Войти</a>
    </p>
</div>
@endsection
