<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=0.5">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Beranda - Klik Tumbas</title>

<!-- Fonts & Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

<style>
body {
    font-family: 'Inter', sans-serif;
    background:
        radial-gradient(circle at top left, rgba(173, 216, 230, 0.4), transparent 50%),
        radial-gradient(circle at bottom right, rgba(135, 206, 250, 0.4), transparent 50%),
        repeating-linear-gradient(
            45deg,
            rgba(255, 255, 255, 0.05) 0px,
            rgba(255, 255, 255, 0.05) 2px,
            transparent 2px,
            transparent 6px
        ),
        linear-gradient(180deg, #e0f7fa, #b3e5fc);
    margin: 0;
    color: #333;
    overflow-x: hidden;
}


/* Navbar */
.navbar {
    background: linear-gradient(90deg, #007cd0, #0091ea);
    padding: 14px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.logo { font-weight: 700; font-size: 1.4rem; }
.logo span { color: #ffdd57; }
.menu { display: flex; gap: 20px; }
.menu a {
    color: white;
    font-size: 0.95rem;
    text-decoration: none;
    transition: 0.3s;
    position: relative;
}
.menu a:hover { color: #ffdd57; }
.menu a:hover::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 2px;
    background: #ffdd57;
    bottom: -4px;
    left: 0;
}
.profile-icon {
    background: white;
    color: #0091ea;
    border-radius: 50%;
    width: 38px;
    height: 38px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1rem;
    transition: 0.3s;
}
.profile-icon:hover {
    background: #ffdd57;
    color: #333;
}

/* Banner */
.banner {
    margin: 20px auto;
    max-width: 1200px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    position: relative;
}
.banner img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.banner:hover img { transform: scale(1.05); }

/* Floating Shapes */
.shape {
    position: absolute;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    z-index: 0;
    animation: float 6s ease-in-out infinite;
}
.shape.small { width: 60px; height: 60px; }
.shape.large { width: 120px; height: 120px; }
@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0); }
    50% { transform: translateY(-20px) rotate(45deg); }
}

/* Section Title */
.section-title {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 50px 0 25px;
    text-align: center;
    color: #222;
}
.section-title::after {
    content: "";
    width: 70px;
    height: 4px;
    background: linear-gradient(90deg, #0091ea, #007cd0);
    display: block;
    margin: 10px auto 0;
    border-radius: 4px;
}

/* Card Container */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 24px;
    max-width: 1200px;
    margin: auto;
    padding: 0 5%;
}

/* Card */
.card {
    background: white;
    border-radius: 16px;
    padding: 18px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}
.card img {
    width: 150px;
    height: 150px;
    object-fit: contain;
    margin-bottom: 12px;
    transition: transform 0.3s ease;
}
.card:hover img { transform: scale(1.08); }
.card strong {
    font-size: 1rem;
    display: block;
    margin-bottom: 6px;
}

/* Rating */
.rating i {
    font-size: 1rem;
    margin: 1px;
    color: #ccc;
    cursor: pointer;
    transition: color 0.3s;
}
.rating i.fas { color: gold; }

/* Button */
.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 28px;
    background: linear-gradient(90deg, #0091ea, #007cd0);
    color: white;
    border-radius: 25px;
    font-size: 0.95rem;
    text-decoration: none;
    transition: 0.3s;
}
.btn:hover {
    background: linear-gradient(90deg, #007cd0, #005fa3);
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Footer */
footer {
    background: linear-gradient(90deg, #007cd0, #0091ea);
    color: white;
    padding: 25px 5%;
    margin-top: 50px;
    text-align: left;
    font-size: 0.9rem;
}
footer i { margin-right: 8px; color: #ffdd57; }

/* Responsif */
@media (max-width: 768px) {
    .navbar { flex-direction: column; gap: 10px; align-items: flex-start; }
    .menu { flex-direction: column; gap: 10px; width: 100%; }
    .banner img { height: 250px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar" data-aos="fade-down">
    <div class="logo">Klik <span>TUMBAS</span></div>
    <div class="menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('kategori.makanan', 'makanan') }}">Kategori</a>
        <a href="{{ route('tentang') }}">Tentang</a>
        @if(Auth::guard('admin')->check())
        @php
    $admin = Auth::guard('admin')->user();
@endphp
            <a href="{{ route('admin.profile') }}" class="profile-icon" style="padding:0; overflow:hidden;">
            <img src="{{ $admin && $admin->profile_image ? asset('profiles/' . $admin->profile_image) : asset('profiles/admin.jpg') }}"
     alt="Admin Profile"
     style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
     </a>
       @elseif(Auth::guard('member')->check())
    @php
        $member = Auth::guard('member')->user();
    @endphp
    <a href="{{ route('member.profile') }}" class="profile-icon" style="padding:0; overflow:hidden;">
        <img src="{{ $member->profile_image ? asset('profiles/' . $member->profile_image) : asset('default-avatar.png') }}"
             alt="Profile"
             style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
    </a>
        @else
            <a href="{{ route('login') }}" class="profile-icon"><i class="fas fa-user"></i></a>
        @endif
    </div>
</div>

<!-- Banner -->
<div class="banner" data-aos="zoom-in">
    <div class="shape small" style="top:20px; left:20px;"></div>
    <div class="shape large" style="bottom:-40px; right:-40px;"></div>
    <img src="{{ asset('gambar/UMKM.png') }}" alt="Banner UMKM">
</div>

<!-- UMKM Populer -->
<div class="section-title" data-aos="fade-up">UMKM Populer</div>
<div class="card-container">
    @foreach($popularUmkms as $umkm)
        <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <a href="{{ route('umkm.profile', $umkm->id) }}" style="text-decoration: none; color: inherit;">
                <img src="{{ asset($umkm->image) }}" alt="{{ $umkm->name }}">
                <strong>{{ $umkm->name }}</strong>
            </a>
            <div class="rating">
                @php $rating = number_format($umkm->ratings_avg_rating, 1) ?? 0; @endphp
                @for($i=1; $i<=5; $i++)
                    <i class="fa-star fa {{ $i <= $rating ? 'fas' : 'far' }}"></i>
                @endfor
            </div>
        </div>
    @endforeach
</div>
<div style="text-align:center;">
    <a href="{{ route('umkm.index') }}" class="btn" data-aos="zoom-in">Lihat Semua UMKM</a>
</div>

<!-- Produk Unggulan -->
<div class="section-title" data-aos="fade-up">Produk Unggulan</div>
<div class="card-container">
    @foreach($topProducts as $product)
        <div class="card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <a href="{{ route('produk.show', $product->id) }}" style="text-decoration: none; color: inherit;">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                <strong>{{ $product->name }}</strong>
            </a>
            <div class="rating">
                @php $rating = number_format($product->ratings_avg_rating, 1) ?? 0; @endphp
                @for($i=1; $i<=5; $i++)
                    <i class="fa-star fa {{ $i <= $rating ? 'fas' : 'far' }}"></i>
                @endfor
            </div>
        </div>
    @endforeach
</div>
<div style="text-align:center;">
    <a href="{{ route('produk.index') }}" class="btn" data-aos="zoom-in">Lihat Semua Produk</a>
</div>

<!-- Footer -->
<footer>
    <i class="fab fa-instagram" style="color: #E4405F;"></i>
    <strong>{{ $tentang['instagram'] ?? 'kelurahantunjungsekar' }}</strong>
</p>
<p class="mb-2">
    <i class="fas fa-phone" style="color: #25D366;"></i>
    <strong>{{ $tentang['telepon'] ?? '(0341) 497111' }}</strong>
</p>
<p class="mb-0">
    <i class="fas fa-map-marker-alt" style="color: #ff4444;"></i>
    <strong>{{ $tentang['alamat'] ?? 'Jl. Piranha Atas No.206, Lowokwaru, Malang' }}</strong>
</p>
                </div>
            </div>
        </div>
</footer>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

</body>
</html>
