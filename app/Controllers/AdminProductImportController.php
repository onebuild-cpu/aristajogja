<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\CsrfProtection;
use App\Core\ProductImporter;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StoreModel;
use App\Models\VendorModel;
use Exception;

/**
 * Lets admins upload a product CSV or XLSX file and import it into the catalog.
 */
class AdminProductImportController extends Controller
{
    private const MAX_FILE_SIZE = 5242880;
    private const ALLOWED_EXTENSIONS = ['csv', 'xlsx'];
    private const TARGETS_HEADERS = [
        'product_slug',
        'category_slug',
        'brand_slug',
        'marketplace',
        'vendor_slug',
        'affiliate_url',
    ];
    private const REFERENCE_HEADERS = [
        'category_slug',
        'category_name',
        'brand_slug',
        'brand_name',
        'marketplace',
        'marketplace_name',
        'vendor_slug',
        'vendor_name',
        'product_slug',
        'product_name',
    ];

    /**
     * Show the upload form and the report of the last import.
     */
    public function index(): void
    {
        $this->requireAdmin();

        $report = null;
        if (isset($_SESSION['import_report'])) {
            $report = $_SESSION['import_report'];
            unset($_SESSION['import_report']);
        }

        $this->view('dashboard/products/import', [
            'pageTitle' => 'Import Products',
            'metaDescription' => 'Import products and offers from a CSV or XLSX file',
            'currentPage' => 'products-import',
            'report' => $report,
        ]);
    }

