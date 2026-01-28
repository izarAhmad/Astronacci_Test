<x-app-layout>
    <div class="container mt-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3">Articles</h1>
            <a href="{{ route('articles.create') }}" class="btn btn-primary">
                Add New Article
            </a>
        </div>

        {{-- Success alert --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:5%">#</th>
                        <th>Title</th>
                        <th style="width:40%">Content Preview</th>
                        <th style="width:20%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $index => $article)
                        <tr>
                            <td class="text-center">
                                {{ $articles->firstItem() + $index }}
                            </td>
                            <td>{{ $article->title }}</td>
                            <td>
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning me-1">
                                    Edit
                                </a>
                                <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this article?')"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No articles available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-end">
            {{ $articles->links() }}
        </div>

    </div>
</x-app-layout>
