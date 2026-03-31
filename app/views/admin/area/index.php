<?php require_once 'app/views/admin/layout/header.php'; ?>

<h3>Kelola Area Parkir</h3>

<form method="POST" action="<?= BASE_URL ?>/index.php?url=AdminController/storeArea" class="form-box">
    <div class="form-row">
        <div class="form-group">
            <label>Nama Area</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" required>
        </div>
    </div>

    <div class="form-group">
        <label>Keterangan</label>
        <input type="text" name="keterangan">
    </div>

    <button type="submit" class="btn-primary">Tambah Area</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Nama Area</th>
            <th>Kapasitas</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['area'] as $a): ?>
        <tr>
            <td><?= $a['nama_area'] ?></td>
            <td><?= $a['kapasitas'] ?></td>
            <td><?= $a['keterangan'] ?></td>
            <td>
                <a href="<?= BASE_URL ?>/index.php?url=AdminController/deleteArea/<?= $a['id_area'] ?>" class="btn-danger"
                   onclick="return confirm('Hapus area ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'app/views/admin/layout/footer.php'; ?>
