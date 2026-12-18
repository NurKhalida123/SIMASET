
<?php

require_once "../config/database.php";

// Mengambil ID produk dari URL
$id = $_GET['id'] ?? '';

if (!ctype_digit($id) || $id == '0') {
    die("ID produk tidak valid!");
}

// Mengambil data produk berdasarkan ID
$stmt = $conn->prepare(
    "SELECT * FROM produk WHERE id_produk = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$produk = $result->fetch_assoc();

$stmt->close();

// Memeriksa apakah produk ditemukan
if (!$produk) {
    die("Data produk tidak ditemukan!");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Produk - SIMASET</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">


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

        .container {
            max-width: 800px;
        }

        @media (max-width: 576px) {
            .container {
                margin-top: 20px !important;
                padding: 0 15px;
            }

            .card-body {
                padding: 20px !important;
            }

            .form-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-12">

            <div class="card form-card shadow-sm">

                <div class="card-header">
                    <h4 class="mb-0">Edit Data Produk</h4>
                </div>

                <div class="card-body p-4">

                    <form action="update.php"
                          method="POST"
                          id="formEditProduk">

                        <!-- ID PRODUK -->
                        <input type="hidden"
                               name="id_produk"
                               value="<?= htmlspecialchars($produk['id_produk']); ?>">

                        <!-- NAMA PRODUK -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Produk
                            </label>

                            <input type="text"
                                   name="nama_produk"
                                   class="form-control"
                                   value="<?= htmlspecialchars($produk['nama_produk']); ?>"
                                   maxlength="100"
                                   required>

                        </div>

                        <!-- HARGA PRODUK -->
                        <div class="mb-3">

                            <label class="form-label">
                                Harga Produk (Rp)
                            </label>

                            <input type="number"
                                   name="harga"
                                   class="form-control"
                                   value="<?= htmlspecialchars($produk['harga']); ?>"
                                   min="0"
                                   step="1"
                                   required>

                        </div>

                        <!-- STOK PRODUK -->
                        <div class="mb-3">

    <label for="stok" class="form-label">
        Stok Produk
    </label>

    <input type="number"
           name="stok"
           id="stok"
           class="form-control"
           value="<?= htmlspecialchars($produk['stok']); ?>"
           step="1"
           required>

    <div class="form-text">
        Stok produk tidak boleh kurang dari 0.
    </div>

                        </div>

                        <!-- TOMBOL -->
                        <div class="form-actions">

                            <button type="submit"
                                    class="btn btn-primary">

                                Simpan Perubahan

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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

const form = document.getElementById('formEditProduk');
const inputStok = document.getElementById('stok');

form.addEventListener('submit', function(event) {

    const nilaiStok = inputStok.value.trim();
    const stok = Number(nilaiStok);

    // Validasi stok kosong atau bukan bilangan bulat
    if (nilaiStok === '' || !Number.isInteger(stok)) {

        event.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Stok Tidak Valid!',
            text: 'Stok harus berupa bilangan bulat.',
            confirmButtonText: 'Mengerti'
        });

        return;
    }

    // Validasi stok negatif
    if (stok < 0) {

        event.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Stok Tidak Valid!',
            text: 'Stok produk tidak boleh kurang dari 0.',
            confirmButtonText: 'Perbaiki Stok'
        }).then(() => {
            inputStok.focus();
            inputStok.select();
        });

        return;
    }

});

// Menampilkan alert jika PHP mengembalikan error
const params = new URLSearchParams(window.location.search);

if (params.get('error') === 'stok') {

    Swal.fire({
        icon: 'error',
        title: 'Stok Tidak Valid!',
        text: 'Stok produk tidak boleh kurang dari 0.',
        confirmButtonText: 'Perbaiki Stok'
    }).then(() => {
        inputStok.focus();
        inputStok.select();
    });

}

if (params.get('error') === 'data') {

    Swal.fire({
        icon: 'error',
        title: 'Data Tidak Valid!',
        text: 'Silakan periksa kembali nama dan harga produk.',
        confirmButtonText: 'Mengerti'
    });

}

if (params.get('error') === 'update_gagal') {

    Swal.fire({
        icon: 'error',
        title: 'Update Gagal!',
        text: 'Data produk gagal diperbarui.',
        confirmButtonText: 'Mengerti'
    });

}

</script>

</body>
</html>
