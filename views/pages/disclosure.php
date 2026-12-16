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
    $pageTitle = 'Penafian & Keterbukaan Informasi - BYD Arista Jogja';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Keterbukaan informasi dan penafian resmi situs AristaJogja.com sebagai portal informasi dan pemasaran unit BYD Arista Yogyakarta.';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="fw-bold mb-4">Penafian &amp; Keterbukaan Informasi</h1>

        <hr>

        <p><strong>AristaJogja.com</strong> merupakan situs informasi produk, edukasi kendaraan listrik, dan pemasaran resmi unit kendaraan BYD yang dikelola oleh <strong>Mbak Ayu</strong> selaku Sales Consultant resmi <strong>BYD Arista Jogja</strong> (Jl. Magelang Km. 5,5, Sleman, Daerah Istimewa Yogyakarta).</p>

        <h2 class="h4 mt-4">Informasi Harga, Spesifikasi &amp; Promo</h2>
        <p>Seluruh daftar harga On The Road (OTR) Yogyakarta, spesifikasi teknis kendaraan, warna unit, dan program promo yang ditampilkan di situs ini bersifat informatif dan dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya mengikuti kebijakan resmi BYD Motor Indonesia dan Arista Group.</p>

        <h2 class="h4 mt-4">Simulasi Kredit &amp; Transaksi Resmi</h2>
        <p>Perhitungan simulasi kredit maupun uang muka (DP) yang disampaikan merupakan estimasi awal. Seluruh transaksi pemesanan unit (SPK), pembayaran tanda jadi, pelunasan, maupun pencairan pembiayaan dilakukan secara resmi melalui rekening dealer PT Arista / BYD Arista Jogja sesuai prosedur administrasi yang berlaku.</p>

        <h2 class="h4 mt-4">Konfirmasi Resmi</h2>
        <p>Untuk memastikan rincian harga, ketersediaan unit, dan promo terbaru yang berlaku pada saat pemesanan, silakan konfirmasi langsung melalui WhatsApp resmi Mbak Ayu di <strong>0851-9087-9939</strong> atau datang langsung ke showroom BYD Arista Jogja.</p>
    </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>