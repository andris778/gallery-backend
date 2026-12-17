<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 space-y-6">
        @if (session('status'))
            <p class="text-green-600">{{ session('status') }}</p>
        @endif

        <form method="POST" action="/admin/posts" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input name="title" placeholder="Nosaukums" class="w-full border rounded p-2" required>
            <textarea name="description" placeholder="Apraksts" class="w-full border rounded p-2" required></textarea>
            <input type="file" name="image" accept="image/*" required>
            @foreach ($errors->all() as $error)
                <p class="text-red-600">{{ $error }}</p>
            @endforeach
            <button class="bg-purple-700 text-white px-4 py-2 rounded">Pievienot</button>
        </form>

        @foreach ($posts as $post)
            <div class="flex items-center gap-4 border rounded p-3">
                <img src="{{ $post->image_url }}" class="w-24 h-16 object-cover rounded">
                <div class="flex-1">
                    <strong>{{ $post->title }}</strong>
                    <p class="text-sm">{{ $post->description }}</p>
                </div>
                <form method="POST" action="/admin/posts/{{ $post->id }}">
                    @csrf @method('DELETE')
                    <button class="text-red-600">Dzēst</button>
                </form>
            </div>
        @endforeach
    </div>
</x-app-layout>