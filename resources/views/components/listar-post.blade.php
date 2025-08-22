<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
    {{-- {{$titulo}}
    <h1>{{ $slot }}</h1> --}}
    @if ($posts->count())
         <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                {{-- @foreach ($user->posts as $post) --}}
                @foreach ($posts as $post)
                    <div class="">
                        <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user]) }}">
                            <img src="{{ asset('uploads') . '/' . $post->imagen }}"
                                alt="imagen del post {{ $post->titulo }}">
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="my-10">
                {{ $posts->links() }}
                {{-- {{$user->posts->links()}} colecciones de este tipo no se pueden paginar --}}
            </div>
       
    @else
        <p class="text-center">No hay posts, sigue a alguien para mostrar aqui sus posts</p>
    @endif

</div>