<aside class="col-lg-3 col-xl-2">
    <div class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-shield-lock-fill text-cerulean"></i> Admin Panel
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.exhibitions.*') ? 'active' : '' }}"
               href="{{ route('admin.exhibitions.index') }}">
                <i class="bi bi-water"></i> Exhibiciones
            </a>
            <a class="nav-link {{ request()->routeIs('admin.species.*') ? 'active' : '' }}"
               href="{{ route('admin.species.index') }}">
                <i class="bi bi-fish"></i> Especies
            </a>
            <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
               href="{{ route('admin.bookings.index') }}">
                <i class="bi bi-calendar-check"></i> Reservas
            </a>
            <a class="nav-link {{ request()->routeIs('admin.timeslots.*') ? 'active' : '' }}"
               href="{{ route('admin.timeslots.index') }}">
                <i class="bi bi-clock"></i> Franjas Horarias
            </a>
            <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
               href="{{ route('admin.reports.index') }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Reportes
            </a>
            <hr class="my-3 border-secondary opacity-20">
            <a class="nav-link" href="{{ route('staff.validator') }}" target="_blank">
                <i class="bi bi-qr-code-scan"></i> Validador QR
            </a>
            <a class="nav-link" href="{{ route('home') }}" target="_blank">
                <i class="bi bi-eye"></i> Ver Sitio
            </a>
            <hr class="my-3 border-secondary opacity-20">
            <a class="nav-link text-danger" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i> Cerrar Sesión
            </a>
        </nav>
        <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</aside>
