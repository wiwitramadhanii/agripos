
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Agripos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        }

        /* LEFT PANEL */
        .login-banner {
            background: linear-gradient(145deg, #14532d, #166534);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand i {
            margin-right: 10px;
            color: #a3e635;
        }

        .banner-content h1 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.3;
        }

        .banner-content p {
            color: #d1fae5;
            line-height: 1.8;
            margin-top: 15px;
        }

        .banner-icon {
            font-size: 100px;
            color: rgba(255,255,255,0.12);
            text-align: center;
        }

        .banner-footer {
            color: #bbf7d0;
            font-size: 13px;
        }

        /* RIGHT PANEL */
        .login-form {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            font-size: 27px;
            font-weight: 700;
            color: #1f2937;
        }

        .login-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 8px;
            margin-bottom: 28px;
        }

        /* ROLE */
        .role-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 25px;
        }

        .role-option {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px 5px;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
            color: #6b7280;
        }

        .role-option input {
            display: none;
        }

        .role-option i {
            display: block;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .role-option span {
            font-size: 13px;
            font-weight: 600;
        }

        .role-option.active {
            border: 1.5px solid #198754;
            background: #f0fdf4;
            color: #198754;
        }

        /* INPUT */
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group-text {
            background: #f9fafb;
            border-right: none;
            color: #6b7280;
        }

        .form-control {
            padding: 12px;
            border-left: none;
            font-size: 14px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #198754;
            color: white;
            font-weight: 600;
            margin-top: 5px;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #146c43;
        }

        .login-footer {
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 30px;
        }

        @media(max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-banner {
                display: none;
            }

            .login-form {
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- LEFT BANNER -->
    <div class="login-banner">

        <div class="brand">
            <i class="fas fa-leaf"></i> AGRIPOS
        </div>

        <div class="banner-content">
            {{-- <h1>Kelola Bisnis Pertanian Lebih Mudah.</h1>

            <p>
                Sistem informasi manajemen penjualan,
                persediaan, dan operasional cabang
                dalam satu platform.
            </p> --}}

            <div class="banner-icon">
                <i class="fas fa-store"></i>
            </div>
        </div>

        <div class="banner-footer">
            &copy; {{ date('Y') }} Agripos. All rights reserved.
        </div>

    </div>


    <!-- RIGHT LOGIN FORM -->
    <div class="login-form">

        <h2 class="login-title">Selamat Datang!</h2>

        <p class="login-subtitle">
            Silakan masuk ke akun Agripos Anda.
        </p>

        <form action="{{ route('login.process') }}" method="POST">

            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <label class="form-label mb-2">
                Masuk Sebagai
            </label>

            <div class="role-options">

                <label class="role-option active" data-role="owner">
                    <input type="radio" name="role" value="owner" checked>
                    <i class="fas fa-crown"></i>
                    <span>Owner</span>
                </label>

                <label class="role-option" data-role="admin">
                    <input type="radio" name="role" value="admin">
                    <i class="fas fa-user-tie"></i>
                    <span>Admin</span>
                </label>

                <label class="role-option" data-role="kasir">
                    <input type="radio" name="role" value="kasir">
                    <i class="fas fa-cash-register"></i>
                    <span>Kasir</span>
                </label>

            </div>


            <!-- OWNER USERNAME -->
            <div id="owner-field">

                <label class="form-label">Username</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Masukkan username">
                </div>

            </div>


            <!-- EMPLOYEE ID -->
            <div id="employee-field" style="display:none;">

                <label class="form-label">ID Karyawan</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-id-card"></i>
                    </span>

                    <input type="text"
                           name="employee_id"
                           class="form-control"
                           placeholder="Masukkan ID karyawan">
                </div>

            </div>


            <!-- PASSWORD -->
            <label class="form-label">Password</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>

                <button type="button"
                        class="input-group-text"
                        onclick="togglePassword()">
                    <i class="fas fa-eye" id="eye-icon"></i>
                </button>
            </div>


            <button type="submit" class="login-button">
                <i class="fas fa-sign-in-alt me-2"></i>
                Masuk ke Dashboard
            </button>

        </form>

        <div class="login-footer">
            Agripos Management System
        </div>

    </div>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

// Elemen role
const roleOptions = document.querySelectorAll('.role-option');

const ownerField = document.getElementById('owner-field');
const employeeField = document.getElementById('employee-field');

const usernameInput = document.querySelector('[name="username"]');
const employeeInput = document.querySelector('[name="employee_id"]');

// Fungsi mengubah tampilan berdasarkan role
function updateRole(role) {

    // Update tampilan role aktif
    roleOptions.forEach(option => {
        const isActive = option.dataset.role === role;

        option.classList.toggle('active', isActive);

        const radio = option.querySelector('input[type="radio"]');
        radio.checked = isActive;
    });

    if (role === 'owner') {

        // Tampilkan username
        ownerField.style.display = 'block';
        employeeField.style.display = 'none';

        usernameInput.disabled = false;
        usernameInput.required = true;

        employeeInput.disabled = true;
        employeeInput.required = false;
        employeeInput.value = '';

    } else {

        // Tampilkan ID karyawan
        ownerField.style.display = 'none';
        employeeField.style.display = 'block';

        usernameInput.disabled = true;
        usernameInput.required = false;
        usernameInput.value = '';

        employeeInput.disabled = false;
        employeeInput.required = true;
    }
}

// Event listener pemilihan role
roleOptions.forEach(option => {

    option.addEventListener('click', function () {

        updateRole(this.dataset.role);

    });

});

// Inisialisasi role saat halaman dibuka
const selectedRole = document.querySelector(
    'input[name="role"]:checked'
);

if (selectedRole) {
    updateRole(selectedRole.value);
}

// Toggle password
window.togglePassword = function () {

    const password = document.getElementById('password');
    const icon = document.getElementById('eye-icon');

    if (password.type === 'password') {

        password.type = 'text';

        icon.classList.replace(
            'fa-eye',
            'fa-eye-slash'
        );

    } else {

        password.type = 'password';

        icon.classList.replace(
            'fa-eye-slash',
            'fa-eye'
        );

    }
};

});

</script>

</body>
</html>
