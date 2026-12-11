<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-lg-9">
    <h1 class="mb-4 fw-bold moved-poppins-heading">Semua Kategori</h1>
    <div class="row g-2 row-cols-2">
        <?php if (empty($categories)): ?>
            <div class="col-12"><p class="text-muted">Kategori tidak ditemukan.</p></div>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
                <?php
                $categoryImage = '';
                if (isset($category['image'])) {
                    $categoryImage = (string) $category['image'];
                }
                ?>
                <div class="col-md-3">
                    <a href="<?= $base ?>/<?= htmlspecialchars((string) $category['slug']) ?>" class="category-card h-100 text-decoration-none text-dark d-flex flex-column align-items-center justify-content-center p-4 border rounded">
                        <?php if ($categoryImage !== ''): ?>
                            <img src="<?= $base . htmlspecialchars((string) $categoryImage) ?>" alt="<?= htmlspecialchars((string) $category['name']) ?>" class="img-fluid mb-3 moved-thumb-sm" width="80" height="80" loading="lazy" decoding="async">
                        <?php else: ?>
                            <div class="mb-3 text-primary moved-icon-lg"><i class="bi bi-tag"></i></div>
                        <?php endif; ?>
                        <h5 class="category-card-name text-center mb-0"><?= htmlspecialchars((string) $category['name']) ?></h5>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?> 