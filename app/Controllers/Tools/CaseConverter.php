<?php

namespace App\Controllers\Tools;

use App\Controllers\BaseController;
use App\Models\ToolModel;

class CaseConverter extends BaseController
{
    public function index()
    {
        $toolModel = new ToolModel();
        $tool = $toolModel->getBySlug('case-converter');

        if (!$tool) {
            return redirect()->to(base_url('tools'));
        }

        // Analytics Event: tool_opened
        (new \App\Libraries\AnalyticsTracker())->recordEvent('tool_opened', [
            'tool_slug' => 'case-converter',
            'page_type' => 'tool',
        ], $this->request);

        return view('tools/case_converter', [
            'tool' => $tool,
            'meta_title' => $tool['meta_title'] ?? 'Text Case Converter Online Free',
            'meta_description' => $tool['meta_description'] ?? 'Convert text to UPPERCASE, lowercase, Title Case, or Sentence case instantly.',
        ]);
    }
}
