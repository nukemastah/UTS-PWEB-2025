<?php
$koneksi = mysqli_connect("localhost", "root", "", "uts");

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
    exit;
}

$bulan = date('m');
$tahun = date('y');


$query_last = mysqli_query($koneksi, "SELECT MAX(RIGHT(nonota,4)) AS last_no FROM hjual");
$data_last = mysqli_fetch_assoc($query_last);
$next_no = isset($data_last['last_no']) ? $data_last['last_no'] + 1 : 1;
$nonota = $bulan . $tahun . '/' . str_pad($next_no, 4, '0', STR_PAD_LEFT);

$query_pelanggan = mysqli_query($koneksi, "SELECT * FROM tpelanggan");

$query_barang = mysqli_query($koneksi, "SELECT * FROM tbarang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman 1</title>
</head>
<body>
    <h2>Transaksi Penjualan</h2>

    <form action="halaman2.php" method="post">
        <label>Pelanggan :</label>
        <select name="kodepelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($p = mysqli_fetch_assoc($query_pelanggan)) { ?>
                <option value="<?= $p['kodepelanggan']; ?>">
                    <?= $p['namapelanggan']; ?>
                </option>
            <?php } ?>
        </select>

        &nbsp;&nbsp;
        <label>Tanggal :</label>
        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required>

        <br><br>
        <label>Nonota :</label>
        <input type="text" name="nonota" value="<?= $nonota; ?>" readonly>

        <br><br>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Qty</th>
                <th>Harga</th>
            </tr>

            <?php while ($b = mysqli_fetch_assoc($query_barang)) { ?>
                <tr>
                    <td><?= $b['kodebarang']; ?></td>
                    <td><?= $b['namabarang']; ?></td>
                    <td>
                        <input type="number" name="qty[<?= $b['kodebarang']; ?>]" min="0" value="0">
                    </td>
                    <td><?= $b['harga']; ?></td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <input type="submit" name="submit" value="Submit">
    </form>

</body>
</html>
