<?php

namespace App\Models;

use CodeIgniter\Model;

class ToolModel extends Model
{
    protected $table            = 'tools';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'category_id', 'name', 'slug', 'short_description', 'description',
        'icon', 'controller', 'max_files', 'max_file_size_mb', 'max_pages',
        'allowed_extensions', 'is_featured', 'is_active', 'sort_order',
        'meta_title', 'meta_description', 'how_to_use', 'faq_json'
    ];

    /**
     * Get tool by slug
     */
    public function getBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
                    ->where('is_active', 1)
                    ->first();
    }

    /**
     * Get featured tools
     */
    public function getFeatured(int $limit = 6): array
    {
        return $this->where('is_active', 1)
                    ->where('is_featured', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll($limit);
    }

    /**
     * Get all active tools (for search)
     */
    public function getAllActive(): array
    {
        return $this->select('name, slug, short_description, icon')
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll();
    }

    /**
     * Get related tools (same category, excluding current)
     */
    public function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        return $this->where('category_id', $categoryId)
                    ->where('id !=', $excludeId)
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->findAll($limit);
    }

    /**
     * Get random active tools
     */
    public function getRandom(int $limit = 5): array
    {
        return $this->where('is_active', 1)
                    ->orderBy('RAND()')
                    ->findAll($limit);
    }
}
