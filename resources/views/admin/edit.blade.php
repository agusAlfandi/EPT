@extends('layouts.app')

@section('content')
    <div class="modal fade show" id="modal-edit-peserta" tabindex="-1" aria-hidden="false" style="display: block;">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Daftar</h5>
                    <a href="{{ route('admin.pendaftaran') }}" class="btn-close" aria-label="Close"></a>
                </div>
                <form id="form-edit-peserta" action="{{ route('admin.pendaftaran.update', $pendaftaran->uuid) }}" method="post" autocomplete="off"
                    novalidate>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="uuid" value="{{ $pendaftaran->uuid }}">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $pendaftaran->name }}"
                                placeholder="Your daftar name" />
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Tempat lahir</label>
                                    <input type="text" class="form-control" name="tempat_lahir"
                                        value="{{ $pendaftaran->tempat_lahir }}" placeholder="Your tempat lahir" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal lahir</label>
                                    <input type="date" class="form-control" name="tanggal_lahir"
                                        value="{{ $pendaftaran->tanggal_lahir }}" />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="jenis_kelamin">
                                    <option value="" disabled>-- Pilih Jenis Kelamin --</option>
                                    <option value="L" {{ $pendaftaran->jenis_kelamin == 'L' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="P" {{ $pendaftaran->jenis_kelamin == 'P' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" rows="2" name="alamat">{{ $pendaftaran->alamat }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" name="no_telepon"
                                    value="{{ $pendaftaran->no_telepon }}" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Instansi</label>
                                <input type="text" class="form-control" name="instansi" value="{{ $pendaftaran->instansi }}" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ $pendaftaran->email }}" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" name="kategori" id="kategori" required>
                                    <option value="" disabled>-- Pilih Kategori --</option>
                                    <option value="Mahasiswa" {{ $pendaftaran->kategori == 'Mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="Dosen" {{ $pendaftaran->kategori == 'Dosen' ? 'selected' : '' }}>Dosen</option>
                                    <option value="Tendik" {{ $pendaftaran->kategori == 'Tendik' ? 'selected' : '' }}>Tendik</option>
                                    <option value="Umum" {{ $pendaftaran->kategori == 'Umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                                <div id="mahasiswa-extra" style="margin-top:16px;{{ $pendaftaran->kategori == 'Mahasiswa' ? '' : 'display:none;' }}">
                                    @if($pendaftaran->kategori == 'Mahasiswa')
                                    <div class="mb-3">
                                        <label class="form-label">Program Studi</label>
                                        <input type="text" class="form-control" name="program_studi" value="{{ $pendaftaran->program_studi }}" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">NIM</label>
                                        <input type="text" class="form-control" name="nim" value="{{ $pendaftaran->nim }}" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kelas</label>
                                        <input type="text" class="form-control" name="kelas" value="{{ $pendaftaran->kelas }}" required />
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('admin.pendaftaran') }}" class="btn btn-link link-secondary btn-3"> Cancel </a>
                        <button type="submit" class="btn btn-primary btn-5 ms-auto">
                            <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-2">
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                            Update daftar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal backdrop -->
    <div class="modal-backdrop fade show"></div>

    <script>
        var kategori = document.getElementById('kategori');
            var extra = document.getElementById('mahasiswa-extra');
            kategori.addEventListener('change', function() {
                if (this.value === 'Mahasiswa') {
                    extra.style.display = 'block';
                    extra.innerHTML = `
                <div class="mb-3">
                    <label class="form-label">Program Studi</label>
                    <input type="text" class="form-control" name="program_studi" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" class="form-control" name="nim" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" class="form-control" name="kelas" required />
                </div>
            `;
                } else {
                    extra.style.display = 'none';
                    extra.innerHTML = '';
                }
            });

            setTimeout(function() {
                const form = document.getElementById('form-edit-peserta');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        if (!form.checkValidity()) {
                            e.preventDefault();
                            form.reportValidity();
                        }
                    });
                }
            }, 500);
    </script>
@endsection
