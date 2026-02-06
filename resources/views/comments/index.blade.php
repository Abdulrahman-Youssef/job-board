<x-layout title="comments" page_title="welcome to comments page">
    <h1>Main page of comments</h1>

    @foreach ($comments as $comment)
        <div style="margin-bottom: 20px; border: 1px solid #ccc; padding: 10px;">
            <p><b>Comment author:</b> {{ $comment->auther }}</p>
            <p><b>Comment content:</b> {{ $comment->content }}</p>
            <p><b>Comment post id:</b> {{ $comment->post_id }}</p>
        </div>
    @endforeach
</x-layout>
