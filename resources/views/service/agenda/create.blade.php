<x-admin modul="Agenda">
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Tambah Agenda Baru</span>
                <span class="text-muted fw-semibold fs-7">Form untuk menambahkan agenda baru ke dalam aplikasi</span>
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('agenda.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-5">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                        name="title" value="{{ old('title') }}" placeholder="Masukkan judul agenda">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="text" class="form-control tanggalan @error('date') is-invalid @enderror"
                        id="date" name="date" value="{{ old('date') }}" placeholder="Masukkan Tanggal">
                    @error('date')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="location" class="form-label">Tempat</label>
                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location"
                        name="location" value="{{ old('location') }}" placeholder="Masukkan Tempat">
                    @error('location')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3" placeholder="Masukkan Deskripsi">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="link" class="form-label">Lampiran</label>
                    <input type="file" class="form-control @error('link') is-invalid @enderror" id="link"
                        name="link">
                    @error('link')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('agenda.index') }}" class="btn btn-secondary ms-2">Kembali</a>
            </form>
        </div>
    </div>
    @slot('scripts')
        <script>
            $(".tanggalan").flatpickr({
                dateFormat: "Y-m-d",
            });
        </script>
    @endslot
</x-admin>
