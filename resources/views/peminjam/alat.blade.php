@extends('layout.app')

@section('content')
    <div class="container py-4">

        <h4 class="mb-4">Daftar Alat</h4>

        <div class="row">

            @foreach ($alat as $a)
                <div class="col-md-2 mb-4">
                    <div class="card shadow-sm h-100">

                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-bold">{{ $a->nama_alat }}</h5>

                            <p class="text-muted">
                                {{ $a->kategori->nama_kategori ?? '-' }}
                            </p>

                            <p class="text-muted">
                                Stok: {{ $a->stok }}
                            </p>

                            <!-- BUTTON TOGGLE -->
                            <button
                                class="btn w-100 mt-auto btn-toggle
                        {{ in_array($a->id, $pinjam) ? 'btn-danger' : 'btn-primary' }}"
                                data-id="{{ $a->id }}"
                                data-status="{{ in_array($a->id, $pinjam) ? 'batal' : 'pinjam' }}">
                                {{ in_array($a->id, $pinjam) ? 'Batalkan' : 'Ajukan Pinjam' }}
                            </button>

                        </div>

                    </div>
                </div>
            @endforeach

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-toggle').forEach(button => {

            button.addEventListener('click', function() {

                let alatId = this.dataset.id;
                let status = this.dataset.status;
                let btn = this;

                if (status === 'pinjam') {

                    fetch("{{ route('peminjam.pinjam') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                alat_id: alatId
                            })
                        })

                        .then(() => {
                            btn.innerText = "Batalkan";
                            btn.classList.remove('btn-primary');
                            btn.classList.add('btn-danger');
                            btn.dataset.status = 'batal';
                        });

                } else {

                    fetch(`/peminjam/batal/${alatId}`, {
                            method: "DELETE",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            }
                        })

                        .then(() => {
                            btn.innerText = "Ajukan Pinjam";
                            btn.classList.remove('btn-danger');
                            btn.classList.add('btn-primary');
                            btn.dataset.status = 'pinjam';
                        });

                }

            });

        });
    </script>
@endpush
