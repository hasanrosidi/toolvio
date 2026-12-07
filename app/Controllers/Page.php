<?php

namespace App\Controllers;

use App\Models\PageModel;

class Page extends BaseController
{
    protected PageModel $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
    }

    public function about()
    {
        $page = $this->pageModel->getBySlug('about');

        return view('pages/about', [
            'meta_title'       => $page['meta_title'] ?? 'About Us',
            'meta_description' => $page['meta_description'] ?? 'Learn about Toolvio — free online PDF and image tools for everyone.',
            'breadcrumb'       => [['title' => 'About', 'active' => true]],
            'page'             => $page,
        ]);
    }

    public function privacyPolicy()
    {
        $page = $this->pageModel->getBySlug('privacy-policy');

        return view('pages/privacy_policy', [
            'meta_title'       => $page['meta_title'] ?? 'Privacy Policy',
            'meta_description' => $page['meta_description'] ?? 'Read the Toolvio privacy policy. Learn how we handle your data and protect your privacy.',
            'breadcrumb'       => [['title' => 'Privacy Policy', 'active' => true]],
            'page'             => $page,
        ]);
    }

    public function termsOfService()
    {
        $page = $this->pageModel->getBySlug('terms-of-service');

        return view('pages/terms_of_service', [
            'meta_title'       => $page['meta_title'] ?? 'Terms of Service',
            'meta_description' => $page['meta_description'] ?? 'Read the Toolvio terms of service for using our free online tools.',
            'breadcrumb'       => [['title' => 'Terms of Service', 'active' => true]],
            'page'             => $page,
        ]);
    }

    public function disclaimer()
    {
        $page = $this->pageModel->getBySlug('disclaimer');

        return view('pages/disclaimer', [
            'meta_title'       => $page['meta_title'] ?? 'Disclaimer',
            'meta_description' => $page['meta_description'] ?? 'Read the Toolvio disclaimer about our free online PDF and image tools.',
            'breadcrumb'       => [['title' => 'Disclaimer', 'active' => true]],
            'page'             => $page,
        ]);
    }
}
