<nav class="navbar navbar-expand-lg px-4">

<div class="d-flex align-items-center gap-3">

<button
class="btn btn-light d-lg-none"
data-bs-toggle="offcanvas"
data-bs-target="#mobileSidebar">

<i class="bi bi-list"></i>

</button>

<div class="fw-bold">
Rusun Management
</div>

</div>

<div class="ms-auto d-flex align-items-center gap-3">

<div class="text-muted small">
{{ auth()->user()->name }}
</div>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn btn-sm btn-outline-danger">
Logout
</button>
</form>

</div>

</nav>
