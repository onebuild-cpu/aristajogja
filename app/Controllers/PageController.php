<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;

/**
 * Serves static informational, test drive, and legal pages for BYD Arista Jogja.
 */
class PageController extends Controller
{
    /**
     * Show the About page.
     */
    public function about(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'about', '/about', 'Tentang BYD Arista Jogja - Dealer Resmi BYD Yogyakarta');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'AutoDealer',
            'name' => 'BYD Arista Jogja',
            'url' => 'https://aristajogja.com/about',
            'telephone' => '+62-851-9087-9939',
            'description' => 'Dealer resmi penjualan unit baru BYD dan Denza di Yogyakarta (Jl. Magelang Km. 5,5, Sleman). Layanan konsultasi, kredit, dan test drive bersama Mbak Ayu.',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Magelang Km. 5,5, Kutu Tegal, Sinduadi, Mlati',
                'addressLocality' => 'Sleman',
                'addressRegion' => 'Daerah Istimewa Yogyakarta',
                'postalCode' => '55284',
                'addressCountry' => 'ID',
            ],
        ];
        $this->view('pages/about', [
            'pageTitle' => 'Tentang BYD Arista Jogja - Dealer Resmi BYD Yogyakarta',
            'metaDescription' => 'Profil resmi BYD Arista Jogja di Jl. Magelang Km. 5,5 Sleman, Yogyakarta. Layanan penjualan unit baru BYD, test drive, kredit, dan purna jual bersama Mbak Ayu.',
            'schema_markup' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * Show the Test Drive page.
     */
    public function testdrive(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'test-drive', '/test-drive', 'Test Drive BYD Arista Jogja - Jadwalkan Sekarang');
        if ($sitePage !== null) {
            $this->view('public/showroom/test-drive', $sitePage);
            return;
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'HowTo',
                    'name' => 'Cara Booking Test Drive Unit BYD Arista Jogja',
                    'description' => 'Panduan mudah menjadwalkan test drive mobil listrik BYD di Yogyakarta bersama Mbak Ayu.',
                    'totalSteps' => 3,
                    'step' => [
                        [
                            '@type' => 'HowToStep',
                            'name' => 'Pilih Tipe Unit BYD',
                            'text' => 'Tentukan model BYD yang ingin Anda coba (Atto 1, Dolphin, Atto 3, M6, Seal, Sealion 7, atau Denza D9).',
                        ],
                        [
                            '@type' => 'HowToStep',
                            'name' => 'Tentukan Waktu dan Lokasi Test Drive',
                            'text' => 'Pilih jadwal kunjungan ke Showroom BYD Arista Jl. Magelang Km. 5,5 Sleman atau layanan Home Test Drive di area Yogyakarta.',
                        ],
                        [
                            '@type' => 'HowToStep',
                            'name' => 'Konfirmasi via WhatsApp Mbak Ayu',
                            'text' => 'Hubungi Mbak Ayu di nomor WhatsApp 0851-9087-9939 untuk konfirmasi unit dan jadwal test drive.',
                        ],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah BYD Arista Jogja melayani pembelian unit baru secara resmi?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Ya, BYD Arista Jogja adalah dealer resmi BYD untuk area Yogyakarta yang melayani penjualan unit baru bergaransi resmi pabrik.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah unit yang ditawarkan di AristaJogja adalah unit baru?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Ya, seluruh unit yang dipasarkan adalah unit baru resmi BYD dan Denza dengan garansi baterai dan kendaraan resmi.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Bagaimana cara menghubungi sales BYD Arista Jogja?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Anda dapat menghubungi Mbak Ayu secara langsung melalui WhatsApp di 0851-9087-9939 atau mengunjungi showroom di Jl. Magelang Km. 5,5, Sleman, Yogyakarta.',
                            ],
                        ],
                    ],
                ],
            ],
        ];
        $this->view('pages/test-drive', [
            'pageTitle' => 'Test Drive BYD Arista Jogja - Jadwalkan Sekarang',
            'metaDescription' => 'Jadwalkan test drive mobil listrik BYD di BYD Arista Jogja Jl. Magelang Km. 5,5 atau di rumah Anda bersama Mbak Ayu (0851-9087-9939).',
            'schema_markup' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
    }

    /**
     * Show the Contact page.
     */
    public function contact(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'contact', '/contact', 'Hubungi Kami - BYD Arista Jogja (Mbak Ayu)');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $this->view('pages/contact', [
            'pageTitle' => 'Hubungi Kami - BYD Arista Jogja (Mbak Ayu)',
            'metaDescription' => 'Hubungi Mbak Ayu (0851-9087-9939), Sales Resmi BYD Arista Jogja Jl. Magelang Km. 5,5 Sleman untuk info harga OTR Yogyakarta, promo, dan test drive.',
        ]);
    }

    /**
     * Show the Privacy Policy page.
     */
    public function privacy(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'privacy', '/privacy', 'Kebijakan Privasi - BYD Arista Jogja');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $this->view('pages/privacy', [
            'pageTitle' => 'Kebijakan Privasi - BYD Arista Jogja',
            'metaDescription' => 'Kebijakan privasi pengelolaan data pengunjung dan calon pelanggan di situs resmi BYD Arista Jogja (AristaJogja.com).',
        ]);
    }

    /**
     * Show the Terms and Conditions page.
     */
    public function terms(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'terms', '/terms', 'Syarat & Ketentuan - BYD Arista Jogja');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $this->view('pages/terms', [
            'pageTitle' => 'Syarat & Ketentuan - BYD Arista Jogja',
            'metaDescription' => 'Syarat dan ketentuan penggunaan situs informasi dan layanan penjualan BYD Arista Jogja (AristaJogja.com).',
        ]);
    }

    /**
     * Show the Disclosure page.
     */
    public function disclosure(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'disclosure', '/disclosure', 'Penafian & Keterbukaan Informasi - BYD Arista Jogja');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $this->view('pages/disclosure', [
            'pageTitle' => 'Penafian & Keterbukaan Informasi - BYD Arista Jogja',
            'metaDescription' => 'Keterbukaan informasi dan penafian resmi situs AristaJogja.com sebagai portal informasi dan pemasaran unit BYD Arista Yogyakarta.',
        ]);
    }
}