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
    $pageTitle = 'Hubungi Kami - GudangPC';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Hubungi tim GudangPC untuk pertanyaan seputar perbandingan harga komponen PC, laptop, gadget, kerja sama toko & merek, atau bantuan akun member.';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="fw-bold mb-3">Hubungi Kami</h1>
            <p class="lead text-muted mb-4">
                Punya pertanyaan seputar spesifikasi dan perbandingan harga produk di GudangPC, laporan tautan toko yang tidak aktif, atau penawaran kerja sama merek? Tim kami siap membantu.
            </p>

            <div class="row g-4 mb-5">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="h5 fw-bold mb-2">Email Resmi &amp; Kerja Sama</h2>
                            <p class="text-muted small mb-3">
                                Untuk pertanyaan umum, kerja sama afiliasi/toko resmi, kemitraan merek, maupun permintaan penghapusan data akun member.
                            </p>
                            <a href="mailto:gudangpc.com@gmail.com" class="fw-semibold text-decoration-none">
                                gudangpc.com@gmail.com
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="h5 fw-bold mb-2">Media Sosial Resmi</h2>
                            <p class="text-muted small mb-3">
                                Ikuti pembaruan promo komponen PC, rekomendasi rakitan, serta kirim pesan langsung (DM) melalui akun resmi kami.
                            </p>
                            <a href="https://www.instagram.com/gudangpc" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">
                                @gudangpc (Instagram)
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 bg-light">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Panduan Sebelum Menghubungi Kami</h2>
                    <ul class="mb-3">
                        <li class="mb-2">
                            <strong>Status Stok &amp; Transaksi:</strong> GudangPC adalah platform katalog dan perbandingan harga. Pembelian, pembayaran, dan pengiriman dilakukan langsung di marketplace atau toko mitra (Tokopedia, Shopee, Blibli, Lazada, TikTok Shop) yang tertaut pada halaman produk.
                        </li>
                        <li class="mb-2">
                            <strong>Laporan Harga atau Tautan Produk:</strong> Sertakan nama produk serta tautan halaman GudangPC terkait agar tim kami dapat segera memperbarui data harga dan ketersediaan stok.
                        </li>
                        <li class="mb-0">
                            <strong>Privasi &amp; Akun Member:</strong> Untuk permintaan penghapusan akun atau data pribadi yang terdaftar melalui Google maupun Facebook Login, kirimkan email dari alamat email akun terkait ke <strong>gudangpc.com@gmail.com</strong> dengan subjek <em>Permintaan Penghapusan Data Akun</em>.
                        </li>
                    </ul>
                    <p class="small text-muted mb-0">
                        Estimasi waktu respons pada hari kerja (Senin–Jumat, 09.00–17.00 WIB): maksimal 1–2 hari kerja.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>