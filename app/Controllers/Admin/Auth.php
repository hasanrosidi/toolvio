<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('is_admin_logged_in')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        return view('admin/login', [
            'meta_title' => 'Admin Login'
        ]);
    }

    public function attemptLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->verifyLogin($email, $password);

        if ($user && in_array($user['role'], ['admin', 'editor'])) {
            session()->set([
                'is_admin_logged_in' => true,
                'admin_user_id'      => $user['id'],
                'admin_user_name'    => $user['name'],
                'admin_user_email'   => $user['email'],
                'admin_user_role'    => $user['role'],
            ]);

            return redirect()->to(base_url('admin/dashboard'));
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email address or password.');
    }

    public function logout()
    {
        session()->remove(['is_admin_logged_in', 'admin_user_id', 'admin_user_name', 'admin_user_email', 'admin_user_role']);
        session()->destroy();

        return redirect()->to(base_url('admin/login'))->with('success', 'You have been logged out.');
    }
}
