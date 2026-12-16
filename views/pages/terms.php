<?php
$base = '';
if (isset($GLOBALS['base'])) {
    $base = $GLOBALS['base'];
}
$nonce = '';
if (isset($GLOBALS['csp_nonce'])) {
    $nonce = $GLOBALS['csp_nonce'];
}
if (!isset($pageTitle)) {
    $pageTitle = 'Syarat & Ketentuan - BYD Arista Jogja';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Syarat dan ketentuan penggunaan situs informasi dan layanan penjualan BYD Arista Jogja (AristaJogja.com).';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="fw-bold mb-4">Syarat &amp; Ketentuan</h1>

        <hr>

        <h2 class="h4 mt-4">Penerimaan Syarat</h2>
        <p>Dengan mengakses dan menggunakan situs <strong>AristaJogja.com</strong>, Anda dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku di halaman ini.</p>

        <h2 class="h4 mt-4">Penggunaan Situs</h2>
        <p>Situs ini disediakan sebagai sarana informasi resmi, tampilan showroom virtual 3D, e-brosur, dan layanan konsultasi penjualan unit kendaraan listrik BYD untuk wilayah Yogyakarta dan sekitarnya. Anda setuju untuk menggunakan situs ini hanya untuk tujuan yang sah.</p>

        <h2 class="h4 mt-4">Akurasi Spesifikasi &amp; Harga</h2>
        <p>Kami berupaya menyajikan spesifikasi teknis, fitur kendaraan, dan estimasi harga OTR Yogyakarta seakurat mungkin. Namun, detail spesifikasi maupun harga dapat berubah sewaktu-waktu sesuai pembaruan resmi dari pabrikan dan dealer tanpa kewajiban pemberitahuan terlebih dahulu.</p>

        <h2 class="h4 mt-4">Hak Kekayaan Intelektual</h2>
        <p>Seluruh artikel, tata letak, dan konten editorial di AristaJogja.com dilindungi oleh hukum hak cipta. Nama, logo, dan merek dagang <strong>BYD</strong>, <strong>DENZA</strong>, serta seluruh nama model kendaraan merupakan milik sah pemegang merek masing-masing.</p>

        <h2 class="h4 mt-4">Batasan Tanggung Jawab</h2>
        <p>AristaJogja.com tidak bertanggung jawab atas kerugian langsung maupun tidak langsung yang timbul akibat penafsiran informasi tanpa konfirmasi resmi terlebih dahulu kepada tim penjualan BYD Arista Jogja.</p>
    </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>