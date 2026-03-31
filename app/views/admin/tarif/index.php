<?php require_once 'app/views/admin/layout/header.php'; ?>

<h3>Kelola Tarif Parkir</h3>

<form method="POST" action="<?= BASE_URL ?>/index.php?url=AdminController/storeTarif" class="form-box">
    <div class="form-row">
        <div class="form-group">
            <label>Jenis Kendaraan</label>
            <select name="jenis">
                <option value="Motor">Motor</option>
                <option value="Mobil">Mobil</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tarif per Jam</label>
            <input type="number" name="tarif" required>
        </div>
    </div>

    <button type="submit" class="btn-primary">Tambah Tarif</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Jenis Kendaraan</th>
            <th>Tarif / Jam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['tarif'] as $t): ?>
        <tr>
            <td><?= $t['jenis_kendaraan'] ?></td>
            <td>Rp <?= number_format($t['tarif_jam']) ?></td>
            <td>
                <a href="<?= BASE_URL ?>/index.php?url=AdminController/deleteTarif/<?= $t['id_tarif'] ?>" class="btn-danger"
                   onclick="return confirm('Hapus tarif?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'app/views/admin/layout/footer.php'; ?>
