<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;

class ContactMessages extends BaseController
{
    protected ContactMessageModel $messageModel;

    public function __construct()
    {
        $this->messageModel = new ContactMessageModel();
    }

    public function index()
    {
        $messages = $this->messageModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/contacts/index', [
            'meta_title' => 'Contact Messages',
            'messages'   => $messages,
        ]);
    }

    public function markAsRead(int $id)
    {
        $message = $this->messageModel->find($id);
        if ($message) {
            $this->messageModel->update($id, ['status' => 'read']);
        }

        return redirect()->to(base_url('admin/contact-messages'))->with('success', 'Message marked as read.');
    }

    public function delete(int $id)
    {
        $this->messageModel->delete($id);
        return redirect()->to(base_url('admin/contact-messages'))->with('success', 'Message deleted.');
    }
}
