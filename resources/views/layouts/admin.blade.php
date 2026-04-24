<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | @yield('title')</title>

    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    <style>
        .avoid-break {
            page-break-inside: avoid;
            break-inside: avoid;
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
@php
    $user = Auth::user();
    $isSuper = $user?->isSuperAdmin() ?? false;
    $usersOnline = $activeUsers ?? collect();

    $menu = [
        ['label' => 'Kelola Hero', 'route' => 'heros.index', 'path' => 'heros*', 'icon' => 'fas fa-image', 'permission' => 'heros.index'],
        ['label' => 'Kelola About', 'route' => 'abouts.index', 'path' => 'abouts*', 'icon' => 'fas fa-user', 'permission' => 'abouts.index'],
        ['label' => 'Portfolio Project', 'route' => 'projects.index', 'path' => 'projects*', 'icon' => 'fas fa-briefcase', 'permission' => 'projects.index'],
        ['label' => 'Pengalaman Kerja', 'route' => 'experiences.index', 'path' => 'experiences*', 'icon' => 'fas fa-history', 'permission' => 'experiences.index'],
        ['label' => 'Expertises', 'route' => 'expertises.index', 'path' => 'expertises*', 'icon' => 'fas fa-star', 'permission' => 'expertises.index'],
        ['label' => 'Tools & Tech', 'route' => 'tools.index', 'path' => 'tools*', 'icon' => 'fas fa-tools', 'permission' => 'tools.index'],
        ['label' => 'Contact Info', 'route' => 'contacts.index', 'path' => 'contacts*', 'icon' => 'fas fa-envelope', 'permission' => 'contacts.index'],
        ['label' => 'Media Sosial', 'route' => 'socials.index', 'path' => 'socials*', 'icon' => 'fas fa-share-alt', 'permission' => 'socials.index'],
    ];
@endphp

<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-friends mr-1"></i>
                    <span>Login Aktif ({{ $usersOnline->count() }})</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg">
                    <span class="dropdown-item dropdown-header">
                        {{ $usersOnline->count() }} User Sedang Login
                    </span>
                    <div class="dropdown-divider"></div>

                    @forelse ($usersOnline as $onlineUser)
                        <div class="dropdown-item">
                            <div class="d-flex flex-column">
                                <strong>{{ $onlineUser->name }}</strong>
                                <small class="text-muted">{{ $onlineUser->email }}</small>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                    @empty
                        <span class="dropdown-item text-muted">Belum ada user login</span>
                    @endforelse
                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-user mr-1"></i>
                    <span>{{ $user->name }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg">
                    <span class="dropdown-item dropdown-header">{{ $user->email }}</span>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-user-circle mr-2"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-item text-muted">
                        <i class="fas fa-shield-alt mr-2"></i>
                        {{ $isSuper ? 'Full Access' : ($user->roles->isNotEmpty() ? 'Role Based Access' : 'Restricted') }}
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item text-danger"
                       onclick="event.preventDefault(); document.getElementById('navbar-logout-form').submit();">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text font-weight-light">Admin Panel</span>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-header">DASHBOARD</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard Utama</p>
                        </a>
                    </li>

                    <li class="nav-header">CONTENT MANAGEMENT</li>
                    @foreach ($menu as $item)
                        @can($item['permission'])
                            <li class="nav-item">
                                <a href="{{ route($item['route']) }}" class="nav-link {{ request()->is($item['path']) ? 'active' : '' }}">
                                    <i class="nav-icon {{ $item['icon'] }}"></i>
                                    <p>{{ $item['label'] }}</p>
                                </a>
                            </li>
                        @endcan
                    @endforeach

                    @unless ($isSuper || $user->roles->isNotEmpty())
                        <li class="nav-item">
                            <span class="nav-link text-muted">
                                <i class="nav-icon fas fa-lock"></i>
                                <p>Dashboard only access</p>
                            </span>
                        </li>
                    @endunless

                    @if ($isSuper)
                        <li class="nav-header">RBAC</li>
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}" class="nav-link {{ request()->is('roles*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-shield"></i>
                                <p>Kelola Role</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('permissions.index') }}" class="nav-link {{ request()->is('permissions*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-key"></i>
                                <p>Kelola Permission</p>
                            </a>
                        </li>
                        <li class="nav-header">USER MANAGEMENT</li>
                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>Kelola User</p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-header">AKSI</li>
                    <li class="nav-item">
                        <a href="#" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Keluar (Logout)</p>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('header')</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>Copyright &copy; 2026 Reihano.</strong>
    </footer>
</div>

<form id="navbar-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
@stack('scripts')
</body>
</html>
