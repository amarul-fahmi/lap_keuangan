<?php
include 'koneksi.php';

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');

$query = mysqli_query($conn, "
SELECT * FROM transaksi
WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'
ORDER BY tanggal DESC
");

$total_pemasukan = 0;
$total_pengeluaran = 0;
$data = [];

while($row = mysqli_fetch_assoc($query)){

    if($row['jenis'] == 'Pemasukan'){
        $total_pemasukan += $row['jumlah'];
    } else {
        $total_pengeluaran += $row['jumlah'];
    }

    $data[] = $row;
}

$saldo = $total_pemasukan - $total_pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Keuangan</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body class="bg-slate-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-8 text-white shadow-2xl mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h1 class="text-4xl font-bold mb-2">
                    Dashboard Keuangan
                </h1>

                <p class="text-indigo-100">
                    Kelola pemasukan dan pengeluaran bulanan
                </p>
            </div>

            <form method="GET">
                <input
                    type="month"
                    name="bulan"
                    value="<?= $bulan ?>"
                    class="bg-white text-black rounded-xl px-4 py-3"
                >

                <button
                    type="submit"
                    class="bg-black/30 hover:bg-black/50 transition px-5 py-3 rounded-xl font-semibold"
                >
                    Filter
                </button>
            </form>

        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-3xl p-6 shadow-lg border-l-8 border-green-500">
            <p class="text-slate-500 mb-2">Total Pemasukan</p>
            <h2 class="text-3xl font-bold text-green-600">
                Rp <?= number_format($total_pemasukan,0,',','.') ?>
            </h2>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-lg border-l-8 border-red-500">
            <p class="text-slate-500 mb-2">Total Pengeluaran</p>
            <h2 class="text-3xl font-bold text-red-600">
                Rp <?= number_format($total_pengeluaran,0,',','.') ?>
            </h2>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-lg border-l-8 border-blue-500">
            <p class="text-slate-500 mb-2">Saldo Akhir</p>
            <h2 class="text-3xl font-bold text-blue-600">
                Rp <?= number_format($saldo,0,',','.') ?>
            </h2>
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="bg-white rounded-3xl p-6 shadow-lg lg:col-span-1">

            <h2 class="text-2xl font-bold mb-6">
                Tambah Transaksi
            </h2>

            <form action="simpan.php" method="POST" id="formTransaksi" class="space-y-4">

                <input
                    type="date"
                    name="tanggal"
                    required
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3"
                >

                <input
                    type="text"
                    name="keterangan"
                    placeholder="Keterangan"
                    required
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3"
                >

                <select
                    name="jenis"
                    required
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3"
                >
                    <option value="">Pilih Jenis</option>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>

                <input
                    type="number"
                    name="jumlah"
                    placeholder="Jumlah"
                    required
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3"
                >

                <button
                    type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 transition text-white py-4 rounded-2xl font-semibold text-lg"
                >
                    Simpan Transaksi
                </button>

            </form>

        </div>

        <div class="bg-white rounded-3xl p-6 shadow-lg lg:col-span-2">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">
                    Riwayat Transaksi
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-4">Tanggal</th>
                            <th class="text-left py-4">Keterangan</th>
                            <th class="text-left py-4">Jenis</th>
                            <th class="text-left py-4">Jumlah</th>
                            <th class="text-center py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach($data as $d): ?>

                    <tr class="border-b hover:bg-slate-50 transition">

                        <td class="py-4">
                            <?= $d['tanggal'] ?>
                        </td>

                        <td>
                            <?= $d['keterangan'] ?>
                        </td>

                        <td>

                        <?php if($d['jenis'] == 'Pemasukan'): ?>

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Pemasukan
                            </span>

                        <?php else: ?>

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                Pengeluaran
                            </span>

                        <?php endif; ?>

                        </td>

                        <td class="font-semibold">
                            Rp <?= number_format($d['jumlah'],0,',','.') ?>
                        </td>

                        <td class="text-center space-x-2">

                            <a href="edit.php?id=<?= $d['id'] ?>">
                                <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-2 rounded-xl transition">
                                    Edit
                                </button>
                            </a>

                            <a href="hapus.php?id=<?= $d['id'] ?>"
                               onclick="return confirm('Yakin hapus data?')">
                                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
                                    Hapus
                                </button>
                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-3xl p-6 shadow-lg mt-8">

        <h2 class="text-2xl font-bold mb-6">
            Grafik Keuangan
        </h2>

        <canvas id="grafik"></canvas>

    </div>

</div>

<script>

const ctx = document.getElementById('grafik');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pemasukan', 'Pengeluaran'],
        datasets: [{
            data: [
                <?= $total_pemasukan ?>,
                <?= $total_pengeluaran ?>
            ],
            backgroundColor: [
                '#22c55e',
                '#ef4444'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Validasi form

document.getElementById('formTransaksi')
.addEventListener('submit', function(e){

    let jumlah = document.querySelector('input[name="jumlah"]').value;

    if(jumlah <= 0){
        alert('Jumlah harus lebih dari 0');
        e.preventDefault();
    }

});

</script>

</body>
</html>