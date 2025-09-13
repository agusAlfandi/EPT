@extends('layouts.app')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row row-deck row-cards">
        <div class="col-12 d-flex justify-content-center" style="min-height: auto;">
            <div class="card" style="max-width: 1200px; width: 100%; margin: 0 auto; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-radius: 16px;">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex flex-row align-items-center gap-3">
                        <h3 class="card-title mb-0" style="margin-right: 24px;">Manage Profile</h3>
                    </div>
                </div>

                <div class="card-body" style="height: auto; overflow: auto; padding: 24px; background: #fafbfc; border-radius: 12px;">
                    {{-- <div id="webix_datatable" style="height:auto;"></div> --}}
                    <form id="form-create-user" action="{{ route('user.update.peserta', $user->uuid) }}" method="post" autocomplete="off"
                        novalidate>
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="uuid" value="{{ $user->uuid }}">
                        <div class="max-w-lg mx-auto">
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Your name" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="{{ old('username', $user->username ?? '') }}" placeholder="Your username" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-muted">(Boleh kosong)</span></label>
                                <input type="text" class="form-control" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="Your email" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password (default: password)</label>
                                <input type="text" class="form-control" name="password" placeholder="Your password" required />
                            </div>
                            <div class="modal-footer">
                                {{-- <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal"> Cancel --}}
                                {{-- </a> --}}
                                <button type="submit" class="btn btn-primary btn-5 ms-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                                        <path d="M12 5l0 14" />
                                        <path d="M5 12l14 0" />
                                    </svg>
                                    Update user
                                </button>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
