@extends('layout.master')

@section("title")

    Welcome page

@endsection

@section("content")
    <div
        class="">
        <main class="max-w-4xl mx-auto p-6">
            <div class="space-x-2">
    <ul class="my-10 space-y-6">
        @foreach ($posts as $index => $post)
            <li class="bg-gray-800 border border-gray-700 rounded-lg p-6 shadow-md flex flex-col gap-4">
                <!-- Post Index -->
                <span class="text-gray-400 font-semibold">#{{ $index + 1 }}</span>

                <!-- Post Title -->
                <h2 class="text-2xl font-bold text-white">{{ $post->title }}</h2>

                <!-- Post Body -->
                <p class="text-gray-300">{{ $post->body }}</p>

                <!-- Comments Count -->
                <div class="text-gray-400 font-medium">
                    {{ $post->comments->count() }} Comments
                </div>

                <!-- Comments List -->
                @if($post->comments->count() > 0)
                    <div class="mt-2 space-y-1">
                        @foreach ($post->comments as $comment)
                            <p class="text-gray-400 text-sm">- {{ $comment->content }}</p>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic text-sm">No comments yet.</p>
                @endif
            </li>
        @endforeach
    </ul>
</div>

                        
        </main>
    </div>
@endsection