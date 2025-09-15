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
                        <h3 class="card-title mb-0" style="margin-right: 24px;">Manage User</h3>
                    </div>
                    <a href="#" id="btn-daftar" class="btn btn-primary btn-5 d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-2">
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        Create User
                    </a>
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

        document.addEventListener("DOMContentLoaded", function() {
            webix.ui({
                container: "webix_datatable",
                rows: [{
                        view: "datatable",
                        id: "userTable",
                        selectable: true,
                        scrollX: true,
                        autoheight: true,
                        pager: "userPager",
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
                                    var page = $$("userPager").data.page || 1;
                                    var size = $$("userPager").data.size || 25;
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
                                id: "username",
                                header: ["Username", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "email",
                                header: ["Email", {
                                    content: "serverFilter"
                                }],
                                fillspace: true
                            },
                            {
                                id: "created_at",
                                header: ["Created At", { content: "serverFilter" }],
                                fillspace: true,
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
                        url: function(params) {
                            var page = params && params.start !== undefined ?
                                Math.floor(params.start / 25) + 1 :
                                1;

                            let queryParams = new URLSearchParams();
                            queryParams.append('page', page);

                            // Get all filters
                            const filterFields = [
                                "name", "username", "email", "created_at"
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
                                }).get(`/user?${queryParams.toString()}`)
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
                        },
                        },
                    },
                    {
                        view: "pager",
                        id: "userPager",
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
                if ($$('userTable')) {
                    $$('userTable').adjust();
                    // Auto-refresh data tanpa reload manual
                    $$('userTable').clearAll();
                    $$('userTable').load($$('userTable').config.url);
                }
            });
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
            let modal = document.getElementById('modal-create-user');
            if (!modal) {
                // Create modal dynamically
                const modalHTML = `
                    <div class="modal fade" id="modal-create-user" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">New User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form id="form-create-user" action="{{ route('user.store') }}" method="post" autocomplete="off" novalidate>
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name" placeholder="Your user name" required />
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="username" placeholder="Your username" required />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Email (boleh kosong)</label>
                                                    <input type="email" class="form-control" name="email"/>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <input type="text" class="form-control" name="password" placeholder="Your password" required />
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
                modal = document.getElementById('modal-create-user');

                // Setup form validation immediately after creating modal
                const form = document.getElementById('form-create-user');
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
