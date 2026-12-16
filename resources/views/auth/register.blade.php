<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Marketplace Katering</title>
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
            max-width: 520px;
            margin: 24px auto;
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

        h3 {
            margin: 24px 0 12px;
            padding-bottom: 6px;
            font-size: 16px;
            border-bottom: 1px solid #e5e5e5;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 9px 10px;
            font-size: 15px;
            font-family: inherit;
            border: 1px solid #bbb;
            border-radius: 4px;
            background: #fff;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .row {
            display: flex;
            gap: 12px;
        }

        .row .form-group {
            flex: 1;
            min-width: 0;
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
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 4px;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .footer-text {
            margin: 16px 0 0;
            text-align: center;
        }

        .footer-text a {
            color: #2563eb;
        }

        /* Mobile: password & konfirmasi jadi satu kolom */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .container {
                margin: 8px auto;
                padding: 16px;
            }

            .row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Registrasi Marketplace Katering</h2>

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <h3>Informasi Akun</h3>

            <div class="form-group">
                <label for="name">Nama Pengguna</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <div class="form-group">
                <label for="role">Daftar Sebagai</label>
                <select name="role" id="role" required>
                    <option value="">Pilih Role</option>
                    <option value="merchant" {{ old('role') == 'merchant' ? 'selected' : '' }}>
                        Merchant (Katering)
                    </option>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Customer (Kantor)
                    </option>
                </select>
            </div>

            <h3>Informasi Perusahaan</h3>

            <div class="form-group">
                <label for="company_name">Nama Perusahaan</label>
                <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
            </div>

            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" required>{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    inputmode="numeric"
                    pattern="[0-9]+"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    required
                >
            </div>

            <div class="form-group" id="merchant-description">
                <label for="description">Deskripsi Katering</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <p class="footer-text">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </div>

    <script>
        // Tampilkan "Deskripsi Katering" hanya jika role = merchant
        const roleSelect = document.getElementById('role');
        const merchantDesc = document.getElementById('merchant-description');

        function toggleMerchantDesc() {
            merchantDesc.style.display = roleSelect.value === 'merchant' ? 'block' : 'none';
        }

        roleSelect.addEventListener('change', toggleMerchantDesc);
        toggleMerchantDesc();
    </script>

</body>
</html>