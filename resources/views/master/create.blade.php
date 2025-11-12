<x-admin modul="Pengaturan" submodul="User">
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Tambah Master {{ request()->get('jenis') }}</span>
                <span class="text-muted fw-semibold fs-7">Form untuk menambahkan master {{ request()->get('jenis') }}
                    baru ke dalam aplikasi</span>
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('master.store') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                        name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <input type="hidden" name="tipe" value="{{ request()->get('jenis') }}">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master.index') }}?jenis={{ request()->get('jenis') }}"
                    class="btn btn-secondary ms-2">Kembali</a>
            </form>
        </div>
    </div>
</x-admin>
