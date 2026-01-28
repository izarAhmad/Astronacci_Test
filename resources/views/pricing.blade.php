<x-app-layout>
    <div class="container mt-5">
        <h3 class="text-center mb-4">Upgrade Membership</h3>

        <div class="row">

            {{-- A --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-center">Membership A</div>
                    <div class="card-body text-center">
                        <h4>FREE</h4>
                        <p>3 Artikel & 3 Video</p>

                        @if(auth()->user()->membership_type == 'A')
                            <button class="btn btn-secondary" disabled>Aktif</button>
                        @else
                            <button class="btn btn-outline-secondary" disabled>Downgrade</button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- B --}}
            <div class="col-md-4">
                <div class="card border-primary">
                    <div class="card-header text-center bg-primary text-white">Membership B</div>
                    <div class="card-body text-center">
                        <h4>Rp 50.000</h4>
                        <p>10 Artikel & 10 Video</p>

                        @if(auth()->user()->membership_type != 'B')
                            <form method="POST" action="/upgrade/B">
                                @csrf
                                <button class="btn btn-primary">Upgrade</button>
                            </form>
                        @else
                            <button class="btn btn-success" disabled>Aktif</button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- C --}}
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-header text-center bg-success text-white">Membership C</div>
                    <div class="card-body text-center">
                        <h4>Rp 100.000</h4>
                        <p>Akses Unlimited</p>

                        @if(auth()->user()->membership_type != 'C')
                            <form method="POST" action="/upgrade/C">
                                @csrf
                                <button class="btn btn-success">Upgrade</button>
                            </form>
                        @else
                            <button class="btn btn-success" disabled>Aktif</button>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
