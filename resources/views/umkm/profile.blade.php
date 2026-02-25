@extends('layouts.app')

@section('content')
<div class="umkm-profile">
    <div class="header fade-in">
        <img src="{{ asset($umkm->image) }}" alt="{{ $umkm->name }}" class="umkm-avatar">
        <h2>{{ $umkm->name }}</h2>
        <div class="umkm-rating">
            ⭐ {{ number_format($umkmAvg, 1) }} / 5
            <span style="color: #ddd; font-size: 0.9rem;">({{ $umkmRatings->count() }} ulasan)</span>
        </div>
        @auth('member')
        <div class="rating-form" style="margin-top: 15px;">
            <form id="umkm-rating-form">
                @csrf
                <div class="stars" style="font-size: 30px; cursor: pointer; letter-spacing: 5px;">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="star" data-value="{{ $i }}" 
                              style="color: {{ $userRating && $userRating->rating >= $i ? '#FFD700' : '#ccc' }}">
                            &#9733;
                        </span>
                    @endfor
                </div>
                <button type="submit" 
                    style="margin-top:12px;padding:8px 20px;background:#FFD700;border:none;border-radius:6px;
                           font-weight:bold;cursor:pointer;box-shadow:0 2px 5px rgba(0,0,0,0.2);">
                    Simpan Rating
                </button>
            </form>
        </div>
        @endauth
    </div>

   

    <div class="section">
        <h3>Semua Produk</h3>
        <div class="product-grid-small">
            @foreach($products as $product)
             <a href="{{ route('produk.profile', $product->id) }}" style="text-decoration:none; color:inherit;">
                <div class="product-card fade-up">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    <div class="product-info">
                        <strong>{{ $product->name }}</strong>
                        <div class="rating">⭐ {{ number_format($product->ratings->avg('rating') ?? 0, 1) }}</div>
                    </div>
                </div>
</a>
            @endforeach
        </div>
    </div>

    <div class="details fade-in">
        <p><strong>📍 Alamat:</strong> <span>{{ $umkm->alamat }}</span></p>
        <p><strong>📞 Telepon:</strong> <span>{{ $umkm->telepon }}</span></p>
        <p><strong>ℹ️ Tentang UMKM:</strong> <span>{{ $umkm->description }}</span></p>
    </div>
</div>

</div>

<style>
.umkm-profile {padding: 20px;max-width: 1100px;margin: auto;}
.header {background: linear-gradient(to right, #3b82f6, #facc15);padding: 25px;border-radius: 12px;text-align: center;color: white;margin-bottom: 30px;box-shadow: 0 4px 12px rgba(0,0,0,0.15);}
.umkm-avatar {width: 110px;height: 110px;border-radius: 50%;border: 3px solid white;margin-bottom: 10px;transition: transform 0.3s ease;}
.umkm-avatar:hover {transform: scale(1.1);}
.umkm-rating {color: #ffd700;font-size: 1.2rem;margin-top: 5px;}
.section {margin-bottom: 35px;}
.section h3 {margin-bottom: 15px;color: #333;font-weight: bold;}
.product-grid-large {display: grid;grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap: 20px;}
.product-grid-small {display: grid;grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));gap: 15px;}
.product-card {background: white;border-radius: 10px;overflow: hidden;box-shadow: 0 2px 8px rgba(0,0,0,0.1);transition: transform 0.3s ease, box-shadow 0.3s ease;}
.product-card:hover {transform: translateY(-5px);box-shadow: 0 6px 14px rgba(0,0,0,0.2);}
.product-card img {width: 100%;height: 150px;object-fit: contain;background: #f9f9f9;transition: transform 0.3s ease;}
.product-card:hover img {transform: scale(1.05);}
.product-info {padding: 10px;font-size: 0.95rem;}
.rating {color: gold;font-size: 0.9rem;}
.details {margin-top: 10px;background: white;padding: 20px;border-radius: 10px;box-shadow: 0 2px 6px rgba(0,0,0,0.1);font-size: 1rem;line-height: 1.6;  pointer-events: none;}
.details p {margin-bottom: 8px;}
.star:hover {transform: scale(1.2);}
.fade-in {animation: fadeIn 0.8s ease-in-out;}
.fade-up {animation: fadeIn 1s ease-in-out;}
.zoom-in {animation: zoomIn 0.8s ease-in-out;}
@keyframes fadeIn {from {opacity: 0; transform: translateY(10px);}to {opacity: 1; transform: translateY(0);}}
@keyframes zoomIn {from {opacity: 0; transform: scale(0.9);}to {opacity: 1; transform: scale(1);}}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedRating = {{ $userRating->rating ?? 0 }};
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function() {
            selectedRating = this.getAttribute('data-value');
            document.querySelectorAll('.star').forEach(s => {
                s.style.color = s.getAttribute('data-value') <= selectedRating ? '#FFD700' : '#ccc';
            });
        });
    });

    document.getElementById('umkm-rating-form').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('{{ route("rating.store") }}', {
            method: 'POST',
            headers: {'Content-Type': 'application/json','X-CSRF-TOKEN': '{{ csrf_token() }}'},
            body: JSON.stringify({
                id: {{ $umkm->id }},
                type: 'umkm',
                rating: selectedRating
            })
        })
        .then(res => res.json())
        .then(data => { 
            if(data.success){ 
                location.reload(); 
            } else { 
                alert(data.message); 
            } 
        });
    });
});
</script>
@endsection
