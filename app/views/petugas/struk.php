<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir</title>

    <style>
        body {
            font-family: "Courier New", monospace;
            width: 280px;
            margin: auto;
            font-size: 14px;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        .bold {
            font-weight: bold;
        }

        button, .back {
            margin-top: 10px;
            width: 100%;
            padding: 6px;
            font-size: 14px;
        }

        @media print {
            button, .back {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="center bold">
    PARKIRAN<br>
    =====================
</div>

<div class="line"></div>

<div class="row">
    <span>Plat</span>
    <span><?= $data['struk']['plat_nomer'] ?></span>
</div>

<div class="row">
    <span>Jenis</span>
    <span><?= $data['struk']['jeniss_kendaraan'] ?></span>
</div>

<div class="row">
    <span>Area</span>
    <span><?= $data['struk']['nama_area'] ?></span>
</div>

<div class="line"></div>

<div class="row">
    <span>Masuk</span>
    <span><?= date('d/m H:i', strtotime($data['struk']['waktu_masuk'])) ?></span>
</div>

<div class="row">
    <span>Keluar</span>
    <span><?= date('d/m H:i', strtotime($data['struk']['waktu_keluar'])) ?></span>
</div>

<div class="row">
    <span>Durasi</span>
    <span><?= $data['struk']['durasi_jam'] ?> jam</span>
</div>

<div class="line"></div>

<div class="row bold">
    <span>TOTAL</span>
    <span>Rp <?= number_format($data['struk']['biaya_total']) ?></span>
</div>

<div class="line"></div>

<div class="center">
    Terima Kasih<br>
    Simpan Struk Ini
</div>

<button onclick="window.print()">🖨️ CETAK</button>
<a href="<?= BASE_URL ?>/index.php?url=PetugasController" class="back">Kembali</a>

</body>
</html>
