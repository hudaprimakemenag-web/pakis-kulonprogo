<x-admin modul="Pengaturan" submodul="User">
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Edit Master {{ request()->get('jenis') }}</span>
                <span class="text-muted fw-semibold fs-7">Form untuk mengubah master {{ request()->get('jenis') }}
                    aplikasi</span>
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('master.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                        name="nama" value="{{ old('nama', $data->nama) }}" placeholder="Masukkan nama">
                    @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <input type="hidden" name="tipe" value="{{ $data->tipe }}">
                <div class="mb-5">
                    <label class="required fw-semibold text-gray-800 mb-1">Status</label>
                    <div class="btn-group w-100" data-kt-buttons="true" data-kt-buttons-target="[data-kt-button]">
                        <!--begin::Radio-->
                        <label
                            class="btn btn-outline btn-color-muted btn-active-primary {{ $data->status ? 'active' : '' }}"
                            data-kt-button="true">
                            <!--begin::Input-->
                            <!--begin::Input-->
                            <input class="btn-check" type="radio" name="status" value="true"
                                {{ $data->status ? 'checked' : '' }} />
                            <!--end::Input-->
                            Aktif
                        </label>
                        <!--end::Radio-->

                        <!--begin::Radio-->
                        <label
                            class="btn btn-outline btn-color-muted btn-active-primary {{ !$data->status ? 'active' : '' }}"
                            data-kt-button="true">
                            <!--begin::Input-->
                            <input class="btn-check" type="radio" name="status" value="false"
                                {{ !$data->status ? 'checked' : '' }} />
                            <!--end::Input-->
                            Tidak Aktif
                        </label>
                        <!--end::Radio-->
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('master.index') }}?jenis={{ request()->get('jenis') }}"
                    class="btn btn-secondary ms-2">Kembali</a>
            </form>
        </div>
    </div>
</x-admin>
