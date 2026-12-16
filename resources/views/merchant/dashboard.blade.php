<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Merchant - Marketplace Katering</title>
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
            width: 140px;
            flex-shrink: 0;
            font-weight: bold;
            color: #555;
        }

        .info-row dd {
            margin: 0;
            word-break: break-word;
        }

        .badge {
            display: inline-block;
            padding: 2px 10px;
            font-size: 13px;
            color: #1e40af;
            background: #dbeafe;
            border-radius: 999px;
            text-transform: capitalize;
        }

        .btn-logout {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background: #dc2626;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-profile {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background: #0072f5;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn-menu {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background: #2df500;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn-orders {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background: #f5ed00;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn-invoices {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: bold;
            color: #fff;
            background: #f50000;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #b91c1c;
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
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Dashboard Merchant</h1>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </header>
    

    <main class="container">
        <div class="card">
            <h2>Selamat datang, {{ auth()->user()->name }}</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nama Katering</dt>
                    <dd>{{ auth()->user()->merchant->company_name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Role</dt>
                    <dd><span class="badge">{{ auth()->user()->role }}</span></dd>
                </div>
                <a href="{{ route('merchant.profile.show') }}" class="btn-profile">
                    Profile
                </a>
                
                <a href="{{ route('merchant.menus.index') }}" class="btn-menu">
                    Menus
                </a>
                <a href="{{ route('merchant.orders.index') }}" class="btn-orders">
                    Kelola Pesanan
                </a>
                <a href="{{ route('merchant.invoices.index') }}" class="btn-invoices">
                    Kelola Invoice
                </a>
            </dl>
        </div>
    </main>

</body>
</html>