<div class="page-header d-print-none" aria-label="Page header">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">Overview</div>
                <h2 class="page-title">EPT</h2>
              </div>
              <!-- Page title actions -->
              <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                  {{-- <span class="d-none d-sm-inline">
                    <a href="#" class="btn btn-1"> New view </a>
                  </span> --}}

                  <a
                    href="#"
                    class="btn btn-primary btn-6 d-sm-none btn-icon"
                    data-bs-toggle="modal"
                    data-bs-target="#modal-report"
                    aria-label="Create new report"
                  >
                    <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      class="icon icon-2"
                    >
                      <path d="M12 5l0 14" />
                      <path d="M5 12l14 0" />
                    </svg>
                  </a>

                  <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 p-0 px-2" data-bs-toggle="dropdown" aria-label="Open user menu">
                <span class="avatar avatar-sm" style="background-image: url(./static/avatars/000m.jpg)"> </span>
                <div class="d-none d-xl-block ps-2">
                <div>
                    @if(auth('admin')->check())
                      {{ auth('admin')->user()->nama }}
                    @elseif(auth('web')->check())
                    <div class="d-flex flex-column justify-content-center align-items-center text-center gap-2" style="padding-top: 15px;">
                      {{ auth('web')->user()->name }}
                      <p style="margin-left: 10px; margin-top: 0;" class="d-flex align-items-center text-center">
                       Status: {!! auth('web')->user()->is_active ? '<span class="badge bg-success text-white ms-2">Aktif</span>' : '<span class="badge bg-secondary text-white ms-2">Tidak Aktif</span>' !!}
                      </p>
                    </div>
                    @endif
                  </div>
                  {{-- <div class="mt-1 small text-secondary">UI Designer</div> --}}
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                {{-- <a href="#" class="dropdown-item">Status</a>
                <a href="./profile.html" class="dropdown-item">Profile</a>
                <a href="#" class="dropdown-item">Feedback</a>
                <div class="dropdown-divider"></div>
                <a href="./settings.html" class="dropdown-item">Settings</a> --}}
                @if(auth('admin')->check())
                  <a href="{{ route('admin.logout') }}" class="dropdown-item">Logout</a>
                @elseif(auth('web')->check())
                  <a href="{{ route('logout') }}" class="dropdown-item">Logout</a>
                @endif
              </div>
            </div>

                </div>
              </div>
            </div>
          </div>
        </div>
