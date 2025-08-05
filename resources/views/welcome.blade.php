<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT Akebono Brake Indonesia</title>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #f1f5f9 100%);
            margin: 0;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 2px 8px rgba(59,130,246,0.07);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .navbar a {
            color: #2563eb;
            text-decoration: none;
            margin-left: 1.5rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar a:hover {
            color: #1e293b;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        .hero {
            text-align: center;
            padding: 3rem 1rem 2rem 1rem;
        }
        .hero h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }
        .hero p {
            color: #475569;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }
        .btn-main {
            background: #2563eb;
            color: #fff;
            padding: 0.75rem 2rem;
            border-radius: 999px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(59,130,246,0.07);
            transition: background 0.2s;
        }
        .btn-main:hover {
            background: #1e40af;
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
            color: #2563eb;
            text-align: center;
        }
        .products {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .product-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(59,130,246,0.07);
            padding: 1.2rem;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 8px 24px rgba(59,130,246,0.15);
        }
        .product-card img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 0.75rem;
            margin-bottom: 0.7rem;
        }
        .product-card .name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.3rem;
        }
        .product-card .price {
            color: #2563eb;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            color: #475569;
        }
        .contact-list li {
            margin-bottom: 0.5rem;
        }
        .footer {
            text-align: center;
            padding: 1.5rem 0;
            color: #64748b;
            background: #fff;
            margin-top: 2rem;
            font-size: 0.95rem;
        }
        @media (max-width: 700px) {
            .products {
                grid-template-columns: 1fr;
            }
            .container {
                padding: 1rem 0.5rem;
            }
            .hero h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div style="font-weight:700;color:#2563eb;">PT Akebono Brake Indonesia</div>
        <div>
            <a href="#profile">Profil</a>
            <a href="#produk">Produk</a>
            <a href="#kontak">Kontak</a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-main text-blue" style="margin-left:1.5rem;">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-main text-white" style="margin-left:1.5rem;">
                        Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-main text-white" style="margin-left:1.5rem;">
                        Register
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>
    <div class="container">
        <section class="hero" id="profile">
            <h1>PT Akebono Brake Indonesia</h1>
            <p>Produsen komponen rem otomotif terkemuka di Indonesia. Kami menyediakan produk berkualitas untuk mobil dan motor dengan teknologi Jepang dan standar internasional.</p>
            <a href="#produk" class="btn-main">Lihat Produk</a>
        </section>
        <section id="produk">
            <div class="section-title">Produk Unggulan</div>
            <div class="products">
                @foreach(\App\Models\Product::limit(4)->get() as $product)
                <div class="product-card">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <img src="https://placehold.co/70x70?text=No+Image" alt="No Image">
                    @endif
                    <div class="name">{{ $product->name }}</div>
                    <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div style="font-size:0.95rem;color:#64748b;margin-bottom:0.5rem;">{{ $product->description ?? '-' }}</div>
                    <a href="{{ route('products.show', $product) }}" class="btn-main" style="padding:0.5rem 1.2rem;font-size:0.95rem;">Detail</a>
                </div>
                @endforeach
            </div>
            <div style="text-align:center;">
                <a href="{{ route('products.index') }}" class="btn-main">Lihat Semua Produk</a>
            </div>
        </section>
        <section id="kontak" style="margin-top:2.5rem;">
            <div class="section-title">Kontak</div>
            <ul class="contact-list">
                <li><strong>Alamat:</strong> Jl. Akebono Raya No. 1, Bekasi, Jawa Barat</li>
                <li><strong>Email:</strong> <a href="mailto:info@akebono.co.id" style="color:#2563eb;">info@akebono.co.id</a></li>
                <li><strong>Telepon:</strong> <a href="tel:+62218888888" style="color:#2563eb;">+62 21 8888 8888</a></li>
                <li><strong>Website:</strong> <a href="https://akebono.co.id" target="_blank" style="color:#2563eb;">akebono.co.id</a></li>
            </ul>
        </section>
    </div>
    <footer class="footer">
        &copy; {{ date('Y') }} PT Akebono Brake Indonesia. All rights reserved.
    </footer>
</body>
</html>
