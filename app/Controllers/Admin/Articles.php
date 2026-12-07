<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;

class Articles extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $statusFilter = $this->request->getGet('status');

        $query = $this->articleModel->orderBy('created_at', 'DESC');
        if ($statusFilter && in_array($statusFilter, ['draft', 'published', 'scheduled', 'archived'])) {
            $query->where('status', $statusFilter);
        }

        $articles = $query->findAll();

        return view('admin/articles/index', [
            'meta_title'    => 'Manage Blog Articles',
            'articles'      => $articles,
            'status_filter' => $statusFilter,
        ]);
    }

    public function create()
    {
        return view('admin/articles/form', [
            'meta_title' => 'Create New Article',
            'article'    => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'title'   => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status'  => 'required|in_list[draft,published,scheduled,archived]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug  = $this->request->getPost('slug');
        if (empty($slug)) {
            $slug = url_title($title, '-', true);
        } else {
            $slug = url_title($slug, '-', true);
        }

        // Check unique slug
        $existing = $this->articleModel->where('slug', $slug)->first();
        if ($existing) {
            $slug = $slug . '-' . time();
        }

        $featuredImage = $this->request->getPost('featured_image');
        $imageFile = $this->request->getFile('featured_image_file');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $uploadDir = FCPATH . 'uploads/articles';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $imageFile->move($uploadDir, $imageName);
            $featuredImage = base_url('uploads/articles/' . $imageName);
        }

        $status = $this->request->getPost('status');
        $publishedAt = ($status === 'published') ? date('Y-m-d H:i:s') : null;

        $this->articleModel->insert([
            'author_id'        => session()->get('admin_user_id'),
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => $this->request->getPost('excerpt'),
            'content'          => $this->request->getPost('content'),
            'featured_image'   => $featuredImage,
            'status'           => $status,
            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'canonical_url'    => $this->request->getPost('canonical_url'),
            'published_at'     => $publishedAt,
        ]);

        return redirect()->to(base_url('admin/articles'))->with('success', 'Article created successfully.');
    }

    public function edit(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            return redirect()->to(base_url('admin/articles'))->with('error', 'Article not found.');
        }

        return view('admin/articles/form', [
            'meta_title' => 'Edit Article - ' . $article['title'],
            'article'    => $article,
        ]);
    }

    public function update(int $id)
    {
        $article = $this->articleModel->find($id);
        if (!$article) {
            return redirect()->to(base_url('admin/articles'))->with('error', 'Article not found.');
        }

        $rules = [
            'title'   => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status'  => 'required|in_list[draft,published,scheduled,archived]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug  = $this->request->getPost('slug');
        if (empty($slug)) {
            $slug = url_title($title, '-', true);
        } else {
            $slug = url_title($slug, '-', true);
        }

        // Check unique slug (excluding current article)
        $existing = $this->articleModel->where('slug', $slug)->where('id !=', $id)->first();
        if ($existing) {
            $slug = $slug . '-' . time();
        }

        $featuredImage = $this->request->getPost('featured_image');
        $imageFile = $this->request->getFile('featured_image_file');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $uploadDir = FCPATH . 'uploads/articles';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $imageFile->move($uploadDir, $imageName);
            $featuredImage = base_url('uploads/articles/' . $imageName);
        }

        $status = $this->request->getPost('status');
        $publishedAt = $article['published_at'];
        if ($status === 'published' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $this->articleModel->update($id, [
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => $this->request->getPost('excerpt'),
            'content'          => $this->request->getPost('content'),
            'featured_image'   => $featuredImage,
            'status'           => $status,
            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'canonical_url'    => $this->request->getPost('canonical_url'),
            'published_at'     => $publishedAt,
        ]);

        return redirect()->to(base_url('admin/articles'))->with('success', 'Article updated successfully.');
    }

    public function delete(int $id)
    {
        $article = $this->articleModel->find($id);
        if ($article) {
            $this->articleModel->delete($id);
        }

        return redirect()->to(base_url('admin/articles'))->with('success', 'Article deleted.');
    }

    /**
     * AJAX Content Image Upload
     */
    public function uploadImage()
    {
        $imageFile = $this->request->getFile('image');
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $uploadDir = FCPATH . 'uploads/articles/content';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $imageFile->move($uploadDir, $imageName);
            $imageUrl = base_url('uploads/articles/content/' . $imageName);

            return $this->response->setJSON([
                'success' => true,
                'url'     => $imageUrl,
                'html'    => '<img src="' . $imageUrl . '" class="img-fluid rounded my-3" alt="Article Content Image">'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to upload image.'
        ], 400);
    }
}
