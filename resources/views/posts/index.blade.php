<div>
    <x-layout>
        <h2>Blogs</h2>
        @foreach ($posts as $post )
            <h1> {{ $post->title }} </h1>
        @endforeach
    </x-layout>

</div>
