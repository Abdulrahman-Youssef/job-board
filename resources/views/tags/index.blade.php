<div>
    <x-layout>
        <h1> tags</h1>
        @foreach ($tags as $tag)
            {{ $tag->title }}
            {{ $tag->posts }}
        @endforeach
    </x-layout>
</div> 