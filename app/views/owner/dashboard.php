<?php require_once 'app/views/owner/layout/header.php'; ?>

<h2>Rekap Transaksi Parkir</h2>

<!-- FILTER -->
<form method="GET" action="<?= BASE_URL ?>/index.php">
    <input type="hidden" name="url" value="OwnerController/laporan">

    <div class="filter-box">
        <div>
            <label>Dari Tanggal</label>
            <input type="date" name="tgl_awal" value="<?= $_GET['tgl_awal'] ?? '' ?>">
        </div>

        <div>
            <label>Sampai Tanggal</label>
            <input type="date" name="tgl_akhir" value="<?= $_GET['tgl_akhir'] ?? '' ?>">
        </div>

        <div>
            <button type="submit" class="btn-filter">Filter</button>
        </div>
    </div>
</form>

<table class="table">
<thead>
<tr>
    <th>Plat</th>
    <th>Jenis</th>
    <th>Area</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Durasi</th>
    <th>Biaya</th>
</tr>
</thead>

<tbody>
<?php if (!empty($data['laporan'])): ?>
    <?php foreach ($data['laporan'] as $m): ?>
    <tr>
        <td><?= $m['plat_nomer']; ?></td>
        <td><?= $m['jeniss_kendaraan']; ?></td>
        <td><?= $m['nama_area']; ?></td>
        <td><?= $m['waktu_masuk']; ?></td>
        <td><?= $m['waktu_keluar']; ?></td>
        <td><?= $m['durasi_jam']; ?> jam</td>
        <td>Rp <?= number_format($m['biaya_total']); ?></td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="7">Tidak ada data</td>
</tr>
<?php endif; ?>
</tbody>
</table>

<h3>Total Pendapatan: Rp <?= number_format($data['total_pendapatan']) ?></h3>

<div class="topbar">
    <a href="<?= BASE_URL ?>/AuthController/logout" class="logout-btn">Logout</a>
</div>

<?php require_once 'app/views/owner/layout/footer.php'; ?>
