<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Marketplace Katering</title>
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

        .nav-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .container {
            max-width: 1000px;
            margin: 24px auto;
            padding: 0 16px;
        }

        .card {
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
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

        .btn-danger {
            color: #fff;
            background: #dc2626;
            border-color: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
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
        }

        .photo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .no-photo {
            color: #888;
            font-size: 13px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .actions form {
            margin: 0;
        }

        /* Mobile: tabel berubah jadi kartu per menu */
        @media (max-width: 640px) {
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

            .actions {
                justify-content: flex-end;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>Manajemen Menu</h1>

        <div class="nav-actions">
            <a href="{{ route('merchant.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
            <a href="{{ route('merchant.menus.create') }}" class="btn btn-primary">Tambah Menu</a>
        </div>
    </header>

    <main class="container">
        <div class="card">

            @if (session('success'))
                <div class="alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($menus->isEmpty())
                <p class="empty">Belum ada menu yang ditambahkan.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Menu</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($menus as $menu)
                                <tr>
                                    <td data-label="No">{{ $loop->iteration }}</td>

                                    <td data-label="Foto">
                                        @if ($menu->photo)
                                            <img
                                                src="{{ asset('storage/' . $menu->photo) }}"
                                                class="photo"
                                                alt="{{ $menu->name }}"
                                            >
                                        @else
                                            <span class="no-photo">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td data-label="Nama Menu">{{ $menu->name }}</td>

                                    <td data-label="Deskripsi">{{ $menu->description ?? '-' }}</td>

                                    <td data-label="Harga">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </td>

                                    <td data-label="Aksi">
                                        <div class="actions">
                                            <a href="{{ route('merchant.menus.edit', $menu->id) }}" class="btn btn-secondary">Edit</a>

                                            <form
                                                action="{{ route('merchant.menus.destroy', $menu->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </main>

</body>
</html>