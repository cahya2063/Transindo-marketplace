<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Marketplace Katering</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 16px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: #222;
            background: #f4f5f7;
        }

        .container {
            max-width: 420px;
            margin: 48px auto;
            padding: 24px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        h2 {
            margin: 0 0 16px;
            font-size: 22px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 9px 10px;
            font-size: 15px;
            font-family: inherit;
            border: 1px solid #bbb;
            border-radius: 4px;
            background: #fff;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        button {
            width: 100%;
            margin-top: 8px;
            padding: 11px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            background: #2563eb;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .alert {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 4px;
        }

        .alert p {
            margin: 0;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fca5a5;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .footer-text {
            margin: 16px 0 0;
            text-align: center;
        }

        .footer-text a {
            color: #2563eb;
        }

        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .container {
                margin: 16px auto;
                padding: 16px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Login Marketplace Katering</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit">Login</button>
        </form>

        <p class="footer-text">
            Belum punya akun?
            <a href="{{ route('register') }}">Registrasi</a>
        </p>
    </div>

</body>
</html>