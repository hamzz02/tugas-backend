<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Alat Sewa Band</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        table { border-collapse: collapse; }
        table td { padding: 8px; }
        input[type="text"], input[type="number"], textarea, select { width: 95%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        input[type="submit"] { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>Formulir Inventaris Alat Sewa Band</h2>
    <hr>
    <?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    include_once('Form.php');

    $form = new Form('submit.php', 'Tambah Alat Sewa');

    // Menambahkan field dengan flag 'required' pada Nama Alat
    $form->addField('nama_alat', 'Nama Alat', 'text', null, true);
    $form->addField('merk', 'Merk / Brand', 'text');

    $kategori_options = ['Gitar & Bass', 'Drum & Perkusi', 'Keyboard & Piano', 'Sound System', 'Microphone', 'Amplifier', 'Mixing Console', 'Speaker & Monitor', 'Efek & Processor', 'Aksesoris'];
    $form->addField('kategori', 'Kategori Alat', 'select', $kategori_options);

    $form->addField('sub_kategori', 'Sub Kategori (cth: Gitar Elektrik)', 'text');

    $kondisi_options = ['Excellent', 'Very Good', 'Good', 'Fair', 'Need Repair'];
    $form->addField('kondisi', 'Kondisi Alat', 'radio', $kondisi_options);

    $form->addField('harga_per_hari', 'Harga Sewa / Hari (Rp)', 'number');
    $form->addField('harga_per_minggu', 'Harga Sewa / Minggu (Rp)', 'number');
    $form->addField('harga_per_bulan', 'Harga Sewa / Bulan (Rp)', 'number');
    $form->addField('deposit', 'Deposit / Jaminan (Rp)', 'number');

    $kelengkapan_options = ['Kabel Original', 'Hardcase/Softcase', 'Stand/Dudukan', 'Manual Book', 'Charger/Adaptor', 'Spare Parts', 'Cleaning Kit'];
    $form->addField('kelengkapan', 'Kelengkapan', 'checkbox', $kelengkapan_options);

    $form->addField('spesifikasi', 'Spesifikasi Teknis', 'textarea');
    $form->addField('deskripsi', 'Deskripsi & Catatan', 'textarea');

    $ketersediaan_options = ['Tersedia', 'Disewa', 'Dalam Perbaikan', 'Tidak Tersedia'];
    $form->addField('ketersediaan', 'Status Ketersediaan', 'radio', $ketersediaan_options);

    $form->addField('lokasi', 'Lokasi Penyimpanan', 'text');

    $minimal_sewa_options = ['1 Hari', '3 Hari', '1 Minggu', '2 Minggu', '1 Bulan'];
    $form->addField('minimal_sewa', 'Minimal Periode Sewa', 'select', $minimal_sewa_options);

    $syarat_options = ['Wajib KTP/Identitas', 'Pembayaran di Muka', 'Asuransi Wajib', 'Hanya untuk Indoor', 'Perlu Teknisi', 'Tidak Boleh Dipindahkan'];
    $form->addField('syarat_khusus', 'Syarat & Ketentuan', 'checkbox', $syarat_options);

    // Menampilkan form yang sudah didefinisikan
    $form->displayForm();
    ?>
</div>

</body>
</html>