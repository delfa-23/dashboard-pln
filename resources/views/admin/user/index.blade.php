<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Manage User - PLN UPT Bekasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --pln-blue: #0033A0;
            --pln-yellow: #FFD100;
            --pln-light-blue: #0056B3;
            --pln-light-yellow: #FFE066;
            --pln-bg: #F5F7FF;
            --pln-gray: #6C757D;
            --pln-light-gray: #E9ECEF;
            --pln-success: #28A745;
            --pln-warning: #FFC107;
            --pln-danger: #DC3545;
            --pln-info: #17A2B8;
            --pln-white: #FFFFFF;
            --pln-sidebar: #001F5C;
            --pln-card-bg: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--pln-bg);
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 16px;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: var(--pln-white);
            padding: 20px 0;
            margin-bottom: 30px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 4px 20px rgba(0, 51, 160, 0.2);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--pln-white);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        .logo-circle img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.3;
        }

        .logo-text span {
            color: var(--pln-yellow);
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-top: 3px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Main Content */
        .main-content {
            background-color: var(--pln-card-bg);
            border-radius: 20px;
            padding: 25px 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--pln-light-gray);
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title h1 {
            font-size: 24px;
            color: var(--pln-blue);
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
        }

        .page-title h1 i {
            color: var(--pln-yellow);
            background-color: rgba(255, 209, 0, 0.1);
            padding: 10px;
            border-radius: 50%;
            font-size: 20px;
        }

        .page-subtitle {
            color: var(--pln-gray);
            font-size: 14px;
        }

        /* Search Box */
        .search-box {
            width: 100%;
            max-width: 100%;
            margin-bottom: 25px;
        }

        .search-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: var(--pln-white);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--pln-blue);
            box-shadow: 0 0 0 3px rgba(0, 51, 160, 0.1);
        }

        .search-input::placeholder {
            color: var(--pln-gray);
            opacity: 0.7;
        }

        /* Action Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            min-height: 48px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: #333;
            box-shadow: 0 3px 8px rgba(255, 209, 0, 0.2);
        }

        .btn-primary:active {
            transform: scale(0.97);
            box-shadow: 0 2px 5px rgba(255, 209, 0, 0.3);
        }

        .btn-secondary {
            background: var(--pln-white);
            color: var(--pln-blue);
            border: 2px solid var(--pln-blue);
        }

        .btn-secondary:active {
            background-color: rgba(0, 51, 160, 0.1);
            transform: scale(0.97);
        }

        .btn-danger {
            background: var(--pln-danger);
            color: var(--pln-white);
        }

        .btn-danger:active {
            background: #c82333;
            transform: scale(0.97);
        }

        .btn-block {
            width: 100%;
        }

        /* Stats Cards - Mobile First */
        .stats-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--pln-white);
            border-radius: 16px;
            padding: 18px 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--pln-blue);
            transition: transform 0.2s;
        }

        .stat-card:active {
            transform: scale(0.98);
        }

        .stat-card.green {
            border-top-color: var(--pln-success);
        }

        .stat-card.yellow {
            border-top-color: var(--pln-yellow);
        }

        .stat-card.red {
            border-top-color: var(--pln-danger);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background-color: rgba(0, 51, 160, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pln-blue);
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-card.green .stat-icon {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--pln-success);
        }

        .stat-card.yellow .stat-icon {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--pln-warning);
        }

        .stat-card.red .stat-icon {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--pln-danger);
        }

        .stat-card-title {
            font-size: 12px;
            color: var(--pln-gray);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .stat-card-value {
            font-size: 26px;
            font-weight: 700;
            color: var(--pln-blue);
            line-height: 1.2;
            margin-bottom: 3px;
        }

        .stat-card-subtitle {
            font-size: 11px;
            color: var(--pln-gray);
        }

        /* Mobile Card View (instead of table) */
        .users-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .user-card {
            background: var(--pln-white);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--pln-blue);
            transition: all 0.2s;
            animation: slideIn 0.3s ease;
        }

        .user-card:active {
            transform: translateX(5px);
            background-color: rgba(0, 51, 160, 0.02);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .user-card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .user-avatar-lg {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pln-white);
            font-weight: 600;
            font-size: 20px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 51, 160, 0.2);
        }

        .user-card-info {
            flex: 1;
        }

        .user-card-info h3 {
            font-size: 18px;
            color: var(--pln-blue);
            margin-bottom: 4px;
        }

        .user-card-info p {
            font-size: 13px;
            color: var(--pln-gray);
        }

        .user-detail {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            padding: 8px 12px;
            background-color: rgba(0, 51, 160, 0.03);
            border-radius: 10px;
            font-size: 14px;
        }

        .user-detail i {
            width: 20px;
            color: var(--pln-blue);
        }

        .id-login-badge {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            color: var(--pln-blue);
            background-color: rgba(0, 51, 160, 0.08);
            padding: 8px 12px;
            border-radius: 8px;
            display: inline-block;
            font-size: 14px;
        }

        .date-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--pln-gray);
            font-size: 13px;
        }

        .user-card-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            border-top: 1px solid var(--pln-light-gray);
            padding-top: 15px;
        }

        .btn-sm {
            flex: 1;
            padding: 12px 8px;
            font-size: 14px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            min-height: 48px;
            font-weight: 600;
        }

        .btn-edit {
            background-color: var(--pln-blue);
            color: var(--pln-white);
            border: 1px solid var(--pln-blue);
        }

        .btn-edit:active {
            background-color: var(--pln-light-blue);
            transform: scale(0.96);
        }

        .btn-delete {
            background-color: var(--pln-white);
            color: var(--pln-danger);
            border: 1px solid var(--pln-danger);
        }

        .btn-delete:active {
            background-color: var(--pln-danger);
            color: var(--pln-white);
            transform: scale(0.96);
        }

        /* Table View - Hidden on Mobile */
        .table-container {
            display: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--pln-gray);
        }

        .empty-icon {
            font-size: 70px;
            color: var(--pln-light-gray);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: var(--pln-blue);
        }

        .empty-state p {
            margin-bottom: 25px;
        }

        /* Footer */
        .footer {
            background-color: var(--pln-blue);
            color: var(--pln-white);
            padding: 20px 16px;
            margin-top: 40px;
            border-radius: 20px 20px 0 0;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .footer-copyright {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Modal - Mobile Optimized */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .modal-content {
            background: var(--pln-white);
            border-radius: 24px;
            padding: 25px 20px;
            max-width: 400px;
            width: 100%;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            animation: modalSlideUp 0.3s ease;
        }

        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .modal-header i {
            color: var(--pln-danger);
            font-size: 28px;
        }

        .modal-header h3 {
            color: var(--pln-danger);
            font-size: 20px;
        }

        .modal-body {
            margin-bottom: 25px;
            color: var(--pln-gray);
            font-size: 15px;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            flex-direction: column;
        }

        .modal-actions .btn {
            width: 100%;
            justify-content: center;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .pagination-item {
            min-width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--pln-white);
            border-radius: 10px;
            color: var(--pln-blue);
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--pln-light-gray);
        }

        .pagination-item.active {
            background: var(--pln-blue);
            color: white;
            border-color: var(--pln-blue);
        }

        .pagination-item:active {
            transform: scale(0.94);
        }

        /* Tablet Breakpoint */
        @media (min-width: 768px) {
            .stats-cards {
                grid-template-columns: repeat(4, 1fr);
            }

            .users-grid {
                display: none;
            }

            .table-container {
                display: block;
                background: var(--pln-white);
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
                margin-bottom: 30px;
                overflow-x: auto;
            }

            .user-table {
                width: 100%;
                border-collapse: collapse;
                min-width: 800px;
            }

            .user-table thead {
                background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
                color: var(--pln-white);
            }

            .user-table th {
                padding: 16px 20px;
                text-align: left;
                font-weight: 600;
                font-size: 14px;
                white-space: nowrap;
            }

            .user-table th i {
                margin-right: 8px;
            }

            .user-table tbody tr {
                border-bottom: 1px solid var(--pln-light-gray);
                transition: background 0.3s;
            }

            .user-table tbody tr:active {
                background-color: rgba(0, 51, 160, 0.1);
            }

            .user-table td {
                padding: 16px 20px;
                vertical-align: middle;
            }

            .user-name {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .user-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--pln-white);
                font-weight: 600;
                font-size: 16px;
                flex-shrink: 0;
            }

            .user-info strong {
                font-size: 15px;
                color: var(--pln-blue);
            }

            .user-info small {
                color: var(--pln-gray);
                font-size: 12px;
            }

            .id-login {
                font-family: 'Courier New', monospace;
                font-weight: 600;
                color: var(--pln-blue);
                background-color: rgba(0, 51, 160, 0.05);
                padding: 6px 12px;
                border-radius: 6px;
                display: inline-block;
                font-size: 14px;
            }

            .action-buttons {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .btn-sm {
                flex: initial;
                padding: 8px 14px;
                font-size: 13px;
                min-height: 40px;
            }

            .modal-actions {
                flex-direction: row;
                justify-content: flex-end;
            }

            .modal-actions .btn {
                width: auto;
            }

            .footer-content {
                flex-direction: row;
                justify-content: space-between;
                text-align: left;
            }

            .search-box {
                max-width: 350px;
            }
        }

        /* Desktop Large */
        @media (min-width: 1024px) {
            .container {
                padding: 0 20px;
            }

            .header {
                padding: 25px 0;
            }

            .logo-text {
                font-size: 24px;
            }

            .logo-text span {
                font-size: 14px;
            }

            .page-title h1 {
                font-size: 28px;
            }

            .user-table th,
            .user-table td {
                padding: 18px 20px;
            }
        }

        /* Small Phones */
        @media (max-width: 380px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }

            .user-card-actions {
                flex-direction: column;
            }

            .btn-sm {
                width: 100%;
            }

            .header-actions {
                flex-direction: column;
                width: 100%;
            }

            .header-actions .btn {
                width: 100%;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {

            .btn,
            .btn-sm,
            .user-avatar,
            .user-avatar-lg,
            .pagination-item,
            .search-input {
                -webkit-tap-highlight-color: transparent;
            }

            .stat-card:hover,
            .btn:hover,
            .btn-sm:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-container">
                    <div class="logo-circle">
                        <img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN"
                            onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'50\' height=\'50\' viewBox=\'0 0 100 100\'%3E%3Crect width=\'100\' height=\'100\' fill=\'%230033A0\'/%3E%3Ctext x=\'50\' y=\'65\' font-size=\'50\' text-anchor=\'middle\' fill=\'%23FFD100\' font-weight=\'bold\'%3EPLN%3C/text%3E%3C/svg%3E'">
                    </div>
                    <div class="logo-text">
                        PLN UPT Bekasi
                        <span>Manajemen Pengguna</span>
                    </div>
                </div>
                <div class="header-actions">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        <span>Dashboard</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <h1>
                        <i class="fas fa-users-cog"></i>
                        Manage User
                    </h1>
                    <p class="page-subtitle">Kelola semua pengguna sistem manajemen pekerjaan</p>
                </div>
                <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah User</span>
                </a>
            </div>

            <!-- Search Box -->
            <div class="search-box">
                <input type="text" class="search-input" id="searchInput" placeholder="Cari nama atau ID login..."
                    autocomplete="off">
            </div>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">Total Users</div>
                            <div class="stat-card-value">{{ $users->count() ?? 0 }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Jumlah total pengguna</div>
                </div>

                <div class="stat-card green">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">Active</div>
                            <div class="stat-card-value">{{ $activeUsers ?? 0 }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Aktif 30 hari</div>
                </div>

                <div class="stat-card yellow">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">Admin</div>
                            <div class="stat-card-value">{{ $adminCount ?? 0 }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Hak akses admin</div>
                </div>
            </div>

            <!-- Users Table (Desktop) -->
            @if (($users->count() ?? 0) > 0)
                <div class="table-container">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i> Nama User</th>
                                <th><i class="fas fa-id-card"></i> ID Login</th>
                                <th><i class="fas fa-calendar"></i> Tanggal Bergabung</th>
                                <th><i class="fas fa-cogs"></i> Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody">
                            @foreach ($users as $u)
                                <tr class="user-row" data-name="{{ strtolower($u->name) }}"
                                    data-idlogin="{{ strtolower($u->id_login) }}">
                                    <td>
                                        <div class="user-name">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                            <div class="user-info">
                                                <strong>{{ $u->name }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="id-login">{{ $u->id_login }}</span>
                                    </td>
                                    <td>
                                        <div class="date-info">
                                            <i class="far fa-calendar-alt"
                                                style="color: var(--pln-gray); margin-right: 8px;"></i>
                                            {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}
                                        </div>
                                        <small style="color: var(--pln-gray);">
                                            {{ \Carbon\Carbon::parse($u->created_at)->diffForHumans() }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.users.pekerjaan', $u->id) }}"
                                                class="btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Lihat Pekerjaan
                                            </a>
                                            <a href="{{ route('admin.user.edit', $u->id) }}" class="btn-sm btn-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <button type="button" class="btn-sm btn-delete"
                                                onclick="showDeleteModal('{{ $u->id }}', '{{ $u->name }}')">
                                                <i class="fas fa-trash-alt"></i>
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="users-grid" id="mobileUsersGrid">
                    @foreach ($users as $u)
                        <div class="user-card" data-name="{{ strtolower($u->name) }}"
                            data-idlogin="{{ strtolower($u->id_login) }}">
                            <div class="user-card-header">
                                <div class="user-avatar-lg">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                                <div class="user-card-info">
                                    <h3>{{ $u->name }}</h3>
                                    <p><i class="fas fa-id-badge" style="margin-right: 5px;"></i> ID:
                                        {{ $u->id }}</p>
                                </div>
                            </div>

                            <div class="user-detail">
                                <i class="fas fa-id-card"></i>
                                <span class="id-login-badge">{{ $u->id_login }}</span>
                            </div>

                            <div class="user-detail">
                                <i class="far fa-calendar-alt"></i>
                                <span>
                                    {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}
                                    <br>
                                    <small>{{ \Carbon\Carbon::parse($u->created_at)->diffForHumans() }}</small>
                                </span>
                            </div>

                            <div class="user-card-actions">
                                <a href="{{ route('admin.user.edit', $u->id) }}" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>
                                <button type="button" class="btn-sm btn-delete"
                                    onclick="showDeleteModal('{{ $u->id }}', '{{ $u->name }}')">
                                    <i class="fas fa-trash-alt"></i>
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if (method_exists($users, 'hasPages') && $users->hasPages())
                    <div class="pagination">
                        {{ $users->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-users-slash"></i>
                    </div>
                    <h3>Tidak Ada Pengguna</h3>
                    <p>Belum ada pengguna yang terdaftar dalam sistem.</p>
                    <a href="{{ route('admin.user.create') }}" class="btn btn-primary btn-block"
                        style="max-width: 300px; margin: 0 auto;">
                        <i class="fas fa-user-plus"></i>
                        Tambah User Pertama
                    </a>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-bolt"></i>
                <span>PLN UPT Bekasi</span>
            </div>
            <div class="footer-copyright">
                &copy; {{ date('Y') }} PT PLN (Persero)
            </div>
        </div>
    </footer>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Hapus User</h3>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus user <strong id="userName"></strong>?</p>
                <p
                    style="color: var(--pln-danger); font-size: 14px; margin-top: 12px; padding: 10px; background-color: rgba(220, 53, 69, 0.05); border-radius: 8px;">
                    <i class="fas fa-info-circle"></i>
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-actions">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i>
                        Ya, Hapus
                    </button>
                </form>
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i>
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        // Delete Modal Functions
        function showDeleteModal(userId, userName) {
            const modal = document.getElementById('deleteModal');
            const userNameElement = document.getElementById('userName');
            const deleteForm = document.getElementById('deleteForm');

            userNameElement.textContent = userName;

            let url = "{{ route('admin.user.destroy', ':id') }}";
            url = url.replace(':id', userId);

            deleteForm.action = url;

            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                closeDeleteModal();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

        // Search Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();

                    // Filter table rows (desktop)
                    const tableRows = document.querySelectorAll('#userTableBody .user-row');
                    tableRows.forEach(row => {
                        const name = row.getAttribute('data-name');
                        const idLogin = row.getAttribute('data-idlogin');

                        if (name.includes(searchTerm) || idLogin.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    // Filter mobile cards
                    const userCards = document.querySelectorAll('#mobileUsersGrid .user-card');
                    userCards.forEach(card => {
                        const name = card.getAttribute('data-name');
                        const idLogin = card.getAttribute('data-idlogin');

                        if (name.includes(searchTerm) || idLogin.includes(searchTerm)) {
                            card.style.display = '';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            }

            // Touch device optimizations
            if ('ontouchstart' in window) {
                // Prevent zoom on input focus (iOS)
                const inputs = document.querySelectorAll('input[type="text"]');
                inputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.style.fontSize = '16px';
                    });
                    input.addEventListener('blur', function() {
                        this.style.fontSize = '';
                    });
                });
            }

            // Animate cards on load
            const userCards = document.querySelectorAll('.user-card');
            userCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.05}s`;
            });
        });
    </script>
</body>

</html>
