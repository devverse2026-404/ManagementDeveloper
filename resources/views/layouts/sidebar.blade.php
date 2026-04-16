<div class="sidebar-header">
    <h1 style="font-size: 24px; margin-bottom: 30px; text-align: center;">
        <i class="fas fa-chart-pie"></i> Management
    </h1>
</div>

<ul class="nav-menu" style="list-style: none;">
    <li>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}" style="display: block; padding: 15px; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; transition: all 0.3s;">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>

    {{-- Super Admin Menu --}}
    @if (auth()->user()->isSuperAdmin())
        <li style="margin-top: 20px; color: rgba(255,255,255,0.7); font-size: 12px; text-transform: uppercase;">
            ADMIN MENU
        </li>

        <li>
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users*') ? 'active' : '' }}" style="display: block; padding: 15px; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; transition: all 0.3s;">
                <i class="fas fa-users"></i> Manajemen User
            </a>
        </li>

        <li>
            <a href="{{ route('companies.index') }}" class="nav-link {{ request()->routeIs('companies*') ? 'active' : '' }}" style="display: block; padding: 15px; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; transition: all 0.3s;">
                <i class="fas fa-building"></i> Manajemen Perusahaan
            </a>
        </li>
    @endif

    {{-- Common Menu for Admin & Super Admin --}}
    <li style="margin-top: 20px; color: rgba(255,255,255,0.7); font-size: 12px; text-transform: uppercase;">
        PROYEK
    </li>

    <li>
        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}" style="display: block; padding: 15px; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 10px; transition: all 0.3s;">
            <i class="fas fa-folder-open"></i> Data Proyek
        </a>
    </li>

</ul>

<style>
    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.2);
    }

    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.3);
        font-weight: bold;
    }
</style>
