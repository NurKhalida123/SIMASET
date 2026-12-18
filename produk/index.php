
<?php

require_once "../config/database.php";

// Mengambil seluruh data produk
$query = $conn->query(
    "SELECT * FROM produk ORDER BY id_produk DESC"
);

if (!$query) {
    die("Gagal mengambil data: " . $conn->error);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Produk - SIMASET</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Responsive CSS -->
    <link rel="stylesheet" href="../assets/css/responsive.css">

    <style>

        body {
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        .main-content {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card-body {
            padding: 20px;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Tabel */
        .table thead th {
            background-color: #0d6efd;
            color: white;
            padding: 14px;
        }

        .table tbody td {
            padding: 12px;
        }

        .table-hover tbody tr:hover {
            background-color: #e7f1ff;
        }

        .table {
            border-color: #cfe2ff;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media (max-width: 768px) {

            .main-content {
                padding: 15px !important;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header h2 {
                font-size: 22px;
            }

            .page-header p {
                font-size: 14px;
                margin-bottom: 0;
            }

            .header-actions {
                display: flex;
                flex-direction: column;
                width: 100%;
            }

            .header-actions .btn {
                width: 100%;
            }

            .card-body {
                padding: 12px !important;
            }

            .table-responsive {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table {
                min-width: 650px;
            }

            .table th,
            .table td {
                font-size: 13px;
                padding: 10px;
                white-space: nowrap;
            }

        }

        /* RESPONSIVE HP KECIL */
        @media (max-width: 480px) {

            .main-content {
                padding: 10px !important;
            }

            .page-header h2 {
                font-size: 20px;
            }

            .card-body {
                padding: 10px !important;
            }

            .table th,
            .table td {
                font-size: 12px;
                padding: 8px;
            }

            .header-actions .btn {
                font-size: 14px;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid main-content">

    <!-- HEADER -->
    <div class="page-header">

        <div>
            <h2>Data Produk</h2>

            <p class="text-muted">
                Daftar seluruh produk SIMASET
            </p>
        </div>

        <div class="header-actions">

            <a href="tambah.php" class="btn btn-primary">
                + Tambah Produk
            </a>

            <a href="../index.php" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

        </div>

    </div>

    <!-- TABEL PRODUK -->
    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>ID Produk</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($query->num_rows > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($row = $query->fetch_assoc()): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($row['id_produk']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['nama_produk']); ?>
                                    </td>

                                    <td>
                                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['stok']); ?>
                                    </td>

                                    <td>

                                        <a href="edit.php?id=<?= urlencode($row['id_produk']); ?>"
                                           class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form action="hapus.php"
                                              method="POST"
                                              class="d-inline delete-form">

                                            <input type="hidden"
                                                   name="id_produk"
                                                   value="<?= htmlspecialchars($row['id_produk']); ?>">

                                            <button type="button"
                                                    class="btn btn-sm btn-danger btn-hapus">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data produk.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener('DOMContentLoaded', function() {

    // =================================
    // KONFIRMASI HAPUS PRODUK
    // =================================

    document.querySelectorAll('.btn-hapus').forEach(function(button) {

        button.addEventListener('click', function() {

            const form = this.closest('.delete-form');

            Swal.fire({

                title: 'Apakah Anda yakin?',

                text: 'Data produk yang dihapus tidak dapat dikembalikan!',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Ya, hapus!',

                cancelButtonText: 'Batal'

            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });


    // =================================
    // NOTIFIKASI TAMBAH, EDIT, HAPUS
    // =================================

    const params = new URLSearchParams(window.location.search);

    const status = params.get('status');

    const notifikasi = {

        tambah_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil ditambahkan.'
        },

        update_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil diperbarui.'
        },

        hapus_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Produk berhasil dihapus.'
        }

    };

    if (notifikasi[status]) {

        Swal.fire({

            icon: notifikasi[status].icon,

            title: notifikasi[status].title,

            text: notifikasi[status].text,

            confirmButtonText: 'OK',

            confirmButtonColor: '#198754'

        });

        // Membersihkan parameter URL
        window.history.replaceState(
            {},
            document.title,
            window.location.pathname
        );

    }

});

</script>

</body>
</html>

<?php
$query->free();
$conn->close();
?>
