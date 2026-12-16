<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $merchant->company_name }}</title>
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
            word-break: break-word;
        }

        .container {
            max-width: 900px;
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
            width: 120px;
            flex-shrink: 0;
            font-weight: bold;
            color: #555;
        }

        .info-row dd {
            margin: 0;
            word-break: break-word;
            white-space: pre-line;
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

        .btn-secondary {
            color: #333;
            background: #fff;
            border-color: #bbb;
        }

        .btn-secondary:hover {
            background: #f3f4f6;
        }

        .empty {
            margin: 0;
            padding: 24px 0;
            text-align: center;
            color: #666;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .menu-card {
            display: flex;
            gap: 14px;
            margin: 0;
            padding: 14px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .menu-photo {
            flex-shrink: 0;
            width: 110px;
            height: 110px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .menu-body {
            min-width: 0;
        }

        .menu-body h3 {
            margin: 0 0 4px;
            font-size: 16px;
        }

        .menu-category {
            display: inline-block;
            margin-bottom: 6px;
            padding: 1px 10px;
            font-size: 12px;
            color: #1e40af;
            background: #dbeafe;
            border-radius: 999px;
        }

        .menu-desc {
            margin: 0 0 6px;
            font-size: 14px;
            color: #555;
        }

        .menu-price {
            margin: 0;
            font-weight: bold;
        }

        @media (max-width: 720px) {
            .menu-grid {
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

            .info-row {
                flex-direction: column;
                gap: 0;
            }

            .info-row dt {
                width: auto;
            }

            .menu-card {
                flex-direction: column;
            }

            .menu-photo {
                width: 100%;
                height: 180px;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <h1>{{ $merchant->company_name }}</h1>

        <a href="{{ route('customer.marketplace.index') }}" class="btn btn-secondary">Kembali ke Marketplace</a>
    </header>

    <main class="container">

        <section class="card">
            <h2>Informasi Merchant</h2>

            <dl class="info">
                <div class="info-row">
                    <dt>Alamat</dt>
                    <dd>{{ $merchant->address }}</dd>
                </div>

                <div class="info-row">
                    <dt>Telepon</dt>
                    <dd>{{ $merchant->phone }}</dd>
                </div>

                <div class="info-row">
                    <dt>Deskripsi</dt>
                    <dd>{{ $merchant->description ?? 'Belum ada deskripsi.' }}</dd>
                </div>
            </dl>
        </section>

        <h2 class="section-title">Daftar Menu</h2>

        @if ($merchant->menus->isEmpty())
            <div class="card">
                <p class="empty">Merchant belum memiliki menu.</p>
            </div>
        @else
            <div class="menu-grid">
                @foreach ($merchant->menus as $menu)

                    <article class="menu-card">

                        @if ($menu->photo)
                            <img
                                src="{{ asset('storage/' . $menu->photo) }}"
                                alt="{{ $menu->name }}"
                                class="menu-photo"
                            >
                        @endif

                        <div class="menu-body">
                            <h3>{{ $menu->name }}</h3>

                            <span class="menu-category">
                                {{ $menu->category ?? '-' }}
                            </span>

                            <p class="menu-desc">
                                {{ $menu->description ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <p class="menu-price">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>

                            {{-- Form Pemesanan --}}
                            <form
                                action="{{ route('customer.checkout.create', $merchant->id) }}"
                                method="GET"
                            >
                                <input
                                    type="hidden"
                                    name="menu_id"
                                    value="{{ $menu->id }}"
                                >

                                <div class="form-group">
                                    <label for="quantity-{{ $menu->id }}">
                                        Jumlah Pesanan
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity-{{ $menu->id }}"
                                        value="1"
                                        min="1"
                                        max="100"
                                        required
                                    >
                                </div>

                                <button type="submit">
                                    Pesan Sekarang
                                </button>
                            </form>

                        </div>

                    </article>

                @endforeach
            </div>
        @endif

    </main>

</body>
</html>