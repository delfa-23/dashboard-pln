<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Tambah User - PLN UPT Bekasi</title>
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
            max-width: 550px;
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

        /* Form Body */
        .form-body {
            padding: 40px;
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
        }

        .form-control.error {
            border-color: var(--pln-danger);
            background-color: rgba(220, 53, 69, 0.05);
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
            margin-top: 10px;
            padding: 12px;
            border-radius: 8px;
            background-color: #f8f9fa;
            display: none;
        }

        .password-strength.show {
            display: block;
            animation: slideDown 0.3s ease;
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

        .strength-text i {
            font-size: 14px;
        }

        .strength-weak {
            color: var(--pln-danger);
        }

        .strength-medium {
            color: var(--pln-warning);
        }

        .strength-strong {
            color: var(--pln-success);
        }

        /* Password Requirements */
        .password-requirements {
            margin-top: 12px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            font-size: 13px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            color: var(--pln-gray);
        }

        .requirement-item:last-child {
            margin-bottom: 0;
        }

        .requirement-item i {
            width: 18px;
            text-align: center;
            font-size: 14px;
        }

        .requirement-item.valid {
            color: var(--pln-success);
        }

        .requirement-item.valid i {
            color: var(--pln-success);
        }

        .requirement-item.invalid {
            color: var(--pln-gray);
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
            margin-bottom: 25px;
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

        /* Footer */
        .form-footer {
            background-color: #f8f9fa;
            padding: 20px 40px;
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

            .form-body {
                padding: 30px 25px;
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

            .back-btn {
                top: 15px;
                left: 15px;
                padding: 6px 12px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .form-header h1 {
                font-size: 22px;
            }

            .form-body {
                padding: 25px 20px;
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

        /* Success Animation */
        @keyframes checkmark {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }

        .check-icon {
            color: var(--pln-success);
            animation: checkmark 0.3s ease;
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
                <i class="fas fa-user-plus"></i>
                Tambah User Baru
            </h1>
            <p>Buat akun pengguna untuk sistem manajemen pekerjaan</p>
        </div>

        <!-- Form Body -->
        <div class="form-body">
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

            <!-- Success Message (optional) -->
            @if(session('success'))
                <div style="background-color: rgba(40, 167, 69, 0.1); border-left: 4px solid var(--pln-success); padding: 15px; margin-bottom: 20px; border-radius: 4px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-check-circle" style="color: var(--pln-success);"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.user.store') }}" method="POST" id="userForm">
                @csrf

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
                            value="{{ old('name') }}"
                            class="form-control {{ $errors->has('name') ? 'error' : (old('name') ? 'success' : '') }}"
                            placeholder="Contoh: John Doe"
                            required
                            autocomplete="off"
                        >
                    </div>
                    <small class="password-requirements" style="margin-top: 8px; padding: 10px; background: none;">
                        <i class="fas fa-info-circle"></i>
                        Masukkan nama lengkap sesuai identitas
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
                            value="{{ old('id_login') }}"
                            class="form-control {{ $errors->has('id_login') ? 'error' : (old('id_login') ? 'success' : '') }}"
                            placeholder="Contoh: johndoe123"
                            required
                            autocomplete="off"
                        >
                    </div>
                    <small style="display: block; margin-top: 8px; color: var(--pln-gray);">
                        <i class="fas fa-info-circle"></i>
                        ID Login akan digunakan untuk masuk ke sistem. Gunakan kombinasi huruf dan angka.
                    </small>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label required">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <div class="input-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'error' : '' }}"
                            placeholder="Minimal 3 karakter"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>

                    <!-- Password Strength Indicator -->
                    <div class="password-strength" id="passwordStrength">
                        <div class="strength-bar">
                            <div class="strength-progress" id="strengthProgress" style="width: 0%;"></div>
                        </div>
                        <div id="strengthMessage" class="strength-text">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Masukkan minimal 3 karakter</span>
                        </div>
                    </div>
                </div>

                <!-- Konfirmasi Password (Opsional - bisa ditambahkan) -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock"></i>
                        Konfirmasi Password
                    </label>
                    <div class="input-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ketik ulang password"
                            autocomplete="new-password"
                        >
                        <button type="button" class="password-toggle" id="confirmPasswordToggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <span id="passwordMatchMessage" style="display: none; margin-top: 8px; font-size: 13px;"></span>
                </div>

                <!-- Hidden field untuk role default (jika tidak ada radio yang dipilih) -->
                <input type="hidden" name="role_default" value="user">

                <!-- Submit Button -->
                <button type="submit" class="btn" id="submitBtn">
                    <i class="fas fa-save"></i>
                    Simpan User
                </button>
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
            // ========== PASSWORD TOGGLE ==========
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');

            function setupPasswordToggle(input, toggle) {
                if (!input || !toggle) return;

                toggle.addEventListener('click', function() {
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

            // ========== PASSWORD STRENGTH ==========
            const passwordStrength = document.getElementById('passwordStrength');
            const strengthProgress = document.getElementById('strengthProgress');
            const strengthLabel = document.getElementById('strengthLabel');
            const strengthMessage = document.getElementById('strengthMessage').querySelector('span');

            // Requirements elements
            const reqLength = document.getElementById('reqLength');
            const reqLower = document.getElementById('reqLower');
            const reqUpper = document.getElementById('reqUpper');
            const reqNumber = document.getElementById('reqNumber');

            passwordInput.addEventListener('focus', function() {
                passwordStrength.classList.add('show');
            });

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                checkPasswordStrength(password);
                checkPasswordMatch();
            });

            passwordInput.addEventListener('blur', function() {
                if (this.value === '') {
                    passwordStrength.classList.remove('show');
                }
            });

            function checkPasswordStrength(password) {
                // Check requirements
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
            const passwordMatchMessage = document.getElementById('passwordMatchMessage');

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
                }
            }

            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', checkPasswordMatch);
            }

            // ========== FORM VALIDATION ==========
            const form = document.getElementById('userForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate required fields
                const name = document.getElementById('name');
                const idLogin = document.getElementById('id_login');
                const password = document.getElementById('password');

                if (!name.value.trim()) {
                    name.classList.add('error');
                    isValid = false;

                    // Add error message if not exists
                    if (!name.parentNode.nextElementSibling?.classList.contains('error-message')) {
                        const errorMsg = document.createElement('span');
                        errorMsg.className = 'error-message';
                        errorMsg.innerHTML = '<i class="fas fa-exclamation-circle"></i> Nama lengkap wajib diisi';
                        name.parentNode.parentNode.appendChild(errorMsg);
                    }
                }

                if (!idLogin.value.trim()) {
                    idLogin.classList.add('error');
                    isValid = false;

                    if (!idLogin.parentNode.nextElementSibling?.classList.contains('error-message')) {
                        const errorMsg = document.createElement('span');
                        errorMsg.className = 'error-message';
                        errorMsg.innerHTML = '<i class="fas fa-exclamation-circle"></i> ID Login wajib diisi';
                        idLogin.parentNode.parentNode.appendChild(errorMsg);
                    }
                }

                // Password match validation
                if (confirmPasswordInput && confirmPasswordInput.value !== password.value) {
                    confirmPasswordInput.classList.add('error');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();

                    // Scroll to first error
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                } else {
                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
            });

            function checkPasswordStrengthValue(password) {
                let strength = 0;
                if (password.length >= 8) strength += 25;
                if (/[a-z]/.test(password)) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/\d/.test(password)) strength += 25;
                return strength;
            }

            // ========== REAL-TIME VALIDATION ==========
            const nameInput = document.getElementById('name');
            const idLoginInput = document.getElementById('id_login');

            // Nama validation (hanya huruf dan spasi)
            nameInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                if (this.value.trim()) {
                    this.classList.remove('error');
                    this.classList.add('success');

                    // Remove error message if exists
                    const nextEl = this.parentNode.parentNode.querySelector('.error-message');
                    if (nextEl) nextEl.remove();
                } else {
                    this.classList.remove('success');
                }
            });

            // ID Login validation (huruf, angka, underscore)
            idLoginInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
                if (this.value.trim()) {
                    this.classList.remove('error');
                    this.classList.add('success');

                    const nextEl = this.parentNode.parentNode.querySelector('.error-message');
                    if (nextEl) nextEl.remove();
                } else {
                    this.classList.remove('success');
                }
            });

            // Remove error on focus
            const errorInputs = document.querySelectorAll('.form-control.error');
            errorInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.classList.remove('error');
                    const nextEl = this.parentNode.parentNode.querySelector('.error-message');
                    if (nextEl) nextEl.remove();
                });
            });

            // ========== TOUCH DEVICE OPTIMIZATIONS ==========
            if ('ontouchstart' in window) {
                const touchElements = document.querySelectorAll('.form-control, .btn, .role-card, .password-toggle, .back-btn');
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

            // ========== AUTO-SELECT DEFAULT ROLE ==========
            const defaultRoleRadio = document.querySelector('input[name="role"][value="user"]');
            if (defaultRoleRadio && !defaultRoleRadio.checked) {
                const oldRole = '{{ old('role') }}';
                if (!oldRole) {
                    defaultRoleRadio.checked = true;
                }
            }
        });

        // Handle browser back/forward navigation
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                const submitBtn = document.getElementById('submitBtn');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan User';
                }
            }
        });
    </script>
</body>
</html>
