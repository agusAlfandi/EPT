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
        // console.log("Loading users for jadwal:", window.jadwalUuid);

        // Load user list for select option
        function loadUserOptions() {
            const jadwalUuid = window.jadwalUuid; // Ambil uuid jadwal dari Blade
            // console.log("Fetching users for/ jadwal UUID:", jadwalUuid);

            fetch(`/users/list?jadwal_uuid=${jadwalUuid}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(res => {
                    // console.log("Response status:", res.status);
                    if (!res.ok) {
                        throw new Error(`HTTP error! status: ${res.status}`);
                    }
                    return res.json();
                })
                .then(users => {
                    // console.log("Received users:", users);
                    const select = document.getElementById('select-peserta');
                    select.innerHTML = `<option value="" selected disabled>Pilih Peserta</option>` +
                        users.map(u => `<option value="${u.uuid}">${u.name} (${u.username})</option>`).join('');
                })
                .catch(error => {
                    console.error("Error fetching users:", error);
                });
        }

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
            webix.ui({
                container: "webix_datatable",
                rows: [{
                        view: "datatable",
                        id: "listTable",
                        selectable: true,
                        scrollX: true,
                        autoheight: true,
                        pager: "listPager",
                        fixedRowHeight: false,
                        rowLineHeight: 26,
                        columns: [{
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
                                    var page = $$("listPager").data.page || 1;
                                    var size = $$("listPager").data.size || 25;
                                    return ((page - 1) * size) + index + 1;
                                },
                            },
                            {
                                id: "name",
                                header: ["Nama", {
                                    content: "serverFilter"
                                }],
                                width: 200,
                                template: function(obj) {
                                return obj.user ? obj.user.name : '';
                                },
                            },
                            {
                                id: "username",
                                header: ["Username", {
                                    content: "serverFilter"
                                }],
                                width: 180,
                                template: function(obj) {
                                    return obj.user ? obj.user.username : '';
                                }
                            },
                            {
                                id: "email",
                                header: ["Email", {
                                    content: "serverFilter"
                                }],
                                width: 300,
                                template: function(obj) {
                                    return obj.user ? obj.user.email : '';
                                }
                            },
                            // {
                            //     id: "edit",
                            //     header: "Edit",
                            //     width: 80,
                            //     template: function(obj) {
                            //         return `<button class='btn-edit btn btn-warning btn-sm' data-id='${obj.uuid}'>Edit</button>`;
                            //     }
                            // },
                            // {
                            //     id: "detail",
                            //     header: "Detail",
                            //     width: 100,
                            //     template: function(obj) {
                            //         return `<form method="GET" action="/list-peserta/${obj.uuid}">
                            //             <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                            //             <input type="hidden" name="_method" value="GET">
                            //             <button type="submit" class="btn btn-info btn-sm">Detail</button>
                            //             </form>`;
                            //     }
                            // },
                            {
                                id: "delete",
                                header: "Delete",
                                width: 100,
                                template: function(obj) {
                                    return `<form method="POST" action="/jadwal/${obj.uuid}" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                                    <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>`;
                                }
                            }
                        ],
                        url: function(params) {
                            var page = params && params.start !== undefined ?
                                Math.floor(params.start / 25) + 1 :
                                1;

                            let queryParams = new URLSearchParams();
                            queryParams.append('page', page);

                            // Get all filters
                            const filterFields = [
                                "name", "username", "email"
                            ];

                            filterFields.forEach(function(key) {
                                const filter = this.getFilter(key);
                                if (filter && filter.value && filter.value.trim() !== '') {
                                    queryParams.append(key, filter.value.trim());
                                }
                            }, this);

                            // Ambil uuid jadwal dari window.jadwalUuid (bukan obj.uuid)
                            const jadwalUuid = window.jadwalUuid;
                            return webix.ajax().headers({
                                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                                    'Accept': 'application/json',
                                }).get(`/list-peserta/${jadwalUuid}?${queryParams.toString()}`)
                                .then(function(data) {
                                    var json = data.json();
                                    window.lastTotalData = json.total;
                                    // console.log("Fetched data:", json);
                                    return {
                                        data: json.data,
                                        pos: (json.current_page - 1) * json.per_page,
                                        total_count: json.total
                                    };
                                })
                                .catch((err) => {
                                    console.log(err);
                                    alert("Failed to fetch data. Please try again.");
                                    return {
                                        data: [],
                                        pos: 0,
                                        total_count: 0
                                    };
                                });
                        },
                        on: {
                            onAfterLoad: function() {
                            this.adjustRowHeight();
                            var jRole = this.data.order.length;
                            $("#jRole").html(jRole);
                        },
                        }
                    },
                    {
                        view: "pager",
                        id: "listPager",
                        size: 25,
                        group: 3,
                        template: function(obj, common) {
                            var pagerHtml =
                                common.first(obj, common) +
                                " " +
                                common.prev(obj, common) +
                                " " +
                                common.pages(obj, common) +
                                " " +
                                common.next(obj, common) +
                                " " +
                                common.last(obj, common);
                            var total = window.lastTotalData || 0;
                            return (
                                '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;height:35px;padding:0 10px;">' +
                                '<div class="pager-controls">' + pagerHtml + '</div>' +
                                '<div class="pager-total" style="font-weight:700;color:#333;">Total: ' +
                                total +
                                '</div>' +
                                '</div>'
                            );
                        }
                    }
                ]
            });

            // Load user options after Webix is ready
            loadUserOptions();
        });
    </script>
@endsection
