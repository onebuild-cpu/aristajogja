<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Dotenv.php';
if (class_exists(\App\Core\Dotenv::class)) {
    \App\Core\Dotenv::load(dirname(__DIR__) . '/.env');
}

$host = (string) (\App\Core\Dotenv::get('DB_HOST', '127.0.0.1'));
$port = (string) (\App\Core\Dotenv::get('DB_PORT', '3306'));
$name = (string) (\App\Core\Dotenv::get('DB_NAME', 'aristajogja'));
$user = (string) (\App\Core\Dotenv::get('DB_USER', 'root'));
$pass = (string) (\App\Core\Dotenv::get('DB_PASS', ''));

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$slug = 'perbedaan-wuling-ev-dan-byd-ev-2026';
$title = 'Perbedaan Wuling EV dan BYD EV: Mana yang Lebih Cocok untuk Anda?';
$excerpt = 'Perbandingan ringkas antara Wuling EV dan BYD EV dari sisi teknologi baterai (Blade Battery), efisiensi jarak tempuh, pengisian daya cepat DC, dan karakter berkendara.';
$content = <<<HTML
<p>Memilih mobil listrik di Indonesia kini semakin menarik, terutama antara lini <strong>Wuling EV</strong> dan <strong>BYD EV</strong>. Keduanya sama-sama menawarkan efisiensi biaya operasional dibanding mobil bensin, namun memiliki fokus teknologi dan karakter penggunaan yang berbeda.</p>

<h2>1. Teknologi Baterai</h2>
<p>BYD menggunakan <strong>Blade Battery (LFP)</strong> yang dirancang dengan struktur pipih memanjang sehingga sangat kuat, stabil secara termal, dan memiliki umur pakai panjang. Di sisi lain, Wuling EV umumnya mengusung baterai LFP ringkas yang difokuskan pada bobot ringan dan efisiensi untuk penggunaan dalam kota.</p>

<h2>2. Jarak Tempuh & Penggunaan</h2>
<p>Lini <strong>BYD EV</strong> (seperti Dolphin, Atto 3, Seal, M6, dan Sealion 7) cenderung menonjolkan jarak tempuh jauh serta performa akselerasi yang cocok untuk perjalanan dalam kota maupun luar kota. Sementara itu, sebagian model Wuling EV sangat populer sebagai mobil komuter perkotaan yang lincah dan praktis untuk parkir di area padat.</p>

<h2>3. Pengisian Daya (Charging)</h2>
<p>BYD EV mendukung pengisian daya cepat <strong>DC Fast Charging</strong> standar CCS2 yang umum tersedia di SPKLU publik Indonesia, sehingga memudahkan perjalanan antar kota. Pastikan selalu mengecek spesifikasi konektor dan daya maksimal DC/AC tiap varian sebelum memilih.</p>

<h2>4. Kesimpulan</h2>
<p>Jika Anda mencari mobil listrik serbabisa dengan teknologi Blade Battery, dukungan CCS2, dan kabin lega untuk perjalanan jarak jauh maupun keluarga, <strong>BYD EV</strong> adalah pilihan unggulan. Untuk informasi unit, simulasi, dan jadwal test drive di Yogyakarta, Anda dapat menghubungi Mbak Ayu di BYD Arista Jogja.</p>
HTML;

$check = $pdo->prepare("SELECT id FROM articles WHERE slug = ? LIMIT 1");
$check->execute([$slug]);
$existing = $check->fetch();

if ($existing) {
    $upd = $pdo->prepare(
        "UPDATE articles
         SET title = ?, excerpt = ?, content = ?, status = 'published', updated_at = NOW()
         WHERE id = ?"
    );
    $upd->execute([$title, $excerpt, $content, (int) $existing['id']]);
    echo "Mock artikel diperbarui (ID: {$existing['id']}, slug: {$slug})\n";
} else {
    $ins = $pdo->prepare(
        "INSERT INTO articles (title, slug, excerpt, content, thumbnail, status, created_at, updated_at)
         VALUES (?, ?, ?, ?, '', 'published', NOW(), NOW())"
    );
    $ins->execute([$title, $slug, $excerpt, $content]);
    $newId = (int) $pdo->lastInsertId();
    echo "Mock artikel berhasil dibuat (ID: {$newId}, slug: {$slug})\n";
}