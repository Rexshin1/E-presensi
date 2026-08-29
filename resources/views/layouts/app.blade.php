<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Absensi Karyawan | @yield('title', 'Dashboard')</title>
  
  <!-- Favicon -->
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" type="image/x-icon">
  
  <!-- Color modes -->
  <script src="{{ asset('assets/js/vendors/color-modes.js') }}"></script>
  <script>
    if (localStorage.getItem('sidebarExpanded') === 'false') {
      document.documentElement.classList.add('collapsed');
      document.documentElement.classList.remove('expanded');
    } else {
      document.documentElement.classList.remove('collapsed');
      document.documentElement.classList.add('expanded');
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&display=swap" />

  <!-- Libs CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.45.0/tabler-icons.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css" />

  <!-- Theme CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}" />
  
  @yield('styles')
</head>

<body>
  <!-- Vertical Sidebar Container -->
  <div>
    <div id="miniSidebar">
      <div class="brand-logo">
        <a class="d-none d-md-flex align-items-center gap-2" href="{{ route('absen.create') }}">
          <img src="{{ asset('assets/images/brand/logo/logo-icon.svg') }}" alt="logo" />
          <span class="fw-bold fs-4 site-logo-text">E-Presensi</span>
        </a>
      </div>
      <ul class="navbar-nav flex-column">
        <li class="nav-item">
          <div class="nav-heading">Navigasi</div>
          <hr class="mx-5 nav-line mb-1" />
        </li>

        <!-- Dashboard Admin -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-layout-dashboard">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M4 4h6v8h-6z" />
                <path d="M4 16h6v4h-6z" />
                <path d="M14 12h6v8h-6z" />
                <path d="M14 4h6v4h-6z" />
              </svg>
            </span>
            <span class="text">Dashboard</span>
          </a>
        </li>

        <li class="nav-item">
          <div class="nav-heading mt-2">Operasional</div>
          <hr class="mx-5 nav-line mb-1" />
        </li>

        <!-- Rekap Absensi -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}" href="{{ route('admin.absensi.index') }}">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-check">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6" />
                <path d="M16 3v4" />
                <path d="M8 3v4" />
                <path d="M4 11h16" />
                <path d="M15 19l2 2l4 -4" />
              </svg>
            </span>
            <span class="text">Rekap Absensi</span>
          </a>
        </li>

        <li class="nav-item">
          <div class="nav-heading mt-2">Master Data</div>
          <hr class="mx-5 nav-line mb-1" />
        </li>

        <!-- Karyawan -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.karyawan.*') ? 'active' : '' }}" href="{{ route('admin.karyawan.index') }}">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M9 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                <path d="M21 21v-2a4 4 0 0 1 -3 -3.85" />
              </svg>
            </span>
            <span class="text">Karyawan</span>
          </a>
        </li>

        <!-- Departemen -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.departemen.*') ? 'active' : '' }}" href="{{ route('admin.departemen.index') }}">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-building">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 21l18 0" />
                <path d="M9 8l1 0" />
                <path d="M9 12l1 0" />
                <path d="M9 16l1 0" />
                <path d="M14 8l1 0" />
                <path d="M14 12l1 0" />
                <path d="M14 16l1 0" />
                <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16" />
              </svg>
            </span>
            <span class="text">Departemen</span>
          </a>
        </li>

        <!-- Lokasi Kantor -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.lokasi-kantor.*') ? 'active' : '' }}" href="{{ route('admin.lokasi-kantor.index') }}">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
                <path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
              </svg>
            </span>
            <span class="text">Lokasi Kantor</span>
          </a>
        </li>

        <li class="nav-item">
          <div class="nav-heading mt-2">Menu Karyawan</div>
          <hr class="mx-5 nav-line mb-1" />
        </li>

        <!-- Form Absensi -->
        <li class="nav-item">
          <a class="nav-link" href="{{ route('absen.create') }}" target="_blank">
            <span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-external-link">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6" />
                <path d="M11 13l9 -9" />
                <path d="M15 4h5v5" />
              </svg>
            </span>
            <span class="text">Form Absensi <i class="ti ti-external-link ms-1" style="font-size:0.7rem;"></i></span>
          </a>
        </li>

        <!-- Bottom User Card (Original Dasher UI Component) -->
        <li>
          <div class="text-center py-5 upgrade-ui">
            <div>
              <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="user" class="avatar avatar-md rounded-circle">
              <div class="my-3">
                <h5 class="mb-1 fs-6 fw-bold">{{ auth()->user()?->name ?? 'Admin' }}</h5>
                <span class="text-secondary small d-block text-truncate px-2">{{ auth()->user()?->email ?? 'Administrator' }}</span>
              </div>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>

  <!-- Main Content Area -->
  <div id="content" class="position-relative h-100">
    <!-- Navbar / Header -->
    <div class="navbar-glass navbar navbar-expand-lg px-0 px-lg-4">
      <div class="container-fluid px-lg-0">
        <div class="d-flex align-items-center gap-4">
          <!-- Sidebar collapse/expand button -->
          <div class="d-none d-lg-block">
            <a class="sidebar-toggle d-flex texttooltip p-3" href="javascript:void(0)" id="sidebarToggleBtn">
              <span class="collapse-mini">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-bar-left text-secondary">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M4 12l10 0" />
                  <path d="M4 12l4 4" />
                  <path d="M4 12l4 -4" />
                  <path d="M20 4l0 16" />
                </svg>
              </span>
              <span class="collapse-expanded">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                  class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-bar-right text-secondary">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M20 12l-10 0" />
                  <path d="M20 12l-4 4" />
                  <path d="M20 12l-4 -4" />
                  <path d="M4 4l0 16" />
                </svg>
              </span>
            </a>
          </div>
        </div>

        <!-- Right navigation items -->
        <ul class="list-unstyled d-flex align-items-center mb-0 gap-2">
          <!-- Theme selector -->
          <li>
            <div class="dropdown">
              <button class="btn btn-ghost btn-icon rounded-circle d-flex align-items-center" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
                <i class="ti theme-icon-active lh-1 fs-5 text-warning"><i class="ti theme-icon ti-sun"></i></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow">
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="light">
                    <i class="ti theme-icon ti ti-sun text-warning"></i>
                    <span class="ms-2">Light</span>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
                    <i class="ti theme-icon ti-moon-stars text-primary"></i>
                    <span class="ms-2">Dark</span>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="auto">
                    <i class="ti theme-icon ti-circle-half-2"></i>
                    <span class="ms-2">Auto</span>
                  </button>
                </li>
              </ul>
            </div>
          </li>

          <!-- User Profile Profile Dropdown -->
          <li class="ms-3 dropdown">
            <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="user" class="avatar avatar-sm rounded-circle" />
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-0">
              <div>
                <div class="d-flex gap-3 align-items-center border-dashed border-bottom px-4 py-4">
                  <img src="{{ asset('assets/images/avatar/avatar-1.jpg') }}" alt="avatar" class="avatar avatar-md rounded-circle" />
                  <div>
                    <h4 class="mb-0 fs-5 fw-bold">{{ auth()->user()?->name ?? 'Admin' }}</h4>
                    <p class="mb-0 text-secondary small">{{ auth()->user()?->email ?? 'Administrator' }}</p>
                  </div>
                </div>
                <div class="p-3 d-flex flex-column gap-1">
                  <a href="#!" class="dropdown-item d-flex align-items-center gap-2">
                    <i class="ti ti-user fs-5 text-secondary"></i>
                    <span>Profil</span>
                  </a>
                  <a href="#!" class="dropdown-item d-flex align-items-center gap-2">
                    <i class="ti ti-settings fs-5 text-secondary"></i>
                    <span>Pengaturan</span>
                  </a>
                </div>
                <div class="border-dashed border-top mb-4 pt-4 px-6">
                  <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-danger d-flex align-items-center gap-2 text-decoration-none fw-semibold">
                      <i class="ti ti-logout fs-5"></i>
                      <span>Keluar</span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </div>

    <!-- Main Container Content -->
    <main class="custom-container">
      @yield('content')
    </main>
  </div>

  <!-- Libs JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>
  
  <!-- Sidebar Navigation control -->
  <script src="{{ asset('assets/js/vendors/sidebarnav.js') }}"></script>
  <script>
    document.querySelectorAll('.data-table').forEach(function (table) {
      new DataTable(table, {
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [],
        columnDefs: [
          { targets: -1, orderable: false, searchable: false }
        ],
        language: {
          search: 'Cari:',
          searchPlaceholder: 'Cari data...',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
          infoEmpty: 'Belum ada data',
          zeroRecords: 'Data tidak ditemukan',
          emptyTable: 'Belum ada data',
          paginate: {
            first: 'Awal',
            last: 'Akhir',
            next: 'Berikutnya',
            previous: 'Sebelumnya'
          }
        }
      });
    });

    // Penanganan collapse sidebar
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    if (sidebarToggleBtn) {
      sidebarToggleBtn.addEventListener('click', function() {
        const isCollapsed = document.documentElement.classList.contains('collapsed');
        if (isCollapsed) {
          document.documentElement.classList.remove('collapsed');
          document.documentElement.classList.add('expanded');
          localStorage.setItem('sidebarExpanded', 'true');
        } else {
          document.documentElement.classList.add('collapsed');
          document.documentElement.classList.remove('expanded');
          localStorage.setItem('sidebarExpanded', 'false');
        }
      });
    }
  </script>
  
  @yield('scripts')
</body>
</html>
