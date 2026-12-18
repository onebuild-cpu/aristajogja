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

    <footer class="site-footer bg-dark text-light pt-5 pb-3">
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
<?php
$floatNonce = isset($GLOBALS['csp_nonce']) && $GLOBALS['csp_nonce'] !== '' ? ' nonce="' . htmlspecialchars((string) $GLOBALS['csp_nonce'], ENT_QUOTES, 'UTF-8') . '"' : '';
?>
<style<?= $floatNonce ?> id="arista-floating-chat-style">
  .arista-float-wrap {
    position: fixed;
    right: 20px;
    bottom: 116px;
    z-index: 1050;
    font-family: 'Poppins', system-ui, -apple-system, sans-serif;
  }

  .arista-float-menu {
    position: absolute;
    right: 0;
    bottom: 68px;
    width: 248px;
    background: #0f172a;
    color: #f8fafc;
    border: 1px solid rgba(56, 189, 248, 0.35);
    border-radius: 16px;
    padding: 10px;
    box-shadow: 0 14px 36px rgba(2, 6, 23, 0.45);
    opacity: 0;
    transform: translateY(10px) scale(0.96);
    pointer-events: none;
    transition: opacity 0.2s ease, transform 0.2s ease;
  }

  .arista-float-wrap.open .arista-float-menu {
    opacity: 1;
    transform: translateY(0) scale(1);
    pointer-events: auto;
  }

  .arista-float-header {
    font-size: 0.75rem;
    color: #94a3b8;
    padding: 4px 8px 8px;
    border-bottom: 1px solid rgba(148, 163, 184, 0.16);
    margin-bottom: 6px;
  }

  .arista-float-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 9px 10px;
    border-radius: 10px;
    border: none;
    background: transparent;
    color: #f8fafc;
    text-decoration: none;
    text-align: left;
    cursor: pointer;
    transition: background 0.15s ease;
  }

  .arista-float-item:hover {
    background: rgba(56, 189, 248, 0.14);
    color: #ffffff;
  }

  .arista-float-badge {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    color: #ffffff;
  }

  .arista-badge-wa { background: #16a34a; }
  .arista-badge-dc { background: #5865f2; }
  .arista-badge-cm { background: #0284c7; }

  .arista-float-title {
    display: block;
    font-size: 0.84rem;
    font-weight: 600;
    line-height: 1.2;
  }

  .arista-float-sub {
    display: block;
    font-size: 0.72rem;
    color: #cbd5e1;
    line-height: 1.25;
  }

  .arista-float-main-btn {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, #16a34a 0%, #0ea5e9 100%);
    color: #ffffff;
    font-size: 1.45rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 26px rgba(14, 165, 233, 0.35);
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .arista-float-main-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(14, 165, 233, 0.48);
  }

  .arista-quickchat-box {
    display: none;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid rgba(148, 163, 184, 0.18);
  }

  .arista-quickchat-box.active {
    display: block;
  }

  .arista-quickchat-box input,
  .arista-quickchat-box textarea {
    width: 100%;
    font-size: 0.78rem;
    border-radius: 8px;
    border: 1px solid rgba(148, 163, 184, 0.3);
    background: #1e293b;
    color: #f8fafc;
    padding: 6px 8px;
    margin-bottom: 6px;
  }

  .arista-quickchat-send {
    width: 100%;
    border: none;
    border-radius: 8px;
    background: #0ea5e9;
    color: #0f172a;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 7px 10px;
    cursor: pointer;
  }

  @media (max-width: 575.98px) {
    .arista-float-wrap {
      right: 14px;
      bottom: 14px;
    }
    .arista-float-main-btn {
      width: 52px;
      height: 52px;
      font-size: 1.35rem;
    }
  }
</style>

<div class="arista-float-wrap" id="aristaFloatingChat" aria-label="Menu Kontak Cepat">
  <div class="arista-float-menu" id="aristaFloatingMenu" role="menu">
    <div class="arista-float-header">Hubungi Sales BYD Arista Jogja</div>

    <a class="arista-float-item" href="https://wa.me/6285190879939?text=Halo%20Mbak%20Ayu%2C%20saya%20ingin%20konsultasi%20unit%20BYD%20Arista%20Jogja." target="_blank" rel="noopener noreferrer" role="menuitem">
      <span class="arista-float-badge arista-badge-wa"><i class="bi bi-whatsapp"></i></span>
      <span>
        <span class="arista-float-title">WhatsApp</span>
        <span class="arista-float-sub">Mbak Ayu &bull; 0851-9087-9939</span>
      </span>
    </a>


    <a class="arista-float-item" href="<?= isset($base) ? $base : '' ?>/chat" role="menuitem">
      <span class="arista-float-badge arista-badge-cm"><i class="bi bi-chat-dots-fill"></i></span>
      <span>
        <span class="arista-float-title">AI Chat</span>
        <span class="arista-float-sub">Tanya asisten virtual BYD</span>
      </span>
    </a>
  </div>

  <button type="button" class="arista-float-main-btn" id="aristaFloatingToggle" aria-expanded="false" aria-controls="aristaFloatingMenu" title="Buka Menu Chat">
    <svg id="aristaIconWa" viewBox="0 0 32 32" width="26" height="26" fill="#ffffff" aria-hidden="true">
      <path d="M16 3C8.83 3 3 8.83 3 16c0 2.3.6 4.55 1.74 6.53L3 29l6.65-1.74A12.94 12.94 0 0 0 16 29c7.17 0 13-5.83 13-13S23.17 3 16 3zm0 23.7c-2 0-3.95-.54-5.66-1.56l-.4-.24-3.95 1.03 1.05-3.85-.26-.42A10.67 10.67 0 0 1 5.3 16C5.3 10.1 10.1 5.3 16 5.3S26.7 10.1 26.7 16 21.9 26.7 16 26.7zm5.85-8.02c-.32-.16-1.9-.94-2.2-1.05-.3-.1-.51-.16-.73.16-.21.32-.83 1.05-1.02 1.26-.19.22-.38.24-.7.08-.32-.16-1.36-.5-2.6-1.6-.96-.86-1.6-1.92-1.79-2.24-.19-.32-.02-.5.14-.66.14-.14.32-.38.48-.56.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.73-1.76-1-2.41-.26-.63-.53-.55-.73-.56h-.62c-.21 0-.56.08-.85.4-.3.32-1.12 1.1-1.12 2.68s1.15 3.11 1.31 3.33c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.67.77.24 1.46.21 2.01.13.61-.09 1.9-.78 2.17-1.53.27-.75.27-1.39.19-1.53-.08-.13-.3-.21-.62-.37z"/>
    </svg>
    <svg id="aristaIconClose" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" aria-hidden="true" style="display:none;">
      <line x1="18" y1="6" x2="6" y2="18"></line>
      <line x1="6" y1="6" x2="18" y2="18"></line>
    </svg>
  </button>
</div>

<script<?= $floatNonce ?> id="arista-floating-chat-script">
(function () {
  const wrap = document.getElementById('aristaFloatingChat');
  const toggleBtn = document.getElementById('aristaFloatingToggle');
  const iconWa = document.getElementById('aristaIconWa');
  const iconClose = document.getElementById('aristaIconClose');
  const quickBtn = document.getElementById('aristaOpenQuickChat');
  const quickBox = document.getElementById('aristaQuickChatForm');
  const nameInput = document.getElementById('aristaChatName');
  const msgInput = document.getElementById('aristaChatMsg');

  if (!wrap || !toggleBtn) return;

  function setMenuState(isOpen) {
    wrap.classList.toggle('open', isOpen);
    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    if (iconWa && iconClose) {
      iconWa.style.display = isOpen ? 'none' : 'block';
      iconClose.style.display = isOpen ? 'block' : 'none';
    }
  }

  toggleBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    setMenuState(!wrap.classList.contains('open'));
  });

  if (quickBtn && quickBox) {
    quickBtn.addEventListener('click', function () {
      quickBox.classList.toggle('active');
      if (quickBox.classList.contains('active') && msgInput) {
        msgInput.focus();
      }
    });
  }

  if (quickBox) {
    quickBox.addEventListener('submit', function (e) {
      e.preventDefault();
      const sender = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : 'Pengunjung Website';
      const note = (msgInput && msgInput.value.trim()) ? msgInput.value.trim() : 'Halo Mbak Ayu, saya ingin tanya info unit BYD Arista Jogja.';
      const text = encodeURIComponent(`Halo Mbak Ayu, saya ${sender}. ${note}`);
      window.open(`https://wa.me/6285190879939?text=${text}`, '_blank', 'noopener,noreferrer');
    });
  }

  document.addEventListener('click', function (e) {
    if (wrap.classList.contains('open') && !wrap.contains(e.target)) {
      setMenuState(false);
    }
  });
})();
</script>
</body>
</html>
<?php
// ARISTAJOGJA_FOOTER_STYLE_GUARD
$__reqUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$__isDash = (stripos($__reqUri, '/dashboard') !== false);
$__isChat = (preg_match('#/chat(/|\?|$)#i', $__reqUri) === 1) && !$__isDash;
$__nonce  = isset($nonce) && $nonce !== '' ? ' nonce="' . htmlspecialchars((string)$nonce, ENT_QUOTES, 'UTF-8') . '"' : '';
if ($__isChat || $__isDash):
?>
<style<?= $__nonce ?>>
<?php if ($__isChat): ?>
  footer.site-footer, .site-footer, .arista-float-wrap, #aristaFloatingChat { display: none !important; }
<?php endif; ?>
<?php if ($__isDash): ?>
  .arista-float-wrap, #aristaFloatingChat, .floating-wa, [class*="wa-float"] { display: none !important; visibility: hidden !important; pointer-events: none !important; }
<?php endif; ?>
</style>
<?php endif; ?>