@extends('layouts.app')

@section('content')
    <div class="modal fade show" id="modal-edit-peserta" tabindex="-1" aria-hidden="false" style="display: block;">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Jadwal</h5>
                    <a href="{{ route('jadwal.admin') }}" class="btn-close" aria-label="Close"></a>
                </div>
                <form action="{{ route('admin.jadwal.update', $jadwal->uuid) }}" method="post" autocomplete="off"
                    novalidate>
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="uuid" value="{{ $jadwal->uuid }}">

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
                            <label class="form-label">Nama Kegiatan</label>
                            <input type="text" class="form-control" name="judul_jadwal"
                                value="{{ $jadwal->judul_jadwal }}" placeholder="Your nama kegiatan" required />
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Awal</label>
                                    <input type="date" class="form-control" name="tgl_awal"
                                        value="{{ $jadwal->tgl_awal }}" placeholder="Your tanggal" required />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Akhir</label>
                                    <input type="date" class="form-control" name="tgl_akhir"
                                        value="{{ $jadwal->tgl_akhir }}" placeholder="Your tanggal" required />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lokasi</label>
                                <input type="text" class="form-control" name="lokasi" value="{{ $jadwal->lokasi }}"
                                    placeholder="Your lokasi" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <input type="text" class="form-control" name="keterangan"
                                    value="{{ $jadwal->keterangan }}" required />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('jadwal.admin') }}" class="btn btn-link link-secondary btn-3"> Cancel </a>
                        <button type="submit" class="btn btn-primary btn-5 ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-2">
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                            Update jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal backdrop -->
    <div class="modal-backdrop fade show"></div>
@endsection
