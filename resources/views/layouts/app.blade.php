<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Rusun Management')</title>

  {{-- Performance hint --}}
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="preconnect" href="https://code.jquery.com" crossorigin>
  <link rel="preconnect" href="https://cdn.datatables.net" crossorigin>

  {{-- =========================
       CSS LIBS (NO NPM / NO VITE)
       ========================= --}}

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Bootstrap Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  {{-- DataTables + Buttons (Bootstrap 5 styling) --}}
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

  {{-- SweetAlert2 (CSS + JS) --}}
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>

  {{-- Custom CSS (public/assets) --}}
  <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">

  @stack('styles')
</head>

<body class="app-body">

{{-- ============ GLOBAL SPINNER ============ --}}
<div id="globalSpinner" class="global-spinner d-none" aria-hidden="true">
  <div class="text-center">
    <div class="spinner-border" role="status" aria-label="Loading"></div>
    <div class="mt-2 small">Memproses...</div>
  </div>
</div>

<div class="app-shell d-flex">

  {{-- ================= SIDEBAR (DESKTOP) ================= --}}
  <aside class="sidebar d-none d-lg-block p-3" id="desktopSidebar">
    @include('layouts.partials.sidebar')
  </aside>

  {{-- ================= MAIN CONTENT ================= --}}
  <div class="flex-grow-1 content-wrapper">

    {{-- NAVBAR --}}
    @include('layouts.partials.navbar')

    <main class="container-fluid px-4 py-4">
      @include('layouts.partials.flash')
      @yield('content')
    </main>

  </div>
</div>

{{-- ================= OFFCANVAS SIDEBAR (MOBILE) ================= --}}
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="mobileSidebarLabel">Rusun Management</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-3 sidebar-mobile">
    @include('layouts.partials.sidebar')
  </div>
</div>

{{-- =========================
     JS LIBS
     ========================= --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- DataTables --}}
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

{{-- Buttons export --}}
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pdfmake@0.2.9/build/pdfmake.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pdfmake@0.2.9/build/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

{{-- Custom JS --}}
<script src="{{ asset('assets/js/app.js') }}"></script>

{{-- ============ GLOBAL HELPERS (spinner + toast) ============ --}}
<script>
  // Spinner API: show/hide
  window.AppUI = {
    showSpinner() {
      const el = document.getElementById('globalSpinner');
      if (!el) return;
      el.classList.remove('d-none');
      el.setAttribute('aria-hidden', 'false');
    },
    hideSpinner() {
      const el = document.getElementById('globalSpinner');
      if (!el) return;
      el.classList.add('d-none');
      el.setAttribute('aria-hidden', 'true');
    }
  };

  // Auto hide spinner after page loaded (anti "nyangkut")
  window.addEventListener('load', () => {
    window.AppUI.hideSpinner();
  });

  // Spinner on submit (form)
  document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form && form.tagName === 'FORM') {
      window.AppUI.showSpinner();
    }
  }, true);

  // SweetAlert toast from session flash (opsional, enterprise UX)
  @if(session('success'))
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: @json(session('success')),
      showConfirmButton: false,
      timer: 2200,
      timerProgressBar: true
    });
  @endif

  @if(session('error'))
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'error',
      title: @json(session('error')),
      showConfirmButton: false,
      timer: 2600,
      timerProgressBar: true
    });
  @endif
</script>

@stack('scripts')
</body>
</html>
