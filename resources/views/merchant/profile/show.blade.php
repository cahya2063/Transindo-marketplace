<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Merchant - Marketplace Katering</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 1.5;
            color: #222;
            background: #f4f5f7;
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 20px;
            background: #fff;
            border-bottom: 1px solid #ddd;
        }

        .navbar h1 {
            margin: 0;
            font-size: 18px;
        }

        .container {
            max-width: 720px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .card {
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .card h2 {
            margin: 0 0 16px;
            font-size: 20px;
        }

        .alert-success {
            margin-bottom: 16px;
            padding: 10px 14px;
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
            border-radius: 4px;
        }

        .alert-success p {
            margin: 0;
        }

        .info {
            margin: 0;
        }

        .info-row {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-top: 1px solid #eee;
        }

        .info-row dt {
            width: 160px;
            flex-shrink: 0;
            font-weight: bold;
            color: #555;
        }

        .info-row dd {
            margin: 0;
            word-break: break-word;
            white-space: pre-line;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-primary {
            color: #fff;
            background: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            color: #333;
            background: #fff;
            border: 1px solid #bbb;
        }

        .btn-secondary:hover {
            background: #f3f4f6;
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 10px 12px;
            }

            .container {
                margin: 16px auto;
            }

            .info-row {
                flex-direction: column;
                gap: 0;
            }

            .info-row dt {
                width: auto;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Profil Merchant</h1>
    </header>

    <main class="container">
        <div class="card">
            <h2>Informasi Perusahaan</h2>

            @if (session('success'))
                <div class="alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <dl class="info">
                <div class="info-row">
                    <dt>Nama Perusahaan</dt>
                    <dd>{{ $merchant->company_name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Alamat</dt>
                    <dd>{{ $merchant->address }}</dd>
                </div>

                <div class="info-row">
                    <dt>Nomor Telepon</dt>
                    <dd>{{ $merchant->phone }}</dd>
                </div>

                <div class="info-row">
                    <dt>Deskripsi</dt>
                    <dd>{{ $merchant->description ?? '-' }}</dd>
                </div>
            </dl>

            <div class="actions">
                <a href="{{ route('merchant.profile.edit') }}" class="btn btn-primary">Edit Profil</a>
                <a href="{{ route('merchant.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    </main>

</body>
</html>