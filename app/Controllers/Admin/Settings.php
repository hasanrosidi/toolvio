<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    protected SettingModel $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $settings = $this->settingModel->getAllSettings();

        return view('admin/settings', [
            'meta_title' => 'Website Settings',
            'settings'   => $settings,
        ]);
    }

    public function update()
    {
        $posted = $this->request->getPost();

        $allowedSettings = [
            'site_name'                        => 'string',
            'site_tagline'                     => 'string',
            'site_description'                 => 'string',
            'max_queue_jobs'                   => 'integer',
            'max_concurrent_jobs'              => 'integer',
            'default_max_file_size_mb'         => 'integer',
            'temporary_file_lifetime_minutes'  => 'integer',
            'contact_email'                    => 'string',
            'analytics_code'                   => 'text',
        ];

        foreach ($allowedSettings as $key => $type) {
            if (isset($posted[$key])) {
                $this->settingModel->setValue($key, $posted[$key], $type);
            }
        }

        $maintenanceMode = isset($posted['maintenance_mode']) ? 1 : 0;
        $this->settingModel->setValue('maintenance_mode', $maintenanceMode, 'boolean');

        return redirect()->to(base_url('admin/settings'))->with('success', 'Settings updated successfully.');
    }
}
