<?php
$base = '';
if (isset($GLOBALS['base'])) {
    $base = $GLOBALS['base'];
}
$nonce = '';
if (isset($GLOBALS['csp_nonce'])) {
    $nonce = $GLOBALS['csp_nonce'];
}

// Set a default page title only if the controller did not provide one
if (!isset($pageTitle)) {
    $pageTitle = 'Import Products';
}

// Set a default meta description only if the controller did not provide one
if (!isset($metaDescription)) {
    $metaDescription = 'Import products and offers from a CSV or XLSX file';
}

if (!isset($report)) {
    $report = null;
}

$rejections = [];
$warnings = [];
$totalRows = 0;
$createdProducts = 0;
$createdOffers = 0;
$updatedOffers = 0;
$createdVendors = 0;
$deactivatedOffers = 0;
$skippedIdenticalOffers = 0;
$skippedExistingProducts = 0;

if (is_array($report)) {
    if (isset($report['total_rows'])) {
        $totalRows = (int) $report['total_rows'];
    }
    if (isset($report['created_products'])) {
        $createdProducts = (int) $report['created_products'];
    }
    if (isset($report['created_offers'])) {
        $createdOffers = (int) $report['created_offers'];
    }
    if (isset($report['updated_offers'])) {
        $updatedOffers = (int) $report['updated_offers'];
    }
    if (isset($report['created_vendors'])) {
        $createdVendors = (int) $report['created_vendors'];
    }
    if (isset($report['deactivated_offers'])) {
        $deactivatedOffers = (int) $report['deactivated_offers'];
    }
    if (isset($report['warnings']) && is_array($report['warnings'])) {
        $warnings = $report['warnings'];
    }
    if (isset($report['skipped_identical_offers'])) {
        $skippedIdenticalOffers = (int) $report['skipped_identical_offers'];
    }
    if (isset($report['skipped_existing_products'])) {
        $skippedExistingProducts = (int) $report['skipped_existing_products'];
    }
    if (isset($report['rejections']) && is_array($report['rejections'])) {
        $rejections = $report['rejections'];
    }
}

