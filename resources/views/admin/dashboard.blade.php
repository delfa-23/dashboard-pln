<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Admin Dashboard - PLN UPT Bekasi</title>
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
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background-color: var(--pln-sidebar);
            color: var(--pln-white);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: center;
        }

        .logo-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--pln-white);
            flex-shrink: 0;
        }

        .logo-circle img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }

        .logo-text {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
        }

        .logo-text span {
            color: var(--pln-yellow);
            display: block;
            font-size: 12px;
            font-weight: 500;
            margin-top: 3px;
        }

        .sidebar-nav {
            padding: 15px 0;
            flex-grow: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            min-height: 48px;
        }

        .nav-item:hover,
        .nav-item:active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--pln-white);
            border-left-color: var(--pln-yellow);
        }

        .nav-item.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: var(--pln-white);
            border-left-color: var(--pln-yellow);
            font-weight: 600;
        }

        .nav-item i {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .nav-text {
            font-size: 14px;
        }

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            font-weight: 600;
            font-size: 16px;
            flex-shrink: 0;
        }

        .user-info {
            flex-grow: 1;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
        }

        .logout-form {
            margin-left: auto;
        }

        .logout-icon-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            min-width: 44px;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s;
        }

        .logout-icon-btn:hover,
        .logout-icon-btn:active {
            color: var(--pln-white);
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            margin-left: 280px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        /* Top Header */
        .top-header {
            background-color: var(--pln-white);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left h1 {
            color: var(--pln-blue);
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-left h1 i {
            color: var(--pln-yellow);
            background-color: rgba(255, 209, 0, 0.1);
            padding: 8px;
            border-radius: 50%;
            font-size: 18px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .date-display {
            font-size: 13px;
            color: var(--pln-gray);
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .date-display i {
            font-size: 14px;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--pln-blue);
            font-size: 22px;
            cursor: pointer;
            padding: 8px;
            min-width: 44px;
            min-height: 44px;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .mobile-menu-btn:hover,
        .mobile-menu-btn:active {
            background-color: rgba(0, 51, 160, 0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--pln-danger), #e74c3c);
            color: var(--pln-white);
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 14px;
            min-height: 44px;
        }

        .logout-btn:hover,
        .logout-btn:active {
            background: linear-gradient(135deg, #e74c3c, var(--pln-danger));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        /* Content Area */
        .content-area {
            padding: 20px;
            flex: 1;
        }

        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: var(--pln-white);
            border-radius: 16px;
            padding: 25px 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 51, 160, 0.2);
        }

        .welcome-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .welcome-subtitle {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 20px;
        }

        .welcome-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 12px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-info h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .stat-info p {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Quick Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background-color: var(--pln-card-bg);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--pln-blue);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:active {
            transform: scale(0.98);
        }

        .stat-card.red {
            border-top-color: var(--pln-danger);
        }

        .stat-card.yellow {
            border-top-color: var(--pln-yellow);
        }

        .stat-card.green {
            border-top-color: var(--pln-success);
        }

        .stat-card.purple {
            border-top-color: #6f42c1;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon-small {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--pln-white);
            flex-shrink: 0;
        }

        .stat-card.red .stat-icon-small {
            background-color: var(--pln-danger);
        }

        .stat-card.yellow .stat-icon-small {
            background-color: var(--pln-yellow);
            color: #333;
        }

        .stat-card.green .stat-icon-small {
            background-color: var(--pln-success);
        }

        .stat-card.purple .stat-icon-small {
            background-color: #6f42c1;
        }

        .stat-card-title {
            font-size: 13px;
            color: var(--pln-gray);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--pln-blue);
            line-height: 1.2;
        }

        .stat-card-subtitle {
            font-size: 13px;
            color: var(--pln-gray);
        }

        /* Quick Actions */
        .quick-actions {
            background-color: var(--pln-card-bg);
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .action-card {
            background-color: rgba(0, 51, 160, 0.05);
            border-radius: 12px;
            padding: 20px 15px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s;
            border: 2px solid transparent;
            display: block;
        }

        .action-card:active {
            background-color: rgba(0, 51, 160, 0.15);
            transform: scale(0.98);
            border-color: var(--pln-blue);
        }

        .action-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--pln-white);
            font-size: 22px;
        }

        .action-card.yellow .action-icon {
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: #333;
        }

        .action-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 6px;
        }

        .action-description {
            font-size: 13px;
            color: var(--pln-gray);
            line-height: 1.5;
        }

        /* Recent Activity */
        .recent-activity {
            background-color: var(--pln-card-bg);
            border-radius: 16px;
            padding: 25px 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
        }

        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            border-radius: 12px;
            background-color: rgba(0, 51, 160, 0.03);
            transition: background-color 0.3s;
        }

        .activity-item:active {
            background-color: rgba(0, 51, 160, 0.1);
        }

        .activity-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: rgba(0, 51, 160, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pln-blue);
            font-size: 16px;
            flex-shrink: 0;
        }

        .activity-content {
            flex-grow: 1;
            min-width: 0;
        }

        .activity-title {
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 4px;
            font-size: 14px;
        }

        .activity-content p {
            font-size: 13px;
            color: #555;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
        }

        .activity-time {
            font-size: 11px;
            color: var(--pln-gray);
        }

        /* Footer */
        .main-footer {
            background-color: var(--pln-blue);
            color: var(--pln-white);
            padding: 20px;
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .footer-copyright {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Mobile Styles */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .welcome-stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-header {
                padding: 12px 16px;
            }

            .header-left h1 {
                font-size: 18px;
            }

            .header-left h1 i {
                font-size: 16px;
                padding: 6px;
            }

            .date-display {
                display: none;
            }

            .logout-btn span {
                display: none;
            }

            .logout-btn {
                padding: 8px 12px;
            }

            .content-area {
                padding: 16px;
            }

            .welcome-card {
                padding: 20px 16px;
            }

            .welcome-title {
                font-size: 22px;
            }

            .stat-item {
                padding: 10px;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }

            .stat-info h3 {
                font-size: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .stat-card-value {
                font-size: 26px;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .action-card {
                padding: 16px;
            }

            .quick-actions,
            .recent-activity {
                padding: 20px 16px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .welcome-stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-item {
                padding: 12px;
            }

            .stat-icon {
                width: 48px;
                height: 48px;
                font-size: 20px;
            }

            .stat-info h3 {
                font-size: 24px;
            }

            .section-title {
                font-size: 16px;
            }

            .action-title {
                font-size: 15px;
            }

            .action-description {
                font-size: 12px;
            }

            .activity-item {
                padding: 10px;
            }

            .activity-icon {
                width: 40px;
                height: 40px;
                font-size: 14px;
            }

            .footer-logo {
                font-size: 13px;
            }

            .footer-copyright {
                font-size: 11px;
            }
        }

        /* Touch optimizations */
        @media (hover: none) and (pointer: coarse) {
            .nav-item,
            .logout-btn,
            .logout-icon-btn,
            .mobile-menu-btn,
            .action-card,
            .stat-card,
            .activity-item {
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
            }

            .stat-card:hover,
            .action-card:hover {
                transform: none;
            }
        }

        /* Print Styles */
        @media print {
            .sidebar,
            .top-header,
            .logout-btn,
            .mobile-menu-btn,
            .main-footer {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }

            body {
                background-color: white;
            }

            .stat-card,
            .quick-actions,
            .recent-activity {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }

        /* Animation */
        .welcome-card,
        .stat-card,
        .quick-actions,
        .recent-activity {
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <div class="logo-circle">
                    <img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'40\' height=\'40\' viewBox=\'0 0 100 100\'%3E%3Crect width=\'100\' height=\'100\' fill=\'%230033A0\'/%3E%3Ctext x=\'50\' y=\'65\' font-size=\'50\' text-anchor=\'middle\' fill=\'%23FFD100\' font-weight=\'bold\'%3EPLN%3C/text%3E%3C/svg%3E'">
                </div>
                <div class="logo-text">
                    PLN UPT Bekasi
                    <span>Admin Panel</span>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="#" class="nav-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="{{ route('admin.user.index') }}" class="nav-item">
                <i class="fas fa-users"></i>
                <span class="nav-text">Manage Users</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span class="nav-text">Reports</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i>
                <span class="nav-text">Settings</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-history"></i>
                <span class="nav-text">Activity Log</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="user-role">Administrator</div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-icon-btn" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <h1>
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </h1>
            </div>
            <div class="header-right">
                <div class="date-display">
                    <i class="far fa-calendar-alt"></i>
                    <span id="currentDate">{{ date('d F Y') }}</span>
                </div>
                <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Welcome Card -->
            <div class="welcome-card">
                <h2 class="welcome-title">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h2>
                <p class="welcome-subtitle">Ringkasan aktivitas sistem manajemen pekerjaan PLN UPT Bekasi.</p>
                <div class="welcome-stats">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $totalUser ?? '0' }}</h3>
                            <p>Total Pengguna</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $totalPekerjaan ?? '0' }}</h3>
                            <p>Total Pekerjaan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="stats-grid">
                <div class="stat-card red">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">BELUM DIKERJAKAN</div>
                            <div class="stat-card-value">{{ $pendingPekerjaan ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-small">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Deadline dalam 3 hari</div>
                </div>

                <div class="stat-card yellow">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">PEKERJAAN PROGRESS</div>
                            <div class="stat-card-value">{{ $progressPekerjaan ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-small">
                            <i class="fas fa-spinner"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Dalam proses</div>
                </div>

                <div class="stat-card green">
                    <div class="stat-card-header">
                        <div>
                            <div class="stat-card-title">PEKERJAAN SELESAI</div>
                            <div class="stat-card-value">{{ $selesaiPekerjaan ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-small">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-card-subtitle">Telah diselesaikan</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <h3 class="section-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </h3>
                <div class="actions-grid">
                    <a href="{{ route('admin.user.index') }}" class="action-card yellow">
                        <div class="action-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h4 class="action-title">Manage Users</h4>
                        <p class="action-description">Kelola semua pengguna</p>
                    </a>
                    <a href="{{ route('admin.user.create') }}" class="action-card">
                        <div class="action-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4 class="action-title">Tambah User</h4>
                        <p class="action-description">Buat akun pengguna baru</p>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3 class="section-title">
                    <i class="fas fa-history"></i>
                    Aktivitas Terbaru
                </h3>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">User Login</div>
                            <p>{{ auth()->user()->name ?? 'Admin' }} masuk ke sistem</p>
                            <div class="activity-time">Baru saja</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Total Pekerjaan</div>
                            <p>Sistem memiliki {{ $totalPekerjaan ?? 0 }} pekerjaan aktif</p>
                            <div class="activity-time">Diperbarui hari ini</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Total Pengguna</div>
                            <p>Sistem memiliki {{ $totalUser ?? 0 }} pengguna terdaftar</p>
                            <div class="activity-time">Diperbarui hari ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="main-footer">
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
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const menuIcon = mobileMenuBtn.querySelector('i');

            // Toggle sidebar
            mobileMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('active');

                if (sidebar.classList.contains('active')) {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                    document.body.style.overflow = 'hidden';
                } else {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                    document.body.style.overflow = '';
                }
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', function(event) {
                if (window.innerWidth <= 1024) {
                    if (!sidebar.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                        sidebar.classList.remove('active');
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        document.body.style.overflow = '';
                    }
                }
            });

            // Close sidebar when clicking on nav item (mobile)
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function() {
                    if (window.innerWidth <= 1024) {
                        sidebar.classList.remove('active');
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        document.body.style.overflow = '';
                    }
                });
            });

            // Logout confirmation
            const logoutForms = document.querySelectorAll('.logout-form, .logout-btn[type="submit"]');
            logoutForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Apakah Anda yakin ingin logout?')) {
                        e.preventDefault();
                    }
                });
            });

            // Update clock
            function updateClock() {
                const now = new Date();
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                const dateStr = now.toLocaleDateString('id-ID', options);

                const dateElement = document.getElementById('currentDate');
                if (dateElement) {
                    dateElement.textContent = dateStr;
                }
            }

            updateClock();

            // Handle resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (window.innerWidth > 1024) {
                        sidebar.classList.remove('active');
                        if (menuIcon) {
                            menuIcon.classList.remove('fa-times');
                            menuIcon.classList.add('fa-bars');
                        }
                        document.body.style.overflow = '';
                    }
                }, 250);
            });

            // Prevent zoom on input focus (iOS)
            const textInputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
            textInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.fontSize = '16px';
                });
                input.addEventListener('blur', function() {
                    this.style.fontSize = '';
                });
            });
        });
    </script>
</body>
</html>
