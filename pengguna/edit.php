
<?php

require_once "../config/database.php";

// Mengambil ID pengguna dari URL
$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit($id)) {
    die("ID pengguna tidak valid.");
}

// Mengambil data pengguna berdasarkan ID
$stmt = $conn->prepare(
    "SELECT * FROM pengguna WHERE id_pengguna = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$pengguna = $result->fetch_assoc();

if (!$pengguna) {
    die("Data pengguna tidak ditemukan.");
}

$stmt->close();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pengguna - SIMASET</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Data Pengguna</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden"
                       name="id_pengguna"
                       value="<?= htmlspecialchars($pengguna['id_pengguna']); ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Pengguna</label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= htmlspecialchars($pengguna['nama']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($pengguna['email']); ?>"
                           required>
                </div>

                <!-- Tombol Simpan dan Batal -->
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                         Batal
                    </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
