<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AnalyticsTracker;
use App\Models\ConsentLogModel;

class Analytics extends BaseController
{
    /**
     * Record client beacon/AJAX analytics event
     */
    public function track()
    {
        $json = $this->request->getJSON(true);
        if (empty($json)) {
            $json = $this->request->getPost();
        }

        $eventName = $json['event_name'] ?? 'page_view';
        $toolSlug  = $json['tool_slug'] ?? null;
        $pagePath  = $json['page_path'] ?? '/';
        $referrer  = $json['referrer'] ?? null;

        $tracker = new AnalyticsTracker();
        $tracker->recordEvent($eventName, [
            'page_path'        => $pagePath,
            'page_type'        => !empty($toolSlug) ? 'tool' : 'page',
            'tool_slug'        => $toolSlug,
            'referrer'         => $referrer,
            'metadata'         => $json['metadata'] ?? null,
            'consent_category' => 'analytics',
        ], $this->request);

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Save user cookie consent preferences
     */
    public function consent()
    {
        $json = $this->request->getJSON(true);
        if (empty($json)) {
            $json = $this->request->getPost();
        }

        $action = $json['action'] ?? 'accepted_all';
        $analyticsAllowed = ($action === 'accepted_all') ? 1 : 0;

        $sessionHash = hash('sha256', session_id() ?: 'cli');
        $ipSecret = env('app.ipHashSecret', 'toolvio_ip_secret_default_key');
        $ipHash   = hash_hmac('sha256', $this->request->getIPAddress(), $ipSecret);
        $token    = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));

        $consentModel = new ConsentLogModel();
        $consentModel->insert([
            'consent_token'       => $token,
            'session_id_hash'     => $sessionHash,
            'ip_hash'             => $ipHash,
            'necessary_allowed'   => 1,
            'analytics_allowed'   => $analyticsAllowed,
            'advertising_allowed' => 0,
            'consent_action'      => $action,
            'policy_version'      => '1.0',
            'consented_at'        => date('Y-m-d H:i:s'),
            'expires_at'          => date('Y-m-d H:i:s', strtotime('+1 year')),
        ]);

        return $this->response->setJSON([
            'success'       => true,
            'consent_token' => $token,
        ]);
    }
}
