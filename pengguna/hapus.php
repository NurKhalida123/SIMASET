
<?php

require_once "../config/database.php";

// Memastikan permintaan berasal dari POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil ID pengguna dari form
$id = $_POST['id_pengguna'] ?? '';

// Validasi ID
if (!ctype_digit((string)$id) || $id === '') {
    die("ID pengguna tidak valid.");
}

// Menghapus data berdasarkan ID
$stmt = $conn->prepare(
    "DELETE FROM pengguna WHERE id_pengguna = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    if ($stmt->affected_rows > 0) {
        header("Location: index.php?status=hapus_sukses");
        exit;
    } else {
        header("Location: index.php?status=hapus_gagal");
        exit;
    }

} else {
    echo "Gagal menghapus data: " .
         htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();

?>
