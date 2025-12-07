<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nim            = htmlspecialchars($_POST['nim']);
    $nama           = htmlspecialchars($_POST['nama']);
    $umur           = htmlspecialchars($_POST['umur']);
    $tempat_lahir   = htmlspecialchars($_POST['tempat_lahir']);
    $tanggal_lahir  = htmlspecialchars($_POST['tanggal_lahir']);
    $no_hp          = htmlspecialchars($_POST['no_hp']);
    $alamat         = htmlspecialchars($_POST['alamat']);
    $email          = htmlspecialchars($_POST['email']);
    $kota           = htmlspecialchars($_POST['kota']);
    $jk             = htmlspecialchars($_POST['jk']);
    $status         = htmlspecialchars($_POST['status']);
    $hobi           = $_POST['hobi'] ?? [];
} else {
    echo "Tidak ada data yang dikirim!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Data</title>
    <link rel="stylesheet" href="pink_result.css">
</head>
<body>

<div class="container">
    
    <h1 class="title">✨ Data Anda Berhasil Dikirim ✨</h1>
    <p class="subtitle">Berikut adalah informasi yang telah Anda masukkan</p>

    <div class="result-card">
        <div class="item"><span>📌 NIM</span><p><?= $nim ?></p></div>
        <div class="item"><span>👤 Nama</span><p><?= $nama ?></p></div>
        <div class="item"><span>🎂 Umur</span><p><?= $umur ?></p></div>
        <div class="item"><span>📍 Tempat Lahir</span><p><?= $tempat_lahir ?></p></div>
        <div class="item"><span>🗓️ Tanggal Lahir</span><p><?= $tanggal_lahir ?></p></div>
        <div class="item"><span>📱 No HP</span><p><?= $no_hp ?></p></div>
        <div class="item"><span>🏡 Alamat</span><p><?= $alamat ?></p></div>
        <div class="item"><span>📧 Email</span><p><?= $email ?></p></div>
        <div class="item"><span>🌆 Kota</span><p><?= $kota ?></p></div>
        <div class="item"><span>🚻 Jenis Kelamin</span><p><?= $jk ?></p></div>
        <div class="item"><span>💼 Status</span><p><?= $status ?></p></div>
        <div class="item"><span>💗 Hobi</span>
            <p><?= !empty($hobi) ? implode(", ", array_map("htmlspecialchars", $hobi)) : "Tidak ada" ?></p>
        </div>
    </div>

    <a href="F_POST.html">
        <button class="btn-back">← Kembali ke Form</button>
    </a>

</div>

</body>
</html>
