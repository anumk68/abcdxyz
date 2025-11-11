@php
    use Illuminate\Support\Facades\Request;
@endphp

<div class="bg-white border-end shadow-sm vh-100" id="sidebar-wrapper" style="width: 240px; position: fixed;">
    <div class="list-group list-group-flush">
        <a href="{{ route('dashboard') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('dashboard') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('domains.create') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('domains.create') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-globe2"></i> Create
        </a>
        <a href="{{ route('domains.scan') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('domains.scan') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-search"></i> Scan
        </a>
        <a href="{{ route('all.domains') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('all.domains') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-layers"></i> All
        </a>
        <a href="{{ route('setting') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('setting') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a href="{{ route('notification.emails.index') }}"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ Request::routeIs('notification.emails.index') ? 'active text-white bg-primary' : '' }}">
            <i class="bi bi-alarm"></i> Notification Emails
        </a>
        <hr class="my-2">
        <a href="{{ route('logout') }}"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="list-group-item list-group-item-action d-flex align-items-center gap-2 text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="get" class="d-none">
            @csrf
        </form>
    </div>
</div>
