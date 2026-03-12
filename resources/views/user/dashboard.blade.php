<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Dashboard Manajemen Pekerjaan - PLN UPT Bekasi</title>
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
            --pln-dark: #343A40;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--pln-bg) 0%, #eef2f9 100%);
            min-height: 100vh;
            color: var(--pln-dark);
        }

        .pln-header {
            background-color: white;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-top {
            background-color: var(--pln-blue);
            color: white;
            padding: 8px 0;
            font-size: 14px;
            display: none;
        }

        .header-top-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px;
        }

        .header-main {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
            min-width: 300px;
        }

        .pln-logo {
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
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            padding: 2px;
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .logo-text {
            font-size: 20px;
            font-weight: 700;
            color: var(--pln-blue);
            white-space: nowrap;
        }

        .logo-text span {
            color: var(--pln-yellow);
        }

        .page-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--pln-blue);
            padding-left: 15px;
            border-left: 2px solid var(--pln-light-gray);
            margin-left: 15px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i {
            color: var(--pln-yellow);
        }

        /* Profile Dropdown */
        .profile-container {
            position: relative;
            margin-left: auto;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            border: none;
            border-radius: 40px;
            padding: 10px 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 51, 160, 0.2);
            font-size: 14px;
        }

        .profile-btn:hover {
            background: linear-gradient(135deg, var(--pln-light-blue), var(--pln-blue));
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 51, 160, 0.3);
        }

        .profile-btn i:first-child {
            font-size: 18px;
        }

        .profile-btn i:last-child {
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        .profile-btn:hover i:last-child {
            transform: rotate(180deg);
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            min-width: 240px;
            margin-top: 12px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 100;
            border: 1px solid var(--pln-light-gray);
            overflow: hidden;
        }

        .profile-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 16px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: var(--pln-dark);
            text-decoration: none;
            transition: all 0.2s;
            border-bottom: 1px solid var(--pln-light-gray);
            font-size: 14px;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(255, 209, 0, 0.1), rgba(255, 209, 0, 0.05));
            transform: translateX(5px);
        }

        .dropdown-item i {
            color: var(--pln-blue);
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .logout-form {
            margin: 0;
            width: 100%;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            background: none;
            border: none;
            color: var(--pln-danger);
            cursor: pointer;
            font-size: 14px;
            width: 100%;
            text-align: left;
            padding: 14px 16px;
            font-weight: 500;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.1);
        }

        .logout-btn i {
            color: var(--pln-danger);
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .content-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--pln-blue);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content-header h1 i {
            color: var(--pln-yellow);
            background: rgba(255, 209, 0, 0.1);
            padding: 12px;
            border-radius: 16px;
            font-size: 24px;
        }

        /* Add Button */
        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: var(--pln-dark);
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(255, 209, 0, 0.2);
        }

        .add-btn:hover {
            background: linear-gradient(135deg, var(--pln-light-yellow), var(--pln-yellow));
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(255, 209, 0, 0.3);
        }

        .add-btn i {
            font-size: 16px;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--pln-blue), var(--pln-yellow));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 51, 160, 0.1);
        }

        .stat-card h3 {
            font-size: 14px;
            color: var(--pln-gray);
            margin-bottom: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 800;
            color: var(--pln-blue);
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--pln-gray);
        }

        .stat-card.yellow::before {
            background: linear-gradient(90deg, var(--pln-yellow), #ffb300);
        }

        .stat-card.yellow .stat-number {
            color: #856404;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
        }

        .filter-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-title i {
            color: var(--pln-yellow);
            background: rgba(255, 209, 0, 0.1);
            padding: 10px;
            border-radius: 12px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--pln-gray);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-label i {
            color: var(--pln-blue);
            font-size: 14px;
        }

        .filter-input,
        .filter-select {
            padding: 14px 16px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 16px;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
            background: #f8f9fa;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--pln-blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 51, 160, 0.1);
        }

        .filter-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%230033A0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 45px;
        }

        .filter-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 14px 28px;
            border: none;
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            box-shadow: 0 8px 20px rgba(0, 51, 160, 0.2);
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0, 51, 160, 0.3);
        }

        .reset-btn {
            background: linear-gradient(135deg, var(--pln-gray), #5a6268);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.2);
        }

        .filter-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(0, 51, 160, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            border-radius: 40px;
            font-size: 13px;
            color: var(--pln-blue);
            margin-right: 10px;
            margin-bottom: 8px;
            transition: all 0.3s ease;
        }

        .filter-badge i.fa-times {
            cursor: pointer;
            font-size: 12px;
            padding: 4px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .filter-badge i.fa-times:hover {
            background: var(--pln-danger);
            color: white;
            transform: scale(1.2);
        }

        .active-filters {
            display: flex;
            flex-wrap: wrap;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px dashed var(--pln-light-gray);
        }

        /* Table Styles - ENHANCED */
        .table-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 51, 160, 0.1);
            margin-bottom: 30px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .job-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 1100px;
        }

        .job-table thead {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
        }

        .job-table th {
            padding: 20px 18px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            border-bottom: 3px solid var(--pln-yellow);
        }

        .job-table th:first-child {
            border-top-left-radius: 24px;
        }

        .job-table th:last-child {
            border-top-right-radius: 24px;
        }

        .job-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--pln-light-gray);
            position: relative;
        }

        .job-table tbody tr:hover {
            background: linear-gradient(135deg, rgba(0, 51, 160, 0.02), rgba(255, 209, 0, 0.02));
            transform: scale(1.002);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            z-index: 2;
            position: relative;
        }

        .job-table tbody tr:last-child td:first-child {
            border-bottom-left-radius: 24px;
        }

        .job-table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 24px;
        }

        .job-table td {
            padding: 20px 18px;
            vertical-align: top;
            font-size: 14px;
            background: white;
            border-bottom: 1px solid var(--pln-light-gray);
        }

        .job-table tbody tr:hover td {
            background: transparent;
        }

        /* Pekerjaan Column */
        .pekerjaan-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .pekerjaan-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            text-decoration: none;
            color: var(--pln-blue);
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            width: fit-content;
        }

        .pekerjaan-item:hover {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            transform: translateX(5px);
            border-color: transparent;
            box-shadow: 0 5px 12px rgba(0, 51, 160, 0.2);
        }

        .pekerjaan-item i {
            font-size: 12px;
        }

        .link-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 8px;
        }

        .job-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: white;
            border: 1px solid var(--pln-blue);
            border-radius: 8px;
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: fit-content;
        }

        .job-link:hover {
            background: var(--pln-blue);
            color: white;
            transform: translateX(5px);
            border-color: transparent;
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: none;
            margin-bottom: 10px;
        }

        .type-rutin {
            background: linear-gradient(135deg, rgba(0, 51, 160, 0.1), rgba(0, 51, 160, 0.05));
            color: var(--pln-blue);
            border: 1px solid rgba(0, 51, 160, 0.2);
        }

        .type-non_rutin {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.05));
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .type-lainnya {
            background: linear-gradient(135deg, rgba(108, 117, 125, 0.1), rgba(108, 117, 125, 0.05));
            color: var(--pln-gray);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        /* Status Badges - Enhanced */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 5px 0 10px;
            width: fit-content;
            border: none;
        }

        .status-progress {
            background: linear-gradient(135deg, #007bff, #00b0ff);
            color: white;
        }

        .status-progress i {
            animation: spin 2s linear infinite;
        }

        .status-not-yet {
            background: linear-gradient(135deg, #6c757d, #868e96);
            color: white;
        }

        .status-finish {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }

        .status-unknown {
            background: linear-gradient(135deg, #343a40, #495057);
            color: white;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Deadline Styles */
        .deadline {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid #dee2e6;
            width: fit-content;
        }

        .deadline i {
            color: var(--pln-blue);
            font-size: 14px;
        }

        .deadline.urgent {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.05));
            border: 1px solid #ffc107;
            color: #856404;
            animation: pulse 2s infinite;
            font-weight: 600;
        }

        .deadline.urgent i {
            color: #ffc107;
        }

        .deadline.past {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05));
            border: 1px solid #dc3545;
            color: #721c24;
            font-weight: 600;
        }

        .deadline.past i {
            color: #dc3545;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
            }
            70% {
                box-shadow: 0 0 0 8px rgba(255, 193, 7, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        /* Tutorial Links */
        .tutorial-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .tutorial-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border-radius: 12px;
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #90caf9;
            width: fit-content;
        }

        .tutorial-link:hover {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            transform: translateY(-2px);
            border-color: transparent;
            box-shadow: 0 5px 12px rgba(0, 51, 160, 0.2);
        }

        .tutorial-link i {
            font-size: 14px;
        }

        .no-tutorial {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            color: var(--pln-gray);
            font-size: 13px;
            font-style: italic;
            border: 1px dashed #dee2e6;
        }

        /* Catatan Column */
        .catatan-wrapper {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 16px;
            padding: 16px;
            border-left: 4px solid var(--pln-blue);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
        }

        .catatan-content {
            font-size: 13px;
            line-height: 1.6;
            color: var(--pln-dark);
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        .catatan-content i {
            color: var(--pln-yellow);
            font-size: 16px;
            margin-top: 2px;
        }

        .no-catatan {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            color: var(--pln-gray);
            font-size: 13px;
            font-style: italic;
            border: 1px dashed #dee2e6;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 120px;
        }

        .edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: var(--pln-dark);
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 6px 15px rgba(255, 209, 0, 0.2);
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, var(--pln-light-yellow), var(--pln-yellow));
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 209, 0, 0.3);
        }

        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: white;
            color: var(--pln-danger);
            border: 2px solid var(--pln-danger);
            padding: 12px 20px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, var(--pln-danger), #c82333);
            color: white;
            transform: translateY(-2px);
            border-color: transparent;
            box-shadow: 0 10px 20px rgba(220, 53, 69, 0.2);
        }

        /* Mobile Card View */
        .mobile-card-view {
            display: none;
            flex-direction: column;
            gap: 20px;
        }

        .job-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            border-left: 6px solid var(--pln-blue);
            transition: all 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 40px rgba(0, 51, 160, 0.1);
        }

        .job-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .job-card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--pln-blue);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .job-card-title:hover {
            color: var(--pln-light-blue);
            text-decoration: underline;
        }

        .job-card-body {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .job-card-row {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .job-card-label {
            font-size: 12px;
            color: var(--pln-gray);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .job-card-label i {
            color: var(--pln-blue);
        }

        .job-card-value {
            font-size: 14px;
            margin-left: 24px;
        }

        /* Loading Indicator */
        .loading {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .loading-spinner {
            border: 4px solid var(--pln-light-gray);
            border-top: 4px solid var(--pln-blue);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        .loading p {
            color: var(--pln-gray);
            font-size: 16px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.05);
            border: 2px dashed var(--pln-light-gray);
        }

        .empty-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 40px;
            color: var(--pln-blue);
        }

        .empty-state h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--pln-blue);
            margin-bottom: 12px;
        }

        .empty-state p {
            color: var(--pln-gray);
            margin-bottom: 25px;
            font-size: 16px;
        }

        /* Footer */
        .pln-footer {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            padding: 30px 20px;
            margin-top: 50px;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
            font-size: 16px;
        }

        .footer-logo i {
            color: var(--pln-yellow);
            font-size: 20px;
        }

        /* Tooltip */
        [data-tooltip] {
            position: relative;
            cursor: help;
        }

        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 8px 14px;
            background: var(--pln-dark);
            color: white;
            font-size: 12px;
            border-radius: 8px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            pointer-events: none;
        }

        [data-tooltip]:hover:before {
            opacity: 1;
            visibility: visible;
            bottom: calc(100% + 10px);
        }

        /* Responsive */
        @media (min-width: 1400px) {
            .stats-cards {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .main-container {
                padding: 0 15px;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header-main {
                flex-direction: column;
                align-items: stretch;
            }

            .logo-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .page-title {
                border-left: none;
                border-top: 2px solid var(--pln-light-gray);
                padding-left: 0;
                margin-left: 0;
                padding-top: 15px;
                margin-top: 15px;
                width: 100%;
            }

            .profile-container {
                margin-left: 0;
                width: 100%;
            }

            .profile-btn {
                width: 100%;
                justify-content: center;
            }

            .content-header {
                flex-direction: column;
                align-items: stretch;
            }

            .add-btn {
                width: 100%;
                justify-content: center;
            }

            .stats-cards {
                grid-template-columns: 1fr;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-direction: column;
            }

            .filter-actions button {
                width: 100%;
                justify-content: center;
            }

            .job-table {
                display: none;
            }

            .mobile-card-view {
                display: flex;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .pln-header {
                padding: 0 10px;
            }

            .logo-text {
                font-size: 18px;
            }

            .job-card {
                padding: 20px;
            }

            .action-buttons {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .edit-btn,
            .delete-btn {
                flex: 1;
                min-width: 120px;
            }
        }

        /* Print Styles */
        @media print {
            .pln-header,
            .filter-section,
            .stats-cards,
            .add-btn,
            .profile-container,
            .pln-footer,
            .action-buttons {
                display: none;
            }

            .table-container {
                box-shadow: none;
                border: 1px solid #ccc;
            }

            .job-table {
                min-width: auto;
            }

            .job-table th {
                background: #f0f0f0;
                color: black;
            }

            .job-table td {
                background: white;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="pln-header">
        <div class="header-top">
            <div class="header-top-content">
                <div>
                    <i class="fas fa-bolt"></i>
                    <span>PLN - Listrik untuk Kehidupan yang Lebih Baik</span>
                </div>
                <div>
                    <i class="far fa-calendar-alt"></i>
                    <span>{{ date('d F Y') }}</span>
                </div>
            </div>
        </div>

        <div class="header-main">
            <div class="logo-container">
                <div class="pln-logo">
                    <div class="logo-circle">
                        <img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN">
                    </div>
                    <div class="logo-text">PLN <span>UPT Bekasi</span></div>
                </div>

                <div class="page-title">
                    <i class="fas fa-tasks"></i>
                    Manajemen Pekerjaan
                </div>
            </div>

            <div class="profile-container">
                <button class="profile-btn" id="profileBtn">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <i class="fas fa-user"></i>
                        Admin Panel
                    </div>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-user-cog"></i>
                        <span>Profil Saya</span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-sliders-h"></i>
                        <span>Pengaturan</span>
                    </a>
                    <a href="#" class="dropdown-item">
                        <i class="fas fa-chart-bar"></i>
                        <span>Laporan</span>
                    </a>
                    <div class="dropdown-item">
                        <form class="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <div class="content-header">
            <h1>
                <i class="fas fa-clipboard-list"></i>
                Daftar Pekerjaan
            </h1>

            <a href="{{ route('pekerjaan.create') }}" class="add-btn">
                <i class="fas fa-plus-circle"></i>
                Tambah Pekerjaan Baru
            </a>
        </div>

        <!-- Statistics Cards -->
        @php
            use Carbon\Carbon;
        @endphp

        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Pekerjaan</h3>
                <div class="stat-number" id="totalPekerjaan">
                    {{ $pekerjaan->count() }}
                </div>
                <div class="stat-label">Semua pekerjaan</div>
            </div>
            <div class="stat-card yellow">
                <h3>Deadline Hari Ini</h3>
                <div class="stat-number" id="deadlineHariIni">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                            return $deadline && $deadline->isToday() && $p->status != 'finish';
                        })->count() }}
                </div>
                <div class="stat-label">Perlu perhatian</div>
            </div>
            <div class="stat-card">
                <h3>Deadline Mendekati</h3>
                <div class="stat-number" id="deadlineMendekati">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                            if (!$deadline || $p->status == 'finish') return false;
                            $daysUntil = now()->startOfDay()->diffInDays($deadline, false);
                            return $daysUntil > 0 && $daysUntil <= 3;
                        })->count() }}
                </div>
                <div class="stat-label">1-3 hari lagi</div>
            </div>
            <div class="stat-card yellow">
                <h3>Terlambat</h3>
                <div class="stat-number" id="terlambat">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                            if (!$deadline || $p->status == 'finish') return false;
                            return now()->startOfDay()->diffInDays($deadline, false) < 0;
                        })->count() }}
                </div>
                <div class="stat-label">Perlu tindakan</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter Pekerjaan
            </div>

            <div class="filter-grid">
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-search"></i>
                        Cari Nama Pekerjaan
                    </label>
                    <input type="text" class="filter-input" id="searchNama"
                           placeholder="Ketik nama pekerjaan..." value="{{ request('search') }}">
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-tag"></i>
                        Tipe Pekerjaan
                    </label>
                    <select class="filter-select" id="filterTipe">
                        <option value="">Semua Tipe</option>
                        <option value="rutin" {{ request('type') == 'rutin' ? 'selected' : '' }}>Rutin</option>
                        <option value="non_rutin" {{ request('type') == 'non_rutin' ? 'selected' : '' }}>Non Rutin</option>
                        <option value="lainnya" {{ request('type') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-calendar-alt"></i>
                        Status Deadline
                    </label>
                    <select class="filter-select" id="filterDeadline">
                        <option value="">Semua Deadline</option>
                        <option value="hari_ini" {{ request('deadline') == 'hari_ini' ? 'selected' : '' }}>Deadline Hari Ini</option>
                        <option value="mendekati" {{ request('deadline') == 'mendekati' ? 'selected' : '' }}>Mendekati Deadline (1-3 hari)</option>
                        <option value="terlambat" {{ request('deadline') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="tanpa_deadline" {{ request('deadline') == 'tanpa_deadline' ? 'selected' : '' }}>Tanpa Deadline</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-video"></i>
                        Tutorial
                    </label>
                    <select class="filter-select" id="filterTutorial">
                        <option value="">Semua</option>
                        <option value="ada" {{ request('tutorial') == 'ada' ? 'selected' : '' }}>Ada Tutorial</option>
                        <option value="tidak_ada" {{ request('tutorial') == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada Tutorial</option>
                    </select>
                </div>
            </div>

            <div class="filter-actions">
                <button class="filter-btn" id="applyFilter">
                    <i class="fas fa-search"></i>
                    Terapkan Filter
                </button>
                <button class="filter-btn reset-btn" id="resetFilter">
                    <i class="fas fa-undo-alt"></i>
                    Reset Filter
                </button>
            </div>

            <!-- Active Filters -->
            <div class="active-filters" id="activeFilters">
                @if (request('search'))
                    <span class="filter-badge">
                        <i class="fas fa-search"></i>
                        {{ request('search') }}
                        <i class="fas fa-times" onclick="removeFilter('search')"></i>
                    </span>
                @endif
                @if (request('type'))
                    <span class="filter-badge">
                        <i class="fas fa-tag"></i>
                        {{ ucfirst(str_replace('_', ' ', request('type'))) }}
                        <i class="fas fa-times" onclick="removeFilter('type')"></i>
                    </span>
                @endif
                @if (request('deadline'))
                    <span class="filter-badge">
                        <i class="fas fa-calendar-alt"></i>
                        {{ str_replace('_', ' ', ucfirst(request('deadline'))) }}
                        <i class="fas fa-times" onclick="removeFilter('deadline')"></i>
                    </span>
                @endif
                @if (request('tutorial'))
                    <span class="filter-badge">
                        <i class="fas fa-video"></i>
                        {{ request('tutorial') == 'ada' ? 'Ada Tutorial' : 'Tidak Ada Tutorial' }}
                        <i class="fas fa-times" onclick="removeFilter('tutorial')"></i>
                    </span>
                @endif
            </div>
        </div>

        <!-- Loading Indicator -->
        <div class="loading" id="loading">
            <div class="loading-spinner"></div>
            <p>Memuat data...</p>
        </div>

        <!-- Desktop Table View - ENHANCED -->
        <div id="tableContainer">
            @if (($pekerjaan->count() ?? 0) > 0)
                <div class="table-container">
                    <table class="job-table">
                        <thead>
                            <tr>
                                <th width="25%">
                                    <i class="fas fa-briefcase" style="margin-right: 8px;"></i>
                                    Pekerjaan
                                </th>
                                <th width="20%">
                                    <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                                    Tipe / Status / Deadline
                                </th>
                                <th width="20%">
                                    <i class="fas fa-video" style="margin-right: 8px;"></i>
                                    Langkah Kerja
                                </th>
                                <th width="20%">
                                    <i class="fas fa-sticky-note" style="margin-right: 8px;"></i>
                                    Catatan
                                </th>
                                <th width="15%">
                                    <i class="fas fa-cog" style="margin-right: 8px;"></i>
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pekerjaan as $p)
                                @php
                                    // Type class for badge
                                    $typeClass = match($p->type) {
                                        'rutin' => 'type-rutin',
                                        'non_rutin' => 'type-non_rutin',
                                        'lainnya' => 'type-lainnya',
                                        default => 'type-lainnya',
                                    };

                                    // Status class
                                    $statusClass = match($p->status) {
                                        'progress' => 'status-progress',
                                        'not_yet' => 'status-not-yet',
                                        'finish' => 'status-finish',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-unknown',
                                    };

                                    // Status icon
                                    $statusIcon = match($p->status) {
                                        'progress' => 'fa-spinner fa-spin',
                                        'not_yet' => 'fa-clock',
                                        'finish' => 'fa-check-circle',
                                        'cancelled' => 'fa-times-circle',
                                        default => 'fa-circle',
                                    };

                                    // Deadline calculation
                                    $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                                    $today = now()->startOfDay();
                                    $isUrgent = false;
                                    $isPast = false;
                                    $deadlineText = '';
                                    $deadlineClass = '';

                                    if ($deadline && $p->status != 'finish') {
                                        $daysUntil = $today->diffInDays($deadline, false);
                                        $isPast = $daysUntil < 0;
                                        $isUrgent = $daysUntil >= 0 && $daysUntil <= 3;

                                        if ($isPast) {
                                            $deadlineText = 'Terlambat ' . abs($daysUntil) . ' hari';
                                            $deadlineClass = 'past';
                                        } elseif ($daysUntil == 0) {
                                            $deadlineText = 'Hari ini';
                                            $deadlineClass = 'urgent';
                                        } elseif ($daysUntil <= 3) {
                                            $deadlineText = $daysUntil . ' hari lagi';
                                            $deadlineClass = 'urgent';
                                        }
                                    }

                                    // Parse data
                                    $pekerjaanList = is_array($p->pekerjaan) ? $p->pekerjaan : (json_decode($p->pekerjaan, true) ?? []);
                                    $tutorialList = is_array($p->tutorial) ? $p->tutorial : (json_decode($p->tutorial, true) ?? []);
                                    $linkList = is_array($p->link_pekerjaan) ? $p->link_pekerjaan : (json_decode($p->link_pekerjaan, true) ?? []);
                                @endphp
                                <tr>
                                    <!-- Pekerjaan Column -->
                                    <td>
                                        <div class="pekerjaan-list">
                                            @forelse ($pekerjaanList as $item)
                                                @php
                                                    $nama = is_array($item) ? ($item['nama'] ?? '-') : $item;
                                                    $link = is_array($item) ? ($item['link'] ?? '#') : '#';
                                                @endphp
                                                <a href="{{ $link }}" target="_blank" class="pekerjaan-item"
                                                   data-tooltip="Buka link pekerjaan">
                                                    <i class="fas fa-briefcase"></i>
                                                    <strong>{{ $nama }}</strong>
                                                    <i class="fas fa-external-link-alt" style="font-size: 10px;"></i>
                                                </a>
                                            @empty
                                                <span class="no-tutorial">
                                                    <i class="fas fa-ban"></i>
                                                    Tidak ada pekerjaan
                                                </span>
                                            @endforelse
                                        </div>
                                    </td>

                                    <!-- Tipe / Status / Deadline Column -->
                                    <td>
                                        <div style="display: flex; flex-direction: column; gap: 10px;">
                                            <!-- Type Badge -->
                                            <span class="type-badge {{ $typeClass }}">
                                                <i class="fas fa-tag"></i>
                                                {{ strtoupper(str_replace('_', ' ', $p->type)) }}
                                            </span>

                                            <!-- Status Badge -->
                                            <span class="status-badge {{ $statusClass }}">
                                                <i class="fas {{ $statusIcon }}"></i>
                                                {{ ucwords(str_replace('_', ' ', $p->status)) }}
                                            </span>

                                            <!-- Deadline -->
                                            @if($deadline)
                                                <div class="deadline {{ $deadlineClass }}"
                                                     data-tooltip="{{ $deadline->format('l, d F Y') }}">
                                                    <i class="far fa-calendar-alt"></i>
                                                    <span>
                                                        {{ $deadline->format('d M Y') }}
                                                        @if($deadlineText)
                                                            <strong>({{ $deadlineText }})</strong>
                                                        @endif
                                                    </span>
                                                </div>
                                            @else
                                                <div class="deadline">
                                                    <i class="far fa-calendar-alt"></i>
                                                    <span style="font-style: italic;">Tidak ada deadline</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Tutorial Column -->
                                    <td>
                                        <div class="tutorial-list">
                                            @forelse ($tutorialList as $t)
                                                @php
                                                    $tName = is_array($t) ? ($t['nama'] ?? 'Lihat Tutorial') : $t;
                                                    $tLink = is_array($t) ? ($t['link'] ?? null) : null;
                                                @endphp
                                                @if($tLink && filter_var($tLink, FILTER_VALIDATE_URL))
                                                    <a href="{{ $tLink }}" target="_blank" class="tutorial-link"
                                                       data-tooltip="Buka tutorial">
                                                        <i class="fas fa-play-circle"></i>
                                                        {{ $tName }}
                                                    </a>
                                                @else
                                                    <span class="no-tutorial">
                                                        <i class="fas fa-ban"></i>
                                                        {{ $tName }}
                                                    </span>
                                                @endif
                                            @empty
                                                <span class="no-tutorial">
                                                    <i class="fas fa-ban"></i>
                                                    Tidak ada tutorial
                                                </span>
                                            @endforelse
                                        </div>
                                    </td>

                                    <!-- Catatan Column -->
                                    <td>
                                        @if($p->catatan)
                                            <div class="catatan-wrapper">
                                                <div class="catatan-content">
                                                    <i class="fas fa-quote-right"></i>
                                                    <span data-tooltip="{{ $p->catatan }}">
                                                        {{ Str::limit($p->catatan, 80) }}
                                                    </span>
                                                </div>
                                                @if(strlen($p->catatan) > 80)
                                                    <div style="margin-top: 8px; font-size: 11px; color: var(--pln-blue);">
                                                        <i class="fas fa-info-circle"></i> Klik ikon untuk detail
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="no-catatan">
                                                <i class="fas fa-ban"></i>
                                                Tidak ada catatan
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Aksi Column -->
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('pekerjaan.edit', $p->id) }}" class="edit-btn"
                                               data-tooltip="Edit pekerjaan">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn" data-tooltip="Hapus pekerjaan">
                                                    <i class="fas fa-trash-alt"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="mobile-card-view">
                    @foreach ($pekerjaan as $p)
                        @php
                            $typeClass = match($p->type) {
                                'rutin' => 'type-rutin',
                                'non_rutin' => 'type-non_rutin',
                                'lainnya' => 'type-lainnya',
                                default => 'type-lainnya',
                            };

                            $statusClass = match($p->status) {
                                'progress' => 'status-progress',
                                'not_yet' => 'status-not-yet',
                                'finish' => 'status-finish',
                                'cancelled' => 'status-cancelled',
                                default => 'status-unknown',
                            };

                            $statusIcon = match($p->status) {
                                'progress' => 'fa-spinner fa-spin',
                                'not_yet' => 'fa-clock',
                                'finish' => 'fa-check-circle',
                                'cancelled' => 'fa-times-circle',
                                default => 'fa-circle',
                            };

                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                            $today = now()->startOfDay();
                            $isUrgent = false;
                            $isPast = false;
                            $deadlineText = '';
                            $deadlineClass = '';

                            if ($deadline && $p->status != 'finish') {
                                $daysUntil = $today->diffInDays($deadline, false);
                                $isPast = $daysUntil < 0;
                                $isUrgent = $daysUntil >= 0 && $daysUntil <= 3;

                                if ($isPast) {
                                    $deadlineText = 'Terlambat ' . abs($daysUntil) . ' hari';
                                    $deadlineClass = 'past';
                                } elseif ($daysUntil == 0) {
                                    $deadlineText = 'Hari ini';
                                    $deadlineClass = 'urgent';
                                } elseif ($daysUntil <= 3) {
                                    $deadlineText = $daysUntil . ' hari lagi';
                                    $deadlineClass = 'urgent';
                                }
                            }

                            $pekerjaanList = is_array($p->pekerjaan) ? $p->pekerjaan : (json_decode($p->pekerjaan, true) ?? []);
                            $tutorialList = is_array($p->tutorial) ? $p->tutorial : (json_decode($p->tutorial, true) ?? []);
                        @endphp

                        <div class="job-card">
                            <div class="job-card-header">
                                <div>
                                    @forelse ($pekerjaanList as $item)
                                        @php
                                            $nama = is_array($item) ? ($item['nama'] ?? '-') : $item;
                                            $link = is_array($item) ? ($item['link'] ?? '#') : '#';
                                        @endphp
                                        <a href="{{ $link }}" target="_blank" class="job-card-title">
                                            <i class="fas fa-briefcase"></i>
                                            {{ $nama }}
                                        </a>
                                    @empty
                                        <span class="job-card-title" style="font-style: italic; color: var(--pln-gray);">
                                            Tidak ada pekerjaan
                                        </span>
                                    @endforelse
                                </div>
                                <span class="type-badge {{ $typeClass }}">
                                    <i class="fas fa-tag"></i>
                                    {{ strtoupper(str_replace('_', ' ', $p->type)) }}
                                </span>
                            </div>

                            <div class="job-card-body">
                                <div class="job-card-row">
                                    <div class="job-card-label">
                                        <i class="fas fa-info-circle"></i>
                                        Status
                                    </div>
                                    <div class="job-card-value">
                                        <span class="status-badge {{ $statusClass }}">
                                            <i class="fas {{ $statusIcon }}"></i>
                                            {{ ucwords(str_replace('_', ' ', $p->status)) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="job-card-row">
                                    <div class="job-card-label">
                                        <i class="far fa-calendar-alt"></i>
                                        Deadline
                                    </div>
                                    <div class="job-card-value">
                                        <div class="deadline {{ $deadlineClass }}">
                                            <i class="far fa-calendar-alt"></i>
                                            @if($deadline)
                                                <span>
                                                    {{ $deadline->format('d M Y') }}
                                                    @if($deadlineText)
                                                        <strong>({{ $deadlineText }})</strong>
                                                    @endif
                                                </span>
                                            @else
                                                <span style="font-style: italic;">Tidak ada deadline</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="job-card-row">
                                    <div class="job-card-label">
                                        <i class="fas fa-video"></i>
                                        Tutorial
                                    </div>
                                    <div class="job-card-value">
                                        <div class="tutorial-list">
                                            @forelse ($tutorialList as $t)
                                                @php
                                                    $tName = is_array($t) ? ($t['nama'] ?? 'Lihat Tutorial') : $t;
                                                    $tLink = is_array($t) ? ($t['link'] ?? null) : null;
                                                @endphp
                                                @if($tLink && filter_var($tLink, FILTER_VALIDATE_URL))
                                                    <a href="{{ $tLink }}" target="_blank" class="tutorial-link">
                                                        <i class="fas fa-play-circle"></i>
                                                        {{ $tName }}
                                                    </a>
                                                @else
                                                    <span class="no-tutorial">
                                                        <i class="fas fa-ban"></i>
                                                        {{ $tName }}
                                                    </span>
                                                @endif
                                            @empty
                                                <span class="no-tutorial">
                                                    <i class="fas fa-ban"></i>
                                                    Tidak ada tutorial
                                                </span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                <div class="job-card-row">
                                    <div class="job-card-label">
                                        <i class="fas fa-sticky-note"></i>
                                        Catatan
                                    </div>
                                    <div class="job-card-value">
                                        @if($p->catatan)
                                            <div class="catatan-wrapper" style="margin-left: 0;">
                                                <div class="catatan-content">
                                                    <i class="fas fa-quote-right"></i>
                                                    <span>{{ $p->catatan }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <span class="no-catatan">
                                                <i class="fas fa-ban"></i>
                                                Tidak ada catatan
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="job-card-row">
                                    <div class="job-card-label">
                                        <i class="fas fa-cog"></i>
                                        Aksi
                                    </div>
                                    <div class="job-card-value">
                                        <div class="action-buttons" style="flex-direction: row;">
                                            <a href="{{ route('pekerjaan.edit', $p->id) }}" class="edit-btn">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">
                                                    <i class="fas fa-trash-alt"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3>Tidak Ada Pekerjaan</h3>
                    <p>Tidak ada pekerjaan yang sesuai dengan filter yang Anda pilih.</p>
                    <a href="{{ route('pekerjaan.create') }}" class="add-btn" style="margin-top: 20px; display: inline-flex;">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Pekerjaan Baru
                    </a>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="pln-footer">
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-bolt"></i>
                <span>PLN UPT Bekasi - Manajemen Pekerjaan</span>
            </div>
            <div style="font-size: 15px;">
                &copy; {{ date('Y') }} PT PLN (Persero). Listrik untuk Kehidupan yang Lebih Baik.
            </div>
        </div>
    </footer>

    <script>
        // Profile dropdown toggle
        document.getElementById('profileBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('profileDropdown').classList.toggle('active');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('profileDropdown');
            const button = document.getElementById('profileBtn');

            if (!button.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });

        // Auto-hide dropdown after logout form submission
        document.querySelectorAll('.logout-form').forEach(form => {
            form.addEventListener('submit', function() {
                document.getElementById('profileDropdown').classList.remove('active');
            });
        });

        // Add animation to table rows on load
        document.addEventListener('DOMContentLoaded', function() {
            animateRows();
        });

        function animateRows() {
            const tableRows = document.querySelectorAll('.job-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 100);
            });

            const mobileCards = document.querySelectorAll('.job-card');
            mobileCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }

        // Filter functionality
        let filterTimeout;
        const searchInput = document.getElementById('searchNama');
        const filterTipe = document.getElementById('filterTipe');
        const filterDeadline = document.getElementById('filterDeadline');
        const filterTutorial = document.getElementById('filterTutorial');
        const applyBtn = document.getElementById('applyFilter');
        const resetBtn = document.getElementById('resetFilter');
        const loading = document.getElementById('loading');
        const tableContainer = document.getElementById('tableContainer');

        // Auto-refresh on input change (with debounce)
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(() => {
                    applyFilters();
                }, 500);
            });
        }

        // Auto-refresh on select change
        if (filterTipe) {
            filterTipe.addEventListener('change', applyFilters);
        }
        if (filterDeadline) {
            filterDeadline.addEventListener('change', applyFilters);
        }
        if (filterTutorial) {
            filterTutorial.addEventListener('change', applyFilters);
        }

        // Apply filter button
        if (applyBtn) {
            applyBtn.addEventListener('click', applyFilters);
        }

        // Reset filter button
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (filterTipe) filterTipe.value = '';
                if (filterDeadline) filterDeadline.value = '';
                if (filterTutorial) filterTutorial.value = '';
                applyFilters();
            });
        }

        function applyFilters() {
            // Show loading
            loading.style.display = 'block';
            if (tableContainer) tableContainer.style.opacity = '0.5';

            // Get filter values
            const search = searchInput ? searchInput.value : '';
            const type = filterTipe ? filterTipe.value : '';
            const deadline = filterDeadline ? filterDeadline.value : '';
            const tutorial = filterTutorial ? filterTutorial.value : '';

            // Build URL with query parameters
            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (type) params.append('type', type);
            if (deadline) params.append('deadline', deadline);
            if (tutorial) params.append('tutorial', tutorial);

            // Fetch filtered data
            fetch(`{{ route('pekerjaan.index') }}?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;

                    const newTableContainer = tempDiv.querySelector('#tableContainer');

                    if (newTableContainer && tableContainer) {
                        tableContainer.innerHTML = newTableContainer.innerHTML;
                    } else if (tableContainer) {
                        const tableElement = tempDiv.querySelector('.table-container, .empty-state, .mobile-card-view');
                        if (tableElement) {
                            tableContainer.innerHTML = tableElement.outerHTML;
                        } else {
                            tableContainer.innerHTML = html;
                        }
                    }

                    // Update stats
                    updateStats();

                    // Update URL
                    const newUrl = `${window.location.pathname}?${params.toString()}`;
                    window.history.pushState({}, '', newUrl);

                    // Update active filters
                    updateActiveFilters(params);

                    // Hide loading
                    loading.style.display = 'none';
                    if (tableContainer) tableContainer.style.opacity = '1';

                    // Re-animate rows
                    animateRows();
                })
                .catch(error => {
                    console.error('Error:', error);
                    loading.style.display = 'none';
                    if (tableContainer) tableContainer.style.opacity = '1';
                });
        }

        function updateStats() {
            const totalRows = document.querySelectorAll('.job-table tbody tr').length;
            const totalPekerjaanEl = document.getElementById('totalPekerjaan');
            if (totalPekerjaanEl) totalPekerjaanEl.textContent = totalRows;

            let hariIni = 0;
            let mendekati = 0;
            let terlambat = 0;

            document.querySelectorAll('.job-table tbody tr').forEach(row => {
                const deadlineDiv = row.querySelector('.deadline');
                if (deadlineDiv) {
                    const deadlineText = deadlineDiv.textContent || '';
                    if (deadlineText.includes('Hari ini')) {
                        hariIni++;
                    } else if (deadlineText.includes('hari lagi')) {
                        mendekati++;
                    } else if (deadlineText.includes('Terlambat')) {
                        terlambat++;
                    }
                }
            });

            const deadlineHariIniEl = document.getElementById('deadlineHariIni');
            const deadlineMendekatiEl = document.getElementById('deadlineMendekati');
            const terlambatEl = document.getElementById('terlambat');

            if (deadlineHariIniEl) deadlineHariIniEl.textContent = hariIni;
            if (deadlineMendekatiEl) deadlineMendekatiEl.textContent = mendekati;
            if (terlambatEl) terlambatEl.textContent = terlambat;
        }

        function updateActiveFilters(params) {
            const activeFiltersDiv = document.getElementById('activeFilters');
            if (!activeFiltersDiv) return;

            activeFiltersDiv.innerHTML = '';

            const filters = [
                { param: 'search', icon: 'fa-search', label: params.get('search') },
                { param: 'type', icon: 'fa-tag', label: params.get('type') ? ucfirst(params.get('type').replace('_', ' ')) : null },
                { param: 'deadline', icon: 'fa-calendar-alt', label: params.get('deadline') ? ucfirst(params.get('deadline').replace('_', ' ')) : null },
                { param: 'tutorial', icon: 'fa-video', label: params.get('tutorial') === 'ada' ? 'Ada Tutorial' : (params.get('tutorial') === 'tidak_ada' ? 'Tidak Ada Tutorial' : null) }
            ];

            filters.forEach(filter => {
                if (filter.label) {
                    const badge = document.createElement('span');
                    badge.className = 'filter-badge';
                    badge.innerHTML = `
                        <i class="fas ${filter.icon}"></i>
                        ${filter.label}
                        <i class="fas fa-times" onclick="removeFilter('${filter.param}')"></i>
                    `;
                    activeFiltersDiv.appendChild(badge);
                }
            });
        }

        function ucfirst(string) {
            if (!string) return '';
            return string.charAt(0).toUpperCase() + string.slice(1);
        }

        function removeFilter(param) {
            const params = new URLSearchParams(window.location.search);
            params.delete(param);

            if (param === 'search' && searchInput) searchInput.value = '';
            if (param === 'type' && filterTipe) filterTipe.value = '';
            if (param === 'deadline' && filterDeadline) filterDeadline.value = '';
            if (param === 'tutorial' && filterTutorial) filterTutorial.value = '';

            applyFilters();
        }

        // Handle browser back/forward buttons
        window.addEventListener('popstate', function() {
            const params = new URLSearchParams(window.location.search);

            if (searchInput) searchInput.value = params.get('search') || '';
            if (filterTipe) filterTipe.value = params.get('type') || '';
            if (filterDeadline) filterDeadline.value = params.get('deadline') || '';
            if (filterTutorial) filterTutorial.value = params.get('tutorial') || '';

            applyFilters();
        });

        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const tableContainer = document.querySelector('.table-container');
                if (tableContainer) {
                    tableContainer.style.display = 'none';
                    setTimeout(() => {
                        tableContainer.style.display = 'block';
                    }, 10);
                }
            }, 250);
        });

        // LIVE FILTER CLIENT-SIDE (TAMBAHKAN INI)
        // Fungsi untuk filter client-side tanpa reload
        function liveFilterPekerjaan() {
            const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const typeFilter = filterTipe ? filterTipe.value : '';
            const deadlineFilter = filterDeadline ? filterDeadline.value : '';
            const tutorialFilter = filterTutorial ? filterTutorial.value : '';

            const tableRows = document.querySelectorAll('.job-table tbody tr');
            const mobileCards = document.querySelectorAll('.job-card');

            let visibleCount = 0;

            // Filter table rows (desktop)
            tableRows.forEach(row => {
                let showRow = true;

                // Filter by search term (case insensitive, partial match)
                if (searchTerm !== '') {
                    const pekerjaanCells = row.querySelectorAll('.pekerjaan-item strong, .pekerjaan-item');
                    let foundInPekerjaan = false;

                    pekerjaanCells.forEach(cell => {
                        const text = cell.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            foundInPekerjaan = true;
                        }
                    });

                    // Also check in the main cell text as fallback
                    const firstCell = row.cells[0];
                    if (firstCell && !foundInPekerjaan) {
                        const cellText = firstCell.textContent.toLowerCase();
                        if (cellText.includes(searchTerm)) {
                            foundInPekerjaan = true;
                        }
                    }

                    if (!foundInPekerjaan) showRow = false;
                }

                // Filter by type
                if (showRow && typeFilter !== '') {
                    const typeBadge = row.querySelector('.type-badge');
                    if (typeBadge) {
                        const typeText = typeBadge.textContent.toLowerCase().trim();
                        const typeValue = typeFilter.toLowerCase();

                        if (!typeText.includes(typeValue)) {
                            showRow = false;
                        }
                    }
                }

                // Filter by deadline status
                if (showRow && deadlineFilter !== '') {
                    const deadlineDiv = row.querySelector('.deadline');
                    if (deadlineDiv) {
                        const deadlineText = deadlineDiv.textContent.toLowerCase();

                        if (deadlineFilter === 'hari_ini' && !deadlineText.includes('hari ini')) {
                            showRow = false;
                        } else if (deadlineFilter === 'mendekati' && !deadlineText.includes('hari lagi')) {
                            showRow = false;
                        } else if (deadlineFilter === 'terlambat' && !deadlineText.includes('terlambat')) {
                            showRow = false;
                        } else if (deadlineFilter === 'tanpa_deadline' && !deadlineText.includes('tidak ada deadline')) {
                            showRow = false;
                        }
                    } else if (deadlineFilter === 'tanpa_deadline') {
                        // Jika tidak ada deadline div, berarti tanpa deadline
                        // Tapi kita sudah handle di atas
                    }
                }

                // Filter by tutorial
                if (showRow && tutorialFilter !== '') {
                    const tutorialLinks = row.querySelectorAll('.tutorial-link, .no-tutorial');
                    let hasTutorial = false;

                    tutorialLinks.forEach(link => {
                        if (link.classList.contains('tutorial-link')) {
                            hasTutorial = true;
                        }
                    });

                    if (tutorialFilter === 'ada' && !hasTutorial) {
                        showRow = false;
                    } else if (tutorialFilter === 'tidak_ada' && hasTutorial) {
                        showRow = false;
                    }
                }

                // Apply visibility
                if (showRow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Filter mobile cards
            mobileCards.forEach(card => {
                let showCard = true;

                // Filter by search term
                if (searchTerm !== '') {
                    const cardTitles = card.querySelectorAll('.job-card-title');
                    let foundInCard = false;

                    cardTitles.forEach(title => {
                        const text = title.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            foundInCard = true;
                        }
                    });

                    // Also check in the whole card text
                    if (!foundInCard) {
                        const cardText = card.textContent.toLowerCase();
                        if (cardText.includes(searchTerm)) {
                            foundInCard = true;
                        }
                    }

                    if (!foundInCard) showCard = false;
                }

                // Filter by type
                if (showCard && typeFilter !== '') {
                    const typeBadge = card.querySelector('.type-badge');
                    if (typeBadge) {
                        const typeText = typeBadge.textContent.toLowerCase().trim();
                        const typeValue = typeFilter.toLowerCase();

                        if (!typeText.includes(typeValue)) {
                            showCard = false;
                        }
                    }
                }

                // Filter by deadline
                if (showCard && deadlineFilter !== '') {
                    const deadlineDiv = card.querySelector('.deadline');
                    if (deadlineDiv) {
                        const deadlineText = deadlineDiv.textContent.toLowerCase();

                        if (deadlineFilter === 'hari_ini' && !deadlineText.includes('hari ini')) {
                            showCard = false;
                        } else if (deadlineFilter === 'mendekati' && !deadlineText.includes('hari lagi')) {
                            showCard = false;
                        } else if (deadlineFilter === 'terlambat' && !deadlineText.includes('terlambat')) {
                            showCard = false;
                        } else if (deadlineFilter === 'tanpa_deadline' && !deadlineText.includes('tidak ada deadline')) {
                            showCard = false;
                        }
                    }
                }

                // Filter by tutorial
                if (showCard && tutorialFilter !== '') {
                    const tutorialLinks = card.querySelectorAll('.tutorial-link, .no-tutorial');
                    let hasTutorial = false;

                    tutorialLinks.forEach(link => {
                        if (link.classList.contains('tutorial-link')) {
                            hasTutorial = true;
                        }
                    });

                    if (tutorialFilter === 'ada' && !hasTutorial) {
                        showCard = false;
                    } else if (tutorialFilter === 'tidak_ada' && hasTutorial) {
                        showCard = false;
                    }
                }

                // Apply visibility
                if (showCard) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide empty state
            const emptyState = document.querySelector('.empty-state');
            const tableContainer = document.querySelector('.table-container');
            const mobileView = document.querySelector('.mobile-card-view');

            if (visibleCount === 0 && tableRows.length > 0) {
                // Sembunyikan tabel dan tampilkan pesan "tidak ditemukan"
                if (tableContainer) tableContainer.style.display = 'none';
                if (mobileView) mobileView.style.display = 'none';

                // Buat atau tampilkan empty state untuk filter
                let filterEmptyState = document.getElementById('filterEmptyState');
                if (!filterEmptyState) {
                    filterEmptyState = document.createElement('div');
                    filterEmptyState.id = 'filterEmptyState';
                    filterEmptyState.className = 'empty-state';
                    filterEmptyState.innerHTML = `
                        <div class="empty-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Tidak Ditemukan</h3>
                        <p>Tidak ada pekerjaan yang sesuai dengan filter yang Anda pilih.</p>
                        <button class="filter-btn reset-btn" onclick="resetFilter()" style="margin-top: 20px;">
                            <i class="fas fa-undo-alt"></i>
                            Reset Filter
                        </button>
                    `;
                    tableContainer.parentNode.insertBefore(filterEmptyState, tableContainer.nextSibling);
                } else {
                    filterEmptyState.style.display = 'block';
                }
            } else {
                // Tampilkan kembali tabel
                if (tableContainer) tableContainer.style.display = '';
                if (mobileView) mobileView.style.display = window.innerWidth <= 768 ? 'flex' : 'none';

                const filterEmptyState = document.getElementById('filterEmptyState');
                if (filterEmptyState) filterEmptyState.style.display = 'none';
            }

            // Update stats berdasarkan hasil filter
            const totalVisible = document.querySelectorAll('.job-table tbody tr[style="display: "]').length;
            const totalPekerjaanEl = document.getElementById('totalPekerjaan');
            if (totalPekerjaanEl) totalPekerjaanEl.textContent = totalVisible;
        }

        // Override fungsi applyFilters untuk menggunakan live filter
        function applyFilters() {
            // Gunakan client-side filtering
            liveFilterPekerjaan();

            // Update URL (optional, untuk bookmark)
            const search = searchInput ? searchInput.value : '';
            const type = filterTipe ? filterTipe.value : '';
            const deadline = filterDeadline ? filterDeadline.value : '';
            const tutorial = filterTutorial ? filterTutorial.value : '';

            const params = new URLSearchParams();
            if (search) params.append('search', search);
            if (type) params.append('type', type);
            if (deadline) params.append('deadline', deadline);
            if (tutorial) params.append('tutorial', tutorial);

            const newUrl = `${window.location.pathname}?${params.toString()}`;
            window.history.pushState({}, '', newUrl);

            // Update active filters
            updateActiveFilters(params);
        }

        // Fungsi reset filter
        function resetFilter() {
            if (searchInput) searchInput.value = '';
            if (filterTipe) filterTipe.value = '';
            if (filterDeadline) filterDeadline.value = '';
            if (filterTutorial) filterTutorial.value = '';

            // Reset semua tampilan
            document.querySelectorAll('.job-table tbody tr').forEach(row => {
                row.style.display = '';
            });
            document.querySelectorAll('.job-card').forEach(card => {
                card.style.display = '';
            });

            const tableContainer = document.querySelector('.table-container');
            const mobileView = document.querySelector('.mobile-card-view');
            if (tableContainer) tableContainer.style.display = '';
            if (mobileView) mobileView.style.display = window.innerWidth <= 768 ? 'flex' : 'none';

            const filterEmptyState = document.getElementById('filterEmptyState');
            if (filterEmptyState) filterEmptyState.style.display = 'none';

            // Update stats
            const totalPekerjaanEl = document.getElementById('totalPekerjaan');
            if (totalPekerjaanEl) {
                totalPekerjaanEl.textContent = document.querySelectorAll('.job-table tbody tr').length;
            }

            // Update URL
            const newUrl = window.location.pathname;
            window.history.pushState({}, '', newUrl);

            // Update active filters
            updateActiveFilters(new URLSearchParams());
        }

        // Panggil live filter saat halaman dimuat untuk menginisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            // Hanya jalankan jika ada parameter di URL
            const params = new URLSearchParams(window.location.search);
            if (params.has('search') || params.has('type') || params.has('deadline') || params.has('tutorial')) {
                setTimeout(() => {
                    liveFilterPekerjaan();
                }, 500);
            }
        });
    </script>
</body>

</html>
