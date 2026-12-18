
<?php

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_produk = $_POST['id_produk'] ?? '';

    if (!ctype_digit((string)$id_produk) || $id_produk === '') {
        die("ID produk tidak valid!");
    }

    $stmt = $conn->prepare(
        "DELETE FROM produk WHERE id_produk = ?"
    );

    $stmt->bind_param("i", $id_produk);

    if ($stmt->execute()) {
        header("Location: index.php?status=hapus_sukses");
        exit;
    } else {
        echo "Gagal menghapus produk: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
