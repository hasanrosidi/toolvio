<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'author_id', 'title', 'slug', 'excerpt', 'content', 'featured_image',
        'status', 'meta_title', 'meta_description', 'canonical_url',
        'view_count', 'published_at'
    ];

    /**
     * Get published articles
     */
    public function getPublished(int $limit = 10, int $offset = 0): array
    {
        return $this->where('status', 'published')
                    ->groupStart()
                        ->where('published_at <=', date('Y-m-d H:i:s'))
                        ->orWhere('published_at IS NULL')
                    ->groupEnd()
                    ->orderBy('published_at', 'DESC')
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Get published articles with pagination and search
     */
    public function getPublishedPaginated(int $perPage = 6, int $page = 1, string $search = ''): array
    {
        $builder = $this->where('status', 'published')
                        ->groupStart()
                            ->where('published_at <=', date('Y-m-d H:i:s'))
                            ->orWhere('published_at IS NULL')
                        ->groupEnd();

        if (!empty($search)) {
            $builder->groupStart()
                        ->like('title', $search)
                        ->orLike('excerpt', $search)
                        ->orLike('content', $search)
                    ->groupEnd();
        }

        $countBuilder = clone $builder;
        $totalArticles = $countBuilder->countAllResults();

        $totalPages = (int) ceil($totalArticles / $perPage);
        $currentPage = max(1, min($page, max(1, $totalPages)));
        $offset = ($currentPage - 1) * $perPage;

        $articles = $builder->orderBy('published_at', 'DESC')
                            ->orderBy('created_at', 'DESC')
                            ->findAll($perPage, $offset);

        return [
            'articles'      => $articles,
            'totalArticles' => $totalArticles,
            'totalPages'    => $totalPages,
            'currentPage'   => $currentPage,
            'perPage'       => $perPage,
        ];
    }

    /**
     * Get article by slug
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
                    ->where('status', 'published')
                    ->first();
    }

    /**
     * Increment view count
     */
    public function incrementView(int $id): bool
    {
        return $this->set('view_count', 'view_count + 1', false)
                    ->where('id', $id)
                    ->update();
    }
}
