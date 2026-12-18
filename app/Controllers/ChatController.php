<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\Dotenv;
use App\Core\Seo;

class ChatController extends Controller
{
    private string $kbDir;
    private const WA_MB_AYU_URL = 'https://wa.me/6285190879939';

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->kbDir = dirname(__DIR__, 2) . '/storage/chat_kb';
    }

    public function index(): void
    {
        $sessionData = $this->getOrCreateSession();
        $messages = $this->loadSessionMessages((int) $sessionData['id']);

        if (empty($messages)) {
            $greeting = 'Halo! Selamat datang di asisten virtual BYD Arista Jogja. '
                . 'Boleh kenalan dulu—dengan Kak siapa ini?';
            $this->saveMessage((int) $sessionData['id'], 'assistant', $greeting);
            $messages = $this->loadSessionMessages((int) $sessionData['id']);
        }

        $this->view('chat/index', [
            'pageTitle' => 'Chat dengan Asisten BYD Arista Jogja | Mbak Ayu',
            'metaDescription' => 'Tanya info unit BYD, test drive, harga, garansi, dan layanan BYD Arista Jogja bersama Mbak Ayu.',
            'canonicalUrl' => Seo::absoluteUrl('/chat'),
            'ogImage' => '',
            'messages' => $messages,
            'customerName' => $sessionData['customer_name'] ?? '',
            'customerPhone' => $sessionData['customer_phone'] ?? '',
        ]);
    }

    public function send(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            return;
        }

        $rawBody = file_get_contents('php://input');
        $jsonData = is_string($rawBody) ? json_decode($rawBody, true) : null;
        $userText = trim((string) ($jsonData['message'] ?? ($_POST['message'] ?? '')));

        if ($userText === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Pesan tidak boleh kosong.']);
            return;
        }

        $sessionData = $this->getOrCreateSession();
        $sessionId = (int) $sessionData['id'];

        $this->saveMessage($sessionId, 'user', $userText);

        $customerName = trim((string) ($sessionData['customer_name'] ?? ''));
        $customerPhone = trim((string) ($sessionData['customer_phone'] ?? ''));

        if ($customerName === '') {
            $extractedName = $this->extractName($userText);
            if ($extractedName !== null) {
                $this->updateSessionLead($sessionId, $extractedName, null);
                $reply = "Salam kenal, Kak {$extractedName}! Boleh sekalian minta nomor WhatsApp-nya? "
                    . "Supaya kalau nanti perlu kirim brosur, info promo, atau Mbak Ayu bantu follow up, bisa langsung terhubung.";
                $this->saveMessage($sessionId, 'assistant', $reply);
                echo json_encode(['ok' => true, 'reply' => $reply]);
                return;
            }

            $kbContext = $this->loadKnowledgeBaseRecursive('index.md');
            $answer = $this->askGemini($kbContext, $this->loadSessionMessages($sessionId), '', '');
            $reply = $answer . "\n\nNgomong-ngomong, boleh tahu dengan Kak siapa saya ngobrol?";
            $this->saveMessage($sessionId, 'assistant', $reply);
            echo json_encode(['ok' => true, 'reply' => $reply]);
            return;
        }

        if ($customerPhone === '') {
            $extractedPhone = $this->extractPhone($userText);
            if ($extractedPhone !== null) {
                $this->updateSessionLead($sessionId, $customerName, $extractedPhone);
                $reply = "Siap, nomor WhatsApp Kak {$customerName} sudah tercatat ya. "
                    . "Sekarang ada yang bisa saya bantu seputar unit BYD, harga/kredit, test drive, garansi, atau layanan lainnya?";
                $this->saveMessage($sessionId, 'assistant', $reply);
                echo json_encode(['ok' => true, 'reply' => $reply]);
                return;
            }

            $kbContext = $this->loadKnowledgeBaseRecursive('index.md');
            $answer = $this->askGemini($kbContext, $this->loadSessionMessages($sessionId), $customerName, '');
            $reply = $answer . "\n\nBoleh sekalian share nomor WhatsApp Kak {$customerName} biar Mbak Ayu mudah menghubungi kalau diperlukan?";
            $this->saveMessage($sessionId, 'assistant', $reply);
            echo json_encode(['ok' => true, 'reply' => $reply]);
            return;
        }

        $kbContext = $this->loadKnowledgeBaseRecursive('index.md');
        $history = $this->loadSessionMessages($sessionId);
        $reply = $this->askGemini($kbContext, $history, $customerName, $customerPhone);
        $this->saveMessage($sessionId, 'assistant', $reply);

        echo json_encode(['ok' => true, 'reply' => $reply]);
    }

    private function friendlyFallback(string $prefix = 'Maaf, asisten sedang ada kendala sebentar.'): string
    {
        return $prefix . ' Kakak bisa langsung [chat WhatsApp ke Mbak Ayu]('
            . self::WA_MB_AYU_URL . ') ya.';
    }

    private function extractName(string $text): ?string
    {
        $clean = trim(preg_replace('/\s+/', ' ', $text));
        if ($clean === '' || preg_match('/\d{6,}/', $clean)) {
            return null;
        }

        if (preg_match('/^(halo|hallo|hai|hi|hey|pagi|selamat\s+pagi|siang|selamat\s+siang|sore|selamat\s+sore|malam|selamat\s+malam|permisi|tes|test|ping|ok|oke)$/i', $clean)) {
            return null;
        }

        if (preg_match('/\b(harga|berapa|kredit|dp|cicilan|test drive|garansi|alamat|lokasi|promo|bisa|apa|mana)\b/i', $clean) && str_word_count($clean) > 3) {
            return null;
        }

        if (preg_match('/(?:nama\s+(?:saya|aku|gue)\s+|saya\s+|aku\s+|panggil\s+(?:saya|aku)\s+|kak\s+)?([A-Za-z][A-Za-z\s\.\']{1,35})$/u', $clean, $m)) {
            $candidate = trim($m[1]);
            $words = preg_split('/\s+/', $candidate);
            if (count($words) >= 1 && count($words) <= 4) {
                return ucwords(strtolower($candidate));
            }
        }

        return null;
    }

    private function extractPhone(string $text): ?string
    {
        $digits = preg_replace('/\D+/', '', $text);
        if (strlen($digits) >= 9 && strlen($digits) <= 15) {
            if (strpos($digits, '0') === 0) {
                return '62' . substr($digits, 1);
            }
            return $digits;
        }
        return null;
    }

    private function loadKnowledgeBaseRecursive(string $entryFile, array &$visited = [], int $depth = 0): string
    {
        if ($depth > 4) {
            return '';
        }

        $baseReal = realpath($this->kbDir);
        if ($baseReal === false) {
            return '';
        }

        $candidatePath = $baseReal . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $entryFile);
        $realFile = realpath($candidatePath);
        if ($realFile === false || strpos($realFile, $baseReal) !== 0 || !is_file($realFile)) {
            return '';
        }

        if (isset($visited[$realFile])) {
            return '';
        }
        $visited[$realFile] = true;

        $content = (string) file_get_contents($realFile);
        $output = "\n\n--- FILE: " . basename($realFile) . " ---\n" . $content;

        if (preg_match_all('/\(([^()\s]+\.md)\)/i', $content, $matches)) {
            foreach ($matches[1] as $linkedMd) {
                $subDir = dirname($entryFile);
                $relPath = ($subDir !== '.' && $subDir !== '') ? ($subDir . '/' . ltrim($linkedMd, '/')) : ltrim($linkedMd, '/');
                $output .= $this->loadKnowledgeBaseRecursive($relPath, $visited, $depth + 1);
            }
        }

        return $output;
    }

        private function loadDynamicSiteContext(string $userMessage): string
    {
        $chunks = [];
        $q = mb_strtolower(trim($userMessage), 'UTF-8');

        // Ekstrak kata kunci unik (minimal 3 karakter) untuk mencocokkan judul/isi
        $rawWords = preg_split('/[^\p{L}\p{N}-]+/u', $q) ?: [];
        $stopWords = ['yang', 'dan', 'atau', 'untuk', 'dari', 'dengan', 'ini', 'itu', 'ada', 'apa', 'bisa', 'mau', 'saya', 'aku', 'kak', 'mas', 'mbak', 'info', 'tanya', 'dong', 'nih', 'ya', 'tidak', 'gak', 'nggak', 'bagaimana', 'gimana', 'berapa', 'byd', 'arista', 'jogja', 'mobil'];
        $keywords = [];
        foreach ($rawWords as $w) {
            if (mb_strlen($w, 'UTF-8') >= 3 && !in_array($w, $stopWords, true)) {
                $keywords[] = $w;
            }
        }
        $keywords = array_slice(array_values(array_unique($keywords)), 0, 5);

        try {
            // 1. Halaman model mobil / brosur digital (tabel pages)
            $pages = [];
            if (!empty($keywords)) {
                $likeConds = [];
                $params = [];
                foreach ($keywords as $kw) {
                    $likeConds[] = '(p.title LIKE ? OR p.slug LIKE ? OR p.html_content LIKE ?)';
                    $like = '%' . $kw . '%';
                    $params[] = $like;
                    $params[] = $like;
                    $params[] = $like;
                }
                $sql = "SELECT p.title, p.slug, p.html_content, c.slug AS category_slug, c.name AS category_name
                        FROM pages p
                        INNER JOIN categories c ON c.id = p.category_id
                        WHERE p.status = 'published' AND c.is_active = 1
                          AND (" . implode(' OR ', $likeConds) . ")
                        ORDER BY p.updated_at DESC
                        LIMIT 4";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
                $pages = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }

            // Fallback: jika tidak ada yang cocok kata kunci, ambil daftar halaman model terbaru (maks 5)
            if (empty($pages)) {
                $stmt = $this->pdo->query(
                    "SELECT p.title, p.slug, p.html_content, c.slug AS category_slug, c.name AS category_name
                     FROM pages p
                     INNER JOIN categories c ON c.id = p.category_id
                     WHERE p.status = 'published' AND c.is_active = 1 AND c.slug <> 'site-pages'
                     ORDER BY p.title ASC
                     LIMIT 5"
                );
                $pages = $stmt ? ($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []) : [];
            }

            if (!empty($pages)) {
                $lines = ["[HALAMAN MODEL & BROSUR DIGITAL TERKAIT]"];
                foreach ($pages as $p) {
                    $title = trim((string) ($p['title'] ?? ''));
                    $url = Seo::absoluteUrl('/' . ltrim((string) ($p['category_slug'] ?? ''), '/') . '/' . ltrim((string) ($p['slug'] ?? ''), '/'));
                    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags((string) ($p['html_content'] ?? ''))) ?? '');
                    $snippet = mb_substr($plain, 0, 280, 'UTF-8');
                    $lines[] = "- {$title} ({$url})" . ($snippet !== '' ? ": {$snippet}..." : '');
                }
                $chunks[] = implode("\n", $lines);
            }

            // 2. Artikel blog terbaru / relevan (tabel articles)
            $articles = [];
            if (!empty($keywords)) {
                $likeConds = [];
                $params = [];
                foreach ($keywords as $kw) {
                    $likeConds[] = '(title LIKE ? OR excerpt LIKE ? OR content LIKE ?)';
                    $like = '%' . $kw . '%';
                    $params[] = $like;
                    $params[] = $like;
                    $params[] = $like;
                }
                $sql = "SELECT title, slug, excerpt, content
                        FROM articles
                        WHERE status = 'published'
                          AND (" . implode(' OR ', $likeConds) . ")
                        ORDER BY created_at DESC
                        LIMIT 3";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
                $articles = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            }

            if (!empty($articles)) {
                $lines = ["[ARTIKEL TERKAIT]"];
                foreach ($articles as $a) {
                    $title = trim((string) ($a['title'] ?? ''));
                    $url = Seo::absoluteUrl('/artikel/' . ltrim((string) ($a['slug'] ?? ''), '/'));
                    $rawText = trim((string) ($a['excerpt'] ?? ''));
                    if ($rawText === '') {
                        $rawText = trim((string) ($a['content'] ?? ''));
                    }
                    $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($rawText)) ?? '');
                    $snippet = mb_substr($plain, 0, 240, 'UTF-8');
                    $lines[] = "- {$title} ({$url})" . ($snippet !== '' ? ": {$snippet}..." : '');
                }
                $chunks[] = implode("\n", $lines);
            }
        } catch (\Throwable $e) {
            error_log('ChatController loadDynamicSiteContext error: ' . $e->getMessage());
        }

        return implode("\n\n", $chunks);
    }
    private function askGemini(string $kbContext, array $history, string $customerName, string $customerPhone): string
    {
        $provider = strtolower(trim((string) Dotenv::get('AI_PROVIDER', 'groq')));
        $provider = trim($provider, "\"'");
        if ($provider === '') {
            $provider = 'groq';
        }

        // ARISTAJOGJA_KB_LOADER_HOOK
        $lastUserMsg = '';
        foreach (array_reverse($history) as $hRow) {
            if (($hRow['sender'] ?? '') !== 'assistant' && trim((string) ($hRow['message'] ?? '')) !== '') {
                $lastUserMsg = (string) $hRow['message'];
                break;
            }
        }

        $kbLoaderFile = $this->kbDir . '/kb_loader.php';
        if (is_file($kbLoaderFile)) {
            require_once $kbLoaderFile;
            if (function_exists('aristaLoadKnowledgeBase')) {
                $extraKb = aristaLoadKnowledgeBase($lastUserMsg, $this->kbDir);
                if ($extraKb !== '') {
                    $kbContext = $kbContext !== '' ? ($kbContext . "\n\n" . $extraKb) : $extraKb;
                }
            }
        }

        // ARISTAJOGJA_DYNAMIC_DB_KB_HOOK
        $dynamicDbContext = $this->loadDynamicSiteContext($lastUserMsg);
        if ($dynamicDbContext !== '') {
            $kbContext = $kbContext !== '' ? ($kbContext . "\n\n" . $dynamicDbContext) : $dynamicDbContext;
        }
        $systemPrompt = "Kamu adalah asisten virtual resmi BYD Arista Jogja yang ramah, ringkas, dan membantu dalam bahasa Indonesia santai namun sopan.\n"
            . "Aturan utama:\n"
            . "1. Jawab pertanyaan pelanggan berdasarkan dokumen pengetahuan di bawah ini.\n"
            . "2. Jangan mengarang angka harga OTR, kisaran harga (termasuk merek kompetitor), angka promo, atau syarat garansi yang tidak tertulis di dokumen.\n"
            . "2b. Jika merujuk ke [ARTIKEL TERKAIT] atau [HALAMAN MODEL & BROSUR DIGITAL TERKAIT], selalu sertakan tautan URL-nya dalam format Markdown [Judul](URL).\n"
            . "2c. Prioritas sumber jika ada perbedaan angka atau data: untuk harga OTR dan promo gunakan prices.md; untuk spesifikasi teknis mobil, dimensi, varian, dan baterai gunakan units.md dan battery_flash.md. Jika tidak tercantum di file KB tersebut, baru gunakan data dari [HALAMAN MODEL & BROSUR DIGITAL TERKAIT] atau [ARTIKEL TERKAIT] yang paling baru.\n"
            . "3. Jika butuh konfirmasi detail lanjutan, arahkan dengan halus ke Mbak Ayu (0851-9087-9939 / " . self::WA_MB_AYU_URL . ").\n"
                        . "4. Jangan tanya nama pelanggan lagi jika nama sudah diketahui atau sudah muncul di riwayat chat.\n"
            . "5. Aturan format tabel: gunakan tabel Markdown standar (baris header, pemisah |---|, lalu isi) tanpa tag HTML seperti <br>. Jika satu sel punya beberapa poin, pisahkan dengan titik koma (;) atau pecah menjadi beberapa baris terpisah.\n"
            . "6. Pastikan jawaban ringkas, rapi, dan gunakan spasi biasa (hindari spasi ganda/karakter khusus).\n"
            . ($customerName !== '' ? "Nama pelanggan: {$customerName}.\n" : '')
            . ($customerPhone !== '' ? "Nomor WhatsApp pelanggan: {$customerPhone}.\n" : '')
            . "\n=== DOKUMEN PENGETAHUAN ===\n" . $kbContext;

        if ($provider === 'groq') {
            $groqKey = trim((string) Dotenv::get('GROQ_API_KEY', ''));
            $groqKey = trim($groqKey, "\"'");

            $rawModel = trim((string) Dotenv::get('GROQ_MODEL', 'openai/gpt-oss-120b'));
            $rawModel = trim($rawModel, "\"'");
            if (preg_match('/^([a-zA-Z0-9._-]+\/[a-zA-Z0-9._-]+)/', $rawModel, $m)) {
                $groqModel = $m[1];
            } else {
                $groqModel = $rawModel !== '' ? $rawModel : 'openai/gpt-oss-120b';
            }

            if ($groqKey === '') {
                error_log('ChatController: GROQ_API_KEY is empty.');
                return $this->friendlyFallback('Mohon maaf, layanan respons otomatis sedang dalam pemeliharaan singkat. Silakan lanjutkan chat di sini atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp untuk bantuan cepat.');
            }

            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];
            $recentHistory = array_slice($history, -12);
            foreach ($recentHistory as $row) {
                $msgText = trim((string) ($row['message'] ?? ''));
                if ($msgText === '') {
                    continue;
                }
                $role = (($row['sender'] ?? '') === 'assistant') ? 'assistant' : 'user';
                $messages[] = [
                    'role' => $role,
                    'content' => $msgText
                ];
            }

            $payload = [
                'model' => $groqModel,
                'messages' => $messages,
                'temperature' => 0.4,
                'reasoning_effort' => 'low',
                'max_completion_tokens' => 2048,
            ];

            $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $groqKey,
                ],
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 25,
            ]);

            $rawResponse = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($rawResponse === false || $curlErr !== '') {
                error_log('ChatController Groq cURL error: ' . $curlErr);
                return $this->friendlyFallback('Mohon maaf, koneksi asisten sedang kurang stabil. Silakan coba kirim ulang atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
            }

            $decoded = json_decode($rawResponse, true);
            if ($httpCode < 200 || $httpCode >= 300) {
                $errMsg = $decoded['error']['message'] ?? ('HTTP ' . $httpCode);
                error_log('ChatController Groq API error (' . $groqModel . '): ' . $errMsg);
                return $this->friendlyFallback('Mohon maaf, layanan asisten sedang padat atau dalam penyesuaian singkat. Silakan coba lagi atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
            }

            $reply = $decoded['choices'][0]['message']['content'] ?? '';
            $reply = trim((string) $reply);

            return $reply !== '' ? $reply : $this->friendlyFallback('Mohon maaf, pertanyaan tersebut belum dapat diproses saat ini. Silakan ulangi dengan kalimat lain atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
        }

        $apiKey = trim((string) Dotenv::get('GEMINI_API_KEY', ''));
        $model = trim((string) Dotenv::get('GEMINI_MODEL', 'gemini-2.5-flash-lite'));

        if ($apiKey === '') {
            error_log('ChatController: GEMINI_API_KEY is empty.');
            return $this->friendlyFallback('Mohon maaf, layanan respons otomatis sedang dalam pemeliharaan singkat. Silakan lanjutkan chat di sini atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp untuk bantuan cepat.');
        }

        $contents = [];
        $recentHistory = array_slice($history, -12);
        foreach ($recentHistory as $row) {
            $role = ($row['sender'] === 'assistant') ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => (string) $row['message']]]
            ];
        }

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]]
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.4,
                'maxOutputTokens' => 700,
            ]
        ];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 25,
        ]);

        $rawResponse = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($rawResponse === false || $curlErr !== '') {
            error_log('ChatController cURL error: ' . $curlErr);
            return $this->friendlyFallback('Mohon maaf, koneksi asisten sedang kurang stabil. Silakan coba kirim ulang atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
        }

        $decoded = json_decode($rawResponse, true);
        if ($httpCode < 200 || $httpCode >= 300) {
            $errMsg = $decoded['error']['message'] ?? ('HTTP ' . $httpCode);
            error_log('ChatController Gemini API error: ' . $errMsg);
            return $this->friendlyFallback('Mohon maaf, layanan asisten sedang padat atau dalam penyesuaian singkat. Silakan coba lagi atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
        }

        $reply = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
        $reply = trim((string) $reply);

        return $reply !== '' ? $reply : $this->friendlyFallback('Mohon maaf, pertanyaan tersebut belum dapat diproses saat ini. Silakan ulangi dengan kalimat lain atau hubungi Mbak Ayu (0851-9087-9939) via WhatsApp.');
    }

    private function getOrCreateSession(): array
    {
        if (empty($_SESSION['arista_chat_token'])) {
            $_SESSION['arista_chat_token'] = bin2hex(random_bytes(16));
        }
        $token = (string) $_SESSION['arista_chat_token'];

        $stmt = $this->pdo->prepare('SELECT * FROM chat_sessions WHERE session_token = :token LIMIT 1');
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return $row;
        }

        $ins = $this->pdo->prepare('INSERT INTO chat_sessions (session_token, status) VALUES (:token, \'new\')');
        $ins->execute([':token' => $token]);

        $stmt->execute([':token' => $token]);
        return (array) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function updateSessionLead(int $sessionId, ?string $name, ?string $phone): void
    {
        $fields = [];
        $params = [':id' => $sessionId];

        if ($name !== null) {
            $fields[] = 'customer_name = :name';
            $params[':name'] = $name;
        }
        if ($phone !== null) {
            $fields[] = 'customer_phone = :phone';
            $params[':phone'] = $phone;
        }
        if (empty($fields)) {
            return;
        }

        $sql = 'UPDATE chat_sessions SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }

    private function saveMessage(int $sessionId, string $sender, string $message): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO chat_messages (session_id, sender, message) VALUES (:session_id, :sender, :message)'
        );
        $stmt->execute([
            ':session_id' => $sessionId,
            ':sender' => $sender,
            ':message' => $message,
        ]);

        $upd = $this->pdo->prepare('UPDATE chat_sessions SET updated_at = NOW() WHERE id = :id');
        $upd->execute([':id' => $sessionId]);
    }

    private function loadSessionMessages(int $sessionId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, sender, message, created_at FROM chat_messages WHERE session_id = :session_id ORDER BY id ASC'
        );
        $stmt->execute([':session_id' => $sessionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}