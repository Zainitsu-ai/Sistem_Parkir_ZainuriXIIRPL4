<?php require_once 'app/config/config.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas Parkir</title>

    <!-- PANGGIL CSS DARI PUBLIC -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/petugas.css">
</head>
<body>

<div class="container">

    <div class="top-section">
        <h2>Dashboard Petugas Parkir</h2>

        <a class="btn-masuk"
           href="<?= BASE_URL ?>/index.php?url=PetugasController/masuk">
           + Parkir Masuk
        </a>
    </div>

    <hr>

    <!-- ================= MOTOR ================= -->
    <div class="card">
        <h3>🚲 Data Parkir Motor</h3>

        <table>
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Area</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($data['motor'])) : ?>
                    <?php foreach ($data['motor'] as $m): ?>
                        <tr>
                            <td><?= $m['plat_nomer'] ?></td>
                            <td><?= $m['nama_area'] ?></td>
                            <td><?= $m['waktu_masuk'] ?></td>
                            <td><?= $m['status'] ?></td>
                            <td>
                                <a class="btn-keluar"
                                   href="<?= BASE_URL ?>/index.php?url=PetugasController/keluar/<?= $m['id_parkir'] ?>"
                                   onclick="return confirm('Motor keluar?')">
                                   Keluar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="empty">Tidak ada data motor</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ================= MOBIL ================= -->
    <div class="card">
        <h3>🚗 Data Parkir Mobil</h3>

        <table>
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Area</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($data['mobil'])) : ?>
                    <?php foreach ($data['mobil'] as $m): ?>
                        <tr>
                            <td><?= $m['plat_nomer'] ?></td>
                            <td><?= $m['nama_area'] ?></td>
                            <td><?= $m['waktu_masuk'] ?></td>
                            <td><?= $m['status'] ?></td>
                            <td>
                                <a class="btn-keluar"
                                   href="<?= BASE_URL ?>/index.php?url=PetugasController/keluar/<?= $m['id_parkir'] ?>"
                                   onclick="return confirm('Mobil keluar?')">
                                   Keluar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="empty">Tidak ada data mobil</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="topbar">
            <a href="<?= BASE_URL ?>/AuthController/logout" class="logout-btn">Logout</a>
        </div>

</div>

</body>
</html>
