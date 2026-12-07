<?php

namespace App\Libraries;

use App\Models\VisitorEventModel;
use CodeIgniter\HTTP\RequestInterface;

class AnalyticsTracker
{
    protected VisitorEventModel $eventModel;

    public function __construct()
    {
        $this->eventModel = new VisitorEventModel();
    }

    /**
     * Record an analytics event
     */
    public function recordEvent(string $eventName, array $params = [], ?RequestInterface $request = null): bool
    {
        try {
            if ($request === null) {
                $request = \Config\Services::request();
            }

            $userAgent = (string) $request->getUserAgent();
            $ipAddress = $request->getIPAddress();
            $ipSecret  = env('app.ipHashSecret', 'toolvio_ip_secret_default_key');
            $ipHash    = hash_hmac('sha256', $ipAddress, $ipSecret);

            $sessionId = session_id() ?: 'cli';
            $sessionHash = hash('sha256', $sessionId);

            $rawReferrer = $params['referrer'] ?? $request->getServer('HTTP_REFERER') ?? '';
            $referrerDomain = $this->parseReferrerDomain($rawReferrer);

            $deviceType = $this->detectDeviceType($userAgent);
            $browserFamily = $this->detectBrowser($userAgent);
            $osFamily = $this->detectOS($userAgent);

            $metadata = $params['metadata'] ?? null;
            if (is_array($metadata)) {
                $metadata = json_encode($metadata);
            }

            $eventData = [
                'event_name'           => $eventName,
                'page_path'            => $params['page_path'] ?? $request->getUri()->getPath(),
                'page_type'            => $params['page_type'] ?? 'page',
                'tool_slug'            => $params['tool_slug'] ?? null,
                'anonymous_visitor_id' => $params['visitor_id'] ?? null,
                'session_id_hash'      => $sessionHash,
                'ip_hash'              => $ipHash,
                'device_type'          => $deviceType,
                'browser_family'       => $browserFamily,
                'operating_system'     => $osFamily,
                'country_code'         => $params['country_code'] ?? 'XX',
                'referrer_domain'      => $referrerDomain,
                'metadata_json'        => $metadata,
                'consent_category'     => $params['consent_category'] ?? 'necessary',
                'created_at'           => date('Y-m-d H:i:s'),
            ];

            return (bool) $this->eventModel->insert($eventData);
        } catch (\Exception $e) {
            log_message('error', 'AnalyticsTracker Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Parse domain from referrer URL
     */
    protected function parseReferrerDomain(string $referrerUrl): string
    {
        if (empty($referrerUrl)) {
            return 'direct';
        }

        $host = parse_url($referrerUrl, PHP_URL_HOST);
        if (empty($host)) {
            return 'direct';
        }

        return strtolower(preg_replace('/^www\./', '', $host));
    }

    /**
     * Detect device category (desktop, mobile, tablet)
     */
    protected function detectDeviceType(string $ua): string
    {
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/(mobile|ipod|iphone|android|blackberry|IEMobile|kindle|silk|opera mini)/i', $ua)) {
            return 'mobile';
        }
        return 'desktop';
    }

    /**
     * Detect browser family
     */
    protected function detectBrowser(string $ua): string
    {
        if (preg_match('/Edg/i', $ua)) return 'Edge';
        if (preg_match('/OPR|Opera/i', $ua)) return 'Opera';
        if (preg_match('/Chrome/i', $ua)) return 'Chrome';
        if (preg_match('/Firefox/i', $ua)) return 'Firefox';
        if (preg_match('/Safari/i', $ua)) return 'Safari';
        return 'Other';
    }

    /**
     * Detect OS family
     */
    protected function detectOS(string $ua): string
    {
        if (preg_match('/windows/i', $ua)) return 'Windows';
        if (preg_match('/macintosh|mac os x/i', $ua)) return 'macOS';
        if (preg_match('/android/i', $ua)) return 'Android';
        if (preg_match('/iphone|ipad|ipod/i', $ua)) return 'iOS';
        if (preg_match('/linux/i', $ua)) return 'Linux';
        return 'Other';
    }
}
