
<?php

require_once "../config/database.php";

// Memeriksa metode pengiriman
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil data formulir
$id = $_POST['id_produk'] ?? '';
$nama_produk = trim($_POST['nama_produk'] ?? '');
$harga = $_POST['harga'] ?? '';
$stok = trim($_POST['stok'] ?? '');

// Validasi ID produk
if (!ctype_digit((string)$id) || $id == '0') {
    header("Location: index.php");
    exit;
}

// Jika stok kosong atau bukan bilangan bulat
if (!preg_match('/^-?\d+$/', $stok)) {
    header("Location: edit.php?id=" . urlencode($id) . "&error=stok");
    exit;
}

// Mengubah stok menjadi integer
$stok = (int)$stok;

// Validasi stok tidak boleh negatif
if ($stok < 0) {
    header("Location: edit.php?id=" . urlencode($id) . "&error=stok");
    exit;
}

// Validasi nama dan harga
if (
    $nama_produk == '' ||
    !ctype_digit((string)$harga)
) {
    header("Location: edit.php?id=" . urlencode($id) . "&error=data");
    exit;
}

// Mengubah harga dan ID menjadi integer
$harga = (int)$harga;
$id = (int)$id;

// Menyiapkan query UPDATE
$stmt = $conn->prepare(
    "UPDATE produk
     SET nama_produk = ?, harga = ?, stok = ?
     WHERE id_produk = ?"
);

// Mengikat parameter
$stmt->bind_param(
    "siii",
    $nama_produk,
    $harga,
    $stok,
    $id
);

// Menjalankan query
if ($stmt->execute()) {

    $stmt->close();

    header("Location: index.php?status=update_sukses");
    exit;

} else {

    $stmt->close();

    header("Location: edit.php?id=" . urlencode($id) . "&error=update_gagal");
    exit;

}

?>
