<x-app-layout>
    <div class="container mt-5">

        {{-- Membership Badge --}}
        <div class="text-center mb-4">
            <span class="badge bg-info rounded-pill fs-6 px-3 py-2">
                Membership {{ auth()->user()->membership_type }}
            </span>
        </div>

        {{-- Header --}}
        <h1 class="mb-3 text-center display-6 fw-bold">📚 Kelas Pelatihan Laravel</h1>
        <p class="lead text-center text-muted mb-5">
            Belajar Laravel step by step melalui video tutorial praktis.
        </p>

        {{-- Alert membership limit --}}
        @if(auth()->user()->membership_type != 'C' && $videos->total() >= $limit)
            <div class="alert alert-warning text-center shadow-sm">
                🚀 Kamu hanya bisa mengakses <strong>{{ $limit }}</strong> video sesuai membership. 
                <a href="{{ route('pricing') }}" class="btn btn-sm btn-primary ms-2">Upgrade</a>
            </div>
        @endif

        {{-- Grid responsive --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mt-3">
            @forelse($videos as $key => $video)
                @if($key >= $limit)
                    @break
                @endif
                <div class="col mb-5">
                    <div class="card h-100 shadow rounded-4 border-0 hover-scale" style="max-width: 350px; margin: 0 auto; transition: transform 0.3s;">
                        <div class="card-body d-flex flex-column align-items-center">
                            <h5 class="card-title text-center fw-semibold">{{ $video->title }}</h5>
                            <div class="ratio ratio-16x9 w-100 mb-3">
                                <iframe src="{{ $video->url }}" title="{{ $video->title }}" allowfullscreen style="border-radius:12px;"></iframe>
                            </div>
                            <p class="card-text text-muted text-center">Durasi: 10-15 menit</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center shadow-sm">
                        Tidak ada video tersedia.
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $videos->links() }}
        </div>

    </div>

    {{-- Custom CSS --}}
    <style>
        .hover-scale:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }
        .card-title {
            min-height: 3em; /* supaya card title konsisten tingginya */
        }
    </style>
</x-app-layout>
