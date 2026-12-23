@extends('layouts.app')

@section('title', 'Полотно — {{ $picture->title }}')

@section('content')
    @include('components.card_layout', ['picture' => $picture])
@endsection