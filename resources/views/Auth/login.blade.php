<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cofestvlst</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #09a2b6 0%, #0690a8 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
            background: #fff;
            padding: 35px 30px;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            animation: fadeIn .5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .title {
            text-align: center;
            margin-bottom: 25px;
        }

        .title h3 {
            font-weight: 700;
            color: #374151;
        }

        .title i {
            background: linear-gradient(135deg, #05a187, #058da5);
            color: white;
            padding: 12px;
            font-size: 28px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, #0074aa, #006f91);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 10px;
            font-weight: 600;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
        }

        .input-group-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }

        .form-control.icon-input {
            padding-left: 40px;
        }
    </style>
</head>

<body>
    <div class="login-box">

        <div class="title">
            <i class="fas fa-store"></i>
            <h3>Cofestvlst</h3>
            <p class="text-muted">Silakan login untuk melanjutkan</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" id="loginForm">
            @csrf

            <!-- Email -->
            <div class="mb-3 position-relative">
                <i class="fas fa-envelope input-group-icon"></i>
                <input type="email"
                       name="email"
                       class="form-control icon-input"
                       placeholder="Email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <!-- Password -->
            <div class="mb-3 position-relative">
                <i class="fas fa-lock input-group-icon"></i>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control icon-input"
                       placeholder="Password"
                       required>

                <button type="button" class="password-toggle" onclick="togglePassword()">
                    <i id="toggleIcon" class="fas fa-eye"></i>
                </button>
            </div>

            <!-- Button -->
            <button type="submit" class="btn-login" id="btnLogin">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
    </div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn = document.getElementById('btnLogin');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
        btn.disabled = true;
    });
</script>

</body>
</html>
