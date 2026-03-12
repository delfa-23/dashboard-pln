<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Edit User - PLN UPT Bekasi</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background: linear-gradient(135deg, var(--pln-bg), var(--pln-light-blue));
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Form Container */
        .form-container {
            width: 100%;
            max-width: 600px;
            background: var(--pln-white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 51, 160, 0.2);
            overflow: hidden;
            animation: slideIn 0.6s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .form-header {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            padding: 30px;
            text-align: center;
            position: relative;
            border-bottom: 5px solid var(--pln-yellow);
        }

        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--pln-white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .logo-circle img {
            width: 90%;
            height: 90%;
            object-fit: contain;
        }

        .form-header h1 {
            color: var(--pln-white);
            font-size: 28px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-header h1 i {
            color: var(--pln-yellow);
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
        }

        /* Back Button */
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--pln-white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(-3px);
        }

        /* User Info Card */
        .user-info-card {
            background: linear-gradient(135deg, rgba(255, 209, 0, 0.1), rgba(255, 224, 102, 0.1));
            border-left: 5px solid var(--pln-yellow);
            padding: 20px;
            margin: 30px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .user-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pln-white);
            font-size: 24px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0, 51, 160, 0.2);
        }

        .user-details {
            flex: 1;
        }

        .user-details h3 {
            color: var(--pln-blue);
            font-size: 18px;
            margin-bottom: 5px;
        }

        .user-details p {
            color: var(--pln-gray);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background-color: rgba(0, 51, 160, 0.1);
            color: var(--pln-blue);
        }

        .user-badge i {
            font-size: 12px;
        }

        /* Form Body */
        .form-body {
            padding: 0 30px 30px 30px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--pln-blue);
            font-size: 15px;
        }

        .form-label i {
            width: 20px;
            text-align: center;
            color: var(--pln-gray);
        }

        .form-label.required:after {
            content: " *";
            color: var(--pln-danger);
        }

        /* Input Container */
        .input-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: var(--pln-gray);
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            padding-left: 45px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #fafafa;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--pln-blue);
            background-color: var(--pln-white);
            box-shadow: 0 0 0 4px rgba(0, 51, 160, 0.1);
        }

        .form-control:focus + .input-icon {
            color: var(--pln-blue);
        }

        .form-control.success {
            border-color: var(--pln-success);
            background-color: rgba(40, 167, 69, 0.05);
        }

        .form-control.error {
            border-color: var(--pln-danger);
            background-color: rgba(220, 53, 69, 0.05);
        }

        .form-control:disabled {
            background-color: #f5f5f5;
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* Password Section */
        .password-section {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
            border: 1px solid var(--pln-light-gray);
        }

        .password-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            color: var(--pln-info);
            cursor: pointer;
            padding: 10px;
            border-radius: 8px;
            transition: background 0.3s;
        }

        .password-header:hover {
            background-color: rgba(23, 162, 184, 0.05);
        }

        .password-header i {
            font-size: 18px;
        }

        .password-header span {
            font-weight: 600;
            flex: 1;
        }

        .password-content {
            display: none;
            animation: slideDown 0.3s ease;
        }

        .password-content.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            color: var(--pln-gray);
            cursor: pointer;
            padding: 5px;
            font-size: 16px;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: var(--pln-blue);
        }

        /* Password Strength */
        .password-strength {
            margin-top: 15px;
            padding: 15px;
            border-radius: 8px;
            background-color: white;
            border: 1px solid var(--pln-light-gray);
        }

        .strength-bar {
            height: 6px;
            background-color: var(--pln-light-gray);
            border-radius: 3px;
            margin: 10px 0;
            overflow: hidden;
        }

        .strength-progress {
            height: 100%;
            width: 0;
            border-radius: 3px;
            transition: all 0.3s;
        }

        .strength-text {
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Password Requirements */
        .password-requirements {
            margin-top: 15px;
            padding: 15px;
            background-color: white;
            border-radius: 8px;
            border: 1px solid var(--pln-light-gray);
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            color: var(--pln-gray);
            font-size: 13px;
        }

        .requirement-item:last-child {
            margin-bottom: 0;
        }

        .requirement-item i {
            width: 18px;
            text-align: center;
        }

        .requirement-item.valid {
            color: var(--pln-success);
        }

        .requirement-item.valid i {
            color: var(--pln-success);
        }

        /* Password Hint */
        .password-hint {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 12px;
            background-color: rgba(23, 162, 184, 0.1);
            border-radius: 8px;
            color: var(--pln-info);
            font-size: 13px;
        }

        /* Role Selection */
        .role-options {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 10px;
        }

        .role-option {
            position: relative;
            cursor: pointer;
        }

        .role-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .role-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 10px;
            transition: all 0.3s;
            background-color: #fafafa;
        }

        .role-option input[type="radio"]:checked + .role-card {
            border-color: var(--pln-blue);
            background-color: rgba(0, 51, 160, 0.05);
            box-shadow: 0 5px 15px rgba(0, 51, 160, 0.1);
        }

        .role-card i {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--pln-gray);
        }

        .role-option input[type="radio"]:checked + .role-card i {
            color: var(--pln-blue);
        }

        .role-card span {
            font-weight: 600;
            font-size: 15px;
            color: #333;
        }

        .role-card small {
            font-size: 12px;
            color: var(--pln-gray);
            margin-top: 5px;
        }

        /* Error Messages */
        .error-message {
            color: var(--pln-danger);
            font-size: 13px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: shake 0.3s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .error-container {
            background-color: rgba(220, 53, 69, 0.1);
            border-left: 4px solid var(--pln-danger);
            padding: 20px;
            margin: 0 30px 20px 30px;
            border-radius: 8px;
            animation: slideDown 0.3s ease;
        }

        .error-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            color: var(--pln-danger);
            font-weight: 600;
        }

        .error-list {
            list-style: none;
            margin-left: 25px;
        }

        .error-list li {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 16px 24px;
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: var(--pln-white);
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .btn:hover {
            background: linear-gradient(135deg, var(--pln-light-blue), var(--pln-blue));
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 51, 160, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn i {
            font-size: 18px;
        }

        .btn-secondary {
            background: white;
            color: var(--pln-blue);
            border: 2px solid var(--pln-blue);
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background: rgba(0, 51, 160, 0.05);
            color: var(--pln-blue);
        }

        /* Footer */
        .form-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            border-top: 1px solid var(--pln-light-gray);
            text-align: center;
            color: var(--pln-gray);
            font-size: 13px;
        }

        .form-footer i {
            color: var(--pln-blue);
            margin: 0 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .form-container {
                max-width: 100%;
            }

            .form-header {
                padding: 25px;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .logo-circle {
                width: 70px;
                height: 70px;
            }

            .back-btn {
                top: 15px;
                left: 15px;
                padding: 6px 12px;
                font-size: 13px;
            }

            .user-info-card {
                margin: 20px;
                padding: 15px;
            }

            .user-avatar {
                width: 60px;
                height: 60px;
                font-size: 20px;
            }

            .form-body {
                padding: 0 20px 20px 20px;
            }

            .error-container {
                margin: 0 20px 20px 20px;
            }

            .role-options {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .role-card {
                flex-direction: row;
                justify-content: flex-start;
                gap: 15px;
                padding: 15px;
            }

            .role-card i {
                margin-bottom: 0;
            }
        }

        @media (max-width: 480px) {
            .form-header h1 {
                font-size: 22px;
            }

            .user-info-card {
                flex-direction: column;
                text-align: center;
            }

            .user-details p {
                justify-content: center;
            }

            .form-body {
                padding: 0 15px 15px 15px;
            }

            .form-control {
                padding: 12px 15px;
                padding-left: 40px;
                font-size: 14px;
            }

            .input-icon {
                font-size: 14px;
                left: 12px;
            }

            .btn {
                padding: 14px 20px;
                font-size: 15px;
            }

            .password-section {
                padding: 15px;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .form-control,
            .btn,
            .role-card,
            .password-toggle,
            .back-btn {
                min-height: 44px;
            }

            .form-control {
                font-size: 16px;
            }
        }

        /* Loading State */
        .btn.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Current Value Indicator */
        .current-value {
            display: inline-block;
            margin-left: 10px;
            padding: 3px 10px;
            background-color: rgba(0, 51, 160, 0.05);
            border-radius: 4px;
            color: var(--pln-blue);
            font-size: 12px;
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <!-- Header -->
        <div class="form-header">
            <a href="{{ route('admin.user.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <div class="logo-wrapper">
                <div class="logo-circle">
                    <img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN">
                </div>
            </div>
            <h1>
                <i class="fas fa-user-edit"></i>
                Edit User
            </h1>
            <p>Perbarui informasi pengguna sistem</p>
        </div>

        <!-- User Info Card -->
        <div class="user-info-card">
            <div class="user-avatar">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="user-details">
                <h3>{{ $user->name }}</h3>
                <p>
                    <span class="user-badge">
                        <i class="fas fa-id-card"></i>
                        ID: {{ $user->id_login }}
                    </span>
                    <span class="user-badge">
                        <i class="fas fa-user-tag"></i>
                        {{ $user->role ?? 'User' }}
                    </span>
                    <span class="user-badge">
                        <i class="far fa-calendar-alt"></i>
                        Bergabung: {{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}
                    </span>
                </p>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="error-container">
                <div class="error-header">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Mohon perbaiki kesalahan berikut:</span>
                </div>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>
                            <i class="fas fa-times-circle" style="color: var(--pln-danger);"></i>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Success Message -->
        @if(session('success'))
            <div style="background-color: rgba(40, 167, 69, 0.1); border-left: 4px solid var(--pln-success); padding: 15px; margin: 0 30px 20px 30px; border-radius: 8px; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-check-circle" style="color: var(--pln-success); font-size: 18px;"></i>
                <span style="color: var(--pln-success);">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Form Body -->
        <div class="form-body">
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST" id="editUserForm">
                @csrf
                @method('PUT')

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name" class="form-label required">
                        <i class="fas fa-user"></i>
                        Nama Lengkap
                    </label>
                    <div class="input-container">
                        <i class="fas fa-user input-icon"></i>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control {{ $errors->has('name') ? 'error' : 'success' }}"
                            placeholder="Masukkan nama lengkap"
                            required
                            autocomplete="off"
                        >
                    </div>
                    <small style="display: block; margin-top: 8px; color: var(--pln-gray);">
                        <i class="fas fa-info-circle"></i>
                        Nama lengkap sesuai identitas
                    </small>
                </div>

                <!-- ID Login -->
                <div class="form-group">
                    <label for="id_login" class="form-label required">
                        <i class="fas fa-id-card"></i>
                        ID Login
                    </label>
                    <div class="input-container">
                        <i class="fas fa-id-card input-icon"></i>
                        <input
                            type="text"
                            id="id_login"
                            name="id_login"
                            value="{{ old('id_login', $user->id_login) }}"
                            class="form-control {{ $errors->has('id_login') ? 'error' : 'success' }}"
                            placeholder="Masukkan ID Login"
                            required
                            autocomplete="off"
                        >
                    </div>
                    <small style="display: block; margin-top: 8px; color: var(--pln-gray);">
                        <i class="fas fa-info-circle"></i>
                        ID Login digunakan untuk masuk ke sistem. Gunakan kombinasi huruf dan angka.
                    </small>
                </div>

                <!-- Password Section (Collapsible) -->
                <div class="form-group">
                    <div class="password-section">
                        <div class="password-header" id="passwordHeader">
                            <i class="fas fa-lock"></i>
                            <span>Ubah Password</span>
                            <i class="fas fa-chevron-down" id="chevronIcon"></i>
                        </div>

                        <div class="password-content" id="passwordContent">
                            <!-- Password Baru -->
                            <div style="margin-bottom: 15px;">
                                <label for="password" class="form-label">
                                    <i class="fas fa-key"></i>
                                    Password Baru
                                </label>
                                <div class="input-container">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Kosongkan jika tidak diubah"
                                        autocomplete="new-password"
                                    >
                                    <button type="button" class="password-toggle" id="passwordToggle">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <span class="current-value">
                                    <i class="fas fa-info-circle"></i>
                                    Kosongkan untuk mempertahankan password lama
                                </span>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div style="margin-bottom: 15px;">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Konfirmasi Password Baru
                                </label>
                                <div class="input-container">
                                    <i class="fas fa-lock input-icon"></i>
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Ketik ulang password baru"
                                        autocomplete="new-password"
                                    >
                                    <button type="button" class="password-toggle" id="confirmPasswordToggle">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <span id="passwordMatchMessage" style="display: none; margin-top: 8px; font-size: 13px;"></span>
                            </div>

                            <!-- Password Strength Indicator -->
                            <div class="password-strength" id="passwordStrength" style="display: none;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                    <span style="font-size: 13px; font-weight: 600;">Kekuatan Password:</span>
                                    <span id="strengthLabel" style="font-size: 13px;">Lemah</span>
                                </div>
                                <div class="strength-bar">
                                    <div class="strength-progress" id="strengthProgress" style="width: 0%;"></div>
                                </div>
                                <div id="strengthMessage" class="strength-text">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <span>Masukkan minimal 8 karakter</span>
                                </div>
                            </div>

                            <!-- Password Hint -->
                            <div class="password-hint">
                                <i class="fas fa-lightbulb"></i>
                                <span>Biarkan kosong jika tidak ingin mengubah password.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <button type="submit" class="btn" id="submitBtn">
                    <i class="fas fa-save"></i>
                    Update User
                </button>

                <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
            </form>
        </div>

        <!-- Footer -->
        <div class="form-footer">
            <i class="fas fa-bolt"></i>
            PT PLN (Persero) UPT Bekasi - Listrik untuk Kehidupan yang Lebih Baik
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========== TOGGLE PASSWORD SECTION ==========
            const passwordHeader = document.getElementById('passwordHeader');
            const passwordContent = document.getElementById('passwordContent');
            const chevronIcon = document.getElementById('chevronIcon');

            passwordHeader.addEventListener('click', function() {
                passwordContent.classList.toggle('show');
                chevronIcon.classList.toggle('fa-chevron-down');
                chevronIcon.classList.toggle('fa-chevron-up');
            });

            // ========== PASSWORD TOGGLE VISIBILITY ==========
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');

            function setupPasswordToggle(input, toggle) {
                if (!input || !toggle) return;

                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    const icon = this.querySelector('i');

                    if (type === 'text') {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            }

            setupPasswordToggle(passwordInput, passwordToggle);
            setupPasswordToggle(confirmPasswordInput, confirmPasswordToggle);

            // ========== PASSWORD STRENGTH & REQUIREMENTS ==========
            const passwordStrength = document.getElementById('passwordStrength');
            const passwordRequirements = document.getElementById('passwordRequirements');
            const strengthProgress = document.getElementById('strengthProgress');
            const strengthLabel = document.getElementById('strengthLabel');
            const strengthMessage = document.getElementById('strengthMessage').querySelector('span');

            // Requirements elements
            const reqLength = document.getElementById('reqLength');
            const reqLower = document.getElementById('reqLower');
            const reqUpper = document.getElementById('reqUpper');
            const reqNumber = document.getElementById('reqNumber');
            const passwordMatchMessage = document.getElementById('passwordMatchMessage');

            passwordInput.addEventListener('focus', function() {
                if (this.value) {
                    passwordStrength.style.display = 'block';
                    passwordRequirements.style.display = 'block';
                }
            });

            passwordInput.addEventListener('input', function() {
                const password = this.value;

                if (password) {
                    passwordStrength.style.display = 'block';
                    passwordRequirements.style.display = 'block';
                    checkPasswordStrength(password);
                } else {
                    passwordStrength.style.display = 'none';
                    passwordRequirements.style.display = 'none';
                }

                checkPasswordMatch();
            });

            function checkPasswordStrength(password) {
                const hasLength = password.length >= 8;
                const hasLower = /[a-z]/.test(password);
                const hasUpper = /[A-Z]/.test(password);
                const hasNumber = /\d/.test(password);

                // Update requirement icons
                updateRequirement(reqLength, hasLength);
                updateRequirement(reqLower, hasLower);
                updateRequirement(reqUpper, hasUpper);
                updateRequirement(reqNumber, hasNumber);

                // Calculate strength
                let strength = 0;
                if (hasLength) strength += 25;
                if (hasLower) strength += 25;
                if (hasUpper) strength += 25;
                if (hasNumber) strength += 25;

                // Update progress bar
                strengthProgress.style.width = strength + '%';

                // Update color and label
                if (strength === 0) {
                    strengthProgress.style.backgroundColor = 'var(--pln-light-gray)';
                    strengthLabel.textContent = 'Belum diisi';
                    strengthLabel.style.color = 'var(--pln-gray)';
                    strengthMessage.textContent = 'Masukkan password';
                } else if (strength <= 25) {
                    strengthProgress.style.backgroundColor = 'var(--pln-danger)';
                    strengthLabel.textContent = 'Sangat Lemah';
                    strengthLabel.style.color = 'var(--pln-danger)';
                    strengthMessage.textContent = 'Password sangat mudah ditebak';
                } else if (strength <= 50) {
                    strengthProgress.style.backgroundColor = 'var(--pln-warning)';
                    strengthLabel.textContent = 'Lemah';
                    strengthLabel.style.color = 'var(--pln-warning)';
                    strengthMessage.textContent = 'Password masih terlalu sederhana';
                } else if (strength <= 75) {
                    strengthProgress.style.backgroundColor = '#ffc107';
                    strengthLabel.textContent = 'Sedang';
                    strengthLabel.style.color = '#856404';
                    strengthMessage.textContent = 'Password cukup baik';
                } else {
                    strengthProgress.style.backgroundColor = 'var(--pln-success)';
                    strengthLabel.textContent = 'Kuat';
                    strengthLabel.style.color = 'var(--pln-success)';
                    strengthMessage.textContent = 'Password sangat baik';
                }
            }

            function updateRequirement(element, isValid) {
                const icon = element.querySelector('i');
                if (isValid) {
                    element.classList.add('valid');
                    element.classList.remove('invalid');
                    icon.classList.remove('fa-circle');
                    icon.classList.add('fa-check-circle');
                } else {
                    element.classList.remove('valid');
                    element.classList.add('invalid');
                    icon.classList.remove('fa-check-circle');
                    icon.classList.add('fa-circle');
                }
            }

            // ========== PASSWORD MATCH ==========
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value : '';

                if (confirmPasswordInput && confirmPasswordInput.value !== '') {
                    if (password === confirmPassword) {
                        passwordMatchMessage.style.display = 'flex';
                        passwordMatchMessage.innerHTML = '<i class="fas fa-check-circle" style="color: var(--pln-success);"></i> Password cocok';
                        passwordMatchMessage.style.color = 'var(--pln-success)';
                        confirmPasswordInput.classList.add('success');
                        confirmPasswordInput.classList.remove('error');
                    } else {
                        passwordMatchMessage.style.display = 'flex';
                        passwordMatchMessage.innerHTML = '<i class="fas fa-exclamation-circle" style="color: var(--pln-danger);"></i> Password tidak cocok';
                        passwordMatchMessage.style.color = 'var(--pln-danger)';
                        confirmPasswordInput.classList.add('error');
                        confirmPasswordInput.classList.remove('success');
                    }
                } else {
                    passwordMatchMessage.style.display = 'none';
                    confirmPasswordInput.classList.remove('error', 'success');
                }
            }

            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            }

            // ========== FORM VALIDATION ==========
            const form = document.getElementById('editUserForm');
            const submitBtn = document.getElementById('submitBtn');

            // Nama validation (hanya huruf dan spasi)
            const nameInput = document.getElementById('name');
            nameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                if (this.value.trim()) {
                    this.classList.remove('error');
                    this.classList.add('success');
                }
            });

            // ID Login validation (huruf, angka, underscore)
            const idLoginInput = document.getElementById('id_login');
            idLoginInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
                if (this.value.trim()) {
                    this.classList.remove('error');
                    this.classList.add('success');
                }
            });

            // Form submission
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate required fields
                if (!nameInput.value.trim()) {
                    nameInput.classList.add('error');
                    isValid = false;
                }

                if (!idLoginInput.value.trim()) {
                    idLoginInput.classList.add('error');
                    isValid = false;
                }

                // Password validation if filled
                if (passwordInput.value) {
                    const strength = checkPasswordStrengthValue(passwordInput.value);
                    if (strength < 50) {
                        isValid = false;
                        alert('Password terlalu pendek. Minimal 3 karakter.');
                    }

                    // Check password match
                    if (passwordInput.value !== confirmPasswordInput.value) {
                        confirmPasswordInput.classList.add('error');
                        isValid = false;
                    }
                }

                if (!isValid) {
                    e.preventDefault();

                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                } else {
                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
            });

            function checkPasswordStrengthValue(password) {
                let strength = 0;
                if (password.length >= 3) strength += 25;
                if (/[a-z]/.test(password)) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/\d/.test(password)) strength += 25;
                return strength;
            }

            // ========== TOUCH DEVICE OPTIMIZATIONS ==========
            if ('ontouchstart' in window) {
                const touchElements = document.querySelectorAll('.form-control, .btn, .role-card, .password-toggle, .back-btn, .password-header');
                touchElements.forEach(el => {
                    el.style.minHeight = '44px';
                });

                const textInputs = document.querySelectorAll('input[type="text"], input[type="password"]');
                textInputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.style.fontSize = '16px';
                    });

                    input.addEventListener('blur', function() {
                        this.style.fontSize = '';
                    });
                });
            }

            // ========== UNSAVED CHANGES WARNING ==========
            let formChanged = false;
            const formInputs = form.querySelectorAll('input, select');

            formInputs.forEach(input => {
                input.addEventListener('change', () => {
                    formChanged = true;
                });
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

            const backBtn = document.querySelector('.back-btn');
            if (backBtn) {
                backBtn.addEventListener('click', (e) => {
                    if (formChanged) {
                        if (!confirm('Perubahan yang Anda buat belum disimpan. Yakin ingin meninggalkan halaman ini?')) {
                            e.preventDefault();
                        }
                    }
                });
            }
        });

        // Handle browser back/forward navigation
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                const submitBtn = document.getElementById('submitBtn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Update User';
                }
            }
        });
    </script>
</body>
</html>
