<div class="navbar">
    <div>
        <h2 style="font-size: 20px; color: var(--primary-green);">
            @yield('page-title', 'Dashboard')
        </h2>
    </div>
    <div style="display: flex; align-items: center; gap: 20px;">
        <div style="text-align: right;">
            <span style="font-size: 14px; color: var(--text-gray);">{{ auth()->user()->name }}</span>
            <span style="font-size: 12px; color: var(--text-gray); display: block;">
                @if (auth()->user()->isSuperAdmin())
                    <span style="background-color: var(--primary-green); color: white; padding: 2px 8px; border-radius: 12px;">Super Admin</span>
                @else
                    <span style="background-color: var(--light-green); color: var(--dark); padding: 2px 8px; border-radius: 12px;">Admin</span>
                @endif
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>
