<?php

namespace App\Controllers\Tools;

use App\Controllers\BaseController;
use App\Models\ToolModel;

class WordCounter extends BaseController
{
    public function index()
    {
        $toolModel = new ToolModel();
        $tool = $toolModel->getBySlug('word-counter');

        if (!$tool) {
            return redirect()->to(base_url('tools'));
        }

        // Analytics Event: tool_opened
        (new \App\Libraries\AnalyticsTracker())->recordEvent('tool_opened', [
            'tool_slug' => 'word-counter',
            'page_type' => 'tool',
        ], $this->request);

        return view('tools/word_counter', [
            'tool' => $tool,
            'meta_title' => $tool['meta_title'] ?? 'Word Counter Online Free',
            'meta_description' => $tool['meta_description'] ?? 'Count words, characters, sentences, and paragraphs in real time.',
        ]);
    }
}
