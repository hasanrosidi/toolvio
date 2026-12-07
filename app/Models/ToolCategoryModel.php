<?php

namespace App\Models;

use CodeIgniter\Model;

class ToolCategoryModel extends Model
{
    protected $table            = 'tool_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'name', 'slug', 'description', 'icon', 'sort_order', 'is_active'
    ];

    /**
     * Get active categories with their tools
     */
    public function getActiveWithTools(): array
    {
        $categories = $this->where('is_active', 1)
                          ->orderBy('sort_order', 'ASC')
                          ->findAll();

        $toolModel = new ToolModel();

        foreach ($categories as &$cat) {
            $cat['tools'] = $toolModel->where('category_id', $cat['id'])
                                      ->where('is_active', 1)
                                      ->orderBy('sort_order', 'ASC')
                                      ->findAll();
        }

        return $categories;
    }
}
