@extends('layouts.app2')

@section('title', 'Tentang Kami')

@section('content')
{{-- Import Animate.css --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

{{-- Background Pattern + Gradient --}}
<div class="py-5" style="background: linear-gradient(135deg, #e3f2fd, #fffde7); position: relative; overflow: hidden;">
    {{-- Decorative Circles --}}
    <div style="position:absolute; top:-50px; left:-50px; width:150px; height:150px; background:#ffeb3b; border-radius:50%; opacity:0.2;"></div>
    <div style="position:absolute; bottom:-60px; right:-60px; width:200px; height:200px; background:#64b5f6; border-radius:50%; opacity:0.15;"></div>

    <div class="container">

        {{-- Judul --}}
        <div class="text-center mb-5 animate__animated animate__fadeInDown">
            <h2 class="fw-bold" style="color: #0d47a1;">
                Klik <span class="text-warning fst-italic">TUMBAS</span>
            </h2>
            <div class="mx-auto mt-2" style="width: 80px; height: 4px; background: #ffca28; border-radius: 2px;"></div>
        </div>

        {{-- Deskripsi --}}
        <div class="row justify-content-center">
            <div class="col-lg-8 bg-white p-4 rounded-4 shadow-sm animate__animated animate__fadeInUp animate__delay-1s">
                <p class="fs-5 text-secondary" style="text-align: justify;">
                    {{ $tentang['deskripsi_1'] ?? 'Tumbas adalah sebuah inisiatif pengembangan UMKM yang lahir dari semangat pemberdayaan ekonomi lokal di Kelurahan Tunjungsekar, Kecamatan Lowokwaru, Kota Malang. 
                    Program ini hadir sebagai wadah kolaboratif yang mempertemukan para pelaku usaha mikro, kecil, dan menengah dengan masyarakat luas melalui sistem informasi digital yang mudah diakses.' }}
                </p>
                <p class="fs-5 text-secondary" style="text-align: justify;">
                    {{ $tentang['deskripsi_2'] ?? 'Nama Tumbas, yang dalam bahasa Jawa berarti membeli, mencerminkan tujuan utama kami: mengajak masyarakat untuk mencintai dan membeli produk lokal sebagai bentuk dukungan nyata terhadap UMKM di sekitar mereka. 
                    Lewat platform ini, kami membantu pelaku UMKM untuk mempromosikan produknya, memperluas jangkauan pasar, dan meningkatkan daya saing secara berkelanjutan.' }}
                </p>
            </div>
        </div>

        {{-- Kontak & Sosial Media --}}
        <div class="mt-5 p-4 rounded-4 shadow-lg text-white animate__animated animate__fadeInUp animate__delay-2s"
             style="background: linear-gradient(135deg, #0d47a1, #1976d2);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <p class="mb-2">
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
                <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                    <a href="{{ url('/') }}" class="btn btn-warning fw-bold px-4 py-2 shadow-sm rounded-pill animate__animated animate__pulse animate__infinite">
                        <i class="bi bi-house-door-fill"></i> Beranda
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
