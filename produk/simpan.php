
<?php

require_once "../config/database.php";

// Memeriksa apakah formulir dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_produk = trim($_POST['nama_produk'] ?? "");
    $harga = trim($_POST['harga'] ?? "");
    $stok = trim($_POST['stok'] ?? "");

    // Validasi nama produk
    if ($nama_produk === "") {
        header("Location: tambah.php?error=nama_kosong");
        exit;
    }

    // Validasi harga
    elseif ($harga === "" || !ctype_digit($harga)) {
        header("Location: tambah.php?error=harga_invalid");
        exit;
    }

    // Validasi stok
    elseif ($stok === "" || !ctype_digit($stok)) {
        header("Location: tambah.php?error=stok_invalid");
        exit;
    }

    else {

        // Menyiapkan query penyimpanan
        $stmt = $conn->prepare(
            "INSERT INTO produk (nama_produk, harga, stok)
             VALUES (?, ?, ?)"
        );

        $harga = (int) $harga;
        $stok = (int) $stok;

        $stmt->bind_param(
            "sii",
            $nama_produk,
            $harga,
            $stok
        );

        if ($stmt->execute()) {

            header("Location: index.php?status=tambah_sukses");
            exit;

        } else {

            header("Location: tambah.php?error=simpan_gagal");
            exit;
        }

        $stmt->close();
    }

} else {

    header("Location: tambah.php");
    exit;
}

?>
