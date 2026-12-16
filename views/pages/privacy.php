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
    $pageTitle = 'Kebijakan Privasi - BYD Arista Jogja';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Kebijakan privasi pengelolaan data pengunjung dan calon pelanggan di situs resmi BYD Arista Jogja (AristaJogja.com).';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="fw-bold mb-4">Kebijakan Privasi</h1>

        <hr>

        <h2 class="h4 mt-4">Pendahuluan</h2>
        <p><strong>AristaJogja.com</strong> (BYD Arista Jogja) menghormati dan melindungi privasi setiap pengunjung. Kebijakan ini menjelaskan bagaimana informasi dikumpulkan dan digunakan saat Anda mengakses situs maupun menghubungi konsultan penjualan kami.</p>

        <h2 class="h4 mt-4">Informasi yang Kami Kumpulkan</h2>
        <p>Kami dapat mengumpulkan informasi teknis non-pribadi seperti jenis browser, halaman yang dikunjungi, dan waktu kunjungan. Apabila Anda menghubungi kami untuk permintaan brosur, simulasi kredit, atau jadwal test drive, kami hanya menggunakan data yang Anda berikan secara sukarela (seperti nama, nomor WhatsApp, dan tipe unit BYD yang diminati).</p>

        <h2 class="h4 mt-4">Tujuan Penggunaan Data</h2>
        <p>Data yang Anda kirimkan digunakan semata-mata untuk menindaklanjuti permintaan informasi produk BYD, penjadwalan test drive, penghitungan simulasi pembiayaan, serta layanan purna jual resmi di BYD Arista Jogja. Kami tidak menjual atau menyewakan data pribadi Anda kepada pihak ketiga di luar kepentingan administrasi pemesanan resmi.</p>

        <h2 class="h4 mt-4">Cookie &amp; Analitik Situs</h2>
        <p>Situs ini dapat menggunakan cookie dan layanan analitik standar (seperti Google Analytics) untuk memahami minat pembaca terhadap unit dan artikel kendaraan listrik BYD.</p>

        <h2 class="h4 mt-4">Tautan Pihak Ketiga</h2>
        <p>Situs ini menyediakan tautan langsung menuju layanan WhatsApp, Google Maps, dan media sosial resmi. Penggunaan layanan eksternal tersebut tunduk pada kebijakan privasi masing-masing platform.</p>

        <h2 class="h4 mt-4">Hubungi Kami</h2>
        <p>Untuk pertanyaan terkait privasi atau pembaruan data komunikasi Anda, silakan hubungi Mbak Ayu melalui WhatsApp di <strong>0851-9087-9939</strong> atau email ke <strong>halo@aristajogja.com</strong>.</p>
    </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>