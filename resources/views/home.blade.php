@extends('layouts.app')

@section('content')

{{-- ============================
    NAVBAR
============================ --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm" style="padding:18px 0; z-index:999;">
    <div class="container d-flex justify-content-between align-items-center">

        {{-- LOGO --}}
        <a class="navbar-brand d-flex align-items-center" href="#beranda">
            <img src="https://i.pinimg.com/1200x/98/f2/db/98f2dbb6b1b0a6647c409c4e8584de4a.jpg"
                 class="me-2" style="height:55px;">
            <span class="fw-bold fs-4">Auralis Academy</span>
        </a>

        {{-- TOGGLER --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <i class="fas fa-bars"></i>
        </button>

        {{-- MENU --}}
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav mx-auto px-3 py-2 rounded-5 shadow-sm fw-semibold">
                <li class="nav-item mx-2"><a class="nav-link" href="#beranda">Beranda</a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="#jurusan">Jurusan</a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="#tentangkami">Tentang Kami</a></li>
                <li class="nav-item mx-2"><a class="nav-link" href="#hubungi">Hubungi Kami</a></li>
            </ul>

            <div class="d-flex ms-3">
                @if (Auth::check())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-light fw-semibold rounded-pill px-3">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light fw-semibold rounded-pill px-3">
                        Login
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>

{{-- ============================
    HERO SECTION
============================ --}}
<div id="beranda" class="py-5" style="background: linear-gradient(to right, #dee4f0, #f7f3e2);">
    <div class="container">
        <div class="row align-items-center">

            {{-- Teks --}}
            <div class="col-md-6">
                <div style="position: relative; z-index: 2;">
                    <h1 class="fw-bold display-5">
                        SPMB TA 2026-2027<br> SMK Auralis Academy
                    </h1>
                    <p class="mt-3 fs-6">
                        Ayo! segera daftarkan dirimu ke sekolah kami! <br>
                        Klik <b>PENDAFTARAN SPMB</b> di bawah ini.<br>
                        <b>Ilmu yang Amaliah, Amal yang Ilmiah, Akhlaqul Karimah.</b>
                    </p>
                    <a href="{{ route('students.form') }}" class="btn btn-warning text-dark fw-semibold mt-3 px-4 py-2">
                        PENDAFTARAN SPMB
                    </a>
                </div>
            </div>

            {{-- Gambar --}}
            <div class="col-md-6 text-end">
                <img src="https://i.pinimg.com/1200x/71/35/11/713511324ce7ad100b86d4e235aac7f9.jpg"
                     class="img-fluid rounded" style="max-height:500px; object-fit:cover;">
            </div>

        </div>
    </div>
</div>

{{-- ============================
    BOX INFO SPMB
============================ --}}
<div class="container">
    <div class="shadow-lg p-5 rounded-4 bg-white mt-n5">
        <div class="row text-center">
            <div class="col-md-4">
                <h5 class="fw-bold">MOTTO</h5>
                <p>Ilmu yang Amaliah, Amal yang Ilmiah, Akhlaqul Karimah</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">AFIRMASI</h5>
                <p>Padamu negeri, kami berjanji – Lulus siap membangun negeri</p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">ATTITUDE</h5>
                <p>Aku ada, lingkunganku bahagia</p>
            </div>
        </div>
    </div>
</div>

{{-- ============================
    JURUSAN
============================ --}}
<section class="py-5" id="jurusan">
    <div class="container">
        <h2 class="text-center mb-4 fw-bold">Jurusan di SMK Auralis Academy</h2>
        <p class="text-center text-muted mb-5">Pilih jurusan terbaik yang sesuai dengan minat dan bakatmu!</p>

        <div class="row g-4">
            {{-- RPL --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://i.pinimg.com/1200x/3d/f6/f2/3df6f2b0b44b52e4d9d73847914ea2f5.jpg"
                         class="card-img-top">
                    <div class="card-body">
                        <h5 class="fw-bold">Rekayasa Perangkat Lunak (RPL)</h5>
                        <p class="text-muted">Belajar membuat aplikasi, website, mobile app, dan software development.</p>
                    </div>
                </div>
            </div>

            {{-- TKJ --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://i.pinimg.com/736x/25/6c/cf/256ccf50a443813919652de7579ff3d8.jpg" class="card-img-top" alt="TKJ">
                    <div class="card-body">
                        <h5 class="fw-bold">Teknik Komputer dan Jaringan (TKJ)</h5>
                        <p class="text-muted">Fokus pada jaringan komputer, server, router, dan teknologi infrastruktur.</p>
                    </div>
                </div>
            </div>

            {{-- DKV --}}
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://i.pinimg.com/1200x/a8/0b/41/a80b41d7bbea5bfbfb3753a1046b9308.jpg" class="card-img-top" alt="DKV">
                    <div class="card-body">
                        <h5 class="fw-bold">Desain Komunikasi Visual (DKV)</h5>
                        <p class="text-muted">Belajar desain grafis, ilustrasi, multimedia, dan branding kreatif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================
    TENTANG KAMI
============================ --}}
<section class="py-5 bg-light" id="tentangkami">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Kenapa Harus SMK Auralis Academy?</h2>
        <p class="text-center text-muted mb-5">Alasan terbaik kenapa sekolah ini menjadi pilihan tepat untuk masa depanmu.</p>

        <div class="row">
            {{-- LEFT --}}
            <div class="col-md-6">
                @foreach ([
                    'Terakreditasi A' => 'Sekolah dengan akreditasi unggul yang terbukti menjaga standar pendidikan berkualitas.',
                    'Fasilitas Lengkap & Modern' => 'Dilengkapi laboratorium, ruang praktek, dan sarana berbasis teknologi.',
                    'Guru Profesional (S1 & S2)' => 'Pengajar berpengalaman dari universitas ternama.'
                ] as $title => $desc)
                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">{{ $title }}</h5>
                            <p class="text-muted mt-2">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- RIGHT --}}
            <div class="col-md-6">
                @foreach ([
                    'Beasiswa Sekolah & Kampus' => 'Beasiswa prestasi hingga jenjang perguruan tinggi.',
                    'Alumni Siap Kerja & Kuliah' => 'Kompeten untuk bekerja, berwirausaha, atau kuliah.',
                    'Prestasi Daerah & Nasional' => 'Prestasi akademik & non-akademik tingkat nasional.'
                ] as $title => $desc)
                    <div class="card shadow-sm mb-3 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold">{{ $title }}</h5>
                            <p class="text-muted mt-2">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================
    HUBUNGI KAMI
============================ --}}
<section id="hubungi" class="py-5" style="background:#f5f7ff;">
    <div class="container">
        <h2 class="text-center fw-bold mb-2 text-primary">Hubungi Kami – Auralis Academy</h2>
        <p class="text-center text-muted mb-5">Kami siap membantu menjawab pertanyaan kamu kapan saja.</p>

        <div class="row g-4">
            {{-- INFO --}}
            <div class="col-md-5">
                <div class="p-4 rounded shadow-sm bg-white h-100">
                    <h5 class="fw-bold mb-3 text-primary">Informasi Kontak</h5>
                    <strong>Telepon / WhatsApp</strong>
                    <p class="text-muted">0812-3456-7890</p>
                    <strong>Email</strong>
                    <p class="text-muted">ppdb@sekolahku.sch.id</p>
                    <strong>Alamat</strong>
                    <p class="text-muted">Jl. Pendidikan No.12, Kota Mandiri</p>
                    <strong>Jam Layanan</strong>
                    <p class="text-muted">Senin–Jumat, 08.00 – 15.00 WIB</p>
                </div>
            </div>

            {{-- FORM --}}
            <div class="col-md-7">
                <div class="p-4 rounded shadow-sm bg-white h-100">

                    {{-- Pesan sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <h5 class="fw-bold mb-3 text-primary">Kirim Pesan</h5>

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="fw-medium mb-1">Nama Lengkap</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="fw-medium mb-1">Email</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Pesan --}}
                        <div class="mb-3">
                            <label class="fw-medium mb-1">Pesan</label>
                            <textarea class="form-control @error('message') is-invalid @enderror"
                                      name="message"
                                      rows="4"
                                      required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol Kirim --}}
                        <button type="submit" class="btn w-100 fw-semibold text-white" style="background:#1b2cff; padding:10px;">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    document.querySelectorAll('a.nav-link[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            target.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
@endsection
