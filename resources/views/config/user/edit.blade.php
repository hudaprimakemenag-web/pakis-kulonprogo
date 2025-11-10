<x-admin modul="Pengaturan" submodul="User">
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Edit Pengguna</span>
                <span class="text-muted fw-semibold fs-7">Form untuk mengubah pengguna aplikasi</span>
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('user.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name', $data->name) }}" placeholder="Masukkan nama lengkap">
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="username" class="form-label">NIP</label>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                        name="username" value="{{ old('username', $data->nip) }}" placeholder="Masukkan username">
                    @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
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
                <button type="submit" class="btn btn-primary">Simpan Pengguna</button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary ms-2">Kembali</a>
            </form>
        </div>
    </div>
</x-admin>
