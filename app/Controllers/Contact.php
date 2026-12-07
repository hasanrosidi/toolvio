<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use App\Models\PageModel;

class Contact extends BaseController
{
    public function index()
    {
        $pageModel = new PageModel();
        $page = $pageModel->getBySlug('contact');

        // Generate Math Captcha
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        session()->set('captcha_answer', $num1 + $num2);

        return view('pages/contact', [
            'meta_title'       => $page['meta_title'] ?? 'Contact Us',
            'meta_description' => $page['meta_description'] ?? 'Get in touch with Toolvio. Send us your questions, feedback, or suggestions.',
            'breadcrumb'       => [['title' => 'Contact', 'active' => true]],
            'page'             => $page,
            'captcha_question' => "{$num1} + {$num2}",
        ]);
    }

    public function send()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'name'    => 'required|min_length[2]|max_length[120]',
            'email'   => 'required|valid_email|max_length[150]',
            'subject' => 'permit_empty|max_length[255]',
            'message' => 'required|min_length[10]|max_length[5000]',
            'captcha' => 'required|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Verify Captcha Answer
        $userAnswer     = (int) $this->request->getPost('captcha');
        $expectedAnswer = (int) session()->get('captcha_answer');

        if (empty($expectedAnswer) || $userAnswer !== $expectedAnswer) {
            return redirect()->back()->withInput()->with('errors', ['captcha' => 'Security check failed: Incorrect captcha answer. Please try again.']);
        }

        // Clear captcha session after verification
        session()->remove('captcha_answer');

        $contactModel = new ContactMessageModel();

        $contactModel->insert([
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
            'status'  => 'new',
            'ip_hash' => hash('sha256', $this->request->getIPAddress()),
        ]);

        return redirect()->to(base_url('contact'))->with('success', 'Your message has been sent successfully. We will get back to you soon!');
    }
}
