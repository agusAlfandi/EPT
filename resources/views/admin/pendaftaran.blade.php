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
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex flex-row align-items-center gap-3">
                            <h3 class="card-title mb-0" style="margin-right: 24px;">Manage Data Peserta</h3>
                            {{-- search --}}
                            <form method="GET" action="{{ route('admin.pendaftaran') }}" class="form-inline d-flex flex-row align-items-center" style="gap: 12px;">
                                <input class="form-control" type="search" name="nama"
                                    placeholder="Cari..."
                                    aria-label="Search" value="{{ request('nama') }}"
                                    style="border-radius: 5px; min-width: 300px; margin-right: 12px;" />
                                <select class="form-select" name="jenis_kelamin" style="min-width:120px; margin-right:12px;">
                                    <option value="">JK</option>
                                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <button class="btn btn-primary" type="submit" style="border-radius: 5px; margin-right: 12px; padding: 6px 20px;">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                                @if (request('nama') || request('jenis_kelamin'))
                                    <a href="{{ route('admin.pendaftaran') }}" class="btn btn-secondary" title="Reset Search"
                                        style="border-radius: 5px; margin-left: 12px; padding: 6px 20px;">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                @endif
                            </form>
                            {{-- search --}}
                        </div>
                    <a href="#" id="btn-daftar" class="btn btn-primary btn-5 d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-2">
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Create Peserta
                    </a>

                    {{-- Tombol Edit di Webix datatable, bukan di Blade --}}
                </div>

                <div class="card-body" style="height: auto; overflow:auto;">
                    <div id="webix_datatable" style="height:auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        }
        const pendaftarans = @json($pendaftarans);
        const currentPage = {{ $pendaftarans->currentPage() }};
        const perPage = {{ $pendaftarans->perPage() }};
        const lastPage = {{ $pendaftarans->lastPage() }};

        document.addEventListener("DOMContentLoaded", function() {
            webix.ui({
                view: "datatable",
                container: "webix_datatable",
                selectable: true,
                scrollX: true,
                autoheight: true,
                columns: [
                    // ...existing columns...
                    {
                        id: "uuid",
                        header: "",
                        width: 0,
                        hidden: true
                    },
                    {
                        header: "No",
                        width: 50,
                        css: "center",
                        template: function(obj, common, value, config, index) {
                            return ((currentPage - 1) * perPage) + index + 1;
                        },
                    },
                    {
                        id: "nama",
                        header: "Nama",
                        width: 200
                    },
                    {
                        id: "tempat_lahir",
                        header: "Tempat Lahir",
                        width: 180
                    },
                    {
                        id: "tanggal_lahir",
                        header: "Tanggal Lahir",
                        adjust: true,
                        format: webix.i18n.dateFormatStr
                    },
                    {
                        id: "jenis_kelamin",
                        header: "JK",
                        adjust: true
                    },
                    {
                        id: "alamat",
                        header: "Alamat",
                        width: 250
                    },
                    {
                        id: "no_telepon",
                        header: "No. Telepon",
                        width: 150
                    },
                    {
                        id: "asal_sekolah",
                        header: "Asal Sekolah",
                        width: 180
                    },
                    {
                        id: "program_studi",
                        header: "Program Studi",
                        width: 180
                    },
                    {
                        id: "email",
                        header: "Email",
                        width: 200
                    },
                    {
                        id: "edit",
                        header: "Edit",
                        width: 80,
                        template: function(obj) {
                            return `<button class='btn-edit btn btn-warning btn-sm' data-id='${obj.uuid}'>Edit</button>`;
                        }
                    },
                    {
                        id: "delete",
                        header: "Delete",
                        width: 100,
                        template: function(obj) {
                            return `<form method="POST" action="/admin-pendaftaran/${obj.uuid}" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                            <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                                            <input type="hidden" name="_method" value="POST">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>`;
                        }
                    }
                ],
                data: pendaftarans
            });

            // Pagination
            const pagination = document.createElement('div');
            pagination.className = 'webix-pagination mt-3 d-flex justify-content-end gap-2';
            const totalInfo = document.createElement('div');
            totalInfo.className = 'text-muted';
            totalInfo.innerText = `Total data: {{ $pendaftarans->total() }}`;
            const bottomBar = document.createElement('div');
            bottomBar.className = 'd-flex justify-content-between align-items-center';
            bottomBar.appendChild(totalInfo);
            bottomBar.appendChild(pagination);
            const maxPages = 3;
            let startPage = Math.max(1, currentPage - Math.floor(maxPages / 2));
            let endPage = startPage + maxPages - 1;
            if (endPage > lastPage) {
                endPage = lastPage;
                startPage = Math.max(1, endPage - maxPages + 1);
            }
            const leftArrow = document.createElement('button');
            leftArrow.className = 'btn btn-sm btn-outline-primary';
            leftArrow.innerHTML = '&laquo;';
            leftArrow.disabled = currentPage === 1;
            leftArrow.onclick = function() {
                if (currentPage > 1) window.location.href = `?page=${currentPage - 1}`;
            };
            pagination.appendChild(leftArrow);
            for (let i = startPage; i <= endPage; i++) {
                const btn = document.createElement('button');
                btn.className = 'btn btn-sm ' + (i === currentPage ? 'btn-primary' : 'btn-outline-primary');
                btn.innerText = i;
                btn.onclick = function() {
                    window.location.href = `?page=${i}`;
                };
                pagination.appendChild(btn);
            }
            const rightArrow = document.createElement('button');
            rightArrow.className = 'btn btn-sm btn-outline-primary';
            rightArrow.innerHTML = '&raquo;';
            rightArrow.disabled = currentPage === lastPage;
            rightArrow.onclick = function() {
                if (currentPage < lastPage) window.location.href = `?page=${currentPage + 1}`;
            };
            pagination.appendChild(rightArrow);
            document.getElementById('webix_datatable').parentNode.appendChild(bottomBar);
        });

        // Event handler tombol edit
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("btn-edit")) {
                const uuid = e.target.getAttribute("data-id");
                window.location.href = `/admin-pendaftaran/${uuid}/edit`;
            }
        });

        // Event handler tombol daftar - create modal dynamically
        document.getElementById('btn-daftar').addEventListener('click', function(e) {
            e.preventDefault();

            // Check if modal already exists
            let modal = document.getElementById('modal-create-peserta');
            if (!modal) {
                // Create modal dynamically
                const modalHTML = `
                    <div class="modal fade" id="modal-create-peserta" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">New Daftar</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="form-create-peserta" action="{{ route('admin.pendaftaran.store') }}" method="post" autocomplete="off" novalidate>
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="nama" placeholder="Your daftar name" required />
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tempat lahir</label>
                                                    <input type="text" class="form-control" name="tempat_lahir" placeholder="Your tempat lahir" required />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Tanggal lahir</label>
                                                    <input type="date" class="form-control" name="tanggal_lahir" required />
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Kelamin</label>
                                                <select class="form-select" name="jenis_kelamin" required>
                                                    <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                                    <option value="L">Laki-laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <textarea class="form-control" rows="2" name="alamat" required></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">No. Telepon</label>
                                                <input type="text" class="form-control" name="no_telepon" required />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Asal Sekolah</label>
                                                <input type="text" class="form-control" name="asal_sekolah" required />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" required />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Pendidikan Terakhir</label>
                                                <select class="form-select" name="pendidikan_terakhir" required>
                                                    <option value="" selected disabled>-- Pilih Pendidikan Terakhir --</option>
                                                    <option value="SD">SD</option>
                                                    <option value="SMP">SMP</option>
                                                    <option value="SMA">SMA</option>
                                                    <option value="D1">D1</option>
                                                    <option value="D2">D2</option>
                                                    <option value="D3">D3</option>
                                                    <option value="S1">S1</option>
                                                    <option value="S2">S2</option>
                                                    <option value="S3">S3</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Program Studi</label>
                                                <input type="text" class="form-control" name="program_studi" required />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal"> Cancel </a>
                                        <button type="submit" class="btn btn-primary btn-5 ms-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="icon icon-2">
                                                <path d="M12 5l0 14" />
                                                <path d="M5 12l14 0" />
                                            </svg>
                                            Create new daftar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                `;

                // Add modal to body
                document.body.insertAdjacentHTML('beforeend', modalHTML);
                modal = document.getElementById('modal-create-peserta');
            }
            $(modal).modal('show');

             // Add required validation for modal form
            setTimeout(function() {
                const form = document.getElementById('form-create-peserta');
                if (form) {
                    form.addEventListener('submit', function(e) {
                        if (!form.checkValidity()) {
                            e.preventDefault();
                            form.reportValidity();
                        }
                    });
                }
            }, 500);
        });

    </script>
@endsection
