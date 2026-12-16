<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan - Marketplace Katering</title>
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
            flex-wrap: wrap;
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
            margin-bottom: 16px;
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .card h2 {
            margin: 0 0 16px;
            font-size: 18px;
        }

        .alert-error {
            margin-bottom: 16px;
            padding: 10px 14px;
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 4px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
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

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        input,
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
        textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 20px 0 0;
            padding-top: 14px;
            font-size: 17px;
            font-weight: bold;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: bold;
            font-family: inherit;
            text-align: center;
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-primary {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            color: #333;
            background: #fff;
            border-color: #bbb;
        }

        .btn-secondary:hover {
            background: #f3f4f6;
        }

        .btn-submit {
            width: 100%;
            margin-top: 16px;
            padding: 11px;
            font-size: 16px;
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 10px 12px;
            }

            .container {
                margin: 16px auto;
            }

            .card {
                padding: 14px;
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
        <h1>Checkout Pesanan</h1>

        <a href="{{ route('customer.marketplace.show', $merchant->id) }}" class="btn btn-secondary">Kembali ke Merchant</a>
    </header>

    <main class="container">

        <section class="card">
            <h2>Informasi Merchant</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nama</dt>
                    <dd>{{ $merchant->company_name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Alamat</dt>
                    <dd>{{ $merchant->address }}</dd>
                </div>
            </dl>
        </section>

        <section class="card">
            <h2>Menu yang Dipesan</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nama Menu</dt>
                    <dd>{{ $menu->name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Harga Satuan</dt>
                    <dd>Rp {{ number_format($menu->price, 0, ',', '.') }}</dd>
                </div>

                <div class="info-row">
                    <dt>Jumlah</dt>
                    <dd>{{ $quantity }}</dd>
                </div>

                <div class="info-row">
                    <dt>Subtotal</dt>
                    <dd>Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </section>

        <section class="card">
            <h2>Informasi Pengiriman</h2>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('customer.checkout.store', $merchant->id) }}"
                method="POST"
            >
                @csrf

                <input
                    type="hidden"
                    name="menu_id"
                    value="{{ $menu->id }}"
                >

                <div class="form-group">
                    <label for="quantity">Jumlah Pesanan</label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', $quantity) }}"
                        min="1"
                        max="100"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="delivery_date">Tanggal Pengiriman</label>
                    <input
                        type="date"
                        id="delivery_date"
                        name="delivery_date"
                        value="{{ old('delivery_date') }}"
                        min="{{ date('Y-m-d') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="delivery_address">Alamat Pengiriman</label>
                    <textarea
                        id="delivery_address"
                        name="delivery_address"
                        required
                    >{{ old('delivery_address', auth()->user()->customer->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="notes">Catatan Tambahan</label>
                    <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
                </div>

                <p class="total">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </p>

                <button type="submit" class="btn btn-primary btn-submit">
                    Buat Pesanan
                </button>

            </form>
        </section>

    </main>

</body>
</html>