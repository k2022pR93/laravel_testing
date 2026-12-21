<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Employee Management System')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            line-height: 1.5;
            font-size: 14px;
        }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }

        /* Top Navigation */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .navbar-inner {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 20px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            font-weight: 700;
            font-size: 16px;
            color: #111827;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
        }
        .brand-dot {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #4b5563;
            padding: 7px 12px;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
        }
        .nav-links a:hover { background: #f3f4f6; color: #111827; }
        .nav-links a.active { background: #eff6ff; color: #2563eb; }

        /* Main Container */
        .container {
            max-width: 1120px;
            margin: 24px auto;
            padding: 0 20px 40px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .page-title {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #111827;
        }
        .page-subtitle {
            margin: 2px 0 0;
            font-size: 13px;
            color: #6b7280;
        }

        /* Cards & Grids */
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 18px;
        }
        .card-title {
            margin: 0 0 12px;
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 18px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px 18px;
        }
        .stat-label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.04em; }
        .stat-value { font-size: 28px; font-weight: 700; color: #111827; margin-top: 4px; }
        .stat-note { font-size: 12px; color: #6b7280; margin-top: 2px; }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none !important;
            line-height: 1.2;
            font-family: inherit;
        }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: #ffffff; color: #374151; border-color: #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }
        .btn-success { background: #16a34a; color: #ffffff; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline-danger { background: #ffffff; color: #dc2626; border-color: #fca5a5; }
        .btn-outline-danger:hover { background: #fef2f2; }
        .btn-group { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            border: 1px solid transparent;
            font-size: 13px;
        }
        .alert-success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .alert-error { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .alert-info { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }

        /* Forms */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }
        .form-group { margin-bottom: 14px; }
        .form-group.full { grid-column: 1 / -1; }
        label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            color: #374151;
            font-size: 13px;
        }
        .required { color: #dc2626; }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            background: #ffffff;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }
        .is-invalid { border-color: #dc2626 !important; }
        .error-text { color: #dc2626; font-size: 12px; margin-top: 4px; }
        .help-text { color: #6b7280; font-size: 12px; margin-top: 4px; }

        /* Filter Bar */
        .filter-bar {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 10px;
            align-items: end;
        }
        @media (max-width: 820px) {
            .filter-bar { grid-template-columns: 1fr 1fr; }
        }

        /* Tables */
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        th, td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
        }
        th {
            background: #f9fafb;
            font-weight: 600;
            color: #4b5563;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        tbody tr:hover { background: #f9fafb; }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-admin { background: #fee2e2; color: #991b1b; }
        .badge-manager { background: #fef3c7; color: #92400e; }
        .badge-user { background: #e0e7ff; color: #3730a3; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-on_leave { background: #fef9c3; color: #854d0e; }
        .badge-inactive { background: #f3f4f6; color: #4b5563; }
        .badge-gray { background: #f3f4f6; color: #374151; }
        .badge-blue { background: #dbeafe; color: #1e40af; }

        /* Avatar */
        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            background: #dbeafe;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
        }
        .avatar-lg {
            width: 88px;
            height: 88px;
            font-size: 28px;
        }
        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 6px;
            align-items: center;
            justify-content: space-between;
            margin-top: 14px;
            flex-wrap: wrap;
        }
        .pagination-links {
            display: flex;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .pagination-links a,
        .pagination-links span {
            display: inline-block;
            padding: 6px 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            background: #fff;
            color: #374151;
            text-decoration: none;
        }
        .pagination-links .active span {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }
        .pagination-links .disabled span {
            color: #9ca3af;
            background: #f9fafb;
        }

        /* Misc */
        .text-muted { color: #6b7280; }
        .code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 12px;
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 4px;
            color: #111827;
        }
        .empty {
            text-align: center;
            padding: 28px 16px;
            color: #6b7280;
        }
        .footer {
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 28px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-dot">E</span>
                Employee Management
            </a>
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.index', 'employees.create', 'employees.edit', 'employees.show') ? 'active' : '' }}">Employees</a>
                <a href="{{ route('departments.index') }}" class="{{ request()->routeIs('departments.*') ? 'active' : '' }}">Departments</a>
                <a href="{{ route('employees.import') }}" class="{{ request()->routeIs('employees.import*') ? 'active' : '' }}">Import / Export</a>
                <a href="{{ route('activity.index') }}" class="{{ request()->routeIs('activity.*') ? 'active' : '' }}">Activity &amp; Jobs</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')

        <div class="footer">
            Laravel {{ app()->version() }} &bull; Simple Employee Management System (Learning Stage &mdash; No Login Required)
        </div>
    </main>

    @stack('scripts')
</body>
</html>
