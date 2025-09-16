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
                </div>

                <div class="card-body" style="height: auto; overflow:auto;">
                    <div id="webix_datatable" style="height:auto; width:100%; overflow-x:auto;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Inject CSS agar datatable bisa di-scroll horizontal di layar kecil
            const style = document.createElement('style');
            style.textContent = `
                @media (max-width: 700px) {
                    #webix_datatable {
                        width: 100vw !important;
                        min-width: 700px !important;
                        overflow-x: auto !important;
                    }
                }
            `;
            document.head.appendChild(style);

            webix.ui({
                container: "webix_datatable",
                rows: [{
                        view: "datatable",
                        id: "pendaftaranTable",
                        selectable: true,
                        scrollX: true,
                        autoheight: true,
                        pager: "pendaftaranPager",
                        fixedRowHeight:false,
                        rowLineHeight: 26,
                        resizeColumn: true,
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
                                    var page = $$("pendaftaranPager").data.page || 1;
                                    var size = $$("pendaftaranPager").data.size || 25;
                                    return ((page - 1) * size) + index + 1;
                                },
                            },
                            {
                                id: "name",
                                header: ["Nama", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "tempat_lahir",
                                header: ["Tempat Lahir", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "tanggal_lahir",
                                header: ["Tanggal Lahir", {
                                    content: "serverFilter"
                                }],
                                width: 100
                            },
                            {
                                id: "jenis_kelamin",
                                header: ["JK", {
                                    content: "serverFilter"
                                }],
                                adjust: true
                            },
                            {
                                id: "alamat",
                                header: ["Alamat", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "no_telepon",
                                header: ["No. Telepon", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            // {
                            //     id: "instansi",
                            //     header: ["Instansi", {
                            //         content: "serverFilter"
                            //     }],
                            //     fillspace: true
                            // },
                            // {
                            //     id: "kategori",
                            //     header: ["Kategori", {
                            //         content: "serverFilter"
                            //     }],
                            //     fillspace: true
                            // },
                            // {
                            //     id: "program_studi",
                            //     header: ["Program Studi", {
                            //         content: "serverFilter"
                            //     }],
                            //     fillspace: true
                            // },
                            // {
                            //     id: "nim",
                            //     header: ["NIM", {
                            //         content: "serverFilter"
                            //     }],
                            //     fillspace: true
                            // },
                            // {
                            //     id: "kelas",
                            //     header: ["Kelas", {
                            //         content: "serverFilter"
                            //     }],
                            //     fillspace: true
                            // },
                            {
                                id: "email",
                                header: ["Email", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "edit",
                                header: "Edit",
                                width: 50,
                                template: function(obj) {
                                    return `<button class='btn-edit btn btn-warning btn-sm' data-id='${obj.uuid}'>Edit</button>`;
                                }
                            },
                            {
                                id: "delete",
                                header: "Delete",
                                width: 70,
                                template: function(obj) {
                                    return `<form method="POST" action="/admin-pendaftaran/${obj.uuid}" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                                                    <input type="hidden" name="_token" value='${window.Laravel.csrfToken}'>
                                                    <input type="hidden" name="_method" value="POST">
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
                                "name", "tempat_lahir", "tanggal_lahir", "jenis_kelamin",
                                "alamat", "no_telepon",
                                "instansi", "email", "kategori", "program_studi", "nim", "kelas"
                            ];

                            filterFields.forEach(function(key) {
                                const filter = this.getFilter(key);
                                if (filter && filter.value && filter.value.trim() !== '') {
                                    queryParams.append(key, filter.value.trim());
                                }
                            }, this);

                            return webix.ajax().headers({
                                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                                    'Accept': 'application/json',
                                }).get(`/admin-pendaftaran?${queryParams.toString()}`)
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
                        onAfterLoad:function(){
                            // this.hideOverlay();
                            this.adjustRowHeight();
                            var jRole=this.data.order.length;
                            $("#jRole").html(jRole);

                             // Simpan id kolom filter terakhir yang difokuskan user
                                        if (!window.lastFocusedFilterColumnId) window.lastFocusedFilterColumnId = null;
                                        var self = this;
                                        var columns = self.config.columns;
                                        columns.forEach(function(col) {
                                            if (col.header && col.header[1] && col.header[1].content === "serverFilter") {
                                                var input = self.getFilter(col.id);

                                                if (input && !input._focusListenerAdded) {
                                                    input.addEventListener("focus", function() {
                                                        window.lastFocusedFilterColumnId = col.id;
                                                    });
                                                    input._focusListenerAdded = true;
                                                }
                                            }
                                        });
                                        // Setelah render, fokuskan ke input filter sesuai id kolom terakhir yang difokuskan user
                                        if (window.lastFocusedFilterColumnId) {
                                            var input = self.getFilter(window.lastFocusedFilterColumnId);
                                            // console.log("Focusing input:", window.lastFocusedFilterColumnId, input);
                                            if (input) input.focus();
                                        }
                        },
                        },
                    },
                    {
                        view: "pager",
                        id: "pendaftaranPager",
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

            // Responsive: adjust datatable on window resize
            window.addEventListener('resize', function() {
                // if ($$('pendaftaranTable')) {
                //     // Atur ulang lebar container agar tetap bisa di-scroll horizontal
                //     var container = document.getElementById('webix_datatable');
                //     if (window.innerWidth <= 700) {
                //         container.style.width = '100vw';
                //         container.style.minWidth = '700px';
                //         container.style.overflowX = 'auto';
                //     } else {
                //         container.style.width = '100%';
                //         container.style.minWidth = '';
                //         container.style.overflowX = '';
                //     }
                //     $$('pendaftaranTable').adjust();
                // }
                if ($$('pendaftaranTable')) {
                    $$('pendaftaranTable').adjust();
                    // Auto-refresh data tanpa reload manual
                    $$('pendaftaranTable').clearAll();
                    $$('pendaftaranTable').load($$('pendaftaranTable').config.url);
                }
            });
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
                                            <input type="text" class="form-control" name="name" placeholder="Your daftar name" required />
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
                                                <label class="form-label">Instansi</label>
                                                <input type="text" class="form-control" name="instansi" required />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="email" required />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kategori</label>
                                                <select class="form-select" name="kategori" id="kategori" required>
                                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                                    <option value="Mahasiswa">Mahasiswa</option>
                                                    <option value="Dosen">Dosen</option>
                                                    <option value="Tendik">Tendik</option>
                                                    <option value="Umum">Umum</option>
                                                </select>
                                                <div id="mahasiswa-extra" style="display:none; margin-top:16px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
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

                // Setup form validation immediately after creating modal
                const form = document.getElementById('form-create-peserta');
                if (form && !form._validationSetup) {
                    form.addEventListener('submit', function(e) {
                        if (!form.checkValidity()) {
                            e.preventDefault();
                            form.reportValidity();
                        }
                    });
                    form._validationSetup = true; // Mark as setup to avoid duplicates
                }
            }

            // Show modal using Bootstrap's native method
            // const bootstrapModal = new bootstrap.Modal(modal);
            // bootstrapModal.show();

            // Setup kategori change handler (only if not already setup)
            var kategori = document.getElementById('kategori');
            var extra = document.getElementById('mahasiswa-extra');
            if (kategori && !kategori._changeSetup) {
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
                kategori._changeSetup = true; // Mark as setup
            }

             // Show modal secara manual tanpa Bootstrap JS
                        modal.classList.add('show');
                        modal.style.display = 'block';
                        modal.style.zIndex = '1050';
                        modal.removeAttribute('aria-hidden');
                        modal.setAttribute('aria-modal', 'true');
                        // Tambah shadow pada modal
                        const modalContent = modal.querySelector('.modal-content');
                        if (modalContent) {
                            modalContent.style.boxShadow = '0 0 32px 8px rgba(0,0,0,0.25), 0 2px 8px rgba(0,0,0,0.15)';
                        }

                        // Optional: close modal jika klik tombol close
                        const closeBtn = modal.querySelector('.btn-close');
                        if (closeBtn && !closeBtn._closeSetup) {
                            closeBtn.addEventListener('click', function() {
                                modal.classList.remove('show');
                                modal.style.display = 'none';
                                modal.setAttribute('aria-hidden', 'true');
                                modal.removeAttribute('aria-modal');
                                // Sembunyikan overlay
                                if (overlay) {
                                    overlay.style.opacity = '0';
                                    setTimeout(function() {
                                        overlay.style.display = 'none';
                                    }, 200);
                                }
                            });
                            closeBtn._closeSetup = true;
                        }

        });
    </script>
@endsection
