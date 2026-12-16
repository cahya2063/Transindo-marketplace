<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Marketplace Katering</title>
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

        .total {
            margin: 16px 0 0;
            font-size: 17px;
            font-weight: bold;
            text-align: right;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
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
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Detail Pesanan</h1>

        <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">Kembali ke Riwayat Pesanan</a>
    </header>

    <main class="container">

        <section class="card">
            <h2>Informasi Pesanan</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nomor Pesanan</dt>
                    <dd>{{ $order->order_number }}</dd>
                </div>

                <div class="info-row">
                    <dt>Merchant</dt>
                    <dd>{{ $order->merchant->company_name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Tanggal Pengiriman</dt>
                    <dd>{{ \Carbon\Carbon::parse($order->delivery_date)->format('d-m-Y') }}</dd>
                </div>

                <div class="info-row">
                    <dt>Alamat Pengiriman</dt>
                    <dd>{{ $order->delivery_address }}</dd>
                </div>

                <div class="info-row">
                    <dt>Catatan</dt>
                    <dd>{{ $order->notes ?? '-' }}</dd>
                </div>

                <div class="info-row">
                    <dt>Status</dt>
                    <dd><span class="badge">{{ ucfirst($order->status) }}</span></dd>
                </div>
            </dl>
        </section>

        <section class="card">
            <h2>Item Pesanan</h2>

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

            <p class="total">
                Total Pesanan: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </p>
        </section>

        <div class="actions">
            @if ($order->invoice)
                <a href="{{ route('customer.invoices.show', $order->id) }}" class="btn btn-primary">
                    Lihat Invoice
                </a>
            @endif

            <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">
                Kembali ke Riwayat Pesanan
            </a>
        </div>

    </main>

</body>
</html>