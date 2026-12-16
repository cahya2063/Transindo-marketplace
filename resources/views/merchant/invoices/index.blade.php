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
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .card {
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .empty {
            margin: 0;
            padding: 24px 0;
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

        .badge {
            display: inline-block;
            padding: 2px 10px;
            font-size: 13px;
            color: #1e40af;
            background: #dbeafe;
            border-radius: 999px;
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

        /* Mobile: tabel berubah jadi kartu per invoice */
        @media (max-width: 720px) {
            .navbar {
                padding: 10px 12px;
            }

            .container {
                margin: 16px auto;
            }

            .card {
                padding: 12px;
            }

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
                margin-bottom: 14px;
                padding: 8px 12px;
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
        <h1>Daftar Invoice</h1>

        <a href="{{ route('merchant.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </header>

    <main class="container">
        <div class="card">

            @if ($invoices->isEmpty())
                <p class="empty">Belum ada invoice.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Invoice</th>
                                <th>Nomor Pesanan</th>
                                <th>Customer</th>
                                <th>Tanggal Terbit</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($invoices as $item)
                                @php
                                    $invoice = $item->invoice;
                                @endphp

                                <tr>
                                    <td data-label="No">{{ $invoices->firstItem() + $loop->index }}</td>

                                    <td data-label="Nomor Invoice">{{ $invoice->invoice_number }}</td>

                                    <td data-label="Nomor Pesanan">{{ $item->order_number }}</td>

                                    <td data-label="Customer">{{ $item->customer->company_name }}</td>

                                    <td data-label="Tanggal Terbit">
                                        {{ $invoice->issued_at->format('d-m-Y') }}
                                    </td>

                                    <td data-label="Total">
                                        Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td data-label="Status">
                                        <span class="badge">{{ ucfirst($invoice->status) }}</span>
                                    </td>

                                    <td data-label="Aksi">
                                        <a href="{{ route('merchant.invoices.show', $item->id) }}" class="btn btn-primary">Detail Invoice</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-wrap">
                    {{ $invoices->links('pagination::default') }}
                </div>
            @endif

        </div>
    </main>

</body>
</html>