    /**
     * Download a live scraper target template with valid slug references.
     */
    public function downloadTemplate(): void
    {
        $this->requireAdmin();

        $template = $this->buildImportTemplate();
        if (class_exists('ZipArchive')) {
            $tempPath = tempnam(sys_get_temp_dir(), 'gudangpc_template_');
            if ($tempPath !== false) {
                $xlsxWritten = $this->writeXlsxTemplate($tempPath, $template['targets'], $template['reference']);
                if ($xlsxWritten && is_file($tempPath)) {
                    $contentLength = filesize($tempPath);
                    if ($contentLength === false) {
                        $contentLength = 0;
                    }
                    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                    header('Content-Disposition: attachment; filename="gudangpc_scraper_targets_template.xlsx"');
                    header('Content-Length: ' . (string) $contentLength);
                    header('Cache-Control: no-store');
                    readfile($tempPath);
                    @unlink($tempPath);
                    return;
                }
                @unlink($tempPath);
            }
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="gudangpc_scraper_targets_template.csv"');
        header('Cache-Control: no-store');
        $this->outputCsvTemplate($template['targets']);
    }

    /**
     * Build scraper target examples and live valid-slug reference lists.
     */
    private function buildImportTemplate(): array
    {
        $categoryModel = new CategoryModel($this->pdo);
        $brandModel = new BrandModel($this->pdo);
        $storeModel = new StoreModel($this->pdo);
        $vendorModel = new VendorModel($this->pdo);
        $productModel = new ProductModel($this->pdo);

        $categories = $categoryModel->findAllPublished('name ASC');
        $brands = $brandModel->findAllPublished('name ASC');
        $allStores = $storeModel->findAll('name ASC');
        $allVendors = $vendorModel->findAllWithStore();
        $allProducts = $productModel->findAll('id DESC');
        $recentProducts = array_slice($allProducts, 0, 50);

        $publishedStores = [];
        $storeSlugsById = [];
        foreach ($allStores as $store) {
            $storeId = (int) $store['id'];
            $storeSlug = '';
            if (isset($store['slug'])) {
                $storeSlug = (string) $store['slug'];
            }
            $storeSlugsById[$storeId] = $storeSlug;

            $storeStatus = '';
            if (isset($store['status'])) {
                $storeStatus = (string) $store['status'];
            }
            if ($storeStatus === 'published') {
                $publishedStores[] = $store;
            }
        }

        $vendors = [];
        foreach ($allVendors as $vendor) {
            $vendorStatus = '';
            if (isset($vendor['status'])) {
                $vendorStatus = (string) $vendor['status'];
            }
            if ($vendorStatus !== 'active') {
                continue;
            }

            $storeSlug = '';
            $storeId = (int) $vendor['store_id'];
            if (isset($storeSlugsById[$storeId])) {
                $storeSlug = $storeSlugsById[$storeId];
            }

            $vendorSlug = '';
            if (isset($vendor['slug'])) {
                $vendorSlug = (string) $vendor['slug'];
            }
            $vendorName = '';
            if (isset($vendor['name'])) {
                $vendorName = (string) $vendor['name'];
            }

            $vendors[] = [
                'slug' => $vendorSlug,
                'name' => $vendorName,
                'store_slug' => $storeSlug,
            ];
        }

        $categoryRefs = [];
        foreach ($categories as $category) {
            $slug = '';
            if (isset($category['slug'])) {
                $slug = (string) $category['slug'];
            }
            $name = '';
            if (isset($category['name'])) {
                $name = (string) $category['name'];
            }
            $categoryRefs[] = ['slug' => $slug, 'name' => $name];
        }

        $brandRefs = [];
        foreach ($brands as $brand) {
            $slug = '';
            if (isset($brand['slug'])) {
                $slug = (string) $brand['slug'];
            }
            $name = '';
            if (isset($brand['name'])) {
                $name = (string) $brand['name'];
            }
            $brandRefs[] = ['slug' => $slug, 'name' => $name];
        }

        $marketplaceRefs = [];
        foreach ($publishedStores as $store) {
            $slug = '';
            if (isset($store['slug'])) {
                $slug = (string) $store['slug'];
            }
            $name = '';
            if (isset($store['name'])) {
                $name = (string) $store['name'];
            }
            $marketplaceRefs[] = ['slug' => $slug, 'name' => $name];
        }

        $productRefs = [];
        foreach ($recentProducts as $product) {
            $slug = '';
            if (isset($product['slug'])) {
                $slug = (string) $product['slug'];
            }
            $name = '';
            if (isset($product['name'])) {
                $name = (string) $product['name'];
            }
            $productRefs[] = ['slug' => $slug, 'name' => $name];
        }

        $vendorRefs = [];
        foreach ($vendors as $vendor) {
            $vendorRefs[] = ['slug' => $vendor['slug'], 'name' => $vendor['name']];
        }

        $referenceGroups = [$categoryRefs, $brandRefs, $marketplaceRefs, $vendorRefs, $productRefs];
        $referenceRows = [];
        $maxRows = 0;
        foreach ($referenceGroups as $group) {
            if (count($group) > $maxRows) {
                $maxRows = count($group);
            }
        }
        for ($index = 0; $index < $maxRows; $index++) {
            $referenceRow = [];
            foreach ($referenceGroups as $group) {
                $slug = '';
                $name = '';
                if (isset($group[$index]['slug'])) {
                    $slug = (string) $group[$index]['slug'];
                }
                if (isset($group[$index]['name'])) {
                    $name = (string) $group[$index]['name'];
                }
                $referenceRow[] = $slug;
                $referenceRow[] = $name;
            }
            $referenceRows[] = $referenceRow;
        }

        $exampleCategory = 'cpu';
        if (isset($categoryRefs[0]['slug']) && $categoryRefs[0]['slug'] !== '') {
            $exampleCategory = $categoryRefs[0]['slug'];
        }
        $exampleBrand = 'amd';
        if (isset($brandRefs[0]['slug']) && $brandRefs[0]['slug'] !== '') {
            $exampleBrand = $brandRefs[0]['slug'];
        }
        $exampleMarketplace = 'tokopedia';
        if (isset($marketplaceRefs[0]['slug']) && $marketplaceRefs[0]['slug'] !== '') {
            $exampleMarketplace = $marketplaceRefs[0]['slug'];
        }
        $exampleVendor = 'vendor-slug';
        if (isset($vendors[0]['slug']) && $vendors[0]['slug'] !== '') {
            $exampleVendor = $vendors[0]['slug'];
        }

        foreach ($vendors as $vendor) {
            if ($vendor['store_slug'] !== $exampleMarketplace) {
                continue;
            }
            if ($vendor['slug'] !== '') {
                $exampleVendor = $vendor['slug'];
            }
            break;
        }

        $exampleProductSlug = 'sample-product';
        if (isset($productRefs[0]['slug']) && $productRefs[0]['slug'] !== '') {
            $exampleProductSlug = $productRefs[0]['slug'];
        }
        $exampleProductSlugSecond = 'sample-new-product';
        if (isset($productRefs[1]['slug']) && $productRefs[1]['slug'] !== '') {
            $exampleProductSlugSecond = $productRefs[1]['slug'];
        }

        $exampleAffiliateUrl = $this->exampleAffiliateUrl($exampleMarketplace);
        $exampleRows = [
            [
                $exampleProductSlug,
                $exampleCategory,
                $exampleBrand,
                $exampleMarketplace,
                $exampleVendor,
                $exampleAffiliateUrl,
            ],
            [
                $exampleProductSlugSecond,
                $exampleCategory,
                $exampleBrand,
                $exampleMarketplace,
                $exampleVendor,
                $exampleAffiliateUrl,
            ],
        ];

        return [
            'targets' => $exampleRows,
            'reference' => $referenceRows,
        ];
    }

    /**
     * Return a realistic affiliate URL for a template example.
     */
    private function exampleAffiliateUrl(string $marketplace): string
    {
        if ($marketplace === 'shopee') {
            return 'https://shopee.co.id/product/123456789/1234567890';
        }
        if ($marketplace === 'lazada') {
            return 'https://www.lazada.co.id/products/sample-product-i123456789-s123456789.html';
        }
        if ($marketplace === 'blibli') {
            return 'https://www.blibli.com/p/sample-product/ps--ABC-123-45678';
        }
        if ($marketplace === 'tiktok') {
            return 'https://www.tiktok.com/view/product/123456789012345';
        }

        return 'https://www.tokopedia.com/shop/sample-product';
    }

    /**
     * Store the uploaded file in the storage folder and run the import.
     */
    public function store(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard/products/import');
            return;
        }

        CsrfProtection::requireValidToken();

        $tempPath = '';
        $uploadedName = '';
        $report = null;
        $error = '';

        try {
            $file = $this->uploadedFile();
            $uploadedName = (string) $file['name'];
            $this->cleanOldTempFiles();
            $tempPath = $this->saveUploadedFile($file);

            $importer = new ProductImporter($this->pdo, false);
            $report = $importer->importFile($tempPath);
        } catch (Exception $e) {
            $error = $e->getMessage();
            if ($tempPath !== '' && $uploadedName !== '') {
                $error = str_replace($tempPath, $uploadedName, $error);
            }
        } finally {
            if ($tempPath !== '' && is_file($tempPath)) {
                unlink($tempPath);
            }
        }

        if ($error !== '') {
            $_SESSION['error'] = $error;
            $this->redirect('/dashboard/products/import');
            return;
        }

        if (!is_array($report)) {
            $_SESSION['error'] = 'The import finished but produced no report.';
            $this->redirect('/dashboard/products/import');
            return;
        }

        $defaults = [
            'total_rows' => 0,
            'created_products' => 0,
            'created_vendors' => 0,
            'created_offers' => 0,
            'updated_offers' => 0,
            'deactivated_offers' => 0,
        ];
        foreach ($defaults as $key => $val) {
            if (!isset($report[$key]) || !is_int($report[$key])) {
                error_log('ProductImporter::importFile() report missing/invalid key: ' . $key);
                $report[$key] = $val;
            }
        }

        $_SESSION['import_report'] = $report;
        $_SESSION['success'] = 'Import finished: ' . $report['total_rows'] . ' rows read, '
            . $report['created_products'] . ' products created, '
            . $report['created_vendors'] . ' sellers created, '
            . $report['created_offers'] . ' offers created, '
            . $report['updated_offers'] . ' offers updated, '
            . 'Deactivated offers: ' . $report['deactivated_offers'] . '.';

        $this->redirect('/dashboard/products/import');
    }

