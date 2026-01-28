<x-app-layout>
    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3">Videos</h1>
            <a href="{{ route('videos.create') }}" class="btn btn-primary">Add New Video</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th>Title</th>
                        <th style="width: 250px;">Video</th>
                        <th style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $index => $video)
                        <tr>
                            <td class="text-center">{{ $videos->firstItem() + $index }}</td>
                            <td>{{ $video->title }}</td>
                            <td class="text-center">
                                <div class="embed-responsive" style="max-width: 220px; max-height: 150px; overflow: hidden; margin: auto;">
                                    {!! $video->url !!}
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('videos.edit', $video) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form action="{{ route('videos.destroy', $video) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this video?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No videos available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {{ $videos->links() }}
        </div>

    </div>
</x-app-layout>
