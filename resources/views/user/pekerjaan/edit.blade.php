<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Edit Pekerjaan - PLN</title>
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

        .pln-header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 0 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-top {
            background-color: var(--pln-blue);
            color: white;
            padding: 8px 0;
            font-size: 13px;
            display: none;
        }

        .header-top-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px;
            flex-wrap: wrap;
        }

        .header-main {
            max-width: 800px;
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
            gap: 10px;
            flex: 1;
            min-width: 200px;
        }

        .pln-logo {
            display: flex;
            align-items: center;
            gap: 8px;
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
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--pln-blue);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 4px;
            transition: all 0.3s;
            font-size: 14px;
            white-space: nowrap;
            border: 1px solid var(--pln-light-gray);
        }

        .back-link:hover {
            background-color: rgba(0, 51, 160, 0.1);
            transform: translateY(-1px);
        }

        /* Main Container */
        .main-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .form-card {
            background: white;
            border-radius: 10px;
            padding: 30px 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid var(--pln-blue);
            margin-bottom: 30px;
        }

        .form-header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--pln-light-gray);
        }

        .form-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--pln-blue);
            font-size: 24px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .form-title i {
            color: var(--pln-yellow);
            background-color: rgba(255, 209, 0, 0.1);
            padding: 10px;
            border-radius: 50%;
            font-size: 20px;
        }

        .form-subtitle {
            color: var(--pln-gray);
            font-size: 15px;
            margin-left: 42px;
            line-height: 1.5;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--pln-blue);
            font-size: 14px;
        }

        .form-label.required:after {
            content: " *";
            color: var(--pln-danger);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fafafa;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--pln-blue);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(0, 51, 160, 0.1);
        }

        .form-control.error {
            border-color: var(--pln-danger);
        }

        .form-control.success {
            border-color: var(--pln-success);
        }

        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fafafa;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%230033A0' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--pln-blue);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(0, 51, 160, 0.1);
        }

        .form-hint {
            display: block;
            margin-top: 6px;
            font-size: 12px;
            color: var(--pln-gray);
            line-height: 1.4;
        }

        .form-hint i {
            margin-right: 5px;
        }

        /* Status Options */
        .status-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .status-option {
            text-align: center;
            padding: 12px 8px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            background-color: #fafafa;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80px;
        }

        .status-option:hover {
            background-color: white;
            border-color: var(--pln-blue);
        }

        .status-option.selected {
            background-color: rgba(0, 51, 160, 0.05);
            border-color: var(--pln-blue);
            font-weight: 600;
            color: var(--pln-blue);
        }

        .status-icon {
            display: block;
            font-size: 20px;
            margin-bottom: 5px;
        }

        .status-text {
            font-size: 13px;
        }

        /* Button Styles */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--pln-light-gray);
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            flex: 1;
            min-width: 140px;
            justify-content: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--pln-yellow), var(--pln-light-yellow));
            color: #333;
            box-shadow: 0 3px 8px rgba(255, 209, 0, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--pln-light-yellow), var(--pln-yellow));
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(255, 209, 0, 0.3);
            color: #000;
        }

        .btn-secondary {
            background: white;
            color: var(--pln-blue);
            border: 2px solid var(--pln-blue);
        }

        .btn-secondary:hover {
            background-color: rgba(0, 51, 160, 0.05);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--pln-danger), #c82333);
            color: white;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, var(--pln-danger));
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
            min-width: auto;
            flex: 0;
        }

        /* Delete Section */
        .delete-section {
            margin-top: 30px;
            padding: 20px;
            background-color: rgba(220, 53, 69, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .delete-title {
            color: var(--pln-danger);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .delete-description {
            font-size: 14px;
            color: var(--pln-gray);
            margin-bottom: 15px;
        }

        /* Footer */
        .pln-footer {
            background-color: var(--pln-blue);
            color: white;
            padding: 20px 15px;
            margin-top: 40px;
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .footer-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
            flex-wrap: wrap;
            justify-content: center;
        }

        /* Validation Styles */
        .error-message {
            color: var(--pln-danger);
            font-size: 13px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .success-message {
            background-color: rgba(40, 167, 69, 0.1);
            border-left: 4px solid var(--pln-success);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        /* Error Container */
        .error-container {
            background-color: rgba(220, 53, 69, 0.1);
            border-left: 4px solid var(--pln-danger);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .error-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: var(--pln-danger);
        }

        .error-list {
            margin-left: 20px;
            font-size: 14px;
        }

        .error-list li {
            margin-bottom: 5px;
        }

        /* Responsive Breakpoints */
        @media (min-width: 1024px) {
            .header-top {
                display: block;
            }

            .logo-circle {
                width: 60px;
                height: 60px;
            }

            .logo-text {
                font-size: 22px;
            }

            .form-card {
                padding: 40px;
            }

            .form-title {
                font-size: 28px;
            }

            .form-subtitle {
                font-size: 16px;
                margin-left: 55px;
            }

            .btn {
                padding: 14px 28px;
                font-size: 16px;
            }
        }

        @media (max-width: 768px) {
            .header-main {
                flex-direction: column;
                align-items: stretch;
            }

            .logo-container {
                justify-content: center;
                margin-bottom: 10px;
            }

            .back-link {
                width: 100%;
                justify-content: center;
            }

            .form-card {
                padding: 25px 20px;
            }

            .form-title {
                font-size: 22px;
            }

            .form-subtitle {
                margin-left: 0;
                font-size: 14px;
            }

            .status-options {
                grid-template-columns: repeat(3, 1fr);
                gap: 8px;
            }

            .status-option {
                padding: 10px 5px;
                min-height: 70px;
            }

            .status-icon {
                font-size: 18px;
            }

            .status-text {
                font-size: 12px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .pln-header {
                padding: 0 10px;
            }

            .main-container {
                padding: 0 10px;
                margin: 15px auto;
            }

            .form-card {
                padding: 20px 15px;
            }

            .form-title {
                font-size: 20px;
                gap: 8px;
            }

            .form-title i {
                padding: 8px;
                font-size: 18px;
            }

            .form-subtitle {
                font-size: 13px;
            }

            .form-control,
            .form-select {
                padding: 10px 12px;
                font-size: 14px;
            }

            .status-options {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .status-option {
                flex-direction: row;
                justify-content: flex-start;
                padding: 12px 15px;
                min-height: auto;
                text-align: left;
                gap: 12px;
            }

            .status-icon {
                margin-bottom: 0;
            }

            .form-hint {
                font-size: 11px;
            }

            .btn {
                padding: 12px 15px;
                font-size: 14px;
            }
        }

        @media (max-width: 360px) {
            .logo-text {
                font-size: 16px;
            }

            .form-title {
                font-size: 18px;
            }

            .back-link {
                font-size: 13px;
                padding: 6px 12px;
            }

            .form-subtitle {
                font-size: 12px;
            }

            .footer-logo {
                font-size: 13px;
            }

            .footer-content div {
                font-size: 12px;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {

            .form-control,
            .form-select,
            .btn,
            .status-option,
            .back-link {
                min-height: 44px;
            }

            .form-control,
            .form-select {
                font-size: 16px;
            }

            .btn {
                padding: 14px 20px;
            }
        }

        /* Print Styles */
        @media print {

            .pln-header,
            .pln-footer,
            .back-link,
            .form-actions,
            .delete-section {
                display: none;
            }

            .form-card {
                box-shadow: none;
                border: 1px solid #ccc;
            }

            body {
                background-color: white;
            }
        }

        /* Loading State */
        .btn-loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Date Input Styling */
        input[type="date"] {
            position: relative;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent;
            bottom: 0;
            color: transparent;
            cursor: pointer;
            height: auto;
            left: 0;
            position: absolute;
            right: 0;
            top: 0;
            width: auto;
            opacity: 0;
        }

        .date-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .date-wrapper::after {
            content: "📅";
            position: absolute;
            right: 15px;
            pointer-events: none;
            font-size: 18px;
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
                    <div class="logo-text">PLN<span> UPT Bekasi</span></div>
                </div>
            </div>

            <a href="{{ route('pekerjaan.index') }}" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-container">
        <div class="form-card">
            <div class="form-header">
                <h1 class="form-title">
                    <i class="fas fa-edit"></i>
                    Edit Pekerjaan
                </h1>
                <p class="form-subtitle">
                    Edit data pekerjaan yang sudah ada di sistem manajemen pekerjaan PLN
                </p>
            </div>

            <!-- Success Message -->
            @if (session('success'))
                <div class="success-message">
                    <i class="fas fa-check-circle" style="color: var(--pln-success);"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-container">
                    <div class="error-header">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Perhatikan kesalahan berikut:</strong>
                    </div>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pekerjaan.update', $pekerjaan->id) }}" method="POST" id="pekerjaanForm">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label required">Tipe</label>
                    <select name="type" class="form-select">
                        <option value="">Pilih</option>
                        <option value="rutin" {{ old('type', $pekerjaan->type) == 'rutin' ? 'selected' : '' }}>Rutin
                        </option>
                        <option value="non_rutin" {{ old('type', $pekerjaan->type) == 'non_rutin' ? 'selected' : '' }}>
                            Non Rutin</option>
                        <option value="lainnya" {{ old('type', $pekerjaan->type) == 'lainnya' ? 'selected' : '' }}>
                            Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label required">Pekerjaan</label>

                    <div id="pekerjaanContainer">
                        @php
                            $pekerjaanData = old('pekerjaan', $pekerjaan->pekerjaan ?? []);
                            if (is_string($pekerjaanData)) {
                                $pekerjaanData = json_decode($pekerjaanData, true) ?? [];
                            }

                            // Jika kosong, buat satu baris default
                            if (empty($pekerjaanData)) {
                                $pekerjaanData = [['nama' => '', 'link' => '']];
                            }
                        @endphp

                        @foreach ($pekerjaanData as $p)
                            <div class="pekerjaan-row" style="display:flex; gap:10px; margin-bottom:10px;">
                                <input type="text" name="pekerjaan_nama[]" value="{{ $p['nama'] ?? '' }}"
                                    class="form-control" placeholder="Nama Pekerjaan">
                                <input type="url" name="link_pekerjaan[]" value="{{ $p['link'] ?? '' }}"
                                    class="form-control" placeholder="Link Pekerjaan">
                                <button type="button" class="btn btn-danger btn-sm removePekerjaan">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" id="addPekerjaan" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Pekerjaan
                    </button>
                </div>

                <div class="form-group">
                    <label class="form-label required">Status</label>

                    <!-- Visual Status Selector -->
                    <div class="status-options" id="statusOptions">
                        <div class="status-option {{ old('status', $pekerjaan->status) == 'progress' ? 'selected' : '' }}"
                            data-value="progress" role="button" tabindex="0">
                            <i class="status-icon fas fa-spinner" style="color: #007bff;"></i>
                            <span class="status-text">Progress</span>
                        </div>
                        <div class="status-option {{ old('status', $pekerjaan->status) == 'not_yet' ? 'selected' : '' }}"
                            data-value="not_yet" role="button" tabindex="0">
                            <i class="status-icon far fa-clock" style="color: #6c757d;"></i>
                            <span class="status-text">Not Yet</span>
                        </div>
                        <div class="status-option {{ old('status', $pekerjaan->status) == 'finish' ? 'selected' : '' }}"
                            data-value="finish" role="button" tabindex="0">
                            <i class="status-icon fas fa-check-circle" style="color: #28a745;"></i>
                            <span class="status-text">Finish</span>
                        </div>
                    </div>

                    <!-- Hidden Select Input -->
                    <select name="status" id="statusSelect" class="form-select" style="display: none;">
                        <option value="">Pilih Status</option>
                        <option value="progress"
                            {{ old('status', $pekerjaan->status) == 'progress' ? 'selected' : '' }}>Progress</option>
                        <option value="not_yet"
                            {{ old('status', $pekerjaan->status) == 'not_yet' ? 'selected' : '' }}>Not Yet</option>
                        <option value="finish" {{ old('status', $pekerjaan->status) == 'finish' ? 'selected' : '' }}>
                            Finish</option>
                    </select>

                    @if ($errors->has('status'))
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('status') }}
                        </span>
                    @endif
                    <span class="form-hint">
                        <i class="fas fa-chart-line"></i>
                        Pilih status pekerjaan saat ini
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Mode Deadline</label>
                    <select name="deadline_mode" id="deadline_mode" class="form-select">
                        <option value="">Tanpa Deadline</option>
                        <option value="manual"
                            {{ old('deadline_mode', $pekerjaan->deadline_mode) == 'manual' ? 'selected' : '' }}>Manual
                        </option>
                        <option value="weekly"
                            {{ old('deadline_mode', $pekerjaan->deadline_mode) == 'weekly' ? 'selected' : '' }}>
                            Mingguan</option>
                        <option value="monthly"
                            {{ old('deadline_mode', $pekerjaan->deadline_mode) == 'monthly' ? 'selected' : '' }}>
                            Bulanan</option>
                        <option value="yearly"
                            {{ old('deadline_mode', $pekerjaan->deadline_mode) == 'yearly' ? 'selected' : '' }}>Tahunan
                        </option>
                    </select>
                </div>

                <div id="deadlineFields">
                    @if (old('deadline_mode', $pekerjaan->deadline_mode) == 'manual')
                        <div class="form-group">
                            <label class="form-label">Tanggal Deadline</label>
                            <input type="date" name="deadline_date" class="form-control"
                                value="{{ old('deadline_date', $pekerjaan->deadline_date) }}">
                        </div>
                    @endif

                    @if (old('deadline_mode', $pekerjaan->deadline_mode) == 'weekly')
                        <div class="form-group">
                            <label class="form-label">Hari Setiap Minggu</label>
                            <select name="deadline_weekday" class="form-select">
                                <option value="0"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 0 ? 'selected' : '' }}>
                                    Minggu</option>
                                <option value="1"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 1 ? 'selected' : '' }}>
                                    Senin</option>
                                <option value="2"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 2 ? 'selected' : '' }}>
                                    Selasa</option>
                                <option value="3"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 3 ? 'selected' : '' }}>
                                    Rabu</option>
                                <option value="4"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 4 ? 'selected' : '' }}>
                                    Kamis</option>
                                <option value="5"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 5 ? 'selected' : '' }}>
                                    Jumat</option>
                                <option value="6"
                                    {{ old('deadline_weekday', $pekerjaan->deadline_weekday) == 6 ? 'selected' : '' }}>
                                    Sabtu</option>
                            </select>
                        </div>
                    @endif

                    @if (old('deadline_mode', $pekerjaan->deadline_mode) == 'monthly')
                        <div class="form-group">
                            <label class="form-label">Tanggal Setiap Bulan</label>
                            <input type="number" name="deadline_day" min="1" max="31"
                                class="form-control" value="{{ old('deadline_day', $pekerjaan->deadline_day) }}">
                            <span class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                Masukkan tanggal (1–31). Contoh: 15 = setiap tanggal 15 tiap bulan.
                            </span>
                        </div>
                    @endif

                    @if (old('deadline_mode', $pekerjaan->deadline_mode) == 'yearly')
                        <div class="form-group">
                            <label class="form-label">Bulan (Pakai Angka)</label>
                            <input type="number" name="deadline_month" min="1" max="12"
                                class="form-control" value="{{ old('deadline_month', $pekerjaan->deadline_month) }}">
                            <span class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                1 = Januari, 2 = Februari, ..., 12 = Desember
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tanggal (Pakai Angka)</label>
                            <input type="number" name="deadline_year_day" min="1" max="31"
                                class="form-control"
                                value="{{ old('deadline_year_day', $pekerjaan->deadline_year_day) }}">
                            <span class="form-hint">
                                <i class="fas fa-info-circle"></i>
                                Contoh: 10 = tanggal 10 di bulan tersebut
                            </span>
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label">Langkah Kerja</label>

                    <div id="tutorialContainer">
                        @php
                            $tutorialData = old('tutorial', $pekerjaan->tutorial ?? []);
                            if (is_string($tutorialData)) {
                                $tutorialData = json_decode($tutorialData, true) ?? [];
                            }
                        @endphp

                        @foreach ($tutorialData as $t)
                            <div class="tutorial-row" style="display:flex; gap:10px; margin-bottom:10px;">
                                <input type="text" name="tutorial_nama[]" value="{{ $t['nama'] ?? '' }}"
                                    class="form-control" placeholder="Nama Langkah Kerja">
                                <input type="url" name="tutorial_link[]" value="{{ $t['link'] ?? '' }}"
                                    class="form-control" placeholder="Link Langkah Kerja">
                                <button type="button" class="btn btn-danger btn-sm removeTutorial">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="addTutorial" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Langkah Kerja
                    </button>
                </div>

                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="4">{{ old('catatan', $pekerjaan->catatan) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Update Pekerjaan
                    </button>
                    <a href="{{ route('pekerjaan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>

            <!-- Delete Section -->
            <div class="delete-section">
                <div class="delete-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Zona Berbahaya
                </div>
                <div class="delete-description">
                    Menghapus pekerjaan ini akan menghapus semua data terkait. Tindakan ini tidak dapat dibatalkan.
                </div>
                <form action="{{ route('pekerjaan.destroy', $pekerjaan->id) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini? Semua data akan hilang permanen.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i>
                        Hapus Pekerjaan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="pln-footer">
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-bolt"></i>
                <span>PLN UPT Bekasi - Manajemen Pekerjaan</span>
            </div>
            <div>
                &copy; {{ date('Y') }} PT PLN (Persero). Listrik untuk Kehidupan yang Lebih Baik.
            </div>
        </div>
    </footer>

    <script>
        // Status selection with visual options
        document.addEventListener('DOMContentLoaded', function() {
            const statusOptions = document.querySelectorAll('.status-option');
            const statusSelect = document.getElementById('statusSelect');

            // Add click event to visual options
            statusOptions.forEach(option => {
                option.addEventListener('click', function() {
                    selectStatus(this);
                });

                // Add keyboard support for accessibility
                option.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selectStatus(this);
                    }
                });
            });

            function selectStatus(optionElement) {
                const value = optionElement.getAttribute('data-value');

                // Update hidden select
                statusSelect.value = value;

                // Update visual selection
                statusOptions.forEach(opt => opt.classList.remove('selected'));
                optionElement.classList.add('selected');

                // Trigger change event
                statusSelect.dispatchEvent(new Event('change'));
            }

            // Form validation and feedback
            const form = document.getElementById('pekerjaanForm');
            const inputs = form.querySelectorAll('.form-control');
            const submitBtn = document.getElementById('submitBtn');

            // Real-time validation
            inputs.forEach(input => {
                // Validate on input
                input.addEventListener('input', function() {
                    validateField(this);
                });

                // Validate on blur
                input.addEventListener('blur', function() {
                    validateField(this);
                });
            });

            function validateField(field) {
                const isValid = field.checkValidity();
                const hasValue = field.value.trim() !== '';

                if (field.hasAttribute('required') && !hasValue) {
                    field.classList.remove('success');
                    field.classList.add('error');
                } else if (isValid && hasValue) {
                    field.classList.remove('error');
                    field.classList.add('success');
                } else {
                    field.classList.remove('error', 'success');
                }
            }

            // Form submission handling
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                // Validate all required fields
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('error');
                        field.focus();
                        isValid = false;
                    }
                });

                if (!isValid) {
                    e.preventDefault();

                    // Scroll to first error
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                } else {
                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                    submitBtn.classList.add('btn-loading');
                    submitBtn.disabled = true;
                }
            });

            // URL validation
            const urlInputs = form.querySelectorAll('input[type="url"]');
            urlInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value && !this.value.startsWith('http://') && !this.value.startsWith(
                            'https://')) {
                        this.setCustomValidity('URL harus dimulai dengan http:// atau https://');
                        this.classList.add('error');
                    } else {
                        this.setCustomValidity('');
                        if (this.value) {
                            this.classList.add('success');
                        } else {
                            this.classList.remove('error', 'success');
                        }
                    }
                });
            });

            // Touch device optimizations
            if ('ontouchstart' in window) {
                // Add larger hit areas for touch devices
                const interactiveElements = document.querySelectorAll('.status-option, .btn, .back-link');
                interactiveElements.forEach(el => {
                    el.style.minHeight = '44px';
                });

                // Prevent zoom on input focus for iOS
                const textInputs = document.querySelectorAll(
                    'input[type="text"], input[type="url"], input[type="number"]');
                textInputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.style.fontSize = '16px';
                    });

                    input.addEventListener('blur', function() {
                        this.style.fontSize = '';
                    });
                });
            }

            // Handle back button with confirmation if form has changes
            let formChanged = false;
            const initialValues = {};

            inputs.forEach(input => {
                initialValues[input.name] = input.value;
                input.addEventListener('input', () => {
                    formChanged = true;
                });
            });

            window.addEventListener('beforeunload', (e) => {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });

            const backLink = document.querySelector('.back-link');
            backLink.addEventListener('click', (e) => {
                if (formChanged) {
                    if (!confirm(
                            'Perubahan yang Anda buat belum disimpan. Yakin ingin meninggalkan halaman ini?'
                            )) {
                        e.preventDefault();
                    }
                }
            });
        });

        // Handle browser back/forward navigation
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                // Page was restored from bfcache
                document.getElementById('submitBtn').disabled = false;
                document.getElementById('submitBtn').classList.remove('btn-loading');
                document.getElementById('submitBtn').innerHTML = '<i class="fas fa-save"></i> Update Pekerjaan';
            }
        });

        // Deadline Mode Dynamic Fields
        document.getElementById('deadline_mode').addEventListener('change', function() {
            let container = document.getElementById('deadlineFields');
            container.innerHTML = '';

            if (this.value === 'manual') {
                container.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Tanggal Deadline</label>
                        <input type="date" name="deadline_date" class="form-control">
                    </div>
                `;
            }

            if (this.value === 'weekly') {
                container.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Hari Setiap Minggu</label>
                        <select name="deadline_weekday" class="form-select">
                            <option value="0">Minggu</option>
                            <option value="1">Senin</option>
                            <option value="2">Selasa</option>
                            <option value="3">Rabu</option>
                            <option value="4">Kamis</option>
                            <option value="5">Jumat</option>
                            <option value="6">Sabtu</option>
                        </select>
                    </div>
                `;
            }

            if (this.value === 'monthly') {
                container.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Tanggal Setiap Bulan</label>
                        <input type="number" name="deadline_day" min="1" max="31" class="form-control" placeholder="Contoh: 15">
                        <span class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Masukkan tanggal (1–31). Contoh: 15 = setiap tanggal 15 tiap bulan.
                        </span>
                    </div>
                `;
            }

            if (this.value === 'yearly') {
                container.innerHTML = `
                    <div class="form-group">
                        <label class="form-label">Bulan (Pakai Angka)</label>
                        <input type="number" name="deadline_month" min="1" max="12" class="form-control">
                        <span class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            1 = Januari, 2 = Februari, ..., 12 = Desember
                        </span>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tanggal (Pakai Angka)</label>
                        <input type="number" name="deadline_year_day" min="1" max="31" class="form-control">
                        <span class="form-hint">
                            <i class="fas fa-info-circle"></i>
                            Contoh: 10 = tanggal 10 di bulan tersebut
                        </span>
                    </div>
                `;
            }
        });

        // Add Pekerjaan Row
        document.getElementById('addPekerjaan').addEventListener('click', function() {
            let container = document.getElementById('pekerjaanContainer');
            let div = document.createElement('div');
            div.classList.add('pekerjaan-row');
            div.style.display = "flex";
            div.style.gap = "10px";
            div.style.marginBottom = "10px";

            div.innerHTML = `
                <input type="text" name="pekerjaan_nama[]" class="form-control" placeholder="Nama pekerjaan">
                <input type="url" name="link_pekerjaan[]" class="form-control" placeholder="Link pekerjaan">
                <button type="button" class="btn btn-danger btn-sm removePekerjaan">
                    <i class="fas fa-minus"></i>
                </button>
            `;

            container.appendChild(div);
        });

        // Remove Pekerjaan Row
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removePekerjaan') || e.target.closest('.removePekerjaan')) {
                let rows = document.querySelectorAll('.pekerjaan-row');
                if (rows.length > 1) {
                    e.target.closest('.pekerjaan-row').remove();
                }
            }
        });

        // Add Tutorial Row
        document.getElementById('addTutorial').addEventListener('click', function() {
            let container = document.getElementById('tutorialContainer');
            let div = document.createElement('div');
            div.classList.add('tutorial-row');
            div.style.display = "flex";
            div.style.gap = "10px";
            div.style.marginBottom = "10px";

            div.innerHTML = `
                <input type="text" name="tutorial_nama[]" class="form-control" placeholder="Nama Langkah Kerja">
                <input type="url" name="tutorial_link[]" class="form-control" placeholder="Link Langkah Kerja">
                <button type="button" class="btn btn-danger btn-sm removeTutorial">
                    <i class="fas fa-minus"></i>
                </button>
            `;

            container.appendChild(div);
        });

        // Remove Tutorial Row
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeTutorial') || e.target.closest('.removeTutorial')) {
                let rows = document.querySelectorAll('.tutorial-row');
                if (rows.length > 1) {
                    e.target.closest('.tutorial-row').remove();
                }
            }
        });
    </script>
</body>

</html>
