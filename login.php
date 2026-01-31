<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TennisInKuy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teko:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-orange: #fe6b00;
            --brand-dark: #212529;
            --brand-light: #f4f7fa;
        }

        /* RESPONSIVE BACKGROUND */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--brand-light);
            /* Grid Texture */
            background-image:
                linear-gradient(rgba(254, 107, 0, 0.04) 1.5px, transparent 1.5px),
                linear-gradient(90deg, rgba(254, 107, 0, 0.04) 1.5px, transparent 1.5px);
            background-size: 30px 30px;

            /* Menggunakan min-height agar bisa di-scroll jika layar kecil */
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            /* Mencegah scroll horizontal dari elemen dekoratif */
            padding: 20px 0;
        }

        /* Decorative Orbs */
        body::before,
        body::after {
            content: '';
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            pointer-events: none;
        }

        body::before {
            width: 40vw;
            height: 40vw;
            background: radial-gradient(circle, rgba(254, 107, 0, 0.08) 0%, transparent 70%);
            top: -10%;
            left: -10%;
        }

        body::after {
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.05) 0%, transparent 70%);
            bottom: -15%;
            right: -10%;
        }

        .font-teko {
            font-family: 'Teko', sans-serif;
        }

        /* CARD RESPONSIVE */
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            width: 100%;
            overflow: hidden;
            background: white;
            z-index: 10;
        }

        /* Sisi Orange (Brand) */
        .login-brand-side {
            background: linear-gradient(135deg, #fe6b00 0%, #ff8c00 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .login-brand-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.05) 0px, rgba(255, 255, 255, 0.05) 2px, transparent 2px, transparent 10px);
        }

        .brand-title {
            font-family: 'Teko', sans-serif;
            font-weight: 700;
            font-style: italic;
            font-size: clamp(2.5rem, 5vw, 3rem);
            /* Ukuran font dinamis */
            z-index: 2;
        }

        .brand-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            z-index: 2;
        }

        /* Sisi Form */
        .login-form-side {
            padding: 40px;
        }

        .login-header-title {
            font-family: 'Teko', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--brand-dark);
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
        }

        .form-control,
        .input-group-text {
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 0.25rem rgba(254, 107, 0, 0.1);
        }

        .input-group-text {
            background-color: #f9f9f9;
            border-right: none;
            color: #999;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .btn-orange {
            background: linear-gradient(to right, #fe6b00, #ff8c00);
            color: white;
            font-family: 'Teko', sans-serif;
            font-size: 1.4rem;
            font-weight: 600;
            padding: 10px;
            border-radius: 10px;
            width: 100%;
            border: none;
            transition: 0.3s;
            margin-top: 15px;
            box-shadow: 0 10px 20px rgba(254, 107, 0, 0.2);
        }

        .btn-orange:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(254, 107, 0, 0.3);
            color: white;
        }

        .link-text {
            color: var(--brand-orange);
            font-weight: 600;
            text-decoration: none;
        }

        .link-text:hover {
            text-decoration: underline;
        }

        /* --- MEDIA QUERIES UNTUK MOBILE --- */
        @media (max-width: 767.98px) {
            .login-brand-side {
                padding: 50px 20px;
            }

            .login-form-side {
                padding: 30px 20px;
            }

            .brand-title {
                font-size: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-9 col-lg-8 col-xl-7">

                <div class="card card-login">
                    <div class="row g-0">
                        <div class="col-md-5 login-brand-side">
                            <div class="position-relative z-2">
                                <i class="fa-solid fa-table-tennis-paddle-ball fa-3x mb-3"></i>
                                <h1 class="brand-title">TENNISINKUY</h1>
                                <p class="brand-subtitle">Platform Kursus Tenis Meja No. 1</p>
                            </div>
                        </div>

                        <div class="col-md-7 login-form-side">
                            <div class="mb-4">
                                <h3 class="login-header-title">LOGIN AREA</h3>
                                <p class="text-muted small">Selamat datang kembali, silakan masuk.</p>
                            </div>

                            <form action="proses_login.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label class="form-label">Username / Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" name="login" class="form-control" placeholder="Ketik di sini..." required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="Ketik di sini..." required>
                                        <span class="input-group-text" style="cursor:pointer;" onclick="togglePassword()">
                                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-orange">
                                    MASUK SEKARANG <i class="fa-solid fa-right-to-bracket ms-2"></i>
                                </button>
                            </form>

                            <div class="text-center mt-4 pt-3 border-top">
                                <p class="small text-muted mb-1">Belum bergabung?</p>
                                <a href="register.php" class="link-text font-teko fs-5">BUAT AKUN BARU</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const pass = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (pass.type === 'password') {
                pass.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pass.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>

</html>