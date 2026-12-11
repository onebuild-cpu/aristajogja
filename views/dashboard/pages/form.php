<?php
$base = $GLOBALS['base'] ?? '';
$nonce = $GLOBALS['csp_nonce'] ?? '';
$isEdit = ($mode ?? 'create') === 'edit';
$actionUrl = $isEdit ? ($base . '/dashboard/pages/' . (int) $page['id'] . '/update') : ($base . '/dashboard/pages/store');
?>
<?php require_once __DIR__ . '/../../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../../layouts/navbar.php'; ?>
<link rel="stylesheet" href="<?= $base ?>/assets/css/dashboard.css" nonce="<?= $nonce ?>">

<div class="container-fluid">
    <div class="row">
        <?php require_once __DIR__ . '/../_sidebar.php'; ?>
        <section class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?= $isEdit ? 'Edit Brochure Page' : 'Create Brochure Page' ?></h1>
                <a class="btn btn-outline-secondary" href="<?= $base ?>/dashboard/pages"><i class="bi bi-arrow-left"></i> Back</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars((string) $error) ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="<?= $actionUrl ?>" novalidate>
                        <?= \App\Core\CsrfProtection::getHiddenInput() ?>

                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#page-general" type="button">Brochure Content</button></li>
                            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#page-seo" type="button">SEO &amp; GEO</button></li>
                        </ul>

                        <div class="tab-content pt-3">
                            <div class="tab-pane fade show active" id="page-general">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="category_id" class="form-label">Category (Brand)</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <?php $selCat = (int) ($old['category_id'] ?? 0); ?>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= (int) $cat['id'] ?>" <?= ((int) $cat['id'] === $selCat) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($cat['name']) ?> (/<?= htmlspecialchars($cat['slug']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label for="title" class="form-label">Title (Vehicle Model)</label>
                                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars((string) ($old['title'] ?? '')) ?>" placeholder="BYD Seal" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <?php $st = $old['status'] ?? 'published'; ?>
                                        <select class="form-select" id="status" name="status">
                                            <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published</option>
                                            <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug (URL)</label>
                                    <input type="text" class="form-control" id="slug" name="slug" value="<?= htmlspecialchars((string) ($old['slug'] ?? '')) ?>" placeholder="leave empty to generate from title (e.g. seal)">
                                </div>

                                <div class="mb-3">
                                    <label for="html_content" class="form-label">HTML Brochure Script (with Inline &lt;style&gt; &amp; &lt;script&gt;)</label>
                                    <textarea class="form-control font-monospace" id="html_content" name="html_content" rows="18" placeholder="<style>...</style>&#10;<section>...</section>&#10;<script>...</script>" required><?= htmlspecialchars((string) ($old['html_content'] ?? '')) ?></textarea>
                                    <div class="form-text">Header &amp; Footer are inherited automatically. Inline <code>&lt;script&gt;</code> tags automatically receive the CSP nonce.</div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="page-seo">
                                <div class="mb-3">
                                    <label for="seo_title" class="form-label">SEO Title (Browser Title)</label>
                                    <input type="text" class="form-control" id="seo_title" name="seo_title" value="<?= htmlspecialchars((string) ($seoMeta['seo_title'] ?? '')) ?>" maxlength="255">
                                </div>
                                <div class="mb-3">
                                    <label for="seo_description" class="form-label">Meta Description (Shown in Google Search)</label>
                                    <textarea class="form-control" id="seo_description" name="seo_description" rows="4"><?= htmlspecialchars((string) ($seoMeta['seo_description'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="canonical_url" class="form-label">Canonical URL</label>
                                    <input type="url" class="form-control" id="canonical_url" name="canonical_url" value="<?= htmlspecialchars((string) ($seoMeta['canonical_url'] ?? '')) ?>" placeholder="Leave empty to use /category/slug">
                                </div>
                                <div class="mb-3">
                                    <label for="robots_tag" class="form-label">Robots Tag</label>
                                    <?php $rt = $seoMeta['robots_tag'] ?? 'index, follow'; ?>
                                    <select class="form-select" id="robots_tag" name="robots_tag">
                                        <option value="index, follow" <?= $rt === 'index, follow' ? 'selected' : '' ?>>index, follow</option>
                                        <option value="noindex, follow" <?= $rt === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                        <option value="index, nofollow" <?= $rt === 'index, nofollow' ? 'selected' : '' ?>>index, nofollow</option>
                                        <option value="noindex, nofollow" <?= $rt === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="og_description" class="form-label">OG Description</label>
                                    <textarea class="form-control" id="og_description" name="og_description" rows="3"><?= htmlspecialchars((string) ($seoMeta['og_description'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="twitter_description" class="form-label">Twitter Description</label>
                                    <textarea class="form-control" id="twitter_description" name="twitter_description" rows="3"><?= htmlspecialchars((string) ($seoMeta['twitter_description'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="schema_markup" class="form-label">Schema Markup (JSON-LD)</label>
                                    <textarea class="form-control font-monospace" id="schema_markup" name="schema_markup" rows="6" placeholder='{"@context":"https://schema.org","@type":"Car",...}'><?= htmlspecialchars((string) ($seoMeta['schema_markup'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="custom_head_tags" class="form-label">Custom Head Tags</label>
                                    <textarea class="form-control font-monospace" id="custom_head_tags" name="custom_head_tags" rows="3"><?= htmlspecialchars((string) ($seoMeta['custom_head_tags'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="custom_body" class="form-label">Custom Body Tags</label>
                                    <textarea class="form-control font-monospace" id="custom_body" name="custom_body" rows="3"><?= htmlspecialchars((string) ($seoMeta['custom_body'] ?? '')) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="custom_footer" class="form-label">Custom Footer Tags</label>
                                    <textarea class="form-control font-monospace" id="custom_footer" name="custom_footer" rows="3"><?= htmlspecialchars((string) ($seoMeta['custom_footer'] ?? '')) ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Save Changes' : 'Create Page' ?></button>
                            <a class="btn btn-secondary" href="<?= $base ?>/dashboard/pages">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>