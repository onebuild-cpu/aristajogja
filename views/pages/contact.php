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
    $pageTitle = 'Hubungi Kami - BYD Arista Jogja (Mbak Ayu)';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Hubungi Mbak Ayu (0851-9087-9939), Sales Resmi BYD Arista Jogja Jl. Magelang Km. 5,5 Sleman untuk info harga OTR Yogyakarta, promo, simulasi kredit, dan test drive.';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="fw-bold mb-3">Hubungi BYD Arista Jogja</h1>
            <p class="lead text-muted mb-4">
                Ingin menanyakan daftar harga OTR Yogyakarta terbaru, promo bulan ini, simulasi kredit, atau menjadwalkan test drive unit BYD? Hubungi langsung konsultan penjualan resmi kami.
            </p>

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="badge bg-success mb-2">RESPON CEPAT VIA WHATSAPP</span>
                            <h2 class="h5 fw-bold mb-2">Mbak Ayu &mdash; Sales BYD Arista Jogja</h2>
                            <p class="text-muted small mb-3">
                                Konsultasi pemilihan unit (Atto 1, Dolphin, Atto 3, M6, Seal, Sealion 7, Danza D9), pengiriman e-brosur, hitungan DP &amp; cicilan, serta booking test drive.
                            </p>
                            <a href="https://wa.me/6285190879939?text=Halo%20Mbak%20Ayu%2C%20saya%20melihat%20website%20AristaJogja.com%20dan%20ingin%20tanya%20info%20unit%20BYD." target="_blank" rel="noopener noreferrer" class="btn btn-success fw-semibold w-100">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp: 0851-9087-9939
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="badge bg-info text-dark mb-2">LOKASI DEALER RESMI</span>
                            <h2 class="h5 fw-bold mb-2">Showroom BYD Arista Yogyakarta</h2>
                            <p class="text-muted small mb-3">
                                Jl. Magelang Km. 5,5, Kutu Tegal, Sinduadi, Kec. Mlati, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55284.
                            </p>
                            <a href="https://www.google.com/maps/search/?api=1&query=BYD+Arista+Jogja+Jl+Magelang+Km+5.5" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary fw-semibold w-100">
                                <i class="bi bi-geo-alt me-1"></i> Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Informasi Layanan &amp; Jam Operasional</h2>
                    <ul class="mb-3 small text-muted">
                        <li class="mb-2">
                            <strong class="text-dark">Jam Operasional Showroom:</strong> Senin–Sabtu pukul 08.30–17.00 WIB, Minggu pukul 09.00–15.00 WIB (konsultasi WhatsApp tetap dilayani setiap hari).
                        </li>
                        <li class="mb-2">
                            <strong class="text-dark">Cakupan Wilayah Pemesanan:</strong> Melayani pembelian unit baru BYD untuk seluruh wilayah Daerah Istimewa Yogyakarta (Kota Yogyakarta, Sleman, Bantul, Kulon Progo, Gunungkidul) dan sekitarnya.
                        </li>
                        <li class="mb-0">
                            <strong class="text-dark">Layanan Home Test Drive:</strong> Jika Anda berhalangan hadir ke showroom Jl. Magelang, silakan konfirmasi jadwal kepada Mbak Ayu agar unit test drive dapat diantarkan ke lokasi Anda.
                        </li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= $base ?>/test-drive" class="btn btn-primary btn-sm fw-semibold">Isi Form / Panduan Test Drive</a>
                        <a href="mailto:halo@aristajogja.com" class="btn btn-outline-secondary btn-sm">Email: halo@aristajogja.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>