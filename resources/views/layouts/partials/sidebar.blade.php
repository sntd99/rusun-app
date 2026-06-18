@php
    $user = auth()->user();
    $roleSlugs = $user?->roles?->pluck('slug')->toArray() ?? [];

    $isViewOnly  = in_array('view_only', $roleSlugs);
    $isAdmin     = in_array('admin', $roleSlugs);
    $isSuperAdmin = in_array('super_admin', $roleSlugs);

    $canManage = $isAdmin || $isSuperAdmin;
@endphp

<div class="sidebar-brand mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="sidebar-brand-icon d-flex align-items-center justify-content-center">
            <i class="bi bi-buildings-fill"></i>
        </div>
        <div>
            <div class="fw-bold text-white fs-6 mb-0">Rusun Management</div>
            <div class="small text-secondary">Inventory & Billing System</div>
        </div>
    </div>
</div>

<div class="sidebar-user card-elegant border-0 p-3 mb-4" style="background: rgba(255,255,255,0.06);">
    <div class="d-flex align-items-center gap-2">
        <div class="rounded-circle d-flex align-items-center justify-content-center"
             style="width:38px;height:38px;background:rgba(255,255,255,0.12);color:#fff;">
            <i class="bi bi-person-fill"></i>
        </div>
        <div class="flex-grow-1">
            <div class="text-white small fw-semibold">{{ $user?->name ?? 'User' }}</div>
            <div class="text-secondary" style="font-size:12px;">
                {{ implode(', ', array_map(fn($r) => strtoupper(str_replace('_', ' ', $r)), $roleSlugs)) ?: 'NO ROLE' }}
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-pills flex-column sidebar-menu">

    {{-- MAIN --}}
    <li class="sidebar-section">MAIN MENU</li>

    <li class="nav-item">
        <a class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
           href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2 me-2"></i>
            <span>Dashboard</span>
        </a>
    </li>

    @if($canManage)
        {{-- INVENTORY --}}
        <li class="sidebar-section mt-3">INVENTORY</li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('units.*') ? 'active' : '' }}"
               href="{{ route('units.index') }}">
                <i class="bi bi-building me-2"></i>
                <span>Data Unit</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('penyewas.*') ? 'active' : '' }}"
               href="{{ route('penyewas.index') }}">
                <i class="bi bi-people me-2"></i>
                <span>Data Penyewa</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('penduduks.*') ? 'active' : '' }}"
               href="{{ route('penduduks.index') }}">
                <i class="bi bi-person-vcard me-2"></i>
                <span>Data Penduduk</span>
            </a>
        </li>

        {{-- BILLING --}}
        <li class="sidebar-section mt-3">BILLING</li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('rent-bills.*') ? 'active' : '' }}"
               href="{{ route('rent-bills.index') }}">
                <i class="bi bi-receipt me-2"></i>
                <span>Tagihan Sewa</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('electric-tokens.*') ? 'active' : '' }}"
               href="{{ route('electric-tokens.index') }}">
                <i class="bi bi-lightning-charge me-2"></i>
                <span>Token Listrik</span>
            </a>
        </li>

        {{-- REPORTS --}}
        <li class="sidebar-section mt-3">REPORTS</li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}"
               href="{{ route('reports.monthly') }}">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                <span>Laporan Bulanan</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link sidebar-link {{ request()->routeIs('reports.electric-tokens') ? 'active' : '' }}"
               href="{{ route('reports.electric-tokens') }}">
                <i class="bi bi-file-earmark-text me-2"></i>
                <span>Laporan Token Listrik</span>
            </a>
        </li>
    @endif

@if($isSuperAdmin)
    {{-- SYSTEM --}}
    <li class="sidebar-section mt-3">SYSTEM</li>

    <li class="nav-item">
        <a class="nav-link sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
           href="{{ route('users.index') }}">
            <i class="bi bi-shield-lock me-2"></i>
            <span>Manajemen User</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link sidebar-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
           href="{{ route('activity-logs.index') }}">
            <i class="bi bi-clipboard-data me-2"></i>
            <span>Audit Log</span>
        </a>
    </li>
@endif

<div class="mt-4 pt-3 border-top border-secondary-subtle">
    <div class="small text-secondary px-2">
        <div>Version 1.0</div>
        <div>Enterprise Edition</div>
    </div>
</div>
