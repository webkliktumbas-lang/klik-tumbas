@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Detail Produk --}}
    <div class="card shadow-lg border-0 mb-4 rounded-4 overflow-hidden">
        <div class="row g-0">
            {{-- Gambar Produk --}}
            <div class="col-md-4 bg-light">
                <img src="{{ asset($product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid w-100 h-100" 
                     style="object-fit: cover;">
            </div>

            {{-- Info Produk --}}
            <div class="col-md-8 p-4">
                <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
                <p class="text-muted">{{ $product->description }}</p>
                
                {{-- Rating Rata-rata --}}
                @php
                    $avgRating = round($product->ratings->avg('rating'), 1);
                @endphp
                <div class="mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <span style="color: {{ $i <= $avgRating ? '#ffc107' : '#ccc' }}">★</span>
                    @endfor
                    <small class="text-muted ms-2">({{ $avgRating }}/5)</small>
                </div>
            </div>
        </div>
    </div>

    {{-- List Komentar --}}
    <h4 class="mb-3">Ulasan Pembeli</h4>
    @forelse($product->ratings as $rating)
        <div class="card border-0 shadow-sm mb-3 rounded-3">
            <div class="card-body">
                <strong class="text-primary">{{ $rating->member->name }}</strong>
                <div class="mb-1">
                    @for($i = 1; $i <= 5; $i++)
                        <span style="color: {{ $i <= $rating->rating ? '#ffc107' : '#ccc' }}">★</span>
                    @endfor
                </div>
                <p class="mb-0">{{ $rating->comment }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada ulasan untuk produk ini.</p>
    @endforelse

    {{-- Form Tambah Komentar --}}
    @auth('member')
    <div class="card mt-4 shadow-sm border-0 rounded-3">
        <div class="card-body">
            <form action="{{ route('products.rating.store', $product->id) }}" method="POST">
                @csrf
                <h5 class="fw-bold mb-3">Tulis Ulasan Anda</h5>

                {{-- Pilih Rating --}}
                <div class="mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star-comment" data-value="{{ $i }}" 
                              style="cursor: pointer; font-size: 28px; color: #ccc;">★</span>
                    @endfor
                </div>

                <input type="hidden" name="rating" id="rating-value">

                {{-- Komentar --}}
                <textarea name="comment" rows="4" class="form-control mb-3" 
                          placeholder="Bagikan pengalaman Anda..." required></textarea>

                {{-- Tombol Submit --}}
                <button type="submit" class="btn btn-primary px-4 py-2">
                    Kirim Ulasan
                </button>
            </form>
        </div>
    </div>
    @else
        <div class="alert alert-info mt-4">
            Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk memberi ulasan.
        </div>
    @endauth
</div>

{{-- Script Interaksi Bintang --}}
<script>
document.querySelectorAll('.star-comment').forEach(star => {
    star.addEventListener('click', function() {
        let value = this.dataset.value;
        document.getElementById('rating-value').value = value;
        document.querySelectorAll('.star-comment').forEach(s => s.style.color = '#ccc');
        for (let i = 0; i < value; i++) {
            document.querySelectorAll('.star-comment')[i].style.color = '#ffc107';
        }
    });
});
</script>
@endsection
