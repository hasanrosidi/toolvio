<?php

namespace App\Controllers;

use App\Models\ToolModel;
use App\Models\ToolCategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $toolModel     = new ToolModel();
        $categoryModel = new ToolCategoryModel();

        $data = [
            'categories'     => $categoryModel->getActiveWithTools(),
            'featured_tools' => $toolModel->getFeatured(6),
            'random_tools'   => $toolModel->getRandom(5),
            'all_tools'      => $toolModel->getAllActive(),
            'meta_title'     => 'Free Online PDF & Image Tools',
            'meta_description' => 'Free online PDF and image tools. Merge, split, rotate, convert, and compress your files quickly. No registration required.',
        ];

        return view('home/index', $data);
    }
}
