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
    $pageTitle = 'Booking Test Drive BYD Arista Jogja - Jadwalkan Sekarang';
}
if (!isset($metaDescription)) {
    $metaDescription = 'Jadwalkan test drive mobil listrik BYD (Atto 1, Dolphin, Atto 3, M6, Seal, Sealion 7, Denza D9) di BYD Arista Jogja Jl. Magelang Km. 5,5 atau di rumah Anda bersama Mbak Ayu.';
}
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="row g-5 align-items-start">

            <div class="col-lg-7">
                <span class="badge bg-info text-dark fw-semibold mb-2 px-3 py-2">GRATIS &amp; TANPA KEWAJIBAN MEMBELI</span>
                <h1 class="fw-bold mb-3">Test Drive BYD Arista Jogja</h1>
                <p class="text-muted mb-4 lead">
                    Rasakan langsung akselerasi instan, kekedapan kabin, dan fitur pintar kendaraan listrik BYD di jalanan Yogyakarta bersama <strong>Mbak Ayu</strong>.
                </p>

                <h2 class="h5 fw-bold mb-3">3 Langkah Mudah Booking Test Drive</h2>
                <ul class="list-unstyled mb-4">
                    <li class="d-flex align-items-start mb-3">
                        <span class="badge rounded-pill bg-primary me-3 px-3 py-2">1</span>
                        <div class="flex-grow-1">
                            <h3 class="h6 fw-bold mb-1">Pilih Tipe Unit BYD</h3>
                            <p class="small text-muted mb-0">Tentukan unit yang ingin Anda coba: BYD Atto 1, Dolphin, Atto 3, M6 (7-Seater), Seal, Sealion 7, atau Denza D9.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <span class="badge rounded-pill bg-primary me-3 px-3 py-2">2</span>
                        <div class="flex-grow-1">
                            <h3 class="h6 fw-bold mb-1">Tentukan Hari, Jam &amp; Lokasi</h3>
                            <p class="small text-muted mb-0">Pilih datang langsung ke Showroom BYD Arista Jl. Magelang Km. 5,5 Sleman atau minta unit diantar ke rumah/kantor Anda di area DIY.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start mb-3">
                        <span class="badge rounded-pill bg-primary me-3 px-3 py-2">3</span>
                        <div class="flex-grow-1">
                            <h3 class="h6 fw-bold mb-1">Konfirmasi Jadwal via WhatsApp Mbak Ayu</h3>
                            <p class="small text-muted mb-0">Kirim konfirmasi jadwal ke Mbak Ayu (0851-9087-9939) dan siapkan SIM A yang masih berlaku saat sesi test drive.</p>
                        </div>
                    </li>
                </ul>

                <div class="border-top pt-4 mt-4">
                    <h2 class="h5 fw-bold mb-2">Syarat Mengikuti Test Drive</h2>
                    <ul class="small text-muted mb-0">
                        <li class="mb-1">Memiliki <strong>SIM A aktif</strong> dan membawanya saat jadwal test drive berlangsung.</li>
                        <li class="mb-1">Didampingi oleh Sales Consultant resmi BYD Arista Jogja selama perjalanan.</li>
                        <li class="mb-0">Tersedia fasilitas konsultasi hitungan kredit dan tukar tambah setelah sesi selesai.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Jadwalkan Sekarang</h2>
                        <p class="small text-muted mb-3">
                            Klik tombol di bawah untuk langsung terhubung dengan <strong>Mbak Ayu</strong> melalui WhatsApp dan tentukan jadwal test drive Anda:
                        </p>
                        <ul class="list-unstyled small mb-4">
                            <li class="d-flex align-items-center mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Unit test drive bersih &amp; baterai penuh</li>
                            <li class="d-flex align-items-center mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Bisa di showroom atau Home Test Drive</li>
                            <li class="d-flex align-items-center"><i class="bi bi-check-circle-fill text-success me-2"></i> Gratis brosur &amp; simulasi kredit</li>
                        </ul>
                        <a class="btn btn-success fw-semibold w-100 mb-2" href="https://wa.me/6285190879939?text=Halo%20Mbak%20Ayu%2C%20saya%20ingin%20booking%20Test%20Drive%20unit%20BYD%20di%20Arista%20Jogja.%0ANama%3A%20%0ATipe%20Mobil%3A%20%0ARencana%20Hari%2FJam%3A%20" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp me-1"></i> Booking via WhatsApp Mbak Ayu
                        </a>
                        <a class="btn btn-outline-primary btn-sm w-100" href="<?= $base ?>/#virtual-showroom">
                            Lihat Unit di Showroom 3D
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-5">
            <h2 class="fw-bold mb-4">Pertanyaan Umum Seputar Test Drive &amp; Pembelian</h2>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerOne" aria-expanded="false" aria-controls="faqAnswerOne">
                            Apakah BYD Arista Jogja melayani pembelian unit baru secara resmi?
                        </button>
                    </h2>
                    <div id="faqAnswerOne" class="accordion-collapse collapse" aria-labelledby="faqOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Ya. BYD Arista Jogja (Jl. Magelang Km. 5,5, Sleman, Yogyakarta) adalah dealer resmi penjualan unit baru BYD dan Denza dengan garansi resmi pabrik serta layanan purna jual lengkap.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerTwo" aria-expanded="false" aria-controls="faqAnswerTwo">
                            Apakah bisa test drive di rumah atau kantor area Yogyakarta?
                        </button>
                    </h2>
                    <div id="faqAnswerTwo" class="accordion-collapse collapse" aria-labelledby="faqTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Bisa. Silakan hubungi Mbak Ayu di WhatsApp 0851-9087-9939 minimal H-1 untuk mengatur jadwal pengantaran unit test drive ke rumah atau kantor Anda di wilayah DIY.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqAnswerThree" aria-expanded="false" aria-controls="faqAnswerThree">
                            Unit BYD apa saja yang tersedia di Arista Jogja?
                        </button>
                    </h2>
                    <div id="faqAnswerThree" class="accordion-collapse collapse" aria-labelledby="faqThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body small">
                            Tersedia lini lengkap BYD Indonesia: BYD Atto 1, BYD Dolphin, BYD Atto 3, BYD M6, BYD Seal, BYD Sealion 7, dan BYD Denza D9.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>