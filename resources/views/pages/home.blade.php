
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeamFound - Temukan Partner Proyekmu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container py-2">
            <a class="navbar-brand fw-bold fs-4" href="/">
                Team<span class="text-primary">Found.</span>
            </a>

            <div class="ms-auto d-flex gap-2">
                <a href="#" class="btn btn-outline-primary">Masuk</a>
                <a href="#" class="btn btn-primary">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container py-5">
        <div class="row align-items-center min-vh-75">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary mb-3">
                    Kolaborasi Jadi Lebih Mudah
                </span>

                <h1 class="display-4 fw-bold">
                    Temukan Partner,
                    <span class="text-primary">Bangun Proyek</span>
                    Bersama!
                </h1>

                <p class="lead text-secondary mt-3">
                    TeamFound membantu mahasiswa menemukan partner
                    proyek berdasarkan keahlian, minat, dan kebutuhan tim.
                </p>

                <div class="mt-4">
                    <a href="#" class="btn btn-primary btn-lg me-2">
                        Temukan Partner
                    </a>
                    <a href="#" class="btn btn-outline-secondary btn-lg">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>

            <div class="col-lg-5 text-center mt-5 mt-lg-0">
                <i class="bi bi-people-fill text-primary"
                   style="font-size: 180px;"></i>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="bg-light py-5">
        <div class="container text-center">
            <h2 class="fw-bold">Mengapa TeamFound?</h2>
            <p class="text-secondary mb-5">
                Temukan kemudahan dalam membentuk tim proyek.
            </p>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <i class="bi bi-person-check text-primary fs-1"></i>
                        <h5 class="fw-bold mt-3">Cari Partner</h5>
                        <p class="text-secondary">
                            Temukan mahasiswa berdasarkan keahlian dan minat.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <i class="bi bi-kanban text-primary fs-1"></i>
                        <h5 class="fw-bold mt-3">Kelola Proyek</h5>
                        <p class="text-secondary">
                            Buat proyek dan tentukan kebutuhan anggota tim.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 p-4">
                        <i class="bi bi-people text-primary fs-1"></i>
                        <h5 class="fw-bold mt-3">Bangun Tim</h5>
                        <p class="text-secondary">
                            Berkolaborasi dengan anggota yang tepat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 text-center">
        <p class="text-secondary mb-0">
            &copy; 2026 TeamFound. All Rights Reserved.
        </p>
    </footer>

</body>
</html>
