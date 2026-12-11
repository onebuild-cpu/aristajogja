<?php $base = $GLOBALS['base'] ?? ''; ?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>

<div class="container py-5">
    <div class="mb-4">
        <h1 class="fw-bold"><?= htmlspecialchars($category['name']) ?></h1>
        <?php if (!empty($category['description'])): ?>
            <p class="text-muted lead"><?= htmlspecialchars($category['description']) ?></p>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <?php if (empty($pages)): ?>
            <div class="col-12"><p class="text-muted">Belum ada brosur unit tersedia untuk kategori ini.</p></div>
        <?php else: ?>
            <?php foreach ($pages as $item): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-dark align-self-start mb-2"><?= htmlspecialchars($category['name']) ?></span>
                            <h2 class="h5 card-title"><?= htmlspecialchars($item['title']) ?></h2>
                            <div class="mt-auto pt-3">
                                <a href="<?= $base ?>/<?= htmlspecialchars($category['slug']) ?>/<?= htmlspecialchars($item['slug']) ?>" class="btn btn-primary w-100">
                                    Lihat Brosur Digital
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>