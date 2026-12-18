
<?php

require_once "../config/database.php";

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Mengambil data dari formulir
$id = $_POST['id_pengguna'] ?? '';
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validasi data
if (
    !ctype_digit((string)$id) ||
    $nama === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    header("Location: index.php?status=update_gagal");
    exit;
}

// Memeriksa apakah email sudah digunakan pengguna lain
$cek = $conn->prepare(
    "SELECT id_pengguna FROM pengguna
     WHERE email = ? AND id_pengguna != ?"
);

$cek->bind_param("si", $email, $id);
$cek->execute();

$hasil = $cek->get_result();

if ($hasil->num_rows > 0) {

    $cek->close();
    $conn->close();

    header("Location: index.php?status=email_terpakai");
    exit;
}

$cek->close();

// Memperbarui data pengguna
$stmt = $conn->prepare(
    "UPDATE pengguna SET nama = ?, email = ?
     WHERE id_pengguna = ?"
);

$stmt->bind_param("ssi", $nama, $email, $id);

try {

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        header("Location: index.php?status=update_sukses");
        exit;
    }

} catch (mysqli_sql_exception $e) {

    // Menangani jika terjadi email duplikat
    if ($e->getCode() == 1062) {
        $stmt->close();
        $conn->close();

        header("Location: index.php?status=email_terpakai");
        exit;
    }

    error_log($e->getMessage());
    die("Terjadi kesalahan saat memperbarui data.");
}

$stmt->close();
$conn->close();

?>
