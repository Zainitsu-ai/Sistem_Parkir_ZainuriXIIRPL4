<?php require_once 'app/views/admin/layout/header.php'; ?>

<h3>Kelola Kendaraan</h3>

<form method="POST" action="<?= BASE_URL ?>/index.php?url=AdminController/storeKendaraan" class="form-box">
    <div class="form-row">
        <div class="form-group">
            <label>Plat Nomor</label>
            <input type="text" name="plat" placeholder="B 1234 ABC" required>
        </div>
        <div class="form-group">
            <label>Jenis Kendaraan</label>
            <select name="jenis">
                <option value="Motor">Motor</option>
                <option value="Mobil">Mobil</option>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Warna</label>
            <input type="text" name="warna" required>
        </div>
        <div class="form-group">
            <label>Pemilik</label>
            <input type="text" name="pemilik" required>
        </div>
    </div>

    <button type="submit" class="btn-primary">Tambah Kendaraan</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Plat Nomor</th>
            <th>Jenis</th>
            <th>Warna</th>
            <th>Pemilik</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['kendaraan'] as $k): ?>
        <tr>
            <td><?= $k['plat_nomer'] ?></td>
            <td><?= $k['jeniss_kendaraan'] ?></td>
            <td><?= $k['warna'] ?></td>
            <td><?= $k['pemilik'] ?></td>
            <td>
                <a href="<?= BASE_URL ?>/index.php?url=AdminController/deleteKendaraan/<?= $k['id_kendaraan'] ?>" class="btn-danger"
                   onclick="return confirm('Hapus kendaraan ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'app/views/admin/layout/footer.php'; ?>
