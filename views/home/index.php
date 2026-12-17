<?php
$base = '';
if (isset($GLOBALS['base'])) {
    $base = preg_replace('#/public$#i', '', (string) $GLOBALS['base']);
}
$nonce = '';
if (isset($GLOBALS['csp_nonce'])) {
    $nonce = (string) $GLOBALS['csp_nonce'];
}
if (!isset($latestArticles)) {
    $latestArticles = [];
}

$homeUrl = \App\Core\Seo::absoluteUrl('/');

$organizationData = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'AristaJogja',
    'url' => $homeUrl,
    'logo' => $homeUrl . 'favicon.ico',
    'description' => 'AristaJogja adalah wadah informasi, artikel, dan layanan digital untuk kebutuhan Anda.',
    'areaServed' => [
        '@type' => 'Country',
        'name' => 'Indonesia',
    ],
];

$websiteData = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    'name' => 'AristaJogja',
    'url' => $homeUrl,
    'inLanguage' => 'id-ID',
    'potentialAction' => [
        '@type' => 'SearchAction',
        'target' => [
            '@type' => 'EntryPoint',
            'urlTemplate' => $homeUrl . 'search?q={search_term_string}',
        ],
        'query-input' => 'required name=search_term_string',
    ],
];

$bydLineup = [
    [
        'name'           => 'BYD Seal',
        'tagline'        => 'Performance Electric Fastback Sedan',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_seal.glb',
        'pageUrl'        => $base . '/byd/seal',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 4.800,
    ],
    [
        'name'           => 'BYD Atto 3',
        'tagline'        => 'Dynamic Compact Electric SUV',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_atto_3.glb',
        'pageUrl'        => $base . '/byd/atto-3',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 4.450,
    ],
    [
        'name'           => 'BYD Atto 1',
        'tagline'        => 'Agile Urban Electric Hatchback',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_seagull.glb',
        'pageUrl'        => $base . '/byd/atto-1',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 3.550,
    ],
    [
        'name'           => 'BYD Dolphin',
        'tagline'        => 'Agile Compact Electric Hatchback',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_dolphin.glb',
        'pageUrl'        => $base . '/byd/dolphin',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 4.290,
    ],
    [
        'name'           => 'BYD M6',
        'tagline'        => 'Spacious 7-Seater Family Electric MPV',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_m6.glb',
        'pageUrl'        => $base . '/byd/m6',
        'rotationOffset' => 0,
        'targetLength'   => 4.850,
    ],
    [
        'name'           => 'BYD Sealion 7',
        'tagline'        => 'Flagship Mid-Size Performance Electric SUV',
        'modelUrl'       => $base . '/assets/models/byd/2024_byd_sealion_7.glb',
        'pageUrl'        => $base . '/byd/sealion-7',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 5.000,
    ],
    [
        'name'           => 'Danza D9',
        'tagline'        => 'Ultra-Luxury Executive Electric MPV',
        'modelUrl'       => $base . '/assets/models/byd/denza_d9.glb',
        'pageUrl'        => $base . '/danza/d9',
        'flipRhd'        => true,
        'rotationOffset' => 3.14159265,
        'targetLength'   => 5.550,
    ],
    [
        'name'           => 'Danza Z9 GT',
        'tagline'        => 'Flagship Performance Shooting Brake',
        'modelUrl'       => $base . '/assets/models/byd/2024%20Z9GT%20DM.glb',
        'pageUrl'        => $base . '/danza/z9-gt',
        'flipRhd'        => true,
        'rotationOffset' => 0,
        'targetLength'   => 5.195,
    ],
];
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<script type="application/ld+json" nonce="<?= $nonce ?>"><?= json_encode($organizationData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
<script type="application/ld+json" nonce="<?= $nonce ?>"><?= json_encode($websiteData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<!-- Poppins Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style nonce="<?= $nonce ?>">
    .arista-hero-poppins {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #0c4a6e 100%);
    }

    .arista-hero-poppins h1 {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        letter-spacing: 0.03em;
    }

    .arista-hero-poppins h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
    }

    /* Bottom Interactive 3D Showroom Section */
    .byd-showroom-section {
        display: flex;
        flex-direction: column;
        position: relative;
        width: 100%;
        height: 78vh;
        min-height: 520px;
        max-height: 820px;
        background-color: #ffffff;
        overflow: hidden;
        border-top: 1px solid rgba(56, 189, 248, 0.25);
    }

    @media (max-width: 767.98px) {
        .byd-showroom-section {
        display: flex;
        flex-direction: column;
            height: 68vh;
            min-height: 450px;
        }
    }

    #showroom-canvas {
        position: relative;
        display: block;
        width: 100%;
        flex: 1 1 0;
        min-height: 480px;
    }

    .byd-showroom-headings {
        position: relative;
        z-index: 12;
        text-align: center;
        padding: 14px 16px 6px;
        background: #ffffff;
        pointer-events: auto;
    }

    .byd-showroom-headings h2 {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: clamp(1.6rem, 4vw, 3.1rem);
        letter-spacing: 0.04em;
        color: #0f172a;
        margin: 0 0 0.2rem 0;
        line-height: 1.15;
        text-shadow: 0 2px 12px rgba(255, 255, 255, 0.85);
    }

    .byd-showroom-headings p {
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        font-size: clamp(0.9rem, 1.5vw, 1.15rem);
        color: #475569;
        margin: 0;
        text-shadow: 0 1px 8px rgba(255, 255, 255, 0.85);
    }

    /* Non-blocking top-right loading pill */
    #loader-overlay {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 15;
        background: rgba(15, 23, 42, 0.84);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(56, 189, 248, 0.35);
        border-radius: 999px;
        padding: 6px 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        pointer-events: none;
        transition: opacity 0.4s ease;
    }

    /* Hover Tooltip */
    #car-tooltip {
        position: fixed;
        display: none;
        z-index: 30;
        pointer-events: none;
        background: rgba(15, 23, 42, 0.92);
        color: #f8fafc;
        border: 1px solid #38bdf8;
        padding: 6px 12px;
        border-radius: 6px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        white-space: nowrap;
    }

    /* Focused Car Floating Info Card */
    #focused-car-card {
        position: absolute;
        bottom: 24px;
        left: 50%;
        transform: translateX(-50%) translateY(12px);
        z-index: 8;
        opacity: 0;
        pointer-events: none;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(56, 189, 248, 0.45);
        border-radius: 14px;
        padding: 10px 16px;
        color: #f8fafc;
        font-family: 'Poppins', sans-serif;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        width: max-content;
        max-width: 90%;
        transition: opacity 0.25s ease, transform 0.25s ease;
    }

    #focused-car-card.active {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0);
    }

    /* Circular 3D Navigation Wheel (Bottom-Left) */
    .nav-wheel {
        position: absolute;
        bottom: 18px;
        left: 68px;
        z-index: 9;
        width: 94px;
        height: 94px;
        border-radius: 50%;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(148, 163, 184, 0.32);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
        user-select: none;
    }

    .nav-wheel-btn {
        position: absolute;
        background: transparent;
        border: none;
        color: #e2e8f0;
        font-size: 0.78rem;
        line-height: 1;
        padding: 0;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.15s ease;
    }
    .nav-wheel-btn:hover, .nav-wheel-btn:active {
        color: #38bdf8;
    }

    .nav-wheel-up    { top: 5px; left: 50%; transform: translateX(-50%); width: 28px; height: 24px; }
    .nav-wheel-down  { bottom: 5px; left: 50%; transform: translateX(-50%); width: 28px; height: 24px; }
    .nav-wheel-left  { left: 5px; top: 50%; transform: translateY(-50%); width: 24px; height: 28px; }
    .nav-wheel-right { right: 5px; top: 50%; transform: translateY(-50%); width: 24px; height: 28px; }

    .nav-wheel-center {
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(56, 189, 248, 0.18);
        border: 1px solid rgba(56, 189, 248, 0.5);
        color: #38bdf8;
        font-size: 0.85rem;
    }
    .nav-wheel-center:hover {
        background: #38bdf8;
        color: #0f172a;
    }

    /* Zoom + / - Controls (Bottom-Right) */
    .zoom-pill {
        position: absolute;
        bottom: 18px;
        right: 68px;
        z-index: 9;
        display: flex;
        flex-direction: column;
        background: rgba(15, 23, 42, 0.78);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(148, 163, 184, 0.32);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
    }

    .zoom-pill button {
        width: 38px;
        height: 38px;
        background: transparent;
        border: none;
        color: #f8fafc;
        font-size: 1.15rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .zoom-pill button:first-child {
        border-bottom: 1px solid rgba(148, 163, 184, 0.22);
    }
    .zoom-pill button:hover {
        background: rgba(56, 189, 248, 0.2);
        color: #38bdf8;
    }

    .byd-showroom-headings,
    .nav-wheel,
    .zoom-pill {
        transition: opacity 0.45s ease, transform 0.35s ease;
    }

    .hud-idle-hidden {
        opacity: 0 !important;
        pointer-events: none !important;
    }

    @media (max-width: 767.98px) {
        .nav-wheel { width: 76px; height: 76px; bottom: 12px; left: 10px; }
        .zoom-pill { bottom: 12px; right: 10px; }
        .zoom-pill button { width: 34px; height: 34px; }
        #focused-car-card { bottom: 96px; padding: 8px 12px; gap: 10px; }
    }
</style>

<!-- Fast-Loading Hero Banner at Top -->
<section class="arista-hero arista-hero-poppins text-white">
    <div class="container py-5">
        <div class="row align-items-center py-4 py-lg-5">
            <div class="col-lg-8">
                <span class="badge bg-info text-dark fw-semibold mb-3 px-3 py-2">SHOWROOM &amp; INFORMASI RESMI</span>
                <h1 class="display-4 fw-bold mb-2">BYD ARISTA JOGJA</h1>
                <h2 class="h4 text-info mb-3">Dealer Resmi Utama BYD Jogja</h2>
                <p class="lead text-light opacity-75 mb-4">Jelajahi lini kendaraan listrik BYD, promo terbaru, artikel wawasan EV, dan layanan konsultasi langsung bersama tim ARISTA Jogja.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-info text-dark btn-lg fw-semibold" href="#virtual-showroom" id="btn-jump-showroom">Jelajahi Showroom 3D &darr;</a>
                    <a class="btn btn-outline-light btn-lg fw-semibold" href="<?= $base ?>/chat">AI Chat</a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="row justify-content-center">
<div class="col-lg-9">

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-journal-text"></i></div>
                        <h2 class="h5 fw-bold">Artikel Berkualitas</h2>
                        <p class="text-muted mb-0">Bacaan yang disusun jelas dan mudah dipahami untuk menemani aktivitas Anda.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-search"></i></div>
                        <h2 class="h5 fw-bold">Pencarian Cepat</h2>
                        <p class="text-muted mb-0">Temukan informasi yang Anda butuhkan dengan pencarian yang sederhana.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3"><i class="bi bi-shield-check"></i></div>
                        <h2 class="h5 fw-bold">Terpercaya</h2>
                        <p class="text-muted mb-0">Konten dikelola dengan hati-hati agar tetap akurat dan bermanfaat.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Pilihan Model BYD &amp; DANZA</h2>
                <p class="text-muted mb-0">Jelajahi spesifikasi, fitur, dan ketersediaan unit di BYD Arista Jogja.</p>
            </div>
            <a class="btn btn-outline-primary" href="<?= $base ?>/chat">Konsultasi AI Chat</a>
        </div>

        <?php
        $carModels = [
            ['brand' => 'BYD', 'name' => 'BYD Atto 1', 'tag' => 'Compact EV', 'url' => '/byd/atto-1', 'desc' => 'Lincah untuk mobilitas harian kota dengan Blade Battery & layar sentuh 12,8 inci.'],
            ['brand' => 'BYD', 'name' => 'BYD Atto 3', 'tag' => 'SUV EV', 'url' => '/byd/atto-3', 'desc' => 'SUV listrik e-Platform 3.0 dengan panoramic sunroof, electric tailgate, dan ADAS lengkap.'],
            ['brand' => 'BYD', 'name' => 'BYD Dolphin', 'tag' => 'Hatchback EV', 'url' => '/byd/dolphin', 'desc' => 'Hatchback modern yang efisien dan praktis untuk penggunaan perkotaan.'],
            ['brand' => 'BYD', 'name' => 'BYD M6 EV', 'tag' => 'MPV EV (6/7 Seater)', 'url' => '/byd/m6-ev', 'desc' => 'MPV keluarga bertenaga listrik dengan opsi 6-seater captain seat dan kabin lega.'],
            ['brand' => 'BYD', 'name' => 'BYD M6 DM', 'tag' => 'Hybrid MPV', 'url' => '/byd/m6-dm', 'desc' => 'MPV keluarga dengan fleksibilitas teknologi hybrid untuk perjalanan jarak jauh.'],
            ['brand' => 'BYD', 'name' => 'BYD Seal', 'tag' => 'Performance Sedan', 'url' => '/byd/seal', 'desc' => 'Sedan listrik aerodinamis dengan performa responsif dan konstruksi Cell-to-Body.'],
            ['brand' => 'BYD', 'name' => 'BYD Sealion 7', 'tag' => 'Performance SUV', 'url' => '/byd/sealion-7', 'desc' => 'SUV performa tinggi dengan 15.6" rotatable display, 12 speaker Dynaudio, dan V2L.'],
            ['brand' => 'BYD', 'name' => 'BYD Titan 7 DM', 'tag' => 'DM-P Off-Road SUV', 'url' => '/byd/titan-7-dm', 'desc' => 'SUV 7-seater DM-P 360 kW / 630 Nm dengan DiSus-C, multi-terrain modes, dan VtoL.'],
            ['brand' => 'DANZA', 'name' => 'DANZA D9', 'tag' => 'Luxury MPV', 'url' => '/danza/d9', 'desc' => 'MPV mewah 7-seater dengan kursi pijat captain seat, 2nd-Gen Blade Battery, dan DiSus-C.'],
            ['brand' => 'DANZA', 'name' => 'DANZA Z9 GT', 'tag' => 'Flagship GT', 'url' => '/danza/z9-gt', 'desc' => 'Grand tourer tri-motor e³ platform dengan rear wheel steering, 360° compass turn, dan LiDAR.'],
        ];
        ?>

        <div class="row g-4">
            <?php foreach ($carModels as $model): ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge <?= ($model['brand'] === 'DANZA') ? 'bg-dark' : 'bg-primary' ?>"><?= htmlspecialchars($model['brand'], ENT_QUOTES, 'UTF-8') ?></span>
                            <small class="text-muted"><?= htmlspecialchars($model['tag'], ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($model['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="text-muted small flex-grow-1 mb-3"><?= htmlspecialchars($model['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="<?= $base . htmlspecialchars($model['url'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-dark stretched-link">
                            Lihat Detail Model &rarr;
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        </div>

        <?php if (empty($latestArticles)): ?>
            <p class="text-muted">Belum ada artikel yang dipublikasikan.</p>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($latestArticles as $article): ?>
                    <?php
                    $articleTitle = isset($article['title']) ? (string) $article['title'] : '';
                    $articleSlug = isset($article['slug']) ? (string) $article['slug'] : '';
                    $articleExcerpt = isset($article['excerpt']) ? (string) $article['excerpt'] : '';
                    $articleThumb = isset($article['thumbnail']) ? (string) $article['thumbnail'] : '';
                    $articleDate = isset($article['created_at']) ? date('d M Y', strtotime((string) $article['created_at'])) : '';
                    ?>
                    <div class="col-md-4">
                        <a href="<?= $base ?>/artikel/<?= htmlspecialchars($articleSlug) ?>" class="card h-100 border-0 shadow-sm text-decoration-none text-dark article-card">
                            <?php if ($articleThumb !== ''): ?>
                                <img src="<?= $base . htmlspecialchars($articleThumb) ?>" alt="<?= htmlspecialchars($articleTitle) ?>" class="card-img-top article-card-thumb">
                            <?php endif; ?>
                            <div class="card-body p-4">
                                <?php if ($articleDate !== ''): ?>
                                    <small class="text-muted d-block mb-2"><?= htmlspecialchars($articleDate) ?></small>
                                <?php endif; ?>
                                <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($articleTitle) ?></h3>
                                <?php if ($articleExcerpt !== ''): ?>
                                    <p class="text-muted small mb-0"><?= htmlspecialchars($articleExcerpt) ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="py-5 arista-cta">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Butuh informasi lebih lanjut?</h2>
        <p class="text-muted mb-4">Kami siap membantu Anda menemukan informasi yang tepat.</p>
        <a class="btn btn-primary btn-lg fw-semibold" href="<?= $base ?>/contact">Hubungi Kami</a>
    </div>
</section>

</div>
</div>

<!-- Interactive 3D BYD Virtual Showroom near bottom (above footer) -->
<section id="virtual-showroom" class="byd-showroom-section" aria-label="BYD 3D Virtual Showroom">
    <div id="loader-overlay">
        <div class="spinner-border spinner-border-sm text-info" role="status"></div>
        <small id="load-status" class="text-light fw-medium">Memuat unit 3D...</small>
    </div>

    <div class="byd-showroom-headings">
        <h2>BYD 3D VIRTUAL SHOWROOM</h2>
        <p>Klik unit mobil untuk melihat detail &amp; spesifikasi lengkap</p>
    </div>

    <!-- Focused Car Action Bar -->
    <div id="focused-car-card" aria-live="polite">
        <div>
            <div id="focused-car-name" class="fw-bold fs-6 text-white">BYD Seal</div>
            <div id="focused-car-tagline" class="small text-info d-none d-sm-block">Performance Electric Fastback Sedan</div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a id="focused-car-link" href="#" class="btn btn-sm btn-info text-dark fw-semibold">Lihat Brosur &rarr;</a>
            <button id="btn-unfocus-car" type="button" class="btn btn-sm btn-outline-light">Semua</button>
        </div>
    </div>

    <!-- Circular Navigation Wheel (Bottom-Left) -->
    <div class="nav-wheel" role="group" aria-label="Navigasi Kamera 3D">
        <button type="button" id="nav-up" class="nav-wheel-btn nav-wheel-up" title="Sudut Atas">&#9650;</button>
        <button type="button" id="nav-down" class="nav-wheel-btn nav-wheel-down" title="Sudut Bawah">&#9660;</button>
        <button type="button" id="nav-left" class="nav-wheel-btn nav-wheel-left" title="Putar Kiri">&#9664;</button>
        <button type="button" id="nav-right" class="nav-wheel-btn nav-wheel-right" title="Putar Kanan">&#9654;</button>
        <button type="button" id="nav-reset" class="nav-wheel-btn nav-wheel-center" title="Reset Semua Unit">&#8962;</button>
    </div>

    <!-- Zoom + / - Controls (Bottom-Right) -->
    <div class="zoom-pill" role="group" aria-label="Zoom Kamera">
        <button type="button" id="btn-zoom-in" title="Zoom In">+</button>
        <button type="button" id="btn-zoom-out" title="Zoom Out">&minus;</button>
    </div>

    <div id="car-tooltip"></div>

    <canvas id="showroom-canvas"></canvas>
</section>

<script type="module" nonce="<?= $nonce ?>">
    import * as THREE from '<?= $base ?>/assets/js/three/three.module.js';
    import { OrbitControls } from '<?= $base ?>/assets/js/three/addons/controls/OrbitControls.js';
    import { GLTFLoader } from '<?= $base ?>/assets/js/three/addons/loaders/GLTFLoader.js';
    import { DRACOLoader } from '<?= $base ?>/assets/js/three/addons/loaders/DRACOLoader.js';
    import { RGBELoader } from '<?= $base ?>/assets/js/three/addons/loaders/RGBELoader.js';
    import { RoomEnvironment } from '<?= $base ?>/assets/js/three/addons/environments/RoomEnvironment.js';

    const BYD_LINEUP = <?= json_encode($bydLineup, JSON_UNESCAPED_SLASHES) ?>;
    const BASE_PATH = <?= json_encode($base, JSON_UNESCAPED_SLASHES) ?>;
    const HDRI_URL = `${BASE_PATH}/uploads/media/university_workshop_1k.hdr`;

    let showroomStarted = false;

    function initShowroom() {
        if (showroomStarted) return;
        showroomStarted = true;

        const CIRCLE_RADIUS = 5.6;
        const FLOOR_RADIUS = 38.0;
        const CENTER_TARGET = new THREE.Vector3(0, 1.22, 0);
        const isMobile = window.innerWidth < 768;
        const DEFAULT_CAM_POS = isMobile ? new THREE.Vector3(0, 2.15, 21.8) : new THREE.Vector3(0, 1.65, 19.2);

        const canvas = document.getElementById('showroom-canvas');
        const stage = canvas.parentElement;

        // Ukuran HARUS diambil dari canvas itu sendiri. Sebelumnya memakai ukuran <section>
        // (termasuk judul), sehingga buffer render lebih tinggi dari canvas yang tampil
        // dan gambar terkompresi vertikal (mobil terlihat gepeng).
        function getCanvasSize() {
            const r = canvas.getBoundingClientRect();
            return { w: Math.max(1, Math.round(r.width)), h: Math.max(1, Math.round(r.height)) };
        }
        const initialSize = getCanvasSize();

        const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
        renderer.setSize(initialSize.w, initialSize.h, false);
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.08;
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;

        const scene = new THREE.Scene();
        function createStudioGradientTexture() {
            const c = document.createElement('canvas');
            c.width = 2;
            c.height = 512;
            const g = c.getContext('2d');
            const grad = g.createLinearGradient(0, 0, 0, 512);
            grad.addColorStop(0.0, '#ffffff');
            grad.addColorStop(0.45, '#f8fafc');
            grad.addColorStop(0.72, '#e2e8f0');
            grad.addColorStop(1.0, '#f1f5f9');
            g.fillStyle = grad;
            g.fillRect(0, 0, 2, 512);
            const tex = new THREE.CanvasTexture(c);
            tex.colorSpace = THREE.SRGBColorSpace;
            return tex;
        }
        scene.background = new THREE.Color(0xffffff);
        scene.fog = new THREE.Fog(0xffffff, 26, 60);

        const camera = new THREE.PerspectiveCamera(28, initialSize.w / initialSize.h, 0.1, 120);
        camera.position.copy(DEFAULT_CAM_POS);

        const pmremGenerator = new THREE.PMREMGenerator(renderer);
        pmremGenerator.compileEquirectangularShader();

        new RGBELoader().load(
            HDRI_URL,
            (hdrTexture) => {
                hdrTexture.mapping = THREE.EquirectangularReflectionMapping;
                const envMap = pmremGenerator.fromEquirectangular(hdrTexture).texture;
                scene.environment = envMap;
                // Keep clean off-white studio gradient as background; HDRI used for reflections only
                scene.environmentIntensity = 0.58;
                pmremGenerator.dispose();
            },
            undefined,
            () => {
                scene.environment = pmremGenerator.fromScene(new RoomEnvironment(), 0.04).texture;
            }
        );

        const hemiLight = new THREE.HemisphereLight(0xffffff, 0xf8fafc, 1.05);
        scene.add(hemiLight);
        const keyLight = new THREE.DirectionalLight(0xffffff, 0.85);
        keyLight.position.set(10, 18, 10);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.camera.near = 2;
        keyLight.shadow.camera.far = 45;
        const d = 14;
        keyLight.shadow.camera.left = -d;
        keyLight.shadow.camera.right = d;
        keyLight.shadow.camera.top = d;
        keyLight.shadow.camera.bottom = -d;
        keyLight.shadow.bias = -0.0005;
        scene.add(keyLight);

        // ===== Lantai granit putih (putih bersih + bayangan + refleksi) =====
        const FLOOR_REFLECTION = 0.22;   // 0 = tanpa refleksi, 1 = cermin penuh
        const floorGeo = new THREE.CircleGeometry(FLOOR_RADIUS, 96);

        function createGraniteTexture() {
            const size = 512;
            const c = document.createElement('canvas');
            c.width = size; c.height = size;
            const g = c.getContext('2d');
            g.fillStyle = '#ffffff';
            g.fillRect(0, 0, size, size);
            // bintik halus khas granit putih
            for (let i = 0; i < 2600; i++) {
                const x = Math.random() * size, y = Math.random() * size;
                const r = Math.random() * 1.3 + 0.3;
                const a = Math.random() * 0.07 + 0.015;
                g.fillStyle = Math.random() < 0.5 ? `rgba(120,130,145,${a})` : `rgba(170,178,190,${a})`;
                g.beginPath(); g.arc(x, y, r, 0, Math.PI * 2); g.fill();
            }
            const tex = new THREE.CanvasTexture(c);
            tex.colorSpace = THREE.SRGBColorSpace;
            tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(26, 26);
            tex.anisotropy = renderer.capabilities.getMaxAnisotropy();
            return tex;
        }

        // alphaMap radial: dekat mobil refleksi terlihat, makin jauh makin putih polos
        function createFloorFadeTexture(reflection) {
            const size = 512;
            const c = document.createElement('canvas');
            c.width = size; c.height = size;
            const g = c.getContext('2d');
            const inner = Math.round(255 * (1 - reflection));
            const grad = g.createRadialGradient(size / 2, size / 2, 0, size / 2, size / 2, size / 2);
            grad.addColorStop(0.0, `rgb(${inner},${inner},${inner})`);
            grad.addColorStop(0.28, `rgb(${inner},${inner},${inner})`);
            grad.addColorStop(0.55, 'rgb(255,255,255)');
            grad.addColorStop(1.0, 'rgb(255,255,255)');
            g.fillStyle = grad;
            g.fillRect(0, 0, size, size);
            return new THREE.CanvasTexture(c);
        }

        // Lapisan putih granit (tidak terpengaruh pencahayaan/tone mapping => selalu putih bersih)
        const graniteMat = new THREE.MeshBasicMaterial({
            color: 0xffffff,
            map: createGraniteTexture(),
            transparent: true,
            opacity: 1,
            depthWrite: false,
            toneMapped: false
        });
        const graniteMesh = new THREE.Mesh(floorGeo, graniteMat);
        graniteMesh.rotation.x = -Math.PI / 2;
        graniteMesh.position.y = 0.002;
        graniteMesh.renderOrder = -3;
        scene.add(graniteMesh);

        // Lapisan khusus penerima bayangan (bayangan tetap terlihat di atas lantai putih)
        const floorShadowMesh = new THREE.Mesh(
            floorGeo,
            new THREE.ShadowMaterial({ opacity: 0.30, depthWrite: false })
        );
        floorShadowMesh.rotation.x = -Math.PI / 2;
        floorShadowMesh.position.y = 0.004;
        floorShadowMesh.receiveShadow = true;
        floorShadowMesh.renderOrder = -2;
        scene.add(floorShadowMesh);

        // Refleksi planar (opsional, di-load dinamis supaya halaman tetap jalan walau file addon belum ada)
        import(`${BASE_PATH}/assets/js/three/addons/objects/Reflector.js`).then(({ Reflector }) => {
            const rs = Math.min(window.devicePixelRatio, 1.5) * (isMobile ? 0.5 : 0.75);
            const mirror = new Reflector(new THREE.CircleGeometry(FLOOR_RADIUS, 96), {
                textureWidth: Math.max(256, Math.round(initialSize.w * rs)),
                textureHeight: Math.max(256, Math.round(initialSize.h * rs)),
                clipBias: 0.003,
                color: 0xffffff
            });
            mirror.rotation.x = -Math.PI / 2;
            mirror.position.y = 0;
            scene.add(mirror);
            // lapisan putih dibuat semi-transparan agar refleksi tembus samar seperti granit
            graniteMat.alphaMap = createFloorFadeTexture(FLOOR_REFLECTION);
            graniteMat.needsUpdate = true;
        }).catch((err) => {
            console.warn('Reflector.js tidak ditemukan, lantai tanpa refleksi:', err);
        });

        const ringMesh = new THREE.Mesh(
            new THREE.RingGeometry(CIRCLE_RADIUS + 2.6, CIRCLE_RADIUS + 2.75, 72),
            new THREE.MeshBasicMaterial({ color: 0x0284c7, side: THREE.DoubleSide, transparent: true, opacity: 0.35 })
        );
        ringMesh.rotation.x = -Math.PI / 2;
        ringMesh.position.y = 0.01;
        ringMesh.renderOrder = -1;
        scene.add(ringMesh);

        function createContactShadowTexture() {
            const c = document.createElement('canvas');
            c.width = 256;
            c.height = 256;
            const g = c.getContext('2d');
            const grad = g.createRadialGradient(128, 128, 18, 128, 128, 124);
            grad.addColorStop(0.0, 'rgba(2, 6, 23, 0.82)');
            grad.addColorStop(0.55, 'rgba(2, 6, 23, 0.40)');
            grad.addColorStop(1.0, 'rgba(2, 6, 23, 0.0)');
            g.fillStyle = grad;
            g.fillRect(0, 0, 256, 256);
            return new THREE.CanvasTexture(c);
        }
        const contactShadowTex = createContactShadowTexture();

        const controls = new OrbitControls(camera, renderer.domElement);
        controls.target.copy(CENTER_TARGET);
        controls.enableDamping = true;
        controls.dampingFactor = 0.06;
        controls.screenSpacePanning = false;
        controls.minDistance = 8.5;
        controls.maxDistance = 26.0;
        controls.minPolarAngle = Math.PI / 8;
        controls.maxPolarAngle = Math.PI / 2 - 0.04;
        controls.autoRotate = true;
        controls.autoRotateSpeed = 0.65;

        controls.addEventListener('change', () => {
            controls.target.x = THREE.MathUtils.clamp(controls.target.x, -10, 10);
            controls.target.z = THREE.MathUtils.clamp(controls.target.z, -10, 10);
            controls.target.y = THREE.MathUtils.clamp(controls.target.y, 0.5, 3.0);
        });

        let focusedCar = null;
        let isTransitioning = false;
        const desiredTarget = CENTER_TARGET.clone();
        const desiredCamPos = DEFAULT_CAM_POS.clone();

        const focusedCard = document.getElementById('focused-car-card');
        const showroomHeadings = stage.querySelector('.byd-showroom-headings');
        const navWheelEl = stage.querySelector('.nav-wheel');
        const zoomPillEl = stage.querySelector('.zoom-pill');
        let hudIdleTimer = null;

        function hideShowroomHud() {
            // keep showroom header visible above gallery
            if (focusedCard && focusedCard.classList.contains('active')) {
                focusedCard.classList.add('hud-idle-hidden');
            }
        }

        function wakeShowroomHud() {
            // keep showroom header visible above gallery
            if (navWheelEl) navWheelEl.classList.remove('hud-idle-hidden');
            if (zoomPillEl) zoomPillEl.classList.remove('hud-idle-hidden');
            if (focusedCard && focusedCard.classList.contains('active')) {
                focusedCard.classList.remove('hud-idle-hidden');
            }
            clearTimeout(hudIdleTimer);
            hudIdleTimer = setTimeout(hideShowroomHud, 3000);
        }

        ['pointerdown', 'touchstart', 'wheel'].forEach((evtName) => {
            stage.addEventListener(evtName, wakeShowroomHud, { passive: true });
        });
        hudIdleTimer = setTimeout(hideShowroomHud, 3000);
        const focusedNameEl = document.getElementById('focused-car-name');
        const focusedTaglineEl = document.getElementById('focused-car-tagline');
        const focusedLinkEl = document.getElementById('focused-car-link');

        function focusOnCar(carWrapper) {
            focusedCar = carWrapper;
            controls.autoRotate = false;
            controls.minDistance = 3.5;
            controls.maxDistance = 13.0;

            const carCenter = carWrapper.position.clone().add(new THREE.Vector3(0, 0.95, 0));
            desiredTarget.copy(carCenter);

            const outwardDir = carWrapper.position.clone().normalize();
            const sideDir = new THREE.Vector3(-outwardDir.z, 0, outwardDir.x);
            const camOffset = outwardDir.multiplyScalar(5.8).add(sideDir.multiplyScalar(3.4)).add(new THREE.Vector3(0, 2.35, 0));
            desiredCamPos.copy(carWrapper.position).add(camOffset);

            isTransitioning = true;

            focusedNameEl.textContent = carWrapper.userData.name;
            focusedTaglineEl.textContent = carWrapper.userData.tagline || '';
            focusedLinkEl.href = carWrapper.userData.pageUrl;
            focusedCard.classList.add('active');
            wakeShowroomHud();
        }

        function resetCameraView() {
            focusedCar = null;
            controls.autoRotate = true;
            controls.minDistance = 8.5;
            controls.maxDistance = 26.0;

            desiredTarget.copy(CENTER_TARGET);
            desiredCamPos.copy(DEFAULT_CAM_POS);
            isTransitioning = true;

            focusedCard.classList.remove('active');
            wakeShowroomHud();
        }

        controls.addEventListener('start', () => {
            isTransitioning = false;
        });

        const sphericalOffset = new THREE.Spherical();
        let activeHoldTimer = null;

        function adjustCameraOrbit(deltaTheta, deltaPhi, zoomFactor) {
            isTransitioning = false;
            const offset = camera.position.clone().sub(controls.target);
            sphericalOffset.setFromVector3(offset);

            sphericalOffset.theta += deltaTheta;
            sphericalOffset.phi = THREE.MathUtils.clamp(
                sphericalOffset.phi + deltaPhi,
                controls.minPolarAngle,
                controls.maxPolarAngle
            );
            sphericalOffset.radius = THREE.MathUtils.clamp(
                sphericalOffset.radius * zoomFactor,
                controls.minDistance,
                controls.maxDistance
            );

            offset.setFromSpherical(sphericalOffset);
            camera.position.copy(controls.target).add(offset);
            controls.update();
        }

        function bindHoldAction(btnId, actionFn) {
            const btn = document.getElementById(btnId);
            if (!btn) return;
            const startHold = (e) => {
                e.preventDefault();
                actionFn();
                clearInterval(activeHoldTimer);
                activeHoldTimer = setInterval(actionFn, 40);
            };
            const stopHold = () => {
                clearInterval(activeHoldTimer);
                activeHoldTimer = null;
            };
            btn.addEventListener('pointerdown', startHold);
            btn.addEventListener('pointerup', stopHold);
            btn.addEventListener('pointerleave', stopHold);
            btn.addEventListener('pointercancel', stopHold);
        }

        bindHoldAction('nav-left',     () => adjustCameraOrbit( 0.045,  0,     1.0));
        bindHoldAction('nav-right',    () => adjustCameraOrbit(-0.045,  0,     1.0));
        bindHoldAction('nav-up',       () => adjustCameraOrbit( 0,     -0.035, 1.0));
        bindHoldAction('nav-down',     () => adjustCameraOrbit( 0,      0.035, 1.0));
        bindHoldAction('btn-zoom-in',  () => adjustCameraOrbit( 0,      0,     0.94));
        bindHoldAction('btn-zoom-out', () => adjustCameraOrbit( 0,      0,     1.06));

        document.getElementById('nav-reset').addEventListener('click', resetCameraView);
        document.getElementById('btn-unfocus-car').addEventListener('click', resetCameraView);
        renderer.domElement.addEventListener('dblclick', resetCameraView);

        let lastTapTime = 0;
        let touchStartX = 0;
        let touchStartY = 0;
        let touchGestureDecided = false;

        renderer.domElement.addEventListener('touchend', (e) => {
            controls.enabled = true;
            touchGestureDecided = false;

            if (e.changedTouches.length === 1) {
                const now = Date.now();
                if (now - lastTapTime < 300) {
                    resetCameraView();
                    lastTapTime = 0;
                } else {
                    lastTapTime = now;
                }
            }
        }, { passive: true });

        renderer.domElement.addEventListener('wheel', (e) => {
            if (!e.ctrlKey && !e.metaKey) {
                e.stopImmediatePropagation();
            }
        }, { capture: true, passive: true });

        renderer.domElement.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
                touchGestureDecided = false;
                controls.enabled = true;
            } else {
                controls.enabled = true;
            }
        }, { passive: true });

        renderer.domElement.addEventListener('touchmove', (e) => {
            if (e.touches.length === 1 && !touchGestureDecided) {
                const dx = Math.abs(e.touches[0].clientX - touchStartX);
                const dy = Math.abs(e.touches[0].clientY - touchStartY);
                if (dx > 6 || dy > 6) {
                    touchGestureDecided = true;
                    if (dy > dx) {
                        controls.enabled = false;
                    }
                }
            }
        }, { passive: true });

        const clickableCarRoots = [];
        const dracoLoader = new DRACOLoader();
        dracoLoader.setDecoderPath(`${BASE_PATH}/assets/js/three/addons/libs/draco/`);

        const gltfLoader = new GLTFLoader();
        gltfLoader.setDRACOLoader(dracoLoader);

        let loadedCount = 0;
        const totalModels = BYD_LINEUP.length;
        const loadStatus = document.getElementById('load-status');
        const loaderOverlay = document.getElementById('loader-overlay');

        function markModelDone() {
            loadedCount++;
            if (loadStatus) {
                loadStatus.textContent = `Memuat unit (${loadedCount}/${totalModels})...`;
            }
            if (loadedCount >= totalModels && loaderOverlay) {
                loaderOverlay.style.opacity = '0';
                setTimeout(() => loaderOverlay.remove(), 400);
            }
        }

        BYD_LINEUP.forEach((item, index) => {
            gltfLoader.load(
                item.modelUrl,
                (gltf) => {
                    const rawModel = gltf.scene;

                    rawModel.updateMatrixWorld(true);

                    // First pass: find overall vertical bounds to detect ground-level flat artifacts
                    const preBox = new THREE.Box3();
                    rawModel.traverse((node) => {
                        if (node.isMesh && node.visible && node.geometry) {
                            node.geometry.computeBoundingBox();
                            const mb = node.geometry.boundingBox.clone().applyMatrix4(node.matrixWorld);
                            preBox.union(mb);
                        }
                    });
                    const preSize = preBox.getSize(new THREE.Vector3());

                    // Hide baked-in studio floors (Z9 GT) and tiny flat ground rectangles (Danza D9)
                    rawModel.traverse((node) => {
                        if (!node.isMesh || !node.geometry) return;
                        const nName = (node.name || '').toLowerCase();
                        const mName = ((node.material && !Array.isArray(node.material)) ? (node.material.name || '') : '').toLowerCase();
                        node.geometry.computeBoundingBox();
                        const mb = node.geometry.boundingBox.clone().applyMatrix4(node.matrixWorld);
                        const ms = mb.getSize(new THREE.Vector3());
                        const horizMax = Math.max(ms.x, ms.z);
                        const isFlat = ms.y < 0.04 * preSize.y || (horizMax > 0 && ms.y / horizMax < 0.025);
                        const isAtGround = mb.max.y <= preBox.min.y + Math.max(0.08 * preSize.y, 0.05);
                        const isNamedFloor = /floor|ground|plane|shadow|stage|backdrop|studio|grid|pad/.test(nName) ||
                                             /floor|ground|shadow|stage|backdrop|studio/.test(mName);
                        const isNotWheel = !/wheel|tire|tyre|rim|brake/.test(nName) && !/wheel|tire|tyre|rim/.test(mName);

                        if (isNotWheel && (isNamedFloor || (isFlat && isAtGround))) {
                            node.visible = false;
                        }
                    });

                    rawModel.updateMatrixWorld(true);
                    const box = new THREE.Box3();
                    rawModel.traverse((node) => {
                        if (node.isMesh && node.visible && node.geometry) {
                            node.geometry.computeBoundingBox();
                            const meshBox = node.geometry.boundingBox.clone().applyMatrix4(node.matrixWorld);
                            box.union(meshBox);
                        }
                    });
                    if (box.isEmpty()) box.setFromObject(rawModel);
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z);
                    if (maxDim > 0) {
                        const s = (item.targetLength || 4.6) / maxDim;
                        rawModel.scale.set(item.flipRhd ? -s : s, s, s);
                    }
                    rawModel.updateMatrixWorld(true);
                    const scaledBox = new THREE.Box3();
                    rawModel.traverse((node) => {
                        if (node.isMesh && node.visible && node.geometry) {
                            const meshBox = node.geometry.boundingBox.clone().applyMatrix4(node.matrixWorld);
                            scaledBox.union(meshBox);
                        }
                    });
                    if (scaledBox.isEmpty()) scaledBox.setFromObject(rawModel);
                    const center = scaledBox.getCenter(new THREE.Vector3());
                    const scaledSize = scaledBox.getSize(new THREE.Vector3());
                    rawModel.position.set(-center.x, -scaledBox.min.y, -center.z);

                    const carWrapper = new THREE.Group();
                    carWrapper.add(rawModel);
                    carWrapper.userData = {
                        name: item.name,
                        tagline: item.tagline,
                        pageUrl: item.pageUrl
                    };

                    const shadowPlane = new THREE.Mesh(
                        new THREE.PlaneGeometry(scaledSize.x * 1.35, scaledSize.z * 1.25),
                        new THREE.MeshBasicMaterial({
                            map: contactShadowTex,
                            transparent: true,
                            depthWrite: false,
                            opacity: 0.9
                        })
                    );
                    shadowPlane.rotation.x = -Math.PI / 2;
                    shadowPlane.position.y = 0.008;
                    shadowPlane.renderOrder = -1;
                    carWrapper.add(shadowPlane);

                    const roofMinY = scaledSize.y * 0.84;

                    carWrapper.traverse((child) => {
                        if (child.isMesh && child !== shadowPlane) {
                            child.userData.carRoot = carWrapper;
                            child.castShadow = true;
                            child.geometry.computeBoundingBox();
                            const mBox = child.geometry.boundingBox.clone().applyMatrix4(child.matrixWorld);
                            const mCenter = mBox.getCenter(new THREE.Vector3());
                            const mSize = mBox.getSize(new THREE.Vector3());

                            // Hanya panel datar di puncak atap (bukan kaca samping atau kaca depan yang miring tinggi)
                            const isFlatRoofPiece = mCenter.y >= roofMinY && mSize.y < scaledSize.y * 0.14;

                            if (child.material) {
                                const mats = Array.isArray(child.material) ? child.material : [child.material];
                                const updatedMats = mats.map((m) => {
                                    const matName = (m.name || '').toLowerCase();
                                    const isAtto3 = /atto\s*3/i.test(item.name || '');
                                    const isAtto3SunroofMesh = /atto\s*3/i.test(item.name || '') && child.name === 'Roof_Glass_glass_0';
                                    const isRoofGlassAtto3 = isAtto3SunroofMesh || (isAtto3 && isFlatRoofPiece && !/body|paint|carpaint|metal|frame|rail|antenna|trim|spoiler/i.test(matName));
                                    const isGlass = isRoofGlassAtto3 || m.transparent || (m.opacity !== undefined && m.opacity < 0.95) ||
                                                    /glass|window|windshield|windscreen|sunroof|moonroof|roof_glass|panoramic|skyroof|kaca|pane|glazing|tint/.test(matName) || (m.transmission && m.transmission > 0.1);

                                    if (isAtto3SunroofMesh) {
                                        child.visible = true;
                                        const sunroofMat = new THREE.MeshPhysicalMaterial({
                                            color: 0x06080c,
                                            roughness: 0.06,
                                            metalness: 0.2,
                                            transparent: true,
                                            opacity: 0.92,
                                            depthWrite: true,
                                            envMapIntensity: 1.1,
                                            side: THREE.DoubleSide
                                        });
                                        sunroofMat.needsUpdate = true;
                                        return sunroofMat;
                                    }

                                    if (isGlass) {
                                        const darkGlass = m.clone();
                                        const isD9 = /denza\s*d9/i.test(item.name || '');
                                        if (darkGlass.color) darkGlass.color.setHex(isD9 ? 0x18202c : 0x090d14);
                                        darkGlass.map = null;
                                        darkGlass.transparent = true;
                                        darkGlass.opacity = isD9 ? 0.62 : 0.72;
                                        darkGlass.roughness = 0.09;
                                        darkGlass.metalness = 0.22;
                                        darkGlass.envMapIntensity = isD9 ? 0.85 : 0.76;
                                        darkGlass.depthWrite = false;
                                        if (item.flipRhd) {
                                            darkGlass.side = THREE.DoubleSide;
                                        }
                                        darkGlass.needsUpdate = true;
                                        return darkGlass;
                                    }

                                    m.envMapIntensity = 0.62;
                                    if (m.isMeshStandardMaterial && m.roughness < 0.65) {
                                        m.roughness = Math.max(0.15, Math.min(0.22, m.roughness * 0.9 + 0.04));
                                    }
                                    if (item.flipRhd) {
                                        m.side = THREE.DoubleSide;
                                    }
                                    m.needsUpdate = true;
                                    return m;
                                });
                                child.material = Array.isArray(child.material) ? updatedMats : updatedMats[0];
                            }
                        }
                    });

                    const angle = (index / totalModels) * Math.PI * 2;
                    carWrapper.position.set(Math.sin(angle) * CIRCLE_RADIUS, 0, Math.cos(angle) * CIRCLE_RADIUS);
                    carWrapper.rotation.y = angle + (item.rotationOffset || 0);

                    scene.add(carWrapper);
                    clickableCarRoots.push(carWrapper);
                    markModelDone();
                },
                undefined,
                (err) => {
                    console.warn(`Gagal memuat ${item.modelUrl}:`, err);
                    markModelDone();
                }
            );
        });

        const raycaster = new THREE.Raycaster();
        const pointer = new THREE.Vector2();
        const tooltip = document.getElementById('car-tooltip');
        const focusedCarCard = document.getElementById('focused-car-card');
        let pointerDownPos = { x: 0, y: 0 };
        let tooltipAutoHideTimer = null;
        let focusedCardAutoHideTimer = null;

        function scheduleTooltipAutoHide() {
            if (!tooltip) return;
            if (tooltipAutoHideTimer) clearTimeout(tooltipAutoHideTimer);
            tooltipAutoHideTimer = setTimeout(() => {
                tooltip.style.display = 'none';
            }, 2000);
        }

        function scheduleFocusedCardAutoHide() {
            if (!focusedCarCard) return;
            if (focusedCardAutoHideTimer) clearTimeout(focusedCardAutoHideTimer);
            focusedCardAutoHideTimer = setTimeout(() => {
                focusedCarCard.style.opacity = '0';
                focusedCarCard.style.pointerEvents = 'none';
                setTimeout(() => {
                    if (focusedCarCard.style.opacity === '0') {
                        focusedCarCard.style.display = 'none';
                    }
                }, 200);
            }, 2000);
        }

        if (focusedCarCard) {
            const cardObserver = new MutationObserver(() => {
                const isVisible = window.getComputedStyle(focusedCarCard).display !== 'none' &&
                                  window.getComputedStyle(focusedCarCard).opacity !== '0';
                if (isVisible) {
                    focusedCarCard.style.pointerEvents = 'auto';
                    scheduleFocusedCardAutoHide();
                }
            });
            cardObserver.observe(focusedCarCard, {
                attributes: true,
                attributeFilter: ['style', 'class']
            });
        }

        function updatePointer(event) {
            const rect = renderer.domElement.getBoundingClientRect();
            pointer.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            pointer.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
        }

        function hitTestCar() {
            raycaster.setFromCamera(pointer, camera);
            const hits = raycaster.intersectObjects(clickableCarRoots, true);
            return hits.length > 0 ? (hits[0].object.userData.carRoot || null) : null;
        }

        renderer.domElement.addEventListener('pointermove', (e) => {
            updatePointer(e);
            const car = hitTestCar();
            if (car) {
                renderer.domElement.style.cursor = 'pointer';
                tooltip.style.display = 'block';
                tooltip.style.left = `${e.clientX + 14}px`;
                tooltip.style.top = `${e.clientY + 14}px`;
                tooltip.textContent = focusedCar === car
                    ? `${car.userData.name}`
                    : `Fokus ke ${car.userData.name}`;
                scheduleTooltipAutoHide();
            } else {
                renderer.domElement.style.cursor = 'grab';
                tooltip.style.display = 'none';
            }
        });

        renderer.domElement.addEventListener('pointerdown', (e) => {
            pointerDownPos = { x: e.clientX, y: e.clientY };
        });

        renderer.domElement.addEventListener('pointerup', (e) => {
            const dragDist = Math.hypot(e.clientX - pointerDownPos.x, e.clientY - pointerDownPos.y);
            if (dragDist < 5) {
                updatePointer(e);
                const clickedCar = hitTestCar();
                if (clickedCar) {
                    focusOnCar(clickedCar);
                    if (focusedCarCard) {
                        focusedCarCard.style.display = '';
                        focusedCarCard.style.opacity = '1';
                        focusedCarCard.style.pointerEvents = 'auto';
                    }
                    scheduleFocusedCardAutoHide();
                }
            }
        });

        function handleResize() {
            const { w, h } = getCanvasSize();
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        }
        window.addEventListener('resize', handleResize);
        if ('ResizeObserver' in window) {
            new ResizeObserver(handleResize).observe(canvas);
        }

        function animate() {
            requestAnimationFrame(animate);

            if (isTransitioning) {
                controls.target.lerp(desiredTarget, 0.08);
                camera.position.lerp(desiredCamPos, 0.08);
                if (
                    controls.target.distanceTo(desiredTarget) < 0.02 &&
                    camera.position.distanceTo(desiredCamPos) < 0.05
                ) {
                    controls.target.copy(desiredTarget);
                    camera.position.copy(desiredCamPos);
                    isTransitioning = false;
                }
            }

            controls.update();
            renderer.render(scene, camera);
        }
        animate();
    }

    const jumpBtn = document.getElementById('btn-jump-showroom');
    if (jumpBtn) {
        jumpBtn.addEventListener('click', (e) => {
            e.preventDefault();
            initShowroom();
            document.getElementById('virtual-showroom').scrollIntoView({ behavior: 'smooth' });
        });
    }

    const showroomEl = document.getElementById('virtual-showroom');
    if ('IntersectionObserver' in window && showroomEl) {
        const obs = new IntersectionObserver((entries) => {
            if (entries.some((e) => e.isIntersecting)) {
                obs.disconnect();
                initShowroom();
            }
        }, { rootMargin: '400px' });
        obs.observe(showroomEl);
    } else {
        initShowroom();
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>