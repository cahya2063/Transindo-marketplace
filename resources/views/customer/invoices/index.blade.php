<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Invoice - Marketplace Katering</title>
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

        .invoice-list {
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

        .invoice-card h3 {
            margin: 0 0 10px;
            font-size: 16px;
            word-break: break-word;
        }

        .invoice-card .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-top: 1px solid #f0f0f0;
        }

        .invoice-card .label {
            flex-shrink: 0;
            font-weight: bold;
            color: #555;
        }

        .invoice-card .value {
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
            margin-top: 14px;
        }

        .empty {
            margin: 0;
            padding: 8px 0;
            text-align: center;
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
            .invoice-list {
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

            .card-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Daftar Invoice</h1>

        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </header>

    <main class="container">

        @if ($orders->isEmpty())
            <div class="card">
                <p class="empty">Belum ada invoice yang tersedia.</p>
            </div>
        @else
            <div class="invoice-list">

                @foreach ($orders as $order)
                    <article class="card invoice-card">

                        <h3>{{ $order->invoice->invoice_number }}</h3>

                        <div class="row">
                            <span class="label">Nomor Pesanan</span>
                            <span class="value">{{ $order->order_number }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Merchant</span>
                            <span class="value">{{ $order->merchant->company_name }}</span>
                        </div>

                        <div class="row">
                            <span class="label">Total Invoice</span>
                            <span class="value">
                                Rp {{ number_format($order->invoice->total_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="row">
                            <span class="label">Status Invoice</span>
                            <span class="value">
                                <span class="badge">{{ ucfirst($order->invoice->status) }}</span>
                            </span>
                        </div>

                        <div class="card-actions">
                            <a href="{{ route('customer.invoices.show', $order->id) }}" class="btn btn-primary">
                                Lihat Invoice
                            </a>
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