    /**
     * Validate the uploaded file and return its details.
     */
    private function uploadedFile(): array
    {
        if (!isset($_FILES['csv_file'])) {
            throw new Exception('Please choose a CSV or XLSX file.');
        }

        $file = $_FILES['csv_file'];
        if (!is_array($file) || !isset($file['error'])) {
            throw new Exception('The upload did not arrive. Please try again.');
        }

        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new Exception('The file is too large. The maximum size is 5 MB.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('The upload failed. Please try again.');
        }

        $size = (int) $file['size'];
        if ($size <= 0) {
            throw new Exception('The uploaded file is empty.');
        }

        if ($size > self::MAX_FILE_SIZE) {
            throw new Exception('The file is too large. The maximum size is 5 MB.');
        }

        $name = (string) $file['name'];
        $extension = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new Exception('Only .csv and .xlsx files are allowed.');
        }

        $temporaryName = (string) $file['tmp_name'];
        if ($temporaryName === '' || !is_readable($temporaryName)) {
            throw new Exception('The uploaded file could not be read.');
        }

        $head = file_get_contents($temporaryName, false, null, 0, 4096);
        if ($head === false) {
            throw new Exception('The uploaded file could not be read.');
        }

        if ($extension === 'xlsx') {
            $this->validateXlsxFile($temporaryName, $head);
            return $file;
        }

