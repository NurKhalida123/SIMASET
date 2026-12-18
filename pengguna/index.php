
<?php

require_once "../config/database.php";

// Mengambil seluruh data pengguna
$stmt = $conn->prepare(
    "SELECT id_pengguna, nama, email
     FROM pengguna
     ORDER BY id_pengguna DESC"
);

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pengguna - SIMASET</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CSS Responsive -->
    <link rel="stylesheet" href="../assets/css/responsive.css">

    <style>

        /* TAMPILAN DASAR */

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

        /* HEADER */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .page-header h3 {
            margin-bottom: 5px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* TABEL */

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

            .page-header h3 {
                font-size: 22px;
            }

            .page-header p {
                font-size: 14px;
            }

            .header-actions {
                display: flex;
                flex-direction: column;
                width: 100%;
            }

            .header-actions .btn {
                width: 100%;
                font-size: 14px;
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

            .page-header h3 {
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
                font-size: 13px;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid main-content">

    <!-- HEADER DATA PENGGUNA -->

    <div class="page-header">

        <div>

            <h3>Data Pengguna</h3>

            <p class="text-muted mb-0">
                Daftar seluruh pengguna SIMASET
            </p>

        </div>

        <div class="header-actions">

            <a href="tambah.php" class="btn btn-primary">
                + Tambah Pengguna
            </a>

            <a href="../index.php" class="btn btn-secondary">
                Kembali ke Dashboard
            </a>

        </div>

    </div>


    <!-- TABEL DATA PENGGUNA -->

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead>

                        <tr>
                            <th>NO</th>
                            <th>ID Pengguna</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if ($result->num_rows > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($row = $result->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['id_pengguna']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['nama']); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['email']); ?>
                                    </td>

                                    <td>

                                        <!-- TOMBOL EDIT -->

                                        <a href="edit.php?id=<?= urlencode($row['id_pengguna']); ?>"
                                           class="btn btn-sm btn-primary">

                                            Edit

                                        </a>

                                        <!-- FORM HAPUS -->

                                        <form action="hapus.php"
                                              method="POST"
                                              class="d-inline delete-form">

                                            <input type="hidden"
                                                   name="id_pengguna"
                                                   value="<?= htmlspecialchars($row['id_pengguna']); ?>">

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

                                <td colspan="5" class="text-center">

                                    Tidak ada data pengguna.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- SWEETALERT2 -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener('DOMContentLoaded', function() {


    // =====================================
    // KONFIRMASI HAPUS PENGGUNA
    // =====================================

    document.querySelectorAll('.btn-hapus').forEach(function(button) {

        button.addEventListener('click', function() {

            const form = this.closest('.delete-form');

            Swal.fire({

                title: 'Apakah Anda yakin?',

                text: 'Data pengguna yang dihapus tidak dapat dikembalikan!',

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


    // =====================================
    // NOTIFIKASI TAMBAH, EDIT, DAN HAPUS
    // =====================================

    const params = new URLSearchParams(window.location.search);

    const status = params.get('status');


    const notifikasi = {

        tambah_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna berhasil ditambahkan.'
        },

        hapus_gagal: {
            icon: 'error',
            title: 'Gagal!',
         text: 'Data pengguna gagal dihapus atau tidak ditemukan.'
        },

        update_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna berhasil diperbarui.'
        },

        hapus_sukses: {
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data pengguna berhasil dihapus.'
        },

        email_terpakai: {
            icon: 'error',
            title: 'Email Sudah Digunakan!',
            text: 'Silakan gunakan alamat email yang berbeda.'
        },

        update_gagal: {
            icon: 'error',
            title: 'Gagal!',
            text: 'Data pengguna tidak valid atau gagal diperbarui.'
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

$stmt->close();
$conn->close();

?>
