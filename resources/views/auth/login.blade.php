<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Login - SI MAGER PLN UPT Bekasi</title>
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
            --pln-white: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: url('{{ asset("img/bg.jpg") }}') no-repeat center center fixed;
            background-size: cover;
            color: #333;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        /* Overlay untuk meningkatkan kontras teks di atas background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Gelapkan sedikit agar form terlihat */
            z-index: -1;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Logo Header */
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .logo-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--pln-white);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            border: 5px solid var(--pln-white);
        }

        .logo-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Memastikan foto memenuhi lingkaran */
        }

        .logo-text {
            text-align: center;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .logo-text h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--pln-blue);
            margin-bottom: 5px;
            letter-spacing: 1px;
        }

        .logo-text h1 span {
            color: var(--pln-yellow);
        }

        .logo-text p {
            color: var(--pln-gray);
            font-size: 18px;
            font-weight: 600;
        }

        .logo-text small {
            display: block;
            color: var(--pln-blue);
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        /* Login Card */
        .login-card {
            background: var(--pln-white);
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-top: 5px solid var(--pln-blue);
        }

        .login-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--pln-blue);
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-title i {
            color: var(--pln-yellow);
            background-color: rgba(255, 209, 0, 0.1);
            padding: 10px;
            border-radius: 50%;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--pln-blue);
            font-size: 15px;
        }

        .form-label.required:after {
            content: " *";
            color: var(--pln-danger);
        }

        .input-container {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            padding-left: 45px;
            padding-right: 45px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #fafafa;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--pln-blue);
            background-color: var(--pln-white);
            box-shadow: 0 0 0 3px rgba(0, 51, 160, 0.1);
        }

        .form-control.error {
            border-color: var(--pln-danger);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pln-blue);
            font-size: 18px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--pln-gray);
            cursor: pointer;
            font-size: 18px;
            padding: 8px;
            min-width: 40px;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
        }

        .password-toggle:hover {
            color: var(--pln-blue);
        }

        .error-message {
            color: var(--pln-danger);
            font-size: 14px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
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

        .hidden-checkbox {
            display: none;
        }

        /* Remember Me */
        .remember-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            min-height: 44px;
            padding: 5px 0;
        }

        .checkbox-input {
            width: 20px;
            height: 20px;
            border: 2px solid var(--pln-light-gray);
            border-radius: 4px;
            position: relative;
            transition: all 0.3s;
        }

        .checkbox-input.checked {
            background-color: var(--pln-blue);
            border-color: var(--pln-blue);
        }

        .checkbox-input.checked:after {
            content: "✓";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 14px;
            font-weight: bold;
        }

        .checkbox-label {
            color: var(--pln-gray);
            font-size: 15px;
            user-select: none;
        }

        .forgot-link {
            color: var(--pln-blue);
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            min-height: 44px;
            padding: 5px 10px;
        }

        .forgot-link:hover {
            color: var(--pln-light-blue);
            text-decoration: underline;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 32px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            width: 100%;
            min-height: 48px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--pln-blue), var(--pln-light-blue));
            color: var(--pln-white);
            box-shadow: 0 4px 15px rgba(0, 51, 160, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--pln-light-blue), var(--pln-blue));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 51, 160, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: var(--pln-white);
            font-size: 14px;
            padding: 20px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--pln-white);
        }

        /* Status Messages */
        .status-message {
            background-color: rgba(40, 167, 69, 0.1);
            border-left: 4px solid var(--pln-success);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            animation: slideDown 0.3s ease;
        }

        .error-container {
            background-color: rgba(220, 53, 69, 0.1);
            border-left: 4px solid var(--pln-danger);
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            animation: slideDown 0.3s ease;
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
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-card {
                padding: 30px 25px;
            }

            .logo-circle {
                width: 100px;
                height: 100px;
            }

            .logo-text h1 {
                font-size: 28px;
            }

            .login-title {
                font-size: 22px;
            }

            .form-control {
                padding: 12px 15px;
                padding-left: 45px;
                padding-right: 45px;
                font-size: 15px;
            }

            .btn {
                padding: 14px 24px;
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }

            .logo-text h1 {
                font-size: 24px;
            }

            .login-title {
                font-size: 20px;
            }

            .form-control {
                padding: 12px 15px;
                padding-left: 40px;
                padding-right: 40px;
                font-size: 15px;
            }

            .input-icon {
                font-size: 16px;
                left: 12px;
            }

            .password-toggle {
                font-size: 16px;
                right: 12px;
            }

            .btn {
                padding: 12px 20px;
                font-size: 15px;
            }

            .login-footer {
                font-size: 13px;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 20px 15px;
            }

            .logo-circle {
                width: 90px;
                height: 90px;
            }

            .logo-text h1 {
                font-size: 22px;
            }

            .login-title {
                font-size: 18px;
            }

            .form-label {
                font-size: 14px;
            }

            .form-control {
                font-size: 14px;
                padding: 10px 12px;
                padding-left: 38px;
                padding-right: 38px;
            }

            .input-icon {
                font-size: 14px;
                left: 10px;
            }

            .password-toggle {
                font-size: 14px;
                right: 10px;
            }

            .btn {
                padding: 12px 16px;
                font-size: 14px;
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .form-control,
            .btn,
            .checkbox-container,
            .forgot-link,
            .password-toggle {
                min-height: 44px;
            }

            .form-control {
                font-size: 16px;
            }

            .btn {
                padding: 14px 20px;
            }
        }

        /* Animation for form */
        .login-card {
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo Header -->
        <div class="login-header">
            <div class="logo-container">
                <div class="logo-circle">
                    <!-- Logo berbentuk lingkaran penuh dengan foto logo.jpg -->
                    <img src="{{ asset('img/logo.jpg') }}" alt="Logo PLN" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'120\' height=\'120\' viewBox=\'0 0 100 100\'%3E%3Ccircle cx=\'50\' cy=\'50\' r=\'50\' fill=\'%230033A0\'/%3E%3Ctext x=\'50\' y=\'65\' font-size=\'50\' text-anchor=\'middle\' fill=\'%23FFD100\' font-weight=\'bold\'%3EPLN%3C/text%3E%3C/svg%3E'">
                </div>
                <div class="logo-text">
                    <!-- Nama aplikasi SI MAGER dengan kepanjangan -->
                    <h1>SI <span>MAGER</span></h1>
                    <p>Sistem Informasi Management Kerja</p>
                    <small>PLN UPT Bekasi</small>
                </div>
            </div>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <h2 class="login-title">
                <i class="fas fa-sign-in-alt"></i>
                Login Sistem
            </h2>

            <!-- Session Status -->
            @if(session('status'))
            <div class="status-message">
                <i class="fas fa-check-circle" style="color: var(--pln-success);"></i>
                <span>{{ session('status') }}</span>
            </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
            <div class="error-container">
                <div class="error-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Login gagal:</strong>
                </div>
                <ul class="error-list">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- ID Login -->
                <div class="form-group">
                    <label for="id_login" class="form-label required">ID Login</label>
                    <div class="input-container">
                        <i class="fas fa-user input-icon"></i>
                        <input
                            type="text"
                            id="id_login"
                            name="id_login"
                            value="{{ old('id_login') }}"
                            class="form-control {{ $errors->has('id_login') ? 'error' : '' }}"
                            placeholder="Masukkan ID Login Anda"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @if($errors->has('id_login'))
                    <span class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first('id_login') }}
                    </span>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label required">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'error' : '' }}"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->has('password'))
                    <span class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ $errors->first('password') }}
                    </span>
                    @endif
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="remember-container">
                    <div class="checkbox-container" id="rememberMeContainer">
                        <div class="checkbox-input {{ old('remember') ? 'checked' : '' }}" id="rememberCheckbox"></div>
                        <span class="checkbox-label">Ingat Saya</span>
                        <input type="checkbox" id="remember" name="remember" class="hidden-checkbox" {{ old('remember') ? 'checked' : '' }}>
                    </div>

                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        <i class="fas fa-key"></i>
                        Lupa Password?
                    </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk ke Sistem
                </button>
            </form>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-bolt"></i>
                    <span>PT PLN (Persero) UPT Bekasi</span>
                </div>
                <div>
                    Listrik untuk Kehidupan yang Lebih Baik
                </div>
                <div>
                    &copy; {{ date('Y') }} - SI MAGER PLN UPT Bekasi
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========== PASSWORD TOGGLE FIX ==========
            const passwordToggle = document.getElementById('passwordToggle');
            const passwordInput = document.getElementById('password');

            if (passwordToggle && passwordInput) {
                // Initial state
                passwordToggle.addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent any default behavior

                    // Toggle password visibility
                    const currentType = passwordInput.getAttribute('type');
                    const newType = currentType === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', newType);

                    // Toggle icon
                    const icon = this.querySelector('i');
                    if (newType === 'text') {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }

                    // Keep focus on input for better UX
                    passwordInput.focus();
                });

                // Optional: Prevent form submission on button click
                passwordToggle.addEventListener('mousedown', function(e) {
                    e.preventDefault(); // Prevent button from stealing focus
                });
            }

            // ========== REMEMBER ME CHECKBOX ==========
            const rememberContainer = document.getElementById('rememberMeContainer');
            const rememberCheckbox = document.getElementById('rememberCheckbox');
            const rememberInput = document.getElementById('remember');

            if (rememberContainer && rememberCheckbox && rememberInput) {
                rememberContainer.addEventListener('click', function() {
                    rememberCheckbox.classList.toggle('checked');
                    rememberInput.checked = !rememberInput.checked;
                });
            }

            // ========== FORM VALIDATION ==========
            const loginForm = document.getElementById('loginForm');
            const loginBtn = document.getElementById('loginBtn');
            const idLoginInput = document.getElementById('id_login');

            if (loginForm && loginBtn && idLoginInput && passwordInput) {
                // Real-time validation
                idLoginInput.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('error');
                    }
                });

                passwordInput.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('error');
                    }
                });

                // Form submission
                loginForm.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Validate ID Login
                    if (!idLoginInput.value.trim()) {
                        idLoginInput.classList.add('error');
                        isValid = false;
                    }

                    // Validate Password
                    if (!passwordInput.value.trim()) {
                        passwordInput.classList.add('error');
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault();

                        // Focus first error
                        const firstError = loginForm.querySelector('.error');
                        if (firstError) {
                            firstError.focus();
                        }
                    } else {
                        // Show loading state
                        loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                        loginBtn.classList.add('btn-loading');
                        loginBtn.disabled = true;
                    }
                });
            }

            // ========== AUTO FOCUS ERROR FIELDS ==========
            const errorFields = document.querySelectorAll('.form-control.error');
            if (errorFields.length > 0) {
                errorFields[0].focus();
            }

            // ========== ENTER KEY SUBMIT ==========
            if (loginForm && loginBtn && idLoginInput && passwordInput) {
                loginForm.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !loginBtn.disabled) {
                        e.preventDefault(); // Prevent default form submission
                        if (idLoginInput.value.trim() && passwordInput.value.trim()) {
                            loginBtn.click();
                        }
                    }
                });
            }

            // ========== TOUCH DEVICE OPTIMIZATIONS ==========
            if ('ontouchstart' in window) {
                // Prevent zoom on input focus (iOS)
                const textInputs = document.querySelectorAll('input[type="text"], input[type="password"]');
                textInputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        this.style.fontSize = '16px';
                    });

                    input.addEventListener('blur', function() {
                        this.style.fontSize = '';
                    });
                });

                // Ensure touch targets are big enough
                const touchElements = document.querySelectorAll('.btn, .checkbox-container, .forgot-link, .password-toggle');
                touchElements.forEach(el => {
                    el.style.minHeight = '44px';
                    el.style.minWidth = '44px';
                });
            }

            // ========== SMOOTH FOCUS ANIMATION ==========
            document.querySelectorAll('.input-container').forEach(container => {
                const input = container.querySelector('.form-control');
                if (input) {
                    input.addEventListener('focus', function() {
                        container.style.transform = 'scale(1.02)';
                        container.style.transition = 'transform 0.2s ease';
                    });

                    input.addEventListener('blur', function() {
                        container.style.transform = 'scale(1)';
                    });
                }
            });
        });

        // ========== HANDLE BROWSER BACK/FORWARD ==========
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                // Page was restored from bfcache
                const loginBtn = document.getElementById('loginBtn');
                if (loginBtn) {
                    loginBtn.disabled = false;
                    loginBtn.classList.remove('btn-loading');
                    loginBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Masuk ke Sistem';
                }

                // Reset any stuck password toggle
                const passwordInput = document.getElementById('password');
                if (passwordInput && passwordInput.getAttribute('type') === 'text') {
                    passwordInput.setAttribute('type', 'password');
                    const icon = document.querySelector('#passwordToggle i');
                    if (icon) {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                }
            }
        });
    </script>
</body>
</html>
