<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Marketplace Katering</title>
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
            max-width: 900px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .order-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .card {
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .order-card h3 {
            margin: 0 0 10px;
            font-size: 16px;
            word-break: break-word;
        }

        .order-card .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-top: 1px solid #f0f0f0;
        }

        .order-card .label {
            flex-shrink: 0;
            font-weight: bold;
            color: #555;
        }

        .order-card .value {
            text-align: right;
            word-break: break-word;
        }

        .badge {
            display: inline-block;
            padding: 2px 10px;
            font-size: 13px;
            font-weight: bold;
            color: #1e40af;
            background: #dbeafe;
            border-radius: 999px;
        }

        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .empty {
            text-align: center;
        }

        .empty p {
            margin: 0 0 14px;
            color: #666;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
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

        /* Pagination (markup bawaan Laravel: pagination::default) */
        .pagination-wrap {
            margin-top: 16px;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            min-width: 34px;
            padding: 6px 10px;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
            color: #333;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .pagination li a:hover {
            background: #f3f4f6;
        }

        .pagination li.active span {
            color: #fff;
            background: #2563eb;
            border-color: #2563eb;
        }

        .pagination li.disabled span {
            color: #aaa;
            background: #f5f5f5;
        }

        @media (max-width: 640px) {
            .order-list {
                grid-template-columns: 1fr;
            }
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

            .card-actions {
                flex-direction: column;
            }

            .card-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Riwayat Pesanan</h1>

        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </header>

    <main class="container">

        @if ($orders->isEmpty())
            <div class="card empty">
                <p>Anda belum memiliki pesanan.</p>
                <a href="{{ route('customer.marketplace.index') }}" class="btn btn-primary">
                    Jelajahi Katering
                </a>
            </div>
        @else
            <div class="order-list">

                @foreach ($orders as $order)
                    <article class="card order-card">

                        <h3>{{ $order->order_number }}</h3>

                        <div class="row">
                            <span class="label">Merchant</span>
                            <span class="value">{{ $order->merchant->company_name }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Tanggal Pengiriman</span>
                            <span class="value">
                                {{ \Carbon\Carbon::parse($order->delivery_date)->format('d-m-Y') }}
                            </span>
                        </div>

                        <div class="row">
                            <span class="label">Total</span>
                            <span class="value">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="row">
                            <span class="label">Status Pesanan</span>
                            <span class="value">
                                <span class="badge">{{ ucfirst($order->status) }}</span>
                            </span>
                        </div>

                        <div class="card-actions">
                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-primary">
                                Lihat Detail
                            </a>

                            @if ($order->invoice)
                                <a href="{{ route('customer.invoices.show', $order->id) }}" class="btn btn-secondary">
                                    Lihat Invoice
                                </a>
                            @endif
                        </div>

                    </article>
                @endforeach

            </div>

            <div class="pagination-wrap">
                {{ $orders->links('pagination::default') }}
            </div>
        @endif

    </main>

</body>
</html>