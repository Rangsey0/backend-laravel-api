<div class="col-md-2 sidebar p-0">
    <div class="sidebar-header">
        <h5>Admin Panel</h5>
    </div>

    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.novels.index') }}"
            class="{{ request()->routeIs('admin.novels.*') ? 'active' : '' }}">
            📚 <span>Novels</span>
        </a>

        <a href="#"
            class="{{ request()->routeIs('admin.chapters.*') ? 'active' : '' }}">
            📖 <span>Chapters</span>
        </a>

        <a href="#"
            class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            👤 <span>Users</span>
        </a>
    </nav>
</div>


<style>
    .sidebar {
        background: linear-gradient(180deg, #0d1117, #161b22);
        min-height: 100vh;
        border-right: 1px solid #21262d;
    }

    .sidebar-header {
        border-bottom: 1px solid #21262d;
        text-align: center;
        padding: 16px 0;
        color: #e6edf3;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 20px;
        color: #c9d1d9;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.25s ease;
        border-left: 3px solid transparent;
    }

    .sidebar-menu a:hover {
        background-color: #161b22;
        color: #58a6ff;
        border-left: 3px solid #58a6ff;
    }

    .sidebar-menu a.active {
        background-color: #161b22;
        color: #58a6ff;
        border-left: 3px solid #58a6ff;
    }

    .sidebar-menu span {
        white-space: nowrap;
    }
</style>