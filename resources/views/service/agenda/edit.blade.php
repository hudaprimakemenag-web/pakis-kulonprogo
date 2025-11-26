<x-admin modul="Agenda">
    <div class="card card-flush">
        <div class="card-header">
            <h3 class="card-title align-items-start flex-column">
                <span class="fw-bold mb-2 text-gray-900">Ubah Agenda</span>
                <span class="text-muted fw-semibold fs-7">Form untuk mengubah agenda ke dalam aplikasi</span>
            </h3>
        </div>
        <div class="card-body">
            <form action="{{ route('agenda.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                        name="title" value="{{ old('title', $data->title) }}" placeholder="Masukkan judul agenda">
                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="date" class="form-label">Tanggal</label>
                    <input type="text" class="form-control tanggalan @error('date') is-invalid @enderror"
                        id="date" name="date" value="{{ old('date', $data->date) }}"
                        placeholder="Masukkan Tanggal">
                    @error('date')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="location" class="form-label">Tempat</label>
                    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location"
                        name="location" value="{{ old('location', $data->location) }}" placeholder="Masukkan Tempat">
                    @error('location')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea type="text" class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3" placeholder="Masukkan Deskripsi">{{ old('description', $data->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mb-5">
                    <label for="link" class="form-label">Lampiran</label>

                    @if (!empty($data->link))
                        <div class="mb-2">
                            <a href="{{ $data->link }}" target="_blank" class="d-block">
                                <i class="fa fa-file"></i> Lihat lampiran saat ini
                            </a>
                            <div class="form-text">Unggah file baru untuk mengganti lampiran.</div>
                        </div>
                        <input type="hidden" name="old_link" value="{{ $data->link }}">
                    @endif

                    <input type="file" class="form-control @error('link') is-invalid @enderror" id="link"
                        name="link">
                    @error('link')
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
                            <input class="btn-check" type="radio" name="status" value="1"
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
                            <input class="btn-check" type="radio" name="status" value="0"
                                {{ !$data->status ? 'checked' : '' }} />
                            <!--end::Input-->
                            Tidak Aktif
                        </label>
                        <!--end::Radio-->
                    </div>
                    @error('status')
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
