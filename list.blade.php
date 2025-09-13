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
                        <h3 class="card-title mb-0" style="margin-right: 24px;">List Peserta</h3>
                       <div class="d-flex flex-row align-items-center gap-2 w-">
                            <select id="select-peserta" class="form-select" style="min-width:300px; max-width:500px; width:100%;"></select>
                            <button id="btn-tambah-peserta" class="btn btn-primary" style="width: 250px;">Tambah Peserta</button>
                        </div>
                    </div>
                    {{-- <a href="#" id="btn-daftar" class="btn btn-primary btn-5 d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-2">
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Create Peserta
                    </a> --}}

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
        window.jadwalUuid = '{{ $jadwal->uuid }}';

        const List = @json($List);
        const currentPage = {{ $List->currentPage() }};
        const perPage = {{ $List->perPage() }};
        const lastPage = {{ $List->lastPage() }};

        // Load user list for select option
        function loadUserOptions() {
            const jadwalUuid = window.jadwalUuid; // Ambil uuid jadwal dari Blade
            fetch(`/users/list?jadwal_uuid=${jadwalUuid}`)
                .then(res => res.json())
                .then(users => {
                    const select = document.getElementById('select-peserta');
                    select.innerHTML = `<option value="" selected disabled>Pilih Peserta</option>` +
                        users.map(u => `<option value="${u.uuid}">${u.name} (${u.username})</option>`).join('');
                });
        }

        // Tambah peserta ke jadwal
        function tambahPeserta() {
            const pesertaUuid = document.getElementById('select-peserta').value;
            if (!pesertaUuid) {
                alert('Silakan pilih peserta terlebih dahulu!');
                return;
            }
            const urlParts = window.location.pathname.split('/');
            const jadwalUuid = urlParts[urlParts.length - 1];
            fetch(`/jadwal/${jadwalUuid}/add-peserta`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.Laravel.csrfToken
                },
                body: JSON.stringify({ peserta_uuid: pesertaUuid })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message || 'Peserta berhasil ditambahkan.');
                    location.reload();
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            loadUserOptions();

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
                        id: "name",
                        header: "Nama",
                        width: 200,
                        template: function(obj) {
                            return obj.user ? obj.user.name : '';
                        },
                    },
                    {
                        id: "username",
                        header: "Username",
                        width: 180,
                        template: function(obj) {
                            return obj.user ? obj.user.username : '';
                        },
                    },
                    {
                        id: "email",
                        header: "Email",
                        adjust: true,
                        template: function(obj) {
                            return obj.user ? obj.user.email : '';
                        },
                    },
                    // {
                    //     id: "edit",
                    //     header: "Edit",
                    //     width: 80,
                    //     template: function(obj) {
                    //         return `<button class='btn-edit btn btn-warning btn-sm' data-id='${obj.uuid}'>Edit</button>`;
                    //     }
                    // },
                    {
                        id: "delete",
                        header: "Delete",
                        width: 100,
                        template: function(obj) {
                            return `<form method="POST" action="/users/${obj.uuid}" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                            <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>`;
                        }
                    }
                ],
                data: List
            });

            // Pagination
            const pagination = document.createElement('div');
            pagination.className = 'webix-pagination mt-3 d-flex justify-content-end gap-2';
            const totalInfo = document.createElement('div');
            totalInfo.className = 'text-muted';
            totalInfo.innerText = `Total data: {{ $List->total() }}`;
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

            // Event handler tombol tambah peserta
            document.getElementById('btn-tambah-peserta').addEventListener('click', function() {
                tambahPeserta();
            });

            // Event handler tombol edit
            document.addEventListener("click", function(e) {
                if (e.target.classList.contains("btn-edit")) {
                    const uuid = e.target.getAttribute("data-id");
                    window.location.href = `/admin-pendaftaran/${uuid}/edit`;
                }
            });
        });
    </script>
@endsection
