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

        .alert {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 4px;
        }

        .alert p {
            margin: 0;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .alert-error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fca5a5;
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

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 9px 10px;
            font-size: 15px;
            font-family: inherit;
            border: 1px solid #bbb;
            border-radius: 4px;
            background: #fff;
        }

        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .muted {
            margin: 0;
            color: #666;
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

            .btn-submit {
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

        <a href="{{ route('merchant.orders.index') }}" class="btn btn-secondary">Kembali</a>
    </header>

    <main class="container">

        @if (session('success'))
            <div class="alert alert-success">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <section class="card">
            <h2>Informasi Pesanan</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Nomor Pesanan</dt>
                    <dd>{{ $order->order_number }}</dd>
                </div>

                <div class="info-row">
                    <dt>Customer</dt>
                    <dd>{{ $order->customer->company_name }}</dd>
                </div>

                <div class="info-row">
                    <dt>Tanggal Pengiriman</dt>
                    <dd>{{ $order->delivery_date->format('d-m-Y') }}</dd>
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
            <h2>Daftar Menu</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td data-label="Nama Menu">{{ $item->menu_name }}</td>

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
                Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </p>
        </section>

        <section class="card">
            <h2>Perbarui Status Pesanan</h2>

            @php
                $nextStatuses = [
                    'pending' => [
                        'confirmed' => 'Konfirmasi Pesanan',
                        'cancelled' => 'Tolak Pesanan',
                    ],
                    'confirmed' => [
                        'processing' => 'Mulai Proses Pesanan',
                        'cancelled' => 'Batalkan Pesanan',
                    ],
                    'processing' => [
                        'completed' => 'Selesaikan Pesanan',
                    ],
                ];

                $availableStatuses = $nextStatuses[$order->status] ?? [];
            @endphp

            @if (count($availableStatuses) > 0)
                <form
                    action="{{ route('merchant.orders.updateStatus', $order->id) }}"
                    method="POST"
                >
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="status">Pilih Status</label>

                        <select name="status" id="status" required>
                            @foreach ($availableStatuses as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-submit">
                        Perbarui Status
                    </button>
                </form>
            @else
                <p class="muted">Status pesanan sudah final dan tidak dapat diubah.</p>
            @endif
        </section>

    </main>

</body>
</html>