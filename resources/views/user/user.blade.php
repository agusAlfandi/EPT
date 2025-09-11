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
                            <h3 class="card-title mb-0" style="margin-right: 24px;">Manage Users</h3>
                            {{-- search --}}
                            <form method="GET" action="{{ route('user.index') }}" class="form-inline d-flex flex-row align-items-center" style="gap: 12px;">
                                <input class="form-control" type="search" name="nama"
                                    placeholder="Cari..."
                                    aria-label="Search" value="{{ request('nama') }}"
                                    style="border-radius: 5px; min-width: 300px; margin-right: 12px;" />
                                {{-- <select class="form-select" name="jenis_kelamin" style="min-width:120px; margin-right:12px;">
                                    <option value="">JK</option>
                                    <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select> --}}
                                <button class="btn btn-primary" type="submit" style="border-radius: 5px; margin-right: 12px; padding: 6px 20px;">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                                @if (request('nama'))
                                    <a href="{{ route('user.index') }}" class="btn btn-secondary" title="Reset Search"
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
                        Create Users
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
        const users = @json($users);
        const currentPage = {{ $users->currentPage() }};
        const perPage = {{ $users->perPage() }};
        const lastPage = {{ $users->lastPage() }};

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
                        id: "name",
                        header: "Nama",
                        width: 200
                    },
                    {
                        id: "username",
                        header: "Username",
                        width: 180
                    },
                    {
                        id: "email",
                        header: "Email",
                        adjust: true
                    },
                    {
                        id: "created_at",
                        header: "Created At",
                        adjust: true,
                        template: function(obj) {
                            if (!obj.created_at) return '';
                            // Format: yyyy-mm-dd hh:mm:ss => dd/mm/yyyy hh:mm
                            const d = new Date(obj.created_at.replace(' ', 'T'));
                            if (isNaN(d.getTime())) return obj.created_at;
                            const pad = n => n < 10 ? '0' + n : n;
                            return pad(d.getDate()) + '/' + pad(d.getMonth()+1) + '/' + d.getFullYear() + ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
                        }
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
                            return `<form method="POST" action="/user/${obj.uuid}" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                            <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                                            <input type="hidden" name="_method" value="POST">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>`;
                        }
                    }
                ],
                data: users
            });

            // Pagination
            const pagination = document.createElement('div');
            pagination.className = 'webix-pagination mt-3 d-flex justify-content-end gap-2';
            const totalInfo = document.createElement('div');
            totalInfo.className = 'text-muted';
            totalInfo.innerText = `Total data: {{ $users->total() }}`;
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
                window.location.href = `/user/${uuid}/edit`;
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
                                <form id="form-create-user" action="{{ route('user.store') }}" method="post" autocomplete="off" novalidate>
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nama</label>
                                            <input type="text" class="form-control" name="name" placeholder="Your name" required />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" name="username" placeholder="Your username" required />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-muted">(Boleh kosong)</span></label>
                                            <input type="text" class="form-control" name="email" placeholder="Your email" />
                                        </div>
                                         <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <input type="text" class="form-control" name="password" placeholder="Your password" required />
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
                                            Create new user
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
                const form = document.getElementById('form-create-user');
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
