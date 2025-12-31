<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0d1117;
            color: #e6edf3;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d1117, #161b22);
            border-right: 1px solid #21262d;
        }

        .sidebar a {
            color: #c9d1d9;
            text-decoration: none;
            display: block;
            padding: 12px 16px;
            transition: all 0.25s ease;
            border-left: 3px solid transparent;
        }

        .sidebar a:hover {
            background-color: #161b22;
            color: #58a6ff;
            border-left: 3px solid #58a6ff;
        }

        main {
            background-color: #0d1117;
            min-height: 100vh;
        }

        .dark-table {
            --bs-table-bg: transparent;
            --bs-table-color: #e6edf3;
            --bs-table-border-color: #21262d;
            --bs-table-striped-bg: #161b22;
            --bs-table-hover-bg: #161b22;
        }
    </style>

</head>

<body>
    <div class="container-fluid">
        <div class="row">
            @include('admin.partials.sidebar')


            <main class="col-md-10 ms-sm-auto px-md-4">
                @include('admin.partials.navbar')
                <div class="mt-4">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>

</html>