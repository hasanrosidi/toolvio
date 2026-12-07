<?php

namespace App\Controllers\Tools;

use App\Controllers\BaseController;
use App\Models\ToolModel;

class QrCodeGenerator extends BaseController
{
    public function index()
    {
        $toolModel = new ToolModel();
        $tool = $toolModel->getBySlug('qr-code-generator');

        if (!$tool) {
            return redirect()->to(base_url('tools'));
        }

        // Analytics Event: tool_opened
        (new \App\Libraries\AnalyticsTracker())->recordEvent('tool_opened', [
            'tool_slug' => 'qr-code-generator',
            'page_type' => 'tool',
        ], $this->request);

        return view('tools/qr_code_generator', [
            'tool' => $tool,
            'meta_title' => $tool['meta_title'] ?? 'QR Code Generator Online Free',
            'meta_description' => $tool['meta_description'] ?? 'Generate custom QR codes for URLs, text, WiFi, and WhatsApp messages.',
        ]);
    }
}
