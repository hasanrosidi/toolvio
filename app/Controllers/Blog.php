<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Blog extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $page   = (int) ($this->request->getGet('page') ?? 1);
        $search = trim((string) ($this->request->getGet('q') ?? ''));

        $paginated = $this->articleModel->getPublishedPaginated(6, $page, $search);

        return view('blog/index', [
            'meta_title'       => !empty($search) ? 'Search results for "' . esc($search) . '" - Toolvio Blog' : 'Blog - PDF & Image Tips, Guides and Tutorials',
            'meta_description' => 'Read our latest articles, guides, and tutorials about PDF document handling, image compression, and optimization.',
            'breadcrumb'       => [['title' => 'Blog', 'active' => true]],
            'articles'         => $paginated['articles'],
            'totalArticles'    => $paginated['totalArticles'],
            'totalPages'       => $paginated['totalPages'],
            'currentPage'      => $paginated['currentPage'],
            'search'           => $search,
        ]);
    }

    public function show(string $slug)
    {
        $article = $this->articleModel->getBySlug($slug);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Article not found.');
        }

        // Increment view count
        $this->articleModel->incrementView($article['id']);

        // Recent articles for sidebar
        $recentArticles = $this->articleModel->where('id !=', $article['id'])->getPublished(5);

        return view('blog/detail', [
            'meta_title'       => $article['meta_title'] ?: $article['title'],
            'meta_description' => $article['meta_description'] ?: $article['excerpt'],
            'breadcrumb'       => [
                ['title' => 'Blog', 'url' => base_url('blog')],
                ['title' => $article['title'], 'active' => true],
            ],
            'article'          => $article,
            'recent_articles'  => $recentArticles,
        ]);
    }
}
