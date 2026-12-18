
<?php

require_once "../config/database.php";

$pesanError = "";
$nama = "";
$email = "";

// Proses ketika tombol Simpan ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil dan membersihkan input
    $nama = trim($_POST['nama'] ?? "");
    $email = trim($_POST['email'] ?? "");

    // Validasi nama
    if (empty($nama)) {
        $pesanError = "Nama wajib diisi!";
    }

    // Validasi email
    elseif (empty($email)) {
        $pesanError = "Email wajib diisi!";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanError = "Format email tidak valid!";
    }

    else {

        // Memeriksa email duplikat
        $cek = $conn->prepare(
            "SELECT id_pengguna FROM pengguna WHERE email = ?"
        );

        $cek->bind_param("s", $email);
        $cek->execute();

        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {

            $pesanError = "Email sudah digunakan!";

        } else {

            // Menyimpan data pengguna
            $stmt = $conn->prepare(
                "INSERT INTO pengguna (nama, email) VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $nama, $email);

            if ($stmt->execute()) {

                header("Location: index.php?status=tambah_sukses");
                exit;

            } else {

                $pesanError = "Gagal menyimpan data pengguna.";
            }

            $stmt->close();
        }

        $cek->close();
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Pengguna</h4>
        </div>

        <div class="card-body">

            <form method="POST" novalidate>

                <div class="mb-3">
                    <label class="form-label">
                        Nama Pengguna
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama pengguna"
                        value="<?= htmlspecialchars($nama); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="contoh@email.com"
                        value="<?= htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<?php if (!empty($pesanError)): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: <?= json_encode($pesanError); ?>,
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#dc3545'
    });
</script>
<?php endif; ?>

</body>
</html>
