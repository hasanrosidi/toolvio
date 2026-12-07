<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;

class Pages extends BaseController
{
    protected PageModel $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function index()
    {
        $pages = $this->pageModel->orderBy('id', 'ASC')->findAll();

        return view('admin/pages/index', [
            'meta_title' => 'Manage Static Pages',
            'pages'      => $pages,
        ]);
    }

    public function edit(int $id)
    {
        $page = $this->pageModel->find($id);

        if (!$page) {
            return redirect()->to(base_url('admin/pages'))->with('error', 'Page not found.');
        }

        return view('admin/pages/edit', [
            'meta_title' => 'Edit Page: ' . $page['title'],
            'page'       => $page,
        ]);
    }

    public function update(int $id)
    {
        $page = $this->pageModel->find($id);
        if (!$page) {
            return redirect()->to(base_url('admin/pages'))->with('error', 'Page not found.');
        }

        $rules = [
            'title'   => 'required|min_length[2]|max_length[255]',
            'content' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pageModel->update($id, [
            'title'            => $this->request->getPost('title'),
            'content'          => $this->request->getPost('content'),
            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
        ]);

        return redirect()->to(base_url('admin/pages'))->with('success', 'Page updated successfully.');
    }
}
