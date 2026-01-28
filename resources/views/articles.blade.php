<x-app-layout>
    <div class="container mt-5">

        {{-- Membership Badge --}}
        <div class="text-center mb-4">
            <span class="badge bg-info rounded-pill fs-6 px-3 py-2">
                Membership {{ auth()->user()->membership_type }}
            </span>
        </div>

        <h1 class="mb-3 text-center display-6 fw-bold">📄 Artikel Pembelajaran</h1>
        <p class="lead text-center text-muted mb-5">
            Akses artikel pembelajaran sesuai dengan membership kamu.
        </p>

        @if(auth()->user()->membership_type != 'C' && $articles->count() >= $limit)
            <div class="alert alert-warning text-center shadow-sm">
                🚀 Kamu hanya bisa mengakses <strong>{{ $limit }}</strong> artikel.
                <a href="{{ route('pricing') }}" class="btn btn-sm btn-primary ms-2">Upgrade</a>
            </div>
        @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-3">
            @forelse($articles as $key => $article)
                @if($key >= $limit) @break @endif

                <div class="col-3 mb-3">
                    <div class="card h-100 shadow rounded-4 border-0 hover-scale">
                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title text-center fw-bold mb-2" style="font-size:1.05rem;">
                                {{ $article->title }}
                            </h5>

                            <hr class="mx-auto mb-2" style="width:50px;height:3px;background:#0d6efd;border:none;">

                            <p class="card-text text-muted small" style="flex-grow:1;">
                                {{ Str::limit(strip_tags($article->content), 120) }}
                            </p>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Tidak ada artikel tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- JANGAN tampilkan pagination kalau bukan paginate --}}
        {{-- {{ $articles->links() }} --}}

    </div>

    <style>
        .hover-scale {
            transition: .3s;
        }
        .hover-scale:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,.15);
        }
    </style>
</x-app-layout>
