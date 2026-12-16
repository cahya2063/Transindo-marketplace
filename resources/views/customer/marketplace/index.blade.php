<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace Katering</title>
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
            max-width: 1000px;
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

        .section-title {
            margin: 24px 0 12px;
            font-size: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .form-group {
            min-width: 0;
        }

        label {
            display: block;
            margin-bottom: 4px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 9px 10px;
            font-size: 15px;
            font-family: inherit;
            border: 1px solid #bbb;
            border-radius: 4px;
            background: #fff;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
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

        .empty {
            padding: 24px 0;
            text-align: center;
            color: #666;
        }

        .merchant-card h3 {
            margin: 0 0 8px;
            font-size: 17px;
        }

        .merchant-card p {
            margin: 0 0 6px;
        }

        .merchant-card .label {
            font-weight: bold;
            color: #555;
        }

        .menu-title {
            margin: 14px 0 8px;
            padding-top: 12px;
            font-size: 15px;
            border-top: 1px solid #eee;
        }

        .menu-list {
            margin: 0 0 14px;
            padding: 0;
            list-style: none;
        }

        .menu-list li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .menu-list li:last-child {
            border-bottom: none;
        }

        .menu-name small {
            display: block;
            color: #777;
        }

        .menu-price {
            flex-shrink: 0;
            font-weight: bold;
        }

        .muted {
            color: #666;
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

        @media (max-width: 720px) {
            .form-grid {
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
        <h1>Marketplace Katering</h1>

        <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </header>

    <main class="container">

        <section class="card">
            <h2>Temukan Katering</h2>
            @if (session('success'))
                <p style="color: green;">
                    {{ session('success') }}
                </p>
            @endif

            <form action="{{ route('customer.marketplace.index') }}" method="GET">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="search">Cari Merchant, Menu, atau Kategori</label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Contoh: katering, nasi box"
                        >
                    </div>

                    <div class="form-group">
                        <label for="location">Lokasi</label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ request('location') }}"
                            placeholder="Contoh: Banyuwangi"
                        >
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori Makanan</label>
                        <select name="category" id="category">
                            <option value="">Semua Kategori</option>

                            @foreach (
                                \App\Models\Menu::query()
                                    ->whereNotNull('category')
                                    ->distinct()
                                    ->orderBy('category')
                                    ->pluck('category') as $category
                            )
                                <option
                                    value="{{ $category }}"
                                    @selected(request('category') == $category)
                                >
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Cari Katering</button>
                    <a href="{{ route('customer.marketplace.index') }}" class="btn btn-secondary">Reset</a>
                </div>

            </form>
        </section>

        <h2 class="section-title">Daftar Merchant</h2>

        @if ($merchants->isEmpty())
            <div class="card">
                <p class="empty">Merchant tidak ditemukan.</p>
            </div>
        @else

            @foreach ($merchants as $merchant)

                <article class="card merchant-card">

                    <h3>{{ $merchant->company_name }}</h3>

                    <p><span class="label">Alamat:</span> {{ $merchant->address }}</p>

                    <p><span class="label">Telepon:</span> {{ $merchant->phone }}</p>

                    <p>
                        <span class="label">Deskripsi:</span>
                        {{ $merchant->description ?? 'Belum ada deskripsi.' }}
                    </p>

                    <h4 class="menu-title">Menu Tersedia</h4>

                    @if ($merchant->menus->isEmpty())
                        <p class="muted">Belum ada menu.</p>
                    @else
                        <ul class="menu-list">
                            @foreach ($merchant->menus as $menu)
                                <li>
                                    <span class="menu-name">
                                        {{ $menu->name }}
                                        <small>{{ $menu->category ?? 'Tanpa kategori' }}</small>
                                    </span>

                                    <span class="menu-price">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ route('customer.marketplace.show', $merchant->id) }}" class="btn btn-primary">
                        Lihat Detail Merchant
                    </a>

                </article>

            @endforeach

            <div class="pagination-wrap">
                {{ $merchants->links('pagination::default') }}
            </div>

        @endif

    </main>

</body>
</html>