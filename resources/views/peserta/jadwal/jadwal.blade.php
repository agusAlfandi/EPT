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
                        <h3 class="card-title mb-0" style="margin-right: 24px;">List Jadwal</h3>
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
                </div>

                <div class="card-body" style="height: auto;">
                    <div id="webix_datatable" style="height:auto; width:100%;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}'
        }

        document.addEventListener("DOMContentLoaded", function() {
            // CSS responsif untuk datatable: shrink fit ke layar mobile tanpa scroll horizontal
            const style = document.createElement('style');
            style.textContent = `
                @media (max-width: 700px) {
                    #webix_datatable {
                        width: 100% !important;
                        min-width: unset !important;
                        overflow-x: unset !important;
                    }
                    #webix_datatable .webix_hcell {
                        font-size: 11px !important;
                        font-weight: 600 !important;
                        text-align: center !important;
                        padding: 3px 1px !important;
                        background: #f8f9fa !important;
                        border-bottom: 1px solid #e0e0e0 !important;
                    }
                    #webix_datatable .webix_cell {
                        font-size: 10px !important;
                        padding: 3px 1px !important;
                        text-align: center !important;
                        word-break: break-word !important;
                        border-bottom: 1px solid #f0f0f0 !important;
                    }
                    #webix_datatable .btn, #webix_datatable button, #webix_datatable .btn-sm {
                        font-size: 9px !important;
                        padding: 2px 4px !important;
                        margin: 0 1px !important;
                        min-width: 30px !important;
                        border-radius: 3px !important;
                    }
                    #webix_datatable .btn-edit { background: #ffc107 !important; color: #000 !important; border: none !important; }
                    #webix_datatable .btn-danger { background: #dc3545 !important; color: #fff !important; border: none !important; }
                }
            `;
            document.head.appendChild(style);

            webix.ui({
                container: "webix_datatable",
                rows: [{
                        view: "datatable",
                        id: "jadwalTable",
                        selectable: true,
                        autoheight: true,
                        resizeColumn: true,
                        pager: "jadwalPager",
                        fixedRowHeight: false,
                        rowLineHeight: 26,
                        columns: [
                            { id: "uuid", header: "", width: 0, hidden: true },
                            { header: "No", width: 45, css: "center", template: function(obj, common, value, config, index) {
                                var page = $$("jadwalPager").data.page || 1;
                                var size = $$("jadwalPager").data.size || 25;
                                return ((page - 1) * size) + index + 1;
                            }},
                            { id: "judul_jadwal", header: ["Judul Jadwal", { content: "serverFilter" }], fillspace: true, minWidth: 60, adjust: true, css: "center" },
                            { id: "tgl_awal", header: ["Tanggal Awal", { content: "serverFilter" }], fillspace: true, minWidth: 60, adjust: true, css: "center" },
                            { id: "tgl_akhir", header: ["Tanggal Akhir", { content: "serverFilter" }], fillspace: true, minWidth: 60, adjust: true, css: "center" },
                            { id: "lokasi", header: ["Lokasi", { content: "serverFilter" }], fillspace: true, minWidth: 60, adjust: true, css: "center" },
                            { id: "keterangan", header: ["Keterangan", { content: "serverFilter" }], fillspace: true, minWidth: 60, adjust: true, css: "center" }
                        ],
                        url: function(params) {
                            var page = params && params.start !== undefined ? Math.floor(params.start / 25) + 1 : 1;
                            let queryParams = new URLSearchParams();
                            queryParams.append('page', page);
                            const filterFields = ["judul_jadwal", "tgl_awal", "tgl_akhir", "lokasi", "keterangan"];
                            filterFields.forEach(function(key) {
                                const filter = this.getFilter(key);
                                if (filter && filter.value && filter.value.trim() !== '') {
                                    queryParams.append(key, filter.value.trim());
                                }
                            }, this);
                            return webix.ajax().headers({
                                    'X-CSRF-TOKEN': window.Laravel.csrfToken,
                                    'Accept': 'application/json',
                                }).get(`/jadwal-peserta?${queryParams.toString()}`)
                                .then(function(data) {
                                    var json = data.json();
                                    window.lastTotalData = json.total;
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
                                    if (input) input.focus();
                                }
                            }
                        }
                    },
                    {
                        view: "pager",
                        id: "jadwalPager",
                        size: 25,
                        group: 3,
                        template: function(obj, common) {
                            var pagerHtml =
                                common.first(obj, common) + " " +
                                common.prev(obj, common) + " " +
                                common.pages(obj, common) + " " +
                                common.next(obj, common) + " " +
                                common.last(obj, common);
                            var total = window.lastTotalData || 0;
                            return (
                                '<div style="display:flex;align-items:center;justify-content:space-between;gap:12px;width:100%;height:35px;padding:0 10px;">' +
                                '<div class="pager-controls">' + pagerHtml + '</div>' +
                                '<div class="pager-total" style="font-weight:700;color:#333;">Total: ' + total + '</div>' +
                                '</div>'
                            );
                        }
                    }
                ]
            });
            // Responsive: adjust datatable on window resize
            window.addEventListener('resize', function() {
                if ($$('jadwalTable')) {
                    $$('jadwalTable').adjust();
                    // Auto-refresh data tanpa reload manual
                    $$('jadwalTable').clearAll();
                    $$('jadwalTable').load($$('jadwalTable').config.url);
                }
            });

             // Responsive: adjust datatable on window resize
            // window.addEventListener('resize', function() {
            //     if ($$('userTable')) {
            //         $$('userTable').adjust();
            //         // Auto-refresh data tanpa reload manual
            //         $$('userTable').clearAll();
            //         $$('userTable').load($$('userTable').config.url);
            //     }
            // });
        });

    </script>
@endsection
