<div>
    <x-layout title="pagination" page_title="testing pagingation">
        <h2>Blogs</h2>
        @foreach ($posts as $post )
            <h1> {{ $post->title }} </h1>
        @endforeach
    </x-layout>

    {{ $posts->links() }}
</div>
