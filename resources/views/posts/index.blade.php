<div>
    <x-layout title="Blog Feed" page_title="Latest Posts">
        <x-nav-link href="/blogs/create" :active="request()->is('/blogs/create')">New Blog</x-nav-link>

        <div class="space-y-8"> @foreach ($posts as $post)
            <article class="p-4 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-blue-600">
                    {{ $post->author }}:
                    {{ $post->title }}
                </h2>
                <h4>
                    {{ $post->id }}
                </h4>
                <div class="mt-4 ml-6">
                    <h4 class="text-sm font-semibold text-gray-500 uppercase">Comments</h4>

                    @forelse ($post->comments as $comment)
                        <div class="p-2 mt-2 bg-gray-50 rounded-lg border">
                            <p class="text-gray-700">{{ $comment->content }}</p>
                        </div>
                    @empty
                        <p class="text-sm italic text-gray-400">No comments yet.</p>
                    @endforelse
                </div>
            </article>
        @endforeach
        </div>
    </x-layout>

    <div class="mt-6">
        {{ $posts->links() }}
    </div>
</div>