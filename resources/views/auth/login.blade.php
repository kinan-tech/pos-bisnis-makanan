<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS Makanan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f0f2f5;
        }
        .login-box {
            width: 350px;
            background: #ffffff;
            border: 1px solid #cccccc;
            border-radius: 4px;
            padding: 25px;
        }
        .login-title {
            text-align: center;
            margin-bottom: 20px;
        }
        .demo-buttons {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eeeeee;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-title">
                <h3 style="color: #0066cc; margin-bottom: 5px;">POS Makanan</h3>
                <small style="color: #666666;">Silakan masuk ke sistem</small>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email:</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="user@pos.com" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">Password:</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: normal; cursor: pointer;">
                        <input type="checkbox" name="remember" id="remember"> Ingat Saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100" style="padding: 9px;">
                    Masuk
                </button>
            </form>

            <!-- <div class="demo-buttons">
                <small style="color: #888888; display: block; margin-bottom: 8px;">Pilih Akun Demo:</small>
                <div style="display: flex; gap: 8px;">
                    <button type="button" class="btn btn-outline-primary btn-sm" style="flex: 1;" onclick="quickFill('admin@pos.com', 'password')">
                        Admin
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" style="flex: 1;" onclick="quickFill('kasir@pos.com', 'password')">
                        Kasir
                    </button>
                </div>
            </div> -->
        </div>
    </div>

    <script>
        function quickFill(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
