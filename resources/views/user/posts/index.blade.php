@extends('layout.main')
@section('title', 'Posts')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <!-- Create Post Card -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <h1 class="text-xl font-semibold text-gray-800">Create Post</h1>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="title" id="title" placeholder="What's on your mind?"
                   class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-blue-300"
                   value="{{ old('title') }}" required>

            <textarea name="content" id="content" rows="4" placeholder="Write something..."
                      class="w-full border rounded-xl px-4 py-3 focus:ring focus:ring-blue-300 resize-none"
                      required>{{ old('content') }}</textarea>

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 font-medium">
                    Publish
                </button>
            </div>
        </form>
    </div>

    <!-- Posts Feed -->
    <div class="space-y-6">
        @foreach ($posts as $post)
            <div class="bg-white rounded-2xl shadow-md p-6">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <div class="ml-3">
                        <p class="font-semibold text-gray-800">{{ $post->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
                <p class="text-gray-700 mb-3">{{ Str::limit($post->content, 180) }}</p>

                <div class="flex space-x-4 text-gray-500 text-sm">
                    <button onclick="openShowModal({{ $post->id }})" class="hover:text-blue-600">View</button>
                    <button onclick="openEditModal({{ $post->id }})" class="hover:text-blue-600">Edit</button>
                    <button class="hover:text-blue-600">Delete</button>
                </div>
            </div>

            <!-- Show/View Modal -->
<div id="show-modal-{{ $post->id }}" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center hidden z-50">
    <div class="max-w-2xl w-full bg-white p-6 rounded-lg shadow-md relative">
        <!-- Close Button -->
        <button onclick="closeShowModal({{ $post->id }})" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>

        <h1 class="text-2xl font-bold mb-4"> Post</h1>
        <div class="bg-white rounded-2xl shadow-md p-6">
            <div class="flex items-center mb-3">
                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </div>
                <div class="ml-3">
                    <p class="font-semibold text-gray-800">{{ $post->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <h2 class="text-lg font-bold text-gray-900 mb-2">{{ $post->title }}</h2>
            <p class="text-gray-700 mb-3">{{ Str::limit($post->content, 180) }}</p>

            <!-- Comment Form -->
            <form action="{{ route('comment.store') }}" method="POST" class="mb-4">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <div class="mb-2">
                    <textarea name="body" rows="2" class="w-full border rounded-lg p-2 text-sm focus:outline-none focus:ring focus:ring-blue-300" placeholder="Write a comment..." required></textarea>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 text-sm">Post Comment</button>
            </form>

            <!-- Display Comments -->   
            <div class="mt-4">
                <h3 class="text-md font-semibold text-gray-800 mb-2">Comments</h3>
                @forelse($post->comments as $comment)
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <div class="flex items-center mb-1">
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                            <div class="ml-2">
                                <p class="font-semibold text-gray-700 text-sm">{{ $comment->user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm ml-10">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No comments yet.</p>
                @endforelse
            </div>
        </div>                    
    </div>
</div>



            <!-- Edit Modal -->
            <div id="edit-modal-{{ $post->id }}" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center hidden z-50">
                <div class="max-w-2xl w-full bg-white p-6 rounded-lg shadow-md relative">
                    <!-- Close Button -->
                    <button onclick="closeEditModal({{ $post->id }})" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">&times;</button>

                    <h1 class="text-2xl font-bold mb-4">Edit Post</h1>

                    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="title-{{ $post->id }}" class="block font-medium">Title</label>
                            <input type="text" name="title" id="title-{{ $post->id }}"
                                   class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300"
                                   value="{{ old('title', $post->title) }}" required>
                        </div>

                        <div>
                            <label for="content-{{ $post->id }}" class="block font-medium">Content</label>
                            <textarea name="content" id="content-{{ $post->id }}" rows="5"
                                      class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300"
                                      required>{{ old('content', $post->content) }}</textarea>
                        </div>

                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        @endforeach

        <div>
            {{ $posts->links() }}
        </div>
    </div>
</div>

<script>
function openEditModal(id) {
    const modal = document.getElementById(`edit-modal-${id}`);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal(id) {
    const modal = document.getElementById(`edit-modal-${id}`);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openShowModal(id) {
    const modal = document.getElementById(`show-modal-${id}`);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeShowModal(id) {
    const modal = document.getElementById(`show-modal-${id}`);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close modal if clicking outside content
window.addEventListener('click', function(e) {
    document.querySelectorAll('[id^="edit-modal-"]').forEach(modal => {
        if (!modal.classList.contains('hidden') && e.target === modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    });
});
</script>
@endsection
