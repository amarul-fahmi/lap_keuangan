<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM transaksi WHERE id='$id'"));

if(isset($_POST['update'])){

    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jenis = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];

    mysqli_query($conn, "
    UPDATE transaksi SET
    tanggal='$tanggal',
    keterangan='$keterangan',
    jenis='$jenis',
    jumlah='$jumlah'
    WHERE id='$id'
    ");

    header('Location:index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Transaksi</h2>

<form method="POST">

    <input type="date" name="tanggal"
    value="<?= $data['tanggal'] ?>">

    <input type="text" name="keterangan"
    value="<?= $data['keterangan'] ?>">

    <select name="jenis">
        <option value="Pemasukan"
        <?= $data['jenis']=='Pemasukan' ? 'selected' : '' ?>>
        Pemasukan
        </option>

        <option value="Pengeluaran"
        <?= $data['jenis']=='Pengeluaran' ? 'selected' : '' ?>>
        Pengeluaran
        </option>
    </select>

    <input type="number" name="jumlah"
    value="<?= $data['jumlah'] ?>">

    <button type="submit" name="update">
        Update
    </button>

</form>

</body>
</html>