        if (strpos($head, "\0") !== false) {
            throw new Exception('The uploaded file is not a text CSV file.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($temporaryName);
        $allowed = [
            'text/plain',
            'text/csv',
            'application/csv',
            'application/vnd.ms-excel',
        ];
        if (!in_array($mime, $allowed, true)) {
            throw new Exception('The uploaded file is not a valid CSV (detected: ' . $mime . ').');
        }

        return $file;
    }

    /**
     * Verify that an uploaded XLSX file is a readable spreadsheet archive.
     */
    private function validateXlsxFile(string $temporaryName, string $head): void
    {
        if (!class_exists('ZipArchive')) {
            throw new Exception('XLSX import is not available on this server. Upload a .csv file instead.');
        }

        if (substr($head, 0, 4) !== "PK\x03\x04") {
            throw new Exception('The uploaded file is not a valid XLSX workbook.');
        }

        $zip = new \ZipArchive();
        if ($zip->open($temporaryName) !== true) {
            throw new Exception('The uploaded XLSX workbook could not be opened.');
        }
        $hasWorkbook = $zip->getFromName('xl/workbook.xml');
        $zip->close();
        if ($hasWorkbook === false) {
            throw new Exception('The uploaded file is not a valid XLSX workbook.');
        }
    }

    /**
     * Save the uploaded file in the storage folder and return its path.
     */
    private function saveUploadedFile(array $file): string
    {
        $name = (string) $file['name'];
        $extension = strtolower((string) pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            $extension = 'csv';
        }

        $folder = $this->storageFolder();
        $path = $folder . '/import_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $moved = move_uploaded_file((string) $file['tmp_name'], $path);

        if (!$moved) {
            throw new Exception('The uploaded file could not be saved.');
        }

        return $path;
    }

    /**
     * Write a multi-sheet XLSX scraper template without external dependencies.
     */
    private function writeXlsxTemplate(string $tempPath, array $targets, array $reference): bool
    {
        $targetsRows = [self::TARGETS_HEADERS];
        foreach ($targets as $row) {
            $targetsRows[] = array_values($row);
        }

        $referenceRows = [self::REFERENCE_HEADERS];
        foreach ($reference as $row) {
            $referenceRows[] = array_values($row);
        }

        $contentTypes = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>
XML;

        $rootRels = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;

        $workbook = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="Targets" sheetId="1" r:id="rId1"/>
        <sheet name="Valid_Slugs_Reference" sheetId="2" r:id="rId2"/>
    </sheets>
</workbook>
XML;

        $workbookRels = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
    <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;

        $styles = <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="2">
        <font><sz val="11"/><name val="Calibri"/></font>
        <font><b/><sz val="11"/><name val="Calibri"/></font>
    </fonts>
    <fills count="2">
        <fill><patternFill patternType="none"/></fill>
        <fill><patternFill patternType="gray125"/></fill>
    </fills>
    <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
    <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="2">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
        <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    </cellXfs>
    <cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>
</styleSheet>
XML;

        $targetsWidths = [28, 22, 18, 18, 24, 52];
        $referenceWidths = [22, 28, 18, 28, 18, 30, 24, 32, 24, 36];

        $zip = new \ZipArchive();
        $opened = $zip->open($tempPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($opened !== true) {
            return false;
        }

        $parts = [
            '[Content_Types].xml' => $contentTypes,
            '_rels/.rels' => $rootRels,
            'xl/workbook.xml' => $workbook,
            'xl/_rels/workbook.xml.rels' => $workbookRels,
            'xl/styles.xml' => $styles,
            'xl/worksheets/sheet1.xml' => $this->xlsxWorksheet($targetsRows, $targetsWidths),
            'xl/worksheets/sheet2.xml' => $this->xlsxWorksheet($referenceRows, $referenceWidths),
        ];

        $written = true;
        foreach ($parts as $name => $xml) {
            if (!$zip->addFromString($name, $xml)) {
                $written = false;
            }
        }

        if (!$zip->close()) {
            $written = false;
        }

        return $written;
    }

    /**
     * Render one worksheet XML part.
     */
    private function xlsxWorksheet(array $rows, array $widths): string
    {
        $columns = '';
        foreach ($widths as $index => $width) {
            $columnNumber = $index + 1;
            $columns .= '<col min="' . $columnNumber . '" max="' . $columnNumber . '" width="' . $width . '" customWidth="1"/>';
        }

        $body = '';
        foreach ($rows as $rowIndex => $row) {
            $rowNumber = $rowIndex + 1;
            $cells = '';
            $values = array_values($row);
            foreach ($values as $columnIndex => $value) {
                $cellReference = $this->xlsxColumnName($columnIndex) . (string) $rowNumber;
                $style = '';
                if ($rowNumber === 1) {
                    $style = ' s="1"';
                }
                $cleanValue = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $value);
                if ($cleanValue === null) {
                    $cleanValue = (string) $value;
                }
                $escaped = htmlspecialchars($cleanValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $cells .= '<c r="' . $cellReference . '" t="inlineStr"' . $style . '><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
            }
            $body .= '<row r="' . $rowNumber . '">' . $cells . '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols>' . $columns . '</cols><sheetData>' . $body . '</sheetData></worksheet>';
    }

    /**
     * Convert a zero based column index to an XLSX column name.
     */
    private function xlsxColumnName(int $index): string
    {
        $number = $index + 1;
        $name = '';
        while ($number > 0) {
            $remainder = ($number - 1) % 26;
            $name = chr(65 + $remainder) . $name;
            $number = intdiv($number - 1, 26);
        }

        return $name;
    }

    /**
     * Write the CSV template to the output stream.
     */
    private function outputCsvTemplate(array $targets): void
    {
        $handle = fopen('php://output', 'w');
        if ($handle === false) {
            return;
        }

        fputcsv($handle, self::TARGETS_HEADERS);
        foreach ($targets as $row) {
            fputcsv($handle, array_values($row));
        }
        fclose($handle);
    }

    /**
     * Return the storage folder of the application and create it when needed.
     */
    private function storageFolder(): string
    {
        $folder = dirname(__DIR__, 2) . '/storage';
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        return $folder;
    }

    /**
     * Delete the temporary upload files that are left over by an interrupted import.
     */
    private function cleanOldTempFiles(): void
    {
        $csvFiles = glob($this->storageFolder() . '/import_*.csv');
        $xlsxFiles = glob($this->storageFolder() . '/import_*.xlsx');
        $files = [];
        if (is_array($csvFiles)) {
            $files = array_merge($files, $csvFiles);
        }
        if (is_array($xlsxFiles)) {
            $files = array_merge($files, $xlsxFiles);
        }
        if (!$files) {
            return;
        }

        foreach ($files as $file) {
            $modified = @filemtime($file);
            if ($modified === false) {
                continue;
            }
            if ($modified < time() - 3600) {
                @unlink($file);
            }
        }
    }
}
