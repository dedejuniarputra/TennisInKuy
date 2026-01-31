<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | TennisInKuy</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Teko:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-orange: #fe6b00;
            --brand-dark: #212529;
            --brand-light: #f8fbff;
        }

        /* --- RESPONSIVE BACKGROUND --- */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--brand-light);
            /* Tekstur Grid Tactical */
            background-image:
                linear-gradient(rgba(254, 107, 0, 0.04) 1.5px, transparent 1.5px),
                linear-gradient(90deg, rgba(254, 107, 0, 0.04) 1.5px, transparent 1.5px);
            background-size: 35px 35px;

            /* Menggunakan min-height agar bisa di-scroll pada layar kecil */
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            /* Mencegah scroll horizontal */
            padding: 20px 0;
        }

        /* Dekorasi Orbs */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            z-index: -1;
            pointer-events: none;
        }

        body::before {
            width: 40vw;
            height: 40vw;
            background: radial-gradient(circle, rgba(254, 107, 0, 0.1) 0%, transparent 70%);
            top: -10%;
            left: -10%;
        }

        body::after {
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.06) 0%, transparent 70%);
            bottom: -15%;
            right: -10%;
        }

        .font-teko {
            font-family: 'Teko', sans-serif;
        }

        /* --- CARD STYLE RESPONSIVE --- */
        .card-auth {
            border: none;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
            width: 100%;
            overflow: hidden;
            background: white;
            z-index: 10;
            /* Height otomatis di mobile, 90vh di desktop */
            height: auto;
        }

        @media (min-width: 768px) {
            .card-auth {
                height: 90vh;
            }
        }

        .auth-brand-side {
            background: linear-gradient(135deg, #fe6b00 0%, #ff8c00 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            position: relative;
            padding: 40px 20px;
        }

        .auth-brand-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: repeating-linear-gradient(45deg, rgba(255, 255, 255, .05) 0px, rgba(255, 255, 255, .05) 2px, transparent 2px, transparent 10px);
            opacity: .5;
        }

        .brand-title {
            font-family: 'Teko', sans-serif;
            font-weight: 700;
            font-style: italic;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            /* Font dinamis */
            position: relative;
            z-index: 2;
        }

        .brand-subtitle {
            font-size: .95rem;
            opacity: .9;
            position: relative;
            z-index: 2;
        }

        .auth-form-side {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .form-header {
            padding: 35px 40px 10px;
        }

        .auth-header-title {
            font-family: 'Teko', sans-serif;
            font-size: 2.2rem;
            font-weight: 700;
        }

        .form-scrollable {
            padding: 10px 40px 35px;
            overflow-y: auto;
            flex-grow: 1;
        }

        /* Custom scrollbar untuk form desktop */
        .form-scrollable::-webkit-scrollbar {
            width: 5px;
        }

        .form-scrollable::-webkit-scrollbar-thumb {
            background: #eee;
            border-radius: 10px;
        }

        .form-label {
            font-size: .85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
            color: #555;
        }

        .form-control,
        .input-group-text {
            padding: 12px 15px;
            font-size: .95rem;
            border-radius: 10px;
        }

        .form-control:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 .25rem rgba(254, 107, 0, .1);
        }

        .input-group-text {
            background: #f9f9f9;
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
            padding: 10px;
            border-radius: 10px;
            border: none;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(254, 107, 0, 0.2);
        }

        .btn-orange:hover {
            transform: translateY(-2px);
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

        /* Media Query Mobile */
        @media (max-width: 767.98px) {
            .form-header {
                padding: 30px 25px 10px;
            }

            .form-scrollable {
                padding: 10px 25px 30px;
            }

            .brand-title {
                font-size: 2.8rem;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-11 col-lg-10 col-xl-8">

                <div class="card card-auth">
                    <div class="row g-0 h-100">

                        <div class="col-md-5 auth-brand-side">
                            <div class="text-center">
                                <i class="fa-solid fa-user-plus fa-3x d-block mb-3"></i>
                                <h1 class="brand-title">JOIN US!</h1>
                                <p class="brand-subtitle">Bergabung dengan Komunitas<br>Tenis Meja Terbaik</p>
                            </div>
                        </div>

                        <div class="col-md-7 auth-form-side">

                            <div class="form-header">
                                <h3 class="auth-header-title">REGISTER</h3>
                                <p class="text-muted small mb-0">Lengkapi data untuk membuat akun baru</p>
                            </div>

                            <div class="form-scrollable">
                                <form action="proses_register.php" method="POST" class="needs-validation" novalidate>

                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap..." required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                            <input type="text" name="username" class="form-control" placeholder="Username unik..." required>
                                        </div>
                                        <div class="form-text">Gunakan 1 kata saja tanpa spasi.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                            <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                            <input type="password" name="password" id="password" class="form-control" placeholder="Password rahasia..." required>
                                            <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                                            </span>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-orange">
                                        DAFTAR SEKARANG <i class="fa-solid fa-arrow-right ms-2"></i>
                                    </button>
                                </form>

                                <div class="text-center mt-4 pt-3 border-top">
                                    <p class="small text-muted mb-1">Sudah punya akun?</p>
                                    <a href="login.php" class="link-text font-teko fs-5">LOGIN DISINI</a>
                                </div>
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
    </script>

    <script>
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