<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Marketplace Katering</title>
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
            max-width: 800px;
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

        .invoice-number {
            margin: 0 0 4px;
            font-size: 20px;
            word-break: break-word;
        }

        .invoice-date {
            margin: 0;
            color: #555;
        }

        .party p {
            margin: 0 0 2px;
            word-break: break-word;
        }

        .party p:first-child {
            font-weight: bold;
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

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #e5e5e5;
        }

        th {
            font-size: 14px;
            color: #555;
            background: #fafafa;
            white-space: nowrap;
        }

        .summary {
            margin-top: 16px;
            text-align: right;
        }

        .summary .total {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: bold;
        }

        .summary .status {
            margin: 0;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
        }

        @media (max-width: 640px) {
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

            .actions {
                flex-direction: column;
            }

            .actions .btn {
                width: 100%;
            }

            /* Tabel item: jadi kartu per menu */
            table,
            tbody,
            tr,
            td {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 12px;
                padding: 6px 12px;
                border: 1px solid #ddd;
                border-radius: 6px;
            }

            td {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                padding: 8px 0;
                text-align: right;
                border-bottom: 1px solid #f0f0f0;
            }

            td:last-child {
                border-bottom: none;
            }

            td::before {
                content: attr(data-label);
                flex-shrink: 0;
                font-weight: bold;
                color: #555;
                text-align: left;
            }
        }

        /* Saat dicetak: sembunyikan navbar & tombol, hilangkan latar abu-abu */
        @media print {
            body {
                background: #fff;
            }

            .navbar,
            .actions {
                display: none;
            }

            .container {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .card {
                border: none;
                padding: 0 0 12px;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Invoice</h1>

        <a href="{{ route('customer.invoices.index') }}" class="btn btn-secondary">Kembali</a>
    </header>

    <main class="container">

        <section class="card">
            <h2>Informasi Invoice</h2>

            <p class="invoice-number">{{ $order->invoice->invoice_number }}</p>

            <p class="invoice-date">
                Tanggal Invoice: {{ $order->invoice->issued_at->format('d-m-Y') }}
            </p>
        </section>

        <section class="card party">
            <h2>Informasi Merchant</h2>

            <p>{{ $order->merchant->company_name }}</p>
            <p>{{ $order->merchant->address }}</p>
            <p>{{ $order->merchant->phone }}</p>
        </section>

        <section class="card party">
            <h2>Informasi Customer</h2>

            <p>{{ auth()->user()->customer->company_name }}</p>
            <p>{{ auth()->user()->customer->address }}</p>
        </section>

        <section class="card">
            <h2>Detail Pesanan</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nomor Pesanan</dt>
                    <dd>{{ $order->order_number }}</dd>
                </div>

                <div class="info-row">
                    <dt>Tanggal Pengiriman</dt>
                    <dd>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d-m-Y') }}</dd>
                </div>
            </dl>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td data-label="Menu">{{ $item->menu_name }}</td>

                                <td data-label="Harga">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td data-label="Jumlah">{{ $item->quantity }}</td>

                                <td data-label="Subtotal">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="summary">
                <p class="total">
                    Total: Rp {{ number_format($order->invoice->total_amount, 0, ',', '.') }}
                </p>

                <p class="status">
                    Status Pembayaran:
                    <span class="badge">{{ ucfirst($order->invoice->status) }}</span>
                </p>
            </div>
        </section>

        <div class="actions">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                Cetak Invoice
            </button>

            <a href="{{ route('customer.invoices.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </main>

</body>
</html>