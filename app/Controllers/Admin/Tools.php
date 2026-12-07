<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ToolModel;
use App\Models\ToolCategoryModel;

class Tools extends BaseController
{
    protected ToolModel $toolModel;
    protected ToolCategoryModel $categoryModel;

    public function __construct()
    {
        $this->toolModel     = new ToolModel();
        $this->categoryModel = new ToolCategoryModel();
    }

    public function index()
    {
        $tools = $this->toolModel
            ->select('tools.*, tool_categories.name as category_name')
            ->join('tool_categories', 'tool_categories.id = tools.category_id', 'left')
            ->orderBy('tools.sort_order', 'ASC')
            ->findAll();

        return view('admin/tools/index', [
            'meta_title' => 'Manage Tools',
            'tools'      => $tools,
        ]);
    }

    public function edit(int $id)
    {
        $tool = $this->toolModel->find($id);

        if (!$tool) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Tool not found.');
        }

        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();

        return view('admin/tools/edit', [
            'meta_title' => 'Edit Tool - ' . $tool['name'],
            'tool'       => $tool,
            'categories' => $categories,
        ]);
    }

    public function update(int $id)
    {
        $tool = $this->toolModel->find($id);
        if (!$tool) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Tool not found.');
        }

        $rules = [
            'name'              => 'required|min_length[3]|max_length[120]',
            'max_files'         => 'required|integer|greater_than[0]',
            'max_file_size_mb'  => 'required|integer|greater_than[0]',
            'allowed_extensions'=> 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->toolModel->update($id, [
            'name'               => $this->request->getPost('name'),
            'category_id'        => $this->request->getPost('category_id') ?: null,
            'short_description'  => $this->request->getPost('short_description'),
            'description'        => $this->request->getPost('description'),
            'max_files'          => (int) $this->request->getPost('max_files'),
            'max_file_size_mb'   => (int) $this->request->getPost('max_file_size_mb'),
            'allowed_extensions' => strtolower(trim($this->request->getPost('allowed_extensions'))),
            'is_featured'        => $this->request->getPost('is_featured') ? 1 : 0,
            'is_active'          => $this->request->getPost('is_active') ? 1 : 0,
            'sort_order'         => (int) ($this->request->getPost('sort_order') ?? 0),
            'meta_title'         => $this->request->getPost('meta_title'),
            'meta_description'   => $this->request->getPost('meta_description'),
        ]);

        return redirect()->to(base_url('admin/tools'))->with('success', 'Tool updated successfully.');
    }

    public function toggleStatus(int $id)
    {
        $tool = $this->toolModel->find($id);
        if ($tool) {
            $newStatus = $tool['is_active'] ? 0 : 1;
            $this->toolModel->update($id, ['is_active' => $newStatus]);
        }

        return redirect()->to(base_url('admin/tools'))->with('success', 'Tool status updated.');
    }
}
