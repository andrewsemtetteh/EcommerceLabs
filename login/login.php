<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Taste of Africa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../css/main.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            min-height: 100vh;
        }

        .login-container {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        .modern-login-card {
            border: 1px solid var(--accent-color);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: none;
            background-color: #ffffff;
            transition: all 0.3s ease;
        }

        .modern-login-card:hover {
            box-shadow: none;
            transform: translateY(-2px);
        }

        .modern-login-header {
            background-color: var(--accent-color);
            color: #ffffff;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
        }

        .modern-login-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        }

        .modern-login-header h3 {
            color: #ffffff;
            margin: 0;
            font-weight: 700;
            font-size: 1.75rem;
            letter-spacing: -0.5px;
        }

        .modern-login-header p {
            color: rgba(255, 255, 255, 0.95);
            margin-top: 0.75rem;
            font-size: 0.95rem;
        }

        .modern-login-body {
            padding: 2.5rem;
            background-color: #ffffff;
        }

        .modern-form-group {
            margin-bottom: 1.75rem;
        }

        .modern-form-label {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        .modern-form-input {
            width: 100%;
            padding: 0.6rem 1rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            transition: all 0.3s ease;
            background-color: #ffffff;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .modern-form-input::placeholder {
            color: var(--text-light);
            opacity: 0.6;
        }

        .modern-form-input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(0, 77, 0, 0.08);
            transform: translateY(-1px);
        }

        .modern-submit-btn {
            width: 100%;
            padding: 0.7rem;
            background-color: var(--accent-color);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .modern-submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .modern-submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .modern-submit-btn:hover {
            background-color: var(--primary-color);
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 77, 0, 0.35);
        }

        .modern-submit-btn:active {
            transform: translateY(-1px);
        }

        .modern-footer-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f0f0f0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .modern-footer-link a {
            color: var(--accent-color);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .modern-footer-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent-color);
            transition: width 0.3s ease;
        }

        .modern-footer-link a:hover {
            color: var(--primary-color);
        }

        .modern-footer-link a:hover::after {
            width: 100%;
        }

        .loading {
            display: none;
        }

        .loading.show {
            display: inline-block;
        }
    </style>
</head>

<body>
<?php include '../includes/header.php'; ?>
    <div class="container login-container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="modern-login-card">
                    <div class="modern-login-header">
                        <h3>Welcome Back</h3>
                        <p class="mb-0" style="opacity: 0.9; margin-top: 0.5rem;">Sign in to your account</p>
                    </div>
                    <div class="modern-login-body">
                        <form method="POST" action="" id="login-form">
                            <div class="modern-form-group">
                                <label for="email" class="modern-form-label">Email Address</label>
                                <input type="email" class="modern-form-input" id="email" name="email" required placeholder="Enter your email">
                            </div>
                            <div class="modern-form-group">
                                <label for="password" class="modern-form-label">Password</label>
                                <input type="password" class="modern-form-input" id="password" name="password" required placeholder="Enter your password">
                            </div>
                            <button type="submit" class="modern-submit-btn" id="login-btn">
                                <span class="loading" id="loading">
                                    <i class="fa fa-spinner fa-spin"></i> Logging in...
                                </span>
                                <span id="login-text">Sign In</span>
                            </button>
                        </form>
                        <div class="modern-footer-link">
                            Don't have an account? <a href="register.php">Create one here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../js/login.js"></script>
</body>

</html>
