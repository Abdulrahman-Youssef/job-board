<div>
    <x-layout title="show page" page_title="this page title" >
        <h2>show</h2>
        <h1> {{ $post->title }} </h1>
        <p> {{ $post->body }}</p>
        <p> {{ $post->auther }}</p>
    </x-layout>

</div>