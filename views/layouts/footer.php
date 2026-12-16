</main>

    <?php
    $base = '';
    if (isset($GLOBALS['base'])) {
        $base = $GLOBALS['base'];
    }
    $nonce = '';
    if (isset($GLOBALS['csp_nonce'])) {
        $nonce = $GLOBALS['csp_nonce'];
    }
    $customFooterOutput = '';
    if (isset($GLOBALS['seo_custom_footer_rendered'])) {
        $customFooterOutput = (string) $GLOBALS['seo_custom_footer_rendered'];
    }
    ?>

    <footer class="site-footer bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <p class="h5 fw-bold mb-2"><span class="brand-arista">BYD-Arista</span><span class="brand-jogja">|Jogja</span></p>
                    <p class="small text-info fw-semibold mb-2">Dealer Resmi BYD Arista Yogyakarta</p>
                    <p class="small text-light opacity-75 mb-3">
                        Jl. Magelang Km. 5,5, Kutu Tegal, Sinduadi, Kec. Mlati,<br>
                        Kabupaten Sleman, Daerah Istimewa Yogyakarta 55284
                    </p>
                    <p class="small mb-3">
                        <span class="text-white-50 d-block">Konsultasi Penjualan &amp; Test Drive:</span>
                        <a href="https://wa.me/6285190879939?text=Halo%20Mbak%20Ayu%2C%20saya%20ingin%20konsultasi%20unit%20BYD%20Arista%20Jogja." target="_blank" rel="noopener noreferrer" class="text-info fw-semibold text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i> Mbak Ayu — 0851-9087-9939
                        </a>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="https://www.instagram.com/aristajogja" target="_blank" rel="noopener noreferrer" class="text-light" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@aristajogja" target="_blank" rel="noopener noreferrer" class="text-light" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="text-light" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <p class="h6 fw-bold mb-3">Layanan &amp; Unit BYD</p>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/">Beranda &amp; Showroom 3D</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/test-drive">Booking Test Drive BYD</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/artikel">Artikel &amp; Info Promo BYD</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/about">Tentang BYD Arista Jogja</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/contact">Hubungi Sales (Mbak Ayu)</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4">
                    <p class="h6 fw-bold mb-3">Informasi &amp; Legal</p>
                    <ul class="list-unstyled small mb-4">
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/privacy">Kebijakan Privasi</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/terms">Syarat &amp; Ketentuan</a></li>
                        <li class="mb-2"><a class="text-light text-decoration-none" href="<?= $base ?>/disclosure">Penafian &amp; Keterbukaan Informasi</a></li>
                    </ul>
                    <p class="h6 fw-bold mb-2">Sitemap</p>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1"><a class="text-light text-decoration-none" href="<?= $base ?>/sitemap.xml" target="_blank">Sitemap Utama</a></li>
                        <li class="mb-1"><a class="text-light text-decoration-none" href="<?= $base ?>/sitemap-articles.xml" target="_blank">Sitemap Artikel</a></li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary">

            <div class="text-center small">
                <p class="mb-1">&copy; <?= date('Y') ?> AristaJogja &mdash; BYD Arista Yogyakarta. Hak cipta dilindungi.</p>
                <p class="text-white-50 mb-0">Harga OTR Yogyakarta, spesifikasi, dan program promo unit BYD dapat berubah sewaktu-waktu mengikuti kebijakan resmi.</p>
            </div>
        </div>
    </footer>

    <?php if (!isset($loadSummernote)) { $loadSummernote = false; } ?>
    <script src="<?= $base ?>/assets/js/frontend.js?v=1.0.2" defer></script>
    <?php if ($loadSummernote): ?>
    <script src="<?= $base ?>/assets/js/jquery.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php endif; ?>
    <script src="<?= $base ?>/assets/js/bootstrap.bundle.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php if ($loadSummernote): ?>
    <script src="<?= $base ?>/assets/js/summernote-bs5.min.js?v=1.0.2" defer nonce="<?= $nonce ?>"></script>
    <?php endif; ?>
    <?php if ($customFooterOutput !== ''): ?>
    <?php /* Admin-authored footer snippet from seo_meta, printed raw on purpose. */ ?>
    <?= $customFooterOutput ?>
    <?php endif; ?>
</body>
</html>