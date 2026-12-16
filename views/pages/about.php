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
    $pageTitle = 'Tentang BYD Arista Jogja - Dealer Resmi BYD Yogyakarta';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Profil resmi BYD Arista Jogja di Jl. Magelang Km. 5,5 Sleman, Yogyakarta. Layanan penjualan unit baru BYD, test drive, kredit, dan purna jual bersama Mbak Ayu.';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="row mb-5">
            <div class="col-12">
                <span class="badge bg-info text-dark fw-semibold mb-2 px-3 py-2">DEALER RESMI BYD YOGYAKARTA</span>
                <h1 class="fw-bold mb-3">Tentang BYD Arista Jogja</h1>
                <p class="text-muted lead">
                    <strong>AristaJogja.com</strong> merupakan portal informasi dan layanan penjualan resmi <strong>BYD Arista Jogja</strong> yang berlokasi di <strong>Jl. Magelang Km. 5,5, Sinduadi, Mlati, Sleman, Yogyakarta</strong>. Kami membantu masyarakat Yogyakarta dan sekitarnya beralih ke kendaraan listrik modern dengan proses yang mudah, transparan, dan terpercaya.
                </p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Layanan Utama Kami</h2>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-2">Penjualan Unit Baru BYD</h3>
                        <p class="text-muted small mb-0">
                            Melayani pemesanan seluruh lini kendaraan listrik resmi BYD Indonesia, mulai dari <strong>BYD Atto 1, Dolphin, Atto 3, M6, Seal, Sealion 7, hingga Denza D9</strong> dengan garansi resmi pabrik.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-2">Jadwal Test Drive Fleksibel</h3>
                        <p class="text-muted small mb-0">
                            Rasakan langsung performa, kenyamanan kabin, dan teknologi Blade Battery BYD melalui sesi test drive di showroom maupun layanan antar unit ke rumah atau kantor Anda di area DIY.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="card h-100 border">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-2">Simulasi Kredit &amp; Tukar Tambah</h3>
                        <p class="text-muted small mb-0">
                            Konsultasi skema pembayaran tunai maupun kredit dengan DP ringan, bunga kompetitif dari berbagai leasing rekanan, serta bantuan penilaian tukar tambah (trade-in) mobil lama Anda.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 border">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-2">Edukasi &amp; Ekosistem EV</h3>
                        <p class="text-muted small mb-0">
                            Pendampingan lengkap seputar pemasangan <em>home charging</em>, titik SPKLU di Yogyakarta dan jalur lintas kota, hingga perawatan berkala kendaraan listrik BYD.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <div class="p-4 rounded-3 bg-light border">
                    <h2 class="h4 fw-bold mb-2">Pendampingan Langsung Bersama Mbak Ayu</h2>
                    <p class="text-muted small mb-2">
                        Seluruh informasi brosur, daftar harga OTR Yogyakarta terbaru, simulasi angsuran, dan jadwal test drive di situs ini dikelola langsung oleh <strong>Mbak Ayu</strong> selaku Sales Consultant resmi BYD Arista Jogja.
                    </p>
                    <p class="text-muted small mb-3">
                        <strong>Alamat Showroom:</strong> Jl. Magelang Km. 5,5, Kutu Tegal, Sinduadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55284.
                    </p>
                    <a href="https://wa.me/6285190879939?text=Halo%20Mbak%20Ayu%2C%20saya%20ingin%20bertanya%20tentang%20unit%20BYD%20Arista%20Jogja." target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp Mbak Ayu (0851-9087-9939)
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-2 flex-wrap justify-content-center">
                    <a href="<?= $base ?>/test-drive" class="btn btn-primary">Jadwalkan Test Drive</a>
                    <a href="<?= $base ?>/artikel" class="btn btn-outline-primary">Baca Artikel &amp; Promo</a>
                    <a href="<?= $base ?>/contact" class="btn btn-outline-secondary">Hubungi Kami</a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>