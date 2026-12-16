<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Marketplace Katering</title>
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
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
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

        input[type="file"] {
            padding: 7px 8px;
        }

        .photo-preview {
            display: block;
            max-width: 100%;
            width: 180px;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .muted {
            margin: 0;
            color: #666;
        }

        .hint {
            margin: 4px 0 0;
            font-size: 13px;
            color: #666;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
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

        @media (max-width: 480px) {
            .navbar {
                padding: 10px 12px;
            }

            .container {
                margin: 16px auto;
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
        <h1>Edit Menu</h1>

        <a href="{{ route('merchant.menus.index') }}" class="btn btn-secondary">Kembali</a>
    </header>

    <main class="container">
        <div class="card">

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
                action="{{ route('merchant.menus.update', $menu->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Menu</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" required>
                </div>

                <div>
                    <label>Kategori Menu</label>
                    <input
                        type="text"
                        name="category"
                        value="{{ old('category', $menu->category) }}"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description">{{ old('description', $menu->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="price">Harga (Rp)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ old('price', $menu->price) }}"
                        min="0.01"
                        step="0.01"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Foto Menu Saat Ini</label>

                    @if ($menu->photo)
                        <img
                            src="{{ asset('storage/' . $menu->photo) }}"
                            class="photo-preview"
                            alt="{{ $menu->name }}"
                        >
                    @else
                        <p class="muted">Belum ada foto.</p>
                    @endif
                </div>

                <div class="form-group">
                    <label for="photo">Ganti Foto Menu</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <p class="hint">Format: JPG, PNG, atau WEBP. Kosongkan jika tidak ingin mengganti foto.</p>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('merchant.menus.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        </div>
    </main>

</body>
</html>