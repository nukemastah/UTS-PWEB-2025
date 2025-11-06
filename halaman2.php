<?php
$koneksi = mysqli_connect("localhost", "root", "", "uts");
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit;
}

$kodepelanggan = $_POST['kodepelanggan'];
$tanggal = $_POST['tanggal'];
$nonota = $_POST['nonota'];
$qty_data = $_POST['qty'];

$q_pelanggan = mysqli_query($koneksi, "SELECT * FROM tpelanggan WHERE kodepelanggan='$kodepelanggan'");
$d_pelanggan = mysqli_fetch_assoc($q_pelanggan);

$total = 0;
$barang_dibeli = [];

foreach ($qty_data as $kodebarang => $qty) {
    if ($qty > 0) {
        $q_barang = mysqli_query($koneksi, "SELECT * FROM tbarang WHERE kodebarang='$kodebarang'");
        $d_barang = mysqli_fetch_assoc($q_barang);

        if ($d_barang['stok'] < $qty) {
            echo "<script>alert('Stok barang {$d_barang['namabarang']} tidak cukup!'); window.location='halaman1.php';</script>";
            exit;
        }

        $subtotal = $qty * $d_barang['harga'];
        $total += $subtotal;

        $barang_dibeli[] = [
            'kodebarang' => $kodebarang,
            'namabarang' => $d_barang['namabarang'],
            'qty' => $qty,
            'harga' => $d_barang['harga'],
            'subtotal' => $subtotal
        ];
    }
}

mysqli_query($koneksi, "INSERT INTO hjual (nonota, tanggal, kodepelanggan, total)
                        VALUES ('$nonota', '$tanggal', '$kodepelanggan', '$total')");

foreach ($barang_dibeli as $brg) {
    $kodebarang = $brg['kodebarang'];
    $qty = $brg['qty'];
    $harga = $brg['harga'];

    mysqli_query($koneksi, "INSERT INTO djual (nonota, kodebarang, qty, harga)
                            VALUES ('$nonota', '$kodebarang', '$qty', '$harga')");

    mysqli_query($koneksi, "UPDATE tbarang SET stok = stok - $qty WHERE kodebarang='$kodebarang'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman 2</title>
</head>
<body>
    <h2>Transaksi Penjualan</h2>
    <p>Pelanggan: <?= $d_pelanggan['kodepelanggan']; ?> - <?= $d_pelanggan['namapelanggan']; ?></p>
    <p>Tanggal: <?= date("d F Y", strtotime($tanggal)); ?></p>
    <p>Nonota: <?= $nonota; ?></p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php foreach ($barang_dibeli as $brg) { ?>
            <tr>
                <td><?= $brg['kodebarang']; ?></td>
                <td><?= $brg['namabarang']; ?></td>
                <td><?= $brg['qty']; ?></td>
                <td><?= number_format($brg['harga'], 0, ',', '.'); ?></td>
                <td><?= number_format($brg['subtotal'], 0, ',', '.'); ?></td>
            </tr>
        <?php } ?>
        <tr>
            <td colspan="4" align="right"><b>TOTAL</b></td>
            <td><b><?= number_format($total, 0, ',', '.'); ?></b></td>
        </tr>
    </table>

    <br>
    <form action="halaman1.php" method="get">
        <input type="submit" value="Submit">
    </form>
</body>
</html>
