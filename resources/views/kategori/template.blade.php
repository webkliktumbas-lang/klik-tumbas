@extends('layouts.app')

@section('content')
<div class="container my-4">

    {{-- Tabs kategori --}}
    <div class="d-flex justify-content-center mb-4 animate__animated animate__fadeInDown">
        <a href="{{ route('kategori.minuman') }}" 
           class="btn {{ request()->routeIs('kategori.minuman') ? 'btn-primary shadow' : 'btn-outline-primary' }} mx-2 px-4 py-2 fw-bold rounded-pill transition-all">
           🥤 Minuman
        </a>
        <a href="{{ route('kategori.makanan') }}" 
           class="btn {{ request()->routeIs('kategori.makanan') ? 'btn-primary shadow' : 'btn-outline-primary' }} mx-2 px-4 py-2 fw-bold rounded-pill transition-all">
           🍛 Makanan
        </a>
        <a href="{{ route('kategori.snack') }}" 
           class="btn {{ request()->routeIs('kategori.snack') ? 'btn-primary shadow' : 'btn-outline-primary' }} mx-2 px-4 py-2 fw-bold rounded-pill transition-all">
           🍪 Snack
        </a>
    </div>

    {{-- Hero Image --}}
    <div class="text-center mb-4 animate__animated animate__zoomIn">
        <img src="{{ $heroImage }}"
             class="img-fluid rounded shadow-lg hero-img"
             style="width: 40%; height: 300px; object-fit: cover; object-position: center;">
    </div>

    {{-- Produk List --}}
<h3 class="text-center fw-bold mb-3 animate__animated animate__fadeInUp">Produk Pilihan</h3>
<div class="d-flex justify-content-center flex-wrap mb-4">
    @foreach($products as $product)
        <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
            <div class="card mx-2 mb-3 product-card animate__animated animate__fadeInUp" style="width: 150px;">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                     style="width:100%; height:150px; object-fit:contain; padding:10px;">
                <div class="card-body text-center p-2">
                    <p class="mb-1 fw-bold">{{ $product->name }}</p>
                   <small class="text-warning">
    ⭐ {{ number_format($product->ratings->avg('rating') ?? 0, 1) }}
</small>
                </div>
            </div>
        </a>
    @endforeach
</div>
    </div>

    {{-- 3 Gambar Besar --}}
    <div class="row mb-4">
        @foreach($images as $img)
            <div class="col-md-4 mb-2 d-flex justify-content-center animate__animated animate__fadeInUp">
                <img src="{{ $img }}" 
                     class="img-fluid rounded shadow-lg big-image"
                     style="width: 100%; max-width: 350px; height: 200px; object-fit: cover;">
            </div>
        @endforeach
    </div>

   {{-- Produk Rating Tertinggi --}}
<h3 class="text-center fw-bold mb-3 animate__animated animate__fadeInUp">⭐ Produk Rating Tertinggi</h3>
<div class="d-flex justify-content-center flex-wrap">
    @foreach($topRated as $product)
        <a href="{{ route('product.show', $product->id) }}" 
           class="text-decoration-none text-dark">
            <div class="card mx-2 mb-3 product-card animate__animated animate__fadeInUp" style="width: 150px;">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" 
                     style="width:100%; height:150px; object-fit:contain; padding:10px;">
                <div class="card-body text-center p-2">
                    <p class="mb-1 fw-bold">{{ $product->name }}</p>
                    <small class="text-warning">
    ⭐ {{ number_format($product->ratings->avg('rating') ?? 0, 1) }}
</small>
                </div>
            </div>
        </a>
    @endforeach
</div>

</div>

{{-- Animasi dan Efek Hover --}}
<style>
    @import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');

    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 12px;
        background: #fff;
    }
    .product-card:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .big-image {
        transition: transform 0.4s ease;
    }
    .big-image:hover {
        transform: scale(1.05);
    }
    .hero-img {
        transition: transform 0.5s ease;
    }
    .hero-img:hover {
        transform: scale(1.03);
    }
</style>
@endsection
