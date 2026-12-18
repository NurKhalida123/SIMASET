
<?php

require_once "config/database.php";

// Menghitung jumlah pengguna
$stmtPengguna = $conn->prepare(
    "SELECT COUNT(*) AS total FROM pengguna"
);
$stmtPengguna->execute();
$totalPengguna = $stmtPengguna->get_result()->fetch_assoc()['total'];
$stmtPengguna->close();

// Menghitung jumlah produk
$stmtProduk = $conn->prepare(
    "SELECT COUNT(*) AS total FROM produk"
);
$stmtProduk->execute();
$totalProduk = $stmtProduk->get_result()->fetch_assoc()['total'];
$stmtProduk->close();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard SIMASET</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* SIDEBAR DESKTOP */
        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            color: white;
        }

        .sidebar a,
        .mobile-sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active,
        .mobile-sidebar a:hover,
        .mobile-sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        /* KONTEN */
        .content {
            padding: 25px;
            min-width: 0;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            height: 100%;
        }

        .stat-card h2 {
            font-size: 2rem;
            font-weight: 600;
        }

        /* SIDEBAR MOBILE */
        .offcanvas {
            background-color: #212529;
            color: white;
        }

        .offcanvas .btn-close {
            filter: invert(1);
        }

        /* RESPONSIVE HP */
        @media (max-width: 767.98px) {
            .content {
                padding: 16px;
            }

            .content h3 {
                font-size: 1.4rem;
            }

            .content h5 {
                font-size: 1.1rem;
            }

            .stat-card h2 {
                font-size: 1.7rem;
            }

            .dashboard-header {
                align-items: flex-start !important;
                gap: 12px;
            }

            .dashboard-header .badge {
                white-space: nowrap;
            }

            footer {
                font-size: 12px;
            }
        }

        @media (max-width: 380px) {
            .dashboard-header {
                flex-wrap: wrap;
            }
        }
    </style>

</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR DESKTOP -->
        <div class="col-md-3 col-lg-2 sidebar p-3 d-none d-md-block">

            <h4 class="text-center mb-4">
                SIMASET
            </h4>

            <hr>

            <a href="index.php" class="active">
                Dashboard
            </a>

            <a href="pengguna/index.php">
                Data Pengguna
            </a>

            <a href="produk/index.php">
                Data Produk
            </a>

        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-12 col-md-9 col-lg-10 content">

            <!-- HEADER DASHBOARD -->
            <div class="d-flex justify-content-between align-items-center mb-4 dashboard-header">

                <div class="d-flex align-items-start gap-3">

                    <!-- TOMBOL MENU MOBILE -->
                    <button
                        class="btn btn-dark d-md-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#sidebarMobile"
                        aria-controls="sidebarMobile">

                        ☰

                    </button>

                    <div>
                        <h3 class="mb-1">Dashboard</h3>

                        <p class="text-muted mb-0">
                            Selamat datang di Sistem SIMASET
                        </p>
                    </div>

                </div>

                <span class="badge bg-primary p-2">
                    Administrator
                </span>

            </div>

            <!-- SIDEBAR MOBILE -->
            <div class="offcanvas offcanvas-start"
                 tabindex="-1"
                 id="sidebarMobile"
                 aria-labelledby="sidebarMobileLabel">

                <div class="offcanvas-header">

                    <h4 class="offcanvas-title" id="sidebarMobileLabel">
                        SIMASET
                    </h4>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="offcanvas"
                        aria-label="Close">
                    </button>

                </div>

                <div class="offcanvas-body mobile-sidebar">

                    <hr>

                    <a href="index.php" class="active">
                        Dashboard
                    </a>

                    <a href="pengguna/index.php">
                        Data Pengguna
                    </a>

                    <a href="produk/index.php">
                        Data Produk
                    </a>

                </div>

            </div>

            <!-- KARTU STATISTIK -->
            <div class="row g-3 g-md-4">

                <!-- TOTAL PENGGUNA -->
                <div class="col-12 col-md-6">

                    <div class="card stat-card shadow-sm">
                        <div class="card-body p-4">

                            <h6 class="text-muted">
                                Total Pengguna
                            </h6>

                            <h2 class="text-primary">
                                <?= $totalPengguna; ?>
                            </h2>

                            <a href="pengguna/index.php"
                               class="btn btn-sm btn-primary">

                                Kelola Pengguna

                            </a>

                        </div>
                    </div>

                </div>

                <!-- TOTAL PRODUK -->
                <div class="col-12 col-md-6">

                    <div class="card stat-card shadow-sm">
                        <div class="card-body p-4">

                            <h6 class="text-muted">
                                Total Produk
                            </h6>

                            <h2 class="text-success">
                                <?= $totalProduk; ?>
                            </h2>

                            <a href="produk/index.php"
                               class="btn btn-sm btn-success">

                                Kelola Produk

                            </a>

                        </div>
                    </div>

                </div>

            </div>

            <!-- INFORMASI SISTEM -->
            <div class="card mt-4 shadow-sm border-0">

                <div class="card-body p-4">

                    <h5>Informasi Sistem</h5>

                    <p class="text-muted mb-0">
                        SIMASET merupakan aplikasi untuk
                        mengelola data pengguna dan produk
                        secara terstruktur.
                    </p>

                </div>

            </div>

            <!-- FOOTER -->
            <footer class="text-center text-muted mt-5">
                &copy; 2026 SIMASET - Sistem Manajemen Multi-Tabel
            </footer>

        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