$skippedRows = $skippedIdenticalOffers + $skippedExistingProducts;
?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>
<link rel="stylesheet" href="<?= $base ?>/assets/css/dashboard.css" nonce="<?= $nonce ?>">

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/../_sidebar.php'; ?>

        <!-- Main content -->
        <section class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Import Products</h1>
                <a class="btn btn-outline-secondary" href="<?= $base ?>/dashboard/products">
                    <i class="bi bi-arrow-left"></i> Back to Products
                </a>
            </div>

            <?php if (is_array($report)): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-clipboard-check"></i> Result of the last import
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $totalRows) ?></div>
                                <div class="small text-muted">Rows read</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $createdProducts) ?></div>
                                <div class="small text-muted">Products created</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $createdVendors) ?></div>
                                <div class="small text-muted">Sellers created</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $createdOffers) ?></div>
                                <div class="small text-muted">Offers created</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $updatedOffers) ?></div>
                                <div class="small text-muted">Offers updated</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $deactivatedOffers) ?></div>
                                <div class="small text-muted">Deactivated offers</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) $skippedRows) ?></div>
                                <div class="small text-muted">Rows skipped</div>
                            </div>
                            <div class="col-6 col-md-2 mb-3">
                                <div class="h4 mb-0"><?= htmlspecialchars((string) count($rejections)) ?></div>
                                <div class="small text-muted">Rows rejected</div>
                            </div>
                        </div>

                        <p class="small text-muted mb-0">
                            Skipped rows: <?= htmlspecialchars((string) $skippedIdenticalOffers) ?> identical offer(s),
                            <?= htmlspecialchars((string) $skippedExistingProducts) ?> product(s) that already existed.
                            New products are always created with the status <strong>Draft</strong>.
                            Rows marked <code>out_of_stock</code> (or with a price of 0) deactivate the matching
                            offer and do not create a new product.
                        </p>
                    </div>
                </div>

                <?php if (!empty($warnings)): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-exclamation-circle"></i> Warnings
                        </div>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($warnings as $warning): ?>
                                <li class="list-group-item"><?= htmlspecialchars((string) $warning) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($rejections)): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-exclamation-triangle"></i> Rejected rows
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Row</th>
                                        <th scope="col">Reason</th>
                                        <th scope="col">Product slug</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($rejections as $rejection): ?>
                                    <?php
                                    $rejectionSlug = '(no slug)';
                                    if (isset($rejection['slug']) && $rejection['slug'] !== '') {
                                        $rejectionSlug = (string) $rejection['slug'];
                                    }
                                    $rejectionRow = 0;
                                    if (isset($rejection['row'])) {
                                        $rejectionRow = (int) $rejection['row'];
                                    }
                                    $rejectionReason = '';
                                    if (isset($rejection['reason'])) {
                                        $rejectionReason = (string) $rejection['reason'];
                                    }
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars((string) $rejectionRow) ?></td>
                                        <td><?= htmlspecialchars($rejectionReason) ?></td>
                                        <td><?= htmlspecialchars($rejectionSlug) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-upload"></i> Upload a product file
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= $base ?>/dashboard/products/import/store" enctype="multipart/form-data" novalidate>
                        <?= \App\Core\CsrfProtection::getHiddenInput() ?>

                        <div class="mb-3">
                            <label for="csv_file" class="form-label">CSV or XLSX file</label>
                            <input type="file" class="form-control" id="csv_file" name="csv_file"
                                   accept=".csv,.xlsx,text/csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                            <div class="form-text">Only .csv or .xlsx files, maximum 5 MB. The file is read once and then deleted.</div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-upload"></i> Import file
                            </button>
                            <a class="btn btn-secondary" href="<?= $base ?>/dashboard/products">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span><i class="bi bi-info-circle"></i> How the import file must look</span>
                    <a href="<?= $base ?>/dashboard/products/import/template" class="btn btn-outline-primary btn-sm">
                        Download Excel Template (.xlsx)
                    </a>
                </div>
                <div class="card-body">
                    <ol class="mb-3">
                        <li class="mb-3">
                            <p class="mb-2">
                                Fill the 6-column template (<code>.xlsx</code> or <code>.csv</code>): <code>product_slug</code>,
                                <code>category_slug</code>, <code>brand_slug</code>, <code>marketplace</code>,
                                <code>vendor_slug</code>, <code>affiliate_url</code>. Use the <strong>Valid_Slugs_Reference</strong>
                                tab to copy valid live slugs; <strong>Targets</strong> already has two realistic examples.
                                <code>product_slug</code> may name an existing product or a new lowercase alphanumeric-and-dash product;
                                <code>category_slug</code>, <code>brand_slug</code>, <code>marketplace</code>, and
                                <code>vendor_slug</code> must match valid database values. Then run:
                            </p>
                            <pre class="small mb-0"><code>python scrape.py --targets gudangpc_scraper_targets_template.xlsx --out products</code></pre>
                            <p class="small text-muted mt-2 mb-0">
                                Shortened URLs are supported. If <code>name</code> is not supplied, the scraper fills it from the
                                cleaned scraped title. <code>product_slug</code>, <code>category_slug</code>, <code>brand_slug</code>,
                                <code>marketplace</code>, <code>vendor_slug</code>, and <code>affiliate_url</code> are preserved.
                                Run <code>python scrape.py --login shopee</code> first when a marketplace needs login.
                            </p>
                        </li>
                        <li>
                            Upload the resulting <code>products_YYYY-MM-DD.xlsx</code> file here
                            (<code>products_YYYY-MM-DD.csv</code> is also supported). A matching existing offer is updated;
                            a new vendor offer is attached to an existing product, or a new draft product is created when
                            <code>product_slug</code> does not exist. Unavailable, closed, removed, or out-of-stock listings
                            with <code>notes=out_of_stock</code>, or <code>price_idr=0</code> and <code>price_max_idr=0</code>,
                            soft-deactivate an existing matching offer (<code>in_stock=0</code>, draft status,
                            <code>last_checked_at</code> updated); no new product or offer is created. Blocked, timeout,
                            partial, and <code>error:*</code> scraper notes are rejected.
                        </li>
                    </ol>
                    <p class="small mb-0">
                        Uploads accept <code>.csv</code> or <code>.xlsx</code>, maximum 5 MB. Generated scraper output includes
                        all pricing, ratings, sold-count, description, image, source, external-ID, and seller columns;
                        <code>notes=ok</code> or empty active rows restore/re-publish matching offers when
                        <code>price_idr &gt; 0</code>, update prices and ratings, and record price history if changed.
                    </p>
                </div>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
