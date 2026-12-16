<?php
namespace App\Controllers;

use PDO;
use App\Core\Controller;
use App\Core\Seo;
use App\Models\ArticleModel;

/**
 * Serves the public homepage.
 */
class HomeController extends Controller
{
    private ArticleModel $articleModel;

    /**
     * Inject the database connection and build the article model.
     */
    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->articleModel = new ArticleModel($pdo);
    }

    /**
     * Render the homepage with the latest published articles.
     */
    public function index(): void
    {
        $sitePage = \App\Core\SitePageRenderer::resolve($this->pdo, 'home', '/', 'BYD Arista Jogja - Dealer Resmi BYD Yogyakarta | Mbak Ayu');
        if ($sitePage !== null) {
            $this->view('public/brochures/show', $sitePage);
            return;
        }
        $latestArticles = $this->articleModel->findAllPublished('created_at DESC');
        $latestArticles = array_slice($latestArticles, 0, 3);

        $this->view('home/index', [
            'pageTitle' => 'BYD Arista Jogja - Dealer Resmi BYD Yogyakarta | Sales Mbak Ayu',
            'metaDescription' => 'Dealer resmi BYD Arista Jogja (Jl. Magelang Km. 5,5, Sleman, Yogyakarta). Info harga OTR Jogja, promo terbaru, kredit, brosur, dan test drive BYD bersama Mbak Ayu (0851-9087-9939).',
            'seo' => null,
            'canonicalUrl' => Seo::absoluteUrl('/'),
            'ogImage' => '',
            'latestArticles' => $latestArticles,
        ]);
    }
}