<x-layout title="comments" page_title="welcome to comments page">
    <h1>Main page of comments</h1>
    <p>Comment author: {{ $comment->auther }}</p>
    <p>Comment content: {{ $comment->content }}</p>
    <p>Comment post id: {{ $comment->post_id }}</p>
    <a href="/blog/{{ $comment->post->id }}">Comment post id: {{ $comment->post }}</p>
    <hr>
</x-layout>