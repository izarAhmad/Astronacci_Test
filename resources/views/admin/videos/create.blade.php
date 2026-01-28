<x-app-layout>
    <div class="container mt-5">

        <h1>Add New Video</h1>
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

        <form action="{{ route('videos.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Video Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="url" class="form-label">Embed Code (iframe)</label>
                <textarea name="url" class="form-control" rows="4" placeholder="Paste YouTube iframe embed code here" required>{{ old('url') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Video</button>
        </form>

    </div>
</x-app-layout>