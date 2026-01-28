<x-app-layout>
    <div class="container mt-5">

        <h1>Edit Video</h1>
        <a href="{{ route('videos.index') }}" class="btn btn-secondary mb-3">Back to List</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('videos.update', $video) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Video Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="url" class="form-label">Video URL</label>
                <input type="url" name="url" class="form-control" value="{{ old('url', $video->url) }}" required>
                <small class="text-muted">Contoh: https://www.youtube.com/watch?v=VIDEO_ID</small>
            </div>

            <button type="submit" class="btn btn-primary">Update Video</button>
        </form>

    </div>
</x-app-layout>
