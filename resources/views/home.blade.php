
@extends('layouts.app')
@section('titulo')
Principal
@endsection

@section('contenido')
    <x-listar-post :posts="$posts" />
    {{-- <x-listar-post >
        <x-slot:titulo>
            <header>header</header>
        </x-slot:titulo>
        <h1>Mostrando post desde slot</h1>
    </x-listar-post> --}}
    {{-- <div class="md:grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($posts as $post)
            <div>
                <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                    <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="imagen del post {{ $post->titulo }}">
                </a>
            </div>
        @endforeach

    {{-- <div class="md:grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($posts as $post)
            <div>
                <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                    <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="imagen del post {{ $post->titulo }}">
                </a>
            </div>
        @endforeach
    {{-- @forelse ($posts as $post)
        <h1>{{$post->titulo}}</h1>
    @empty
        <p class="text-center">No hay posts</p>
    @endforelse --}}
@endsection