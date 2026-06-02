<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover">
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

        /* Header Styles */
        .pln-header {
            background-color: white;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
            padding: 0 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-top {
            background-color: var(--pln-blue);
            color: white;
            padding: 8px 0;
            font-size: 12px;
            display: none;
        }

        .header-top-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .header-main {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 250px;
            flex-wrap: wrap;
        }

        .pln-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-circle {
            width: 45px;
            height: 45px;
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
            font-size: 18px;
            font-weight: 700;
            color: var(--pln-blue);
            white-space: nowrap;
        }

        .logo-text span {
            color: var(--pln-yellow);
        }

        .page-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--pln-blue);
            padding-left: 12px;
            border-left: 2px solid var(--pln-light-gray);
            margin-left: 12px;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 8px;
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
            gap: 8px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            border: none;
            border-radius: 40px;
            padding: 8px 16px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 51, 160, 0.2);
            font-size: 13px;
        }

        .profile-btn:hover {
            background: linear-gradient(135deg, var(--pln-light-blue), var(--pln-blue));
            transform: translateY(-2px);
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            margin-top: 10px;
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
            padding: 12px 16px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            font-weight: 600;
            font-size: 13px;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            color: var(--pln-dark);
            text-decoration: none;
            transition: all 0.2s;
            border-bottom: 1px solid var(--pln-light-gray);
            font-size: 13px;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: rgba(255, 209, 0, 0.1);
        }

        .dropdown-item i {
            color: var(--pln-blue);
            width: 18px;
        }

        .logout-form {
            margin: 0;
            width: 100%;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: none;
            color: var(--pln-danger);
            cursor: pointer;
            font-size: 13px;
            width: 100%;
            text-align: left;
            padding: 12px 16px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
            padding: 16px;
        }

        .modal.active {
            display: flex;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            max-width: 500px;
            width: 100%;
            max-height: 85vh;
            overflow: hidden;
            animation: slideUp 0.3s ease;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .modal-header h3 {
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .modal-header h3 i {
            color: var(--pln-yellow);
            font-size: 20px;
        }

        .modal-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }

        .catatan-detail-container {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 16px;
            border-left: 4px solid var(--pln-yellow);
        }

        .catatan-detail-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(0, 51, 160, 0.1);
            font-weight: 600;
            color: var(--pln-blue);
            font-size: 14px;
            flex-wrap: wrap;
        }

        .catatan-detail-title i {
            color: var(--pln-yellow);
            font-size: 18px;
        }

        .catatan-detail-text {
            font-size: 14px;
            line-height: 1.7;
            color: var(--pln-dark);
            white-space: pre-wrap;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }

        .modal-footer {
            padding: 12px 20px;
            background: var(--pln-light-gray);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
            flex-wrap: wrap;
        }

        .modal-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            font-size: 13px;
        }

        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .content-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--pln-blue);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .content-header h1 i {
            color: var(--pln-yellow);
            background: rgba(255, 209, 0, 0.1);
            padding: 10px;
            border-radius: 14px;
            font-size: 20px;
        }

        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: var(--pln-dark);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(255, 209, 0, 0.2);
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 18px 16px;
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
            height: 3px;
            background: linear-gradient(90deg, var(--pln-blue), var(--pln-yellow));
        }

        .stat-card h3 {
            font-size: 12px;
            color: var(--pln-gray);
            margin-bottom: 8px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: var(--pln-blue);
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 11px;
            color: var(--pln-gray);
        }

        .stat-card.yellow .stat-number {
            color: #856404;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
        }

        .filter-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--pln-yellow);
            background: rgba(255, 209, 0, 0.1);
            padding: 8px;
            border-radius: 10px;
            font-size: 14px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--pln-gray);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-label i {
            color: var(--pln-blue);
            font-size: 12px;
        }

        .filter-input,
        .filter-select {
            padding: 10px 12px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 12px;
            font-size: 13px;
            transition: all 0.3s ease;
            width: 100%;
            background: #f8f9fa;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: var(--pln-blue);
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 51, 160, 0.1);
        }

        .filter-select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%230033A0' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 12px;
            padding-right: 35px;
        }

        .filter-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
        }

        .reset-btn {
            background: linear-gradient(135deg, var(--pln-gray), #5a6268);
        }

        .filter-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: rgba(0, 51, 160, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            border-radius: 30px;
            font-size: 12px;
            color: var(--pln-blue);
            margin-right: 8px;
            margin-bottom: 6px;
        }

        .filter-badge i.fa-times {
            cursor: pointer;
            font-size: 10px;
            padding: 3px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .filter-badge i.fa-times:hover {
            background: var(--pln-danger);
            color: white;
        }

        .active-filters {
            display: flex;
            flex-wrap: wrap;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed var(--pln-light-gray);
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            margin-bottom: 25px;
            overflow-x: auto;
        }

        .job-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 1000px;
        }

        .job-table thead {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
        }

        .job-table th {
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            border-bottom: 2px solid var(--pln-yellow);
        }

        .job-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--pln-light-gray);
        }

        .job-table tbody tr:hover {
            background: rgba(0, 51, 160, 0.02);
        }

        .job-table td {
            padding: 14px 12px;
            vertical-align: top;
            font-size: 13px;
            background: white;
            border-bottom: 1px solid var(--pln-light-gray);
        }

        /* Status Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .type-rutin {
            background: rgba(0, 51, 160, 0.1);
            color: var(--pln-blue);
            border: 1px solid rgba(0, 51, 160, 0.2);
        }

        .type-non_rutin {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .type-lainnya {
            background: rgba(108, 117, 125, 0.1);
            color: var(--pln-gray);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            margin: 4px 0;
            width: fit-content;
        }

        .status-progress {
            background: linear-gradient(135deg, #007bff, #00b0ff);
            color: white;
        }

        .status-not-yet {
            background: linear-gradient(135deg, #6c757d, #868e96);
            color: white;
        }

        .status-finish {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }

        .deadline {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 12px;
            border: 1px solid #dee2e6;
            width: fit-content;
            margin-top: 6px;
        }

        .deadline.urgent {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid #ffc107;
            color: #856404;
            animation: pulse 1.5s infinite;
        }

        .deadline.past {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            color: #721c24;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(255, 193, 7, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
            }
        }

        .pekerjaan-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            background: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: var(--pln-blue);
            font-weight: 600;
            font-size: 12px;
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            width: fit-content;
            margin-bottom: 4px;
        }

        .pekerjaan-item:hover {
            background: var(--pln-blue);
            color: white;
            transform: translateX(3px);
        }

        .tutorial-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background: #e3f2fd;
            border-radius: 8px;
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: fit-content;
            margin-bottom: 4px;
        }

        .tutorial-link:hover {
            background: var(--pln-blue);
            color: white;
        }

        .no-tutorial {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background: #f8f9fa;
            border-radius: 8px;
            color: var(--pln-gray);
            font-size: 12px;
            font-style: italic;
            border: 1px dashed #dee2e6;
        }

        .catatan-wrapper {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px;
            border-left: 3px solid var(--pln-blue);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .catatan-wrapper:hover {
            background: #e9ecef;
            border-left-color: var(--pln-yellow);
        }

        .catatan-content {
            font-size: 12px;
            line-height: 1.5;
            color: var(--pln-dark);
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .catatan-content i {
            color: var(--pln-yellow);
            font-size: 14px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .catatan-content span {
            flex: 1;
            word-break: break-word;
            white-space: normal;
            overflow-wrap: break-word;
        }

        .no-catatan {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: #f8f9fa;
            border-radius: 8px;
            color: var(--pln-gray);
            font-size: 12px;
            font-style: italic;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 100px;
        }

        .edit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: var(--pln-dark);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
        }

        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: white;
            color: var(--pln-danger);
            border: 1px solid var(--pln-danger);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .delete-btn:hover {
            background: var(--pln-danger);
            color: white;
        }

        /* Mobile Card View */
        .mobile-card-view {
            display: none;
            flex-direction: column;
            gap: 15px;
        }

        .job-card {
            background: white;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 51, 160, 0.1);
            border-left: 4px solid var(--pln-blue);
        }

        .job-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .job-card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--pln-blue);
            text-decoration: none;
            word-break: break-word;
        }

        .job-card-body {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .job-card-row {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .job-card-label {
            font-size: 11px;
            color: var(--pln-gray);
            font-weight: 600;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .job-card-label i {
            color: var(--pln-blue);
        }

        .job-card-value {
            font-size: 13px;
            margin-left: 22px;
        }

        .catatan-wrapper-mobile {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px;
            border-left: 3px solid var(--pln-blue);
            cursor: pointer;
        }

        /* Loading */
        .loading {
            display: none;
            text-align: center;
            padding: 30px;
        }

        .loading-spinner {
            border: 3px solid var(--pln-light-gray);
            border-top: 3px solid var(--pln-blue);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 20px;
            border: 2px dashed var(--pln-light-gray);
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: var(--pln-blue);
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: var(--pln-blue);
        }

        .empty-state p {
            color: var(--pln-gray);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .pln-footer {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: white;
            padding: 20px;
            margin-top: 40px;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-main {
                flex-direction: column;
                align-items: stretch;
            }

            .logo-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                border-left: none;
                border-top: 1px solid var(--pln-light-gray);
                padding-left: 0;
                margin-left: 0;
                padding-top: 10px;
                margin-top: 10px;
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
                gap: 10px;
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

            .modal-content {
                max-height: 90vh;
            }
        }

        @media (max-width: 480px) {
            .main-container {
                padding: 0 12px;
            }

            .stat-number {
                font-size: 24px;
            }

            .job-card {
                padding: 14px;
            }

            .action-buttons {
                flex-direction: row;
            }

            .edit-btn,
            .delete-btn {
                flex: 1;
            }
        }
    </style>
</head>

<body>
    <!-- Modal for Catatan Detail -->
    <div class="modal" id="catatanModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-sticky-note"></i> Detail Catatan</h3>
                <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div id="modalCatatanContent"></div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn" onclick="closeModal()"><i class="fas fa-check"></i> Tutup</button>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="pln-header">
        <div class="header-top">
            <div class="header-top-content">
                <div><i class="fas fa-bolt"></i> <span>PLN - Listrik untuk Kehidupan yang Lebih Baik</span></div>
                <div><i class="far fa-calendar-alt"></i> <span>{{ date('d F Y') }}</span></div>
            </div>
        </div>
        <div class="header-main">
            <div class="logo-container">
                <div class="pln-logo">
                    <div class="logo-circle"><img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN"></div>
                    <div class="logo-text">PLN <span>UPT Bekasi</span></div>
                </div>
                <div class="page-title"><i class="fas fa-tasks"></i> Manajemen Pekerjaan</div>
            </div>
            <div class="profile-container">
                <button class="profile-btn" id="profileBtn">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header"><i class="fas fa-user"></i> Admin Panel</div>
                    <a href="#" class="dropdown-item"><i class="fas fa-user-cog"></i> <span>Profil Saya</span></a>
                    <a href="#" class="dropdown-item"><i class="fas fa-sliders-h"></i> <span>Pengaturan</span></a>
                    <a href="#" class="dropdown-item"><i class="fas fa-chart-bar"></i> <span>Laporan</span></a>
                    <div class="dropdown-item">
                        <form class="logout-form" action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-container">
        <div class="content-header">
            <h1><i class="fas fa-clipboard-list"></i> Daftar Pekerjaan</h1>
            <a href="{{ route('pekerjaan.create') }}" class="add-btn"><i class="fas fa-plus-circle"></i> Tambah
                Pekerjaan</a>
        </div>

        @php use Carbon\Carbon; @endphp

        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total</h3>
                <div class="stat-number">{{ $pekerjaan->count() }}</div>
                <div class="stat-label">Semua pekerjaan</div>
            </div>
            <div class="stat-card yellow">
                <h3>Deadline Hari Ini</h3>
                <div class="stat-number">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline) : null;
                            return $deadline && $deadline->isToday() && $p->status != 'finish';
                        })->count() }}
                </div>
                <div class="stat-label">Perlu perhatian</div>
            </div>
            <div class="stat-card">
                <h3>Mendekati</h3>
                <div class="stat-number">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline) : null;
                            if (!$deadline || $p->status == 'finish') {
                                return false;
                            }
                            $days = now()->startOfDay()->diffInDays($deadline, false);
                            return $days > 0 && $days <= 3;
                        })->count() }}
                </div>
                <div class="stat-label">1-3 hari lagi</div>
            </div>
            <div class="stat-card yellow">
                <h3>Terlambat</h3>
                <div class="stat-number">
                    {{ $pekerjaan->filter(function ($p) {
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline) : null;
                            if (!$deadline || $p->status == 'finish') {
                                return false;
                            }
                            return now()->startOfDay()->diffInDays($deadline, false) < 0;
                        })->count() }}
                </div>
                <div class="stat-label">Perlu tindakan</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title"><i class="fas fa-filter"></i> Filter</div>
            <div class="filter-grid">
                <div class="filter-group"><label class="filter-label"><i class="fas fa-search"></i> Cari</label><input
                        type="text" class="filter-input" id="searchNama" placeholder="Nama pekerjaan..."
                        value="{{ request('search') }}"></div>
                <div class="filter-group"><label class="filter-label"><i class="fas fa-tag"></i> Tipe</label><select
                        class="filter-select" id="filterTipe">
                        <option value="">Semua</option>
                        <option value="rutin" {{ request('type') == 'rutin' ? 'selected' : '' }}>Rutin</option>
                        <option value="non_rutin" {{ request('type') == 'non_rutin' ? 'selected' : '' }}>Non Rutin
                        </option>
                        <option value="lainnya" {{ request('type') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select></div>
                <div class="filter-group"><label class="filter-label"><i class="fas fa-calendar-alt"></i>
                        Deadline</label><select class="filter-select" id="filterDeadline">
                        <option value="">Semua</option>
                        <option value="hari_ini" {{ request('deadline') == 'hari_ini' ? 'selected' : '' }}>Hari Ini
                        </option>
                        <option value="mendekati" {{ request('deadline') == 'mendekati' ? 'selected' : '' }}>Mendekati
                        </option>
                        <option value="terlambat" {{ request('deadline') == 'terlambat' ? 'selected' : '' }}>Terlambat
                        </option>
                        <option value="tanpa_deadline"
                            {{ request('deadline') == 'tanpa_deadline' ? 'selected' : '' }}>Tanpa Deadline</option>
                    </select></div>
                <div class="filter-group"><label class="filter-label"><i class="fas fa-video"></i>
                        Tutorial</label><select class="filter-select" id="filterTutorial">
                        <option value="">Semua</option>
                        <option value="ada" {{ request('tutorial') == 'ada' ? 'selected' : '' }}>Ada</option>
                        <option value="tidak_ada" {{ request('tutorial') == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada
                        </option>
                    </select></div>
            </div>
            <div class="filter-actions"><button class="filter-btn" id="applyFilter"><i class="fas fa-search"></i>
                    Terapkan</button><button class="filter-btn reset-btn" id="resetFilter"><i
                        class="fas fa-undo-alt"></i> Reset</button></div>
            <div class="active-filters" id="activeFilters"></div>
        </div>

        <div class="loading" id="loading">
            <div class="loading-spinner"></div>
            <p>Memuat...</p>
        </div>

        <div id="tableContainer">
            @if ($pekerjaan->count() > 0)
                <div class="table-container">
                    <table class="job-table">
                        <thead>
                            <tr>
                                <th>Pekerjaan</th>
                                <th>Tipe / Status / Deadline</th>
                                <th>Langkah Kerja</th>
                                <th>Catatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pekerjaan as $p)
                                @php
                                    $typeClass = match ($p->type) {
                                        'rutin' => 'type-rutin',
                                        'non_rutin' => 'type-non_rutin',
                                        default => 'type-lainnya',
                                    };
                                    $statusClass = match ($p->status) {
                                        'progress' => 'status-progress',
                                        'not_yet' => 'status-not-yet',
                                        'finish' => 'status-finish',
                                        default => 'status-unknown',
                                    };
                                    $statusIcon = match ($p->status) {
                                        'progress' => 'fa-spinner fa-spin',
                                        'not_yet' => 'fa-clock',
                                        'finish' => 'fa-check-circle',
                                        default => 'fa-circle',
                                    };
                                    $deadline = $p->next_deadline
                                        ? Carbon::parse($p->next_deadline)->startOfDay()
                                        : null;
                                    $deadlineText = '';
                                    $deadlineClass = '';
                                    if ($deadline && $p->status != 'finish') {
                                        $days = now()->startOfDay()->diffInDays($deadline, false);
                                        if ($days < 0) {
                                            $deadlineText = 'Terlambat';
                                            $deadlineClass = 'past';
                                        } elseif ($days == 0) {
                                            $deadlineText = 'Hari ini';
                                            $deadlineClass = 'urgent';
                                        } elseif ($days <= 3) {
                                            $deadlineText = $days . ' hari lagi';
                                            $deadlineClass = 'urgent';
                                        }
                                    }
                                    $pekerjaanList = is_array($p->pekerjaan)
                                        ? $p->pekerjaan
                                        : json_decode($p->pekerjaan, true) ?? [];
                                    $tutorialList = is_array($p->tutorial)
                                        ? $p->tutorial
                                        : json_decode($p->tutorial, true) ?? [];
                                    $pekerjaanName = '';
                                    foreach ($pekerjaanList as $item) {
                                        $pekerjaanName = is_array($item) ? $item['nama'] ?? '' : $item;
                                        break;
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="pekerjaan-list">
                                            @forelse ($pekerjaanList as $item)
                                                @php
                                                    $nama = is_array($item) ? $item['nama'] ?? '-' : $item;
                                                    $link = is_array($item) ? $item['link'] ?? '#' : '#';
                                                @endphp
                                                <a href="{{ $link }}" target="_blank"
                                                    class="pekerjaan-item">
                                                    <i class="fas fa-briefcase"></i> {{ $nama }}
                                                    <i class="fas fa-external-link-alt" style="font-size: 9px;"></i>
                                                </a>
                                            @empty
                                                <span class="no-tutorial"><i class="fas fa-ban"></i> Tidak ada</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <span
                                                class="type-badge {{ $typeClass }}">{{ strtoupper(str_replace('_', ' ', $p->type)) }}</span><br>
                                            <span class="status-badge {{ $statusClass }}"><i
                                                    class="fas {{ $statusIcon }}"></i>
                                                {{ ucwords(str_replace('_', ' ', $p->status)) }}</span>
                                            @if ($deadline)
                                                <div class="deadline {{ $deadlineClass }}">
                                                    <i class="far fa-calendar-alt"></i>
                                                    {{ $deadline->format('d M Y') }}
                                                    @if ($deadlineText)
                                                        <strong>({{ $deadlineText }})</strong>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="deadline"><i class="far fa-calendar-alt"></i> Tidak ada
                                                    deadline</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="tutorial-list">
                                            @forelse ($tutorialList as $t)
                                                @php
                                                    $tName = is_array($t) ? $t['nama'] ?? 'Lihat' : $t;
                                                    $tLink = is_array($t) ? $t['link'] ?? null : null;
                                                @endphp
                                                @if ($tLink && filter_var($tLink, FILTER_VALIDATE_URL))
                                                    <a href="{{ $tLink }}" target="_blank"
                                                        class="tutorial-link">
                                                        <i class="fas fa-play-circle"></i> {{ $tName }}
                                                    </a>
                                                @else
                                                    <span class="no-tutorial"><i class="fas fa-ban"></i>
                                                        {{ $tName }}</span>
                                                @endif
                                            @empty
                                                <span class="no-tutorial"><i class="fas fa-ban"></i> Tidak ada</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td>
                                        @if ($p->catatan)
                                            <div class="catatan-wrapper"
                                                data-catatan="{{ htmlspecialchars($p->catatan, ENT_QUOTES, 'UTF-8') }}"
                                                data-pekerjaan="{{ htmlspecialchars($pekerjaanName, ENT_QUOTES, 'UTF-8') }}">
                                                <div class="catatan-content">
                                                    <i class="fas fa-quote-right"></i>
                                                    <span>{{ Str::limit($p->catatan, 60) }}</span>
                                                    <i class="fas fa-search-plus"
                                                        style="margin-left: auto; font-size: 11px;"></i>
                                                </div>
                                            </div>
                                        @else
                                            <span class="no-catatan"><i class="fas fa-ban"></i> Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('pekerjaan.edit', $p->id) }}" class="edit-btn"><i
                                                    class="fas fa-edit"></i> Edit</a>
                                            <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn"><i
                                                        class="fas fa-trash-alt"></i> Hapus</button>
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
                            $typeClass = match ($p->type) {
                                'rutin' => 'type-rutin',
                                'non_rutin' => 'type-non_rutin',
                                default => 'type-lainnya',
                            };
                            $statusClass = match ($p->status) {
                                'progress' => 'status-progress',
                                'not_yet' => 'status-not-yet',
                                'finish' => 'status-finish',
                                default => 'status-unknown',
                            };
                            $statusIcon = match ($p->status) {
                                'progress' => 'fa-spinner fa-spin',
                                'not_yet' => 'fa-clock',
                                'finish' => 'fa-check-circle',
                                default => 'fa-circle',
                            };
                            $deadline = $p->next_deadline ? Carbon::parse($p->next_deadline)->startOfDay() : null;
                            $deadlineText = '';
                            $deadlineClass = '';
                            if ($deadline && $p->status != 'finish') {
                                $days = now()->startOfDay()->diffInDays($deadline, false);
                                if ($days < 0) {
                                    $deadlineText = 'Terlambat';
                                    $deadlineClass = 'past';
                                } elseif ($days == 0) {
                                    $deadlineText = 'Hari ini';
                                    $deadlineClass = 'urgent';
                                } elseif ($days <= 3) {
                                    $deadlineText = $days . ' hari lagi';
                                    $deadlineClass = 'urgent';
                                }
                            }
                            $pekerjaanList = is_array($p->pekerjaan)
                                ? $p->pekerjaan
                                : json_decode($p->pekerjaan, true) ?? [];
                            $tutorialList = is_array($p->tutorial)
                                ? $p->tutorial
                                : json_decode($p->tutorial, true) ?? [];
                            $pekerjaanName = '';
                            foreach ($pekerjaanList as $item) {
                                $pekerjaanName = is_array($item) ? $item['nama'] ?? '' : $item;
                                break;
                            }
                        @endphp
                        <div class="job-card">
                            <div class="job-card-header">
                                <div>
                                    @forelse ($pekerjaanList as $item)
                                        @php
                                            $nama = is_array($item) ? $item['nama'] ?? '-' : $item;
                                            $link = is_array($item) ? $item['link'] ?? '#' : '#';
                                        @endphp
                                        <a href="{{ $link }}" target="_blank" class="job-card-title">
                                            <i class="fas fa-briefcase"></i> {{ $nama }}
                                        </a>
                                    @empty
                                        <span class="job-card-title" style="font-style: italic;">Tidak ada</span>
                                    @endforelse
                                </div>
                                <span
                                    class="type-badge {{ $typeClass }}">{{ strtoupper(str_replace('_', ' ', $p->type)) }}</span>
                            </div>
                            <div class="job-card-body">
                                <div class="job-card-row">
                                    <div class="job-card-label"><i class="fas fa-info-circle"></i> Status</div>
                                    <div class="job-card-value">
                                        <span class="status-badge {{ $statusClass }}"><i
                                                class="fas {{ $statusIcon }}"></i>
                                            {{ ucwords(str_replace('_', ' ', $p->status)) }}</span>
                                    </div>
                                </div>
                                <div class="job-card-row">
                                    <div class="job-card-label"><i class="far fa-calendar-alt"></i> Deadline</div>
                                    <div class="job-card-value">
                                        <div class="deadline {{ $deadlineClass }}">
                                            <i class="far fa-calendar-alt"></i>
                                            @if ($deadline)
                                                {{ $deadline->format('d M Y') }}
                                                @if ($deadlineText)
                                                    <strong>({{ $deadlineText }})</strong>
                                                @endif
                                            @else
                                                Tidak ada deadline
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="job-card-row">
                                    <div class="job-card-label"><i class="fas fa-video"></i> Tutorial</div>
                                    <div class="job-card-value">
                                        <div class="tutorial-list">
                                            @forelse ($tutorialList as $t)
                                                @php
                                                    $tName = is_array($t) ? $t['nama'] ?? 'Lihat' : $t;
                                                    $tLink = is_array($t) ? $t['link'] ?? null : null;
                                                @endphp
                                                @if ($tLink && filter_var($tLink, FILTER_VALIDATE_URL))
                                                    <a href="{{ $tLink }}" target="_blank"
                                                        class="tutorial-link">
                                                        <i class="fas fa-play-circle"></i> {{ $tName }}
                                                    </a>
                                                @else
                                                    <span class="no-tutorial"><i class="fas fa-ban"></i>
                                                        {{ $tName }}</span>
                                                @endif
                                            @empty
                                                <span class="no-tutorial"><i class="fas fa-ban"></i> Tidak ada</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="job-card-row">
                                    <div class="job-card-label"><i class="fas fa-sticky-note"></i> Catatan</div>
                                    <div class="job-card-value">
                                        @if ($p->catatan)
                                            <div class="catatan-wrapper-mobile"
                                                data-catatan="{{ htmlspecialchars($p->catatan, ENT_QUOTES, 'UTF-8') }}"
                                                data-pekerjaan="{{ htmlspecialchars($pekerjaanName, ENT_QUOTES, 'UTF-8') }}">
                                                <div class="catatan-content">
                                                    <i class="fas fa-quote-right"></i>
                                                    <span>{{ Str::limit($p->catatan, 80) }}</span>
                                                    <i class="fas fa-search-plus" style="margin-left: auto;"></i>
                                                </div>
                                            </div>
                                        @else
                                            <span class="no-catatan"><i class="fas fa-ban"></i> Tidak ada</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="job-card-row">
                                    <div class="job-card-label"><i class="fas fa-cog"></i> Aksi</div>
                                    <div class="job-card-value">
                                        <div class="action-buttons" style="flex-direction: row;">
                                            <a href="{{ route('pekerjaan.edit', $p->id) }}" class="edit-btn"><i
                                                    class="fas fa-edit"></i> Edit</a>
                                            <form action="{{ route('pekerjaan.destroy', $p->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn"><i
                                                        class="fas fa-trash-alt"></i> Hapus</button>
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
                    <div class="empty-icon"><i class="fas fa-clipboard-list"></i></div>
                    <h3>Belum Ada Pekerjaan</h3>
                    <p>Tambahkan pekerjaan baru untuk memulai</p>
                    <a href="{{ route('pekerjaan.create') }}" class="add-btn"><i class="fas fa-plus-circle"></i>
                        Tambah Pekerjaan</a>
                </div>
            @endif
        </div>
    </main>

    <footer class="pln-footer">
        <div class="footer-content">
            <div class="footer-logo"><i class="fas fa-bolt"></i> PLN UPT Bekasi</div>
            <div>&copy; {{ date('Y') }} PT PLN (Persero)</div>
        </div>
    </footer>

    <script>
        // Profile dropdown
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileBtn) {
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                profileDropdown.classList.toggle('active');
            });
            document.addEventListener('click', function(e) {
                if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target))
                    profileDropdown.classList.remove('active');
            });
        }

        // Format text with line breaks - PRESERVE ENTER/NEWLINE
        function formatTextWithLineBreaks(text) {
            if (!text) return '';
            // Escape HTML, then convert newlines to <br>
            return text
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;')
                .replace(/\r\n/g, '<br>')
                .replace(/\n/g, '<br>')
                .replace(/\r/g, '<br>');
        }

        // Show modal with catatan detail
        function showCatatanDetail(catatanText, pekerjaanName) {
            const modal = document.getElementById('catatanModal');
            const modalContent = document.getElementById('modalCatatanContent');
            const formattedText = formatTextWithLineBreaks(catatanText);

            modalContent.innerHTML = `
                <div class="catatan-detail-container">
                    <div class="catatan-detail-title">
                        <i class="fas fa-briefcase"></i>
                        ${pekerjaanName || 'Detail Catatan'}
                    </div>
                    <div class="catatan-detail-text">
                        <i class="fas fa-quote-left" style="color: var(--pln-yellow); margin-right: 8px;"></i>
                        ${formattedText}
                    </div>
                </div>
            `;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('catatanModal');
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('click', function(e) {
            if (e.target === document.getElementById('catatanModal')) closeModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });

        function attachCatatanClickHandlers() {
            document.querySelectorAll('.catatan-wrapper, .catatan-wrapper-mobile').forEach(el => {
                el.removeEventListener('click', el._handler);
                const catatan = el.getAttribute('data-catatan') || '';
                const pekerjaan = el.getAttribute('data-pekerjaan') || 'Catatan';
                el._handler = () => showCatatanDetail(catatan, pekerjaan);
                el.addEventListener('click', el._handler);
            });
        }

        // Filter function - CLIENT SIDE (fast, responsive)
        const searchInput = document.getElementById('searchNama');
        const filterTipe = document.getElementById('filterTipe');
        const filterDeadline = document.getElementById('filterDeadline');
        const filterTutorial = document.getElementById('filterTutorial');
        const applyBtn = document.getElementById('applyFilter');
        const resetBtn = document.getElementById('resetFilter');

        function applyFilters() {
            const search = (searchInput?.value || '').toLowerCase().trim();
            const type = filterTipe?.value || '';
            const deadline = filterDeadline?.value || '';
            const tutorial = filterTutorial?.value || '';

            const rows = document.querySelectorAll('.job-table tbody tr');
            const cards = document.querySelectorAll('.job-card');
            let visibleCount = 0;

            rows.forEach(row => {
                let show = true;
                const pekerjaanText = row.querySelector('.pekerjaan-item')?.textContent.toLowerCase() || '';
                if (search && !pekerjaanText.includes(search)) show = false;
                if (show && type) {
                    const typeText = row.querySelector('.type-badge')?.textContent.toLowerCase() || '';
                    if (!typeText.includes(type)) show = false;
                }
                if (show && deadline) {
                    const deadlineDiv = row.querySelector('.deadline');
                    if (deadlineDiv) {
                        const dt = deadlineDiv.textContent.toLowerCase();
                        if (deadline === 'hari_ini' && !dt.includes('hari ini')) show = false;
                        else if (deadline === 'mendekati' && !dt.includes('hari lagi')) show = false;
                        else if (deadline === 'terlambat' && !dt.includes('terlambat')) show = false;
                        else if (deadline === 'tanpa_deadline' && !dt.includes('tidak ada deadline')) show = false;
                    } else if (deadline === 'tanpa_deadline') show = true;
                    else show = false;
                }
                if (show && tutorial) {
                    const hasTutorial = !!row.querySelector('.tutorial-link');
                    if (tutorial === 'ada' && !hasTutorial) show = false;
                    if (tutorial === 'tidak_ada' && hasTutorial) show = false;
                }
                row.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            cards.forEach(card => {
                let show = true;
                const title = card.querySelector('.job-card-title')?.textContent.toLowerCase() || '';
                if (search && !title.includes(search)) show = false;
                if (show && type) {
                    const typeText = card.querySelector('.type-badge')?.textContent.toLowerCase() || '';
                    if (!typeText.includes(type)) show = false;
                }
                if (show && deadline) {
                    const deadlineDiv = card.querySelector('.deadline');
                    if (deadlineDiv) {
                        const dt = deadlineDiv.textContent.toLowerCase();
                        if (deadline === 'hari_ini' && !dt.includes('hari ini')) show = false;
                        else if (deadline === 'mendekati' && !dt.includes('hari lagi')) show = false;
                        else if (deadline === 'terlambat' && !dt.includes('terlambat')) show = false;
                        else if (deadline === 'tanpa_deadline' && !dt.includes('tidak ada deadline')) show = false;
                    }
                }
                if (show && tutorial) {
                    const hasTutorial = !!card.querySelector('.tutorial-link');
                    if (tutorial === 'ada' && !hasTutorial) show = false;
                    if (tutorial === 'tidak_ada' && hasTutorial) show = false;
                }
                card.style.display = show ? '' : 'none';
            });

            const totalEl = document.getElementById('totalPekerjaan');
            if (totalEl) totalEl.textContent = visibleCount;

            const tableCont = document.querySelector('.table-container');
            const mobileView = document.querySelector('.mobile-card-view');
            let emptyMsg = document.getElementById('filterEmptyMsg');

            if (visibleCount === 0 && (rows.length > 0 || cards.length > 0)) {
                if (tableCont) tableCont.style.display = 'none';
                if (mobileView) mobileView.style.display = 'none';
                if (!emptyMsg) {
                    emptyMsg = document.createElement('div');
                    emptyMsg.id = 'filterEmptyMsg';
                    emptyMsg.className = 'empty-state';
                    emptyMsg.innerHTML =
                        '<div class="empty-icon"><i class="fas fa-search"></i></div><h3>Tidak Ditemukan</h3><p>Coba dengan kata kunci lain</p><button class="filter-btn reset-btn" onclick="resetFilters()">Reset Filter</button>';
                    (tableCont || mobileView).parentNode.insertBefore(emptyMsg, (tableCont || mobileView).nextSibling);
                } else emptyMsg.style.display = 'block';
            } else {
                if (tableCont) tableCont.style.display = '';
                if (mobileView) mobileView.style.display = window.innerWidth <= 768 ? 'flex' : '';
                if (emptyMsg) emptyMsg.style.display = 'none';
            }

            // Update URL
            const params = new URLSearchParams();
            if (search) params.set('search', search);
            if (type) params.set('type', type);
            if (deadline) params.set('deadline', deadline);
            if (tutorial) params.set('tutorial', tutorial);
            const newUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '');
            window.history.pushState({}, '', newUrl);

            // Update badges
            const container = document.getElementById('activeFilters');
            if (container) {
                container.innerHTML = '';
                if (search) container.innerHTML +=
                    `<span class="filter-badge"><i class="fas fa-search"></i> ${search}<i class="fas fa-times" onclick="removeFilter('search')"></i></span>`;
                if (type) container.innerHTML +=
                    `<span class="filter-badge"><i class="fas fa-tag"></i> ${type.replace('_', ' ')}<i class="fas fa-times" onclick="removeFilter('type')"></i></span>`;
                if (deadline) container.innerHTML +=
                    `<span class="filter-badge"><i class="fas fa-calendar-alt"></i> ${deadline.replace('_', ' ')}<i class="fas fa-times" onclick="removeFilter('deadline')"></i></span>`;
                if (tutorial) container.innerHTML +=
                    `<span class="filter-badge"><i class="fas fa-video"></i> ${tutorial === 'ada' ? 'Ada Tutorial' : 'Tidak Ada Tutorial'}<i class="fas fa-times" onclick="removeFilter('tutorial')"></i></span>`;
            }
        }

        function removeFilter(param) {
            if (param === 'search' && searchInput) searchInput.value = '';
            if (param === 'type' && filterTipe) filterTipe.value = '';
            if (param === 'deadline' && filterDeadline) filterDeadline.value = '';
            if (param === 'tutorial' && filterTutorial) filterTutorial.value = '';
            applyFilters();
        }

        function resetFilters() {
            if (searchInput) searchInput.value = '';
            if (filterTipe) filterTipe.value = '';
            if (filterDeadline) filterDeadline.value = '';
            if (filterTutorial) filterTutorial.value = '';
            applyFilters();
        }

        if (applyBtn) applyBtn.addEventListener('click', applyFilters);
        if (resetBtn) resetBtn.addEventListener('click', resetFilters);
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(window.filterTimeout);
                window.filterTimeout = setTimeout(applyFilters, 400);
            });
        }
        if (filterTipe) filterTipe.addEventListener('change', applyFilters);
        if (filterDeadline) filterDeadline.addEventListener('change', applyFilters);
        if (filterTutorial) filterTutorial.addEventListener('change', applyFilters);

        window.addEventListener('popstate', () => {
            const params = new URLSearchParams(window.location.search);
            if (searchInput) searchInput.value = params.get('search') || '';
            if (filterTipe) filterTipe.value = params.get('type') || '';
            if (filterDeadline) filterDeadline.value = params.get('deadline') || '';
            if (filterTutorial) filterTutorial.value = params.get('tutorial') || '';
            applyFilters();
        });

        document.addEventListener('DOMContentLoaded', () => {
            attachCatatanClickHandlers();
            const params = new URLSearchParams(window.location.search);
            if (params.toString()) setTimeout(applyFilters, 100);
        });
    </script>
</body>

</html>
