<?php
// landing_page.php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JSLab | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #FDFBF0;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 18px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .nav-pills .nav-link {
            color: #465940;
            font-weight: 600;
        }

        .nav-pills .nav-link.active {
            background-color: #465940;
            color: #FDFBF0;
        }

        .btn-primary {
            background-color: #465940;
            border: none;
        }

        .btn-primary:hover {
            background-color: #3b4c36;
        }

        .form-control:focus {
            border-color: #465940;
            box-shadow: 0 0 0 0.2rem rgba(70, 89, 64, 0.25);
        }

        .brand-title {
            color: #465940;
            font-weight: 800;
        }

        .tagline {
            color: #6b7b63;
            font-size: 0.95rem;
        }

        /* JSLab Logo */
        .jslab-logo svg {
            display: block;
            margin: 0 auto 10px;
        }
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5 col-lg-4">

        <div class="text-center mb-4">

            <!-- JSLab SVG Logo -->
            <div class="jslab-logo">
                <svg width="80" height="80" viewBox="0 0 100 100" aria-label="JSLab Logo">
                    <rect x="5" y="5" rx="20" ry="20" width="90" height="90" fill="#465940"/>

                    <path d="M45 20
                             v20
                             l-18 35
                             a5 5 0 0 0 5 7
                             h36
                             a5 5 0 0 0 5-7
                             l-18-35
                             v-20"
                          fill="#FDFBF0"/>

                    <path d="M32 60
                             h36
                             l-6 14
                             h-24z"
                          fill="#9DB39A"/>

                    <circle cx="45" cy="55" r="2" fill="#465940"/>
                    <circle cx="55" cy="52" r="2.5" fill="#465940"/>
                </svg>
            </div>

            <h2 class="brand-title">JSLab</h2>
            <p class="tagline">Gamified JavaScript Learning Platform</p>
        </div>

        <div class="card p-4">

            <!-- Tabs -->
            <ul class="nav nav-pills nav-justified mb-3" id="authTabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#login">Login</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#signup">Sign Up</button>
                </li>
            </ul>

            <div class="tab-content">

                <!-- LOGIN -->
                <div class="tab-pane fade show active" id="login">
                    <form method="post" action="login_process.php">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">
                            Login
                        </button>
                    </form>
                </div>

                <!-- SIGN UP -->
                <div class="tab-pane fade" id="signup">
                    <form method="post" action="signup_process.php">
                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">
                            Create Account
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <p class="text-center mt-3 text-muted" style="font-size: 0.85rem;">
            © <?php echo date("Y"); ?> JSLab. All rights reserved.
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
