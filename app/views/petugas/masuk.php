<?php require_once 'app/views/petugas/layout/header.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkir Masuk</title>

    <!-- PANGGIL CSS -->
    <link rel="stylesheet" href="<?= BASE_URL; ?>/public/css/petugas.css">
</head>
<body>

<h2>Parkir Masuk VIP</h2>

<div class="form-container">
    <form action="<?= BASE_URL; ?>/index.php?url=PetugasController/storeMasuk" method="POST">

        <div class="form-group">
            <label for="kendaraan">Kendaraan</label>
            <select name="id_kendaraan" id="kendaraan" required>
                <option value="">-- Pilih Kendaraan --</option>
                <?php foreach($data['kendaraan'] as $knd) : ?>
                    <option value="<?= $knd['id_kendaraan']; ?>">
                        <?= $knd['plat_nomer']; ?> - <?= $knd['jeniss_kendaraan']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="area">Area Parkir</label>
            <select name="id_area" id="area" required>
                <option value="">-- Pilih Area --</option>
                <?php foreach($data['area'] as $ara) : ?>
                    <option value="<?= $ara['id_area']; ?>">
                        <?= $ara['nama_area']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        </div>

        <button type="submit" class="btn-primary">Simpan</button>

    </form>
</div>

</body>
</html>

