
<?php
require_once "../config/database.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

          <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background-color: #f4f6f9;
        }

        .form-card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            padding: 18px;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }
    </style>


<script>
document.addEventListener('DOMContentLoaded', function() {

    const params = new URLSearchParams(window.location.search);
    const error = params.get('error');

    let pesan = '';

    switch (error) {

        case 'nama_kosong':
            pesan = 'Nama produk wajib diisi!';
            break;

        case 'harga_invalid':
            pesan = 'Harga produk harus diisi dengan angka yang valid!';
            break;

        case 'stok_invalid':
            pesan = 'Stok produk harus diisi dengan angka yang valid!';
            break;

        case 'simpan_gagal':
            pesan = 'Terjadi kesalahan saat menyimpan produk.';
            break;
    }

    if (pesan !== '') {

        Swal.fire({
            icon: 'error',
            title: 'Input Tidak Valid!',
            text: pesan,
            confirmButtonText: 'Perbaiki',
            confirmButtonColor: '#dc3545'
        });

        window.history.replaceState(
            {},
            document.title,
            window.location.pathname
        );
    }

});
</script>

</body>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card form-card shadow-sm">

                <div class="card-header">
                    <h4 class="mb-0">Tambah Data Produk</h4>
                </div>

                <div class="card-body p-4">

                    <form action="simpan.php" method="POST" novalidate>

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text"
                                   name="nama_produk"
                                   class="form-control"
                                   placeholder="Masukkan nama produk"
                                   maxlength="100"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Produk (Rp)</label>
                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   placeholder="Masukkan harga produk"
                                   min="0"
                                   step="1"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Stok Produk</label>
                            <input type="number"
                                   name="stok"
                                   class="form-control"
                                   placeholder="Masukkan jumlah stok"
                                   min="0"
                                   step="1"
                                   required>
                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary">
                                Simpan Produk
                            </button>

                            <a href="index.php"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>

