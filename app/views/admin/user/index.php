<?php require_once 'app/views/admin/layout/header.php'; ?>

<h3>Manajemen User</h3>

<form method="POST" action="<?= BASE_URL ?>/index.php?url=AdminController/storeUser" class="form-box">
    <div class="form-row">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="owner">Owner</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn-primary">Tambah User</button>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Username</th>
            <th>Nama</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['users'] as $u): ?>
        <tr>
            <td><?= $u['username'] ?></td>
            <td><?= $u['nama_lengkap'] ?></td>
            <td><?= $u['role'] ?></td>
            <td>
                <a href="<?= BASE_URL ?>/index.php?url=AdminController/deleteUser/<?= $u['id_user'] ?>" class="btn-danger"
                   onclick="return confirm('Hapus user ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'app/views/admin/layout/footer.php'; ?>
