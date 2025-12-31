<nav class="navbar navbar-expand-lg shadow-sm dark-navbar">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold text-light">
            📚 Novel Admin
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<style>
    .dark-navbar {
        background: linear-gradient(90deg, #0d1117, #161b22);
        border-bottom: 1px solid #21262d;
    }

    .dark-navbar .navbar-brand {
        letter-spacing: 1px;
    }

    .dark-navbar .btn-outline-danger {
        border-color: #f85149;
        color: #f85149;
    }

    .dark-navbar .btn-outline-danger:hover {
        background-color: #f85149;
        color: #fff;
    }
</style>