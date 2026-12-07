<?php

namespace App\Controllers;

use App\Libraries\TemporaryFileManager;

class Cron extends BaseController
{
    public function cleanup()
    {
        // Optional CLI or secret token check
        if (!is_cli()) {
            $key = $this->request->getGet('key');
            $secretKey = env('CRON_SECRET', 'toolvio_cron_secret_123');
            if ($key !== $secretKey) {
                return $this->response->setStatusCode(403)->setBody('Access Denied');
            }
        }

        $tmpManager = new TemporaryFileManager();
        $stats = $tmpManager->cleanupExpired();

        // Run Analytics Aggregation & Data Purging
        $analyticsMsg = $this->aggregateAndPurgeAnalytics();

        $message = sprintf(
            'Cleanup Completed: %d job(s) expired, %s freed. %s',
            $stats['jobs'],
            $tmpManager->formatBytes($stats['bytes']),
            $analyticsMsg
        );

        log_message('info', $message);

        if (is_cli()) {
            \CodeIgniter\CLI\CLI::write($message, 'green');
        } else {
            return $this->response->setBody($message);
        }
    }

    /**
     * Daily Aggregation & 30-day Purge of raw visitor_events
     */
    protected function aggregateAndPurgeAnalytics(): string
    {
        $db = \Config\Database::connect();

        // 1. Purge raw visitor events older than 30 days
        $thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));
        $db->table('visitor_events')->where('created_at <', $thirtyDaysAgo)->delete();
        $purgedCount = $db->affectedRows();

        // 2. Aggregate yesterday's traffic data
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $pageViews = $db->table('visitor_events')->where('DATE(created_at)', $yesterday)->where('event_name', 'page_view')->countAllResults();
        $uniqueSessions = $db->table('visitor_events')->select('COUNT(DISTINCT session_id_hash) as total')->where('DATE(created_at)', $yesterday)->get()->getRow()->total ?? 0;
        $directSessions = $db->table('visitor_events')->select('COUNT(DISTINCT session_id_hash) as total')->where('DATE(created_at)', $yesterday)->where('referrer_domain', 'direct')->get()->getRow()->total ?? 0;
        $mobileSessions = $db->table('visitor_events')->select('COUNT(DISTINCT session_id_hash) as total')->where('DATE(created_at)', $yesterday)->where('device_type', 'mobile')->get()->getRow()->total ?? 0;
        $desktopSessions = $db->table('visitor_events')->select('COUNT(DISTINCT session_id_hash) as total')->where('DATE(created_at)', $yesterday)->where('device_type', 'desktop')->get()->getRow()->total ?? 0;

        $db->query("INSERT INTO traffic_daily_statistics 
            (statistic_date, page_views, unique_sessions, direct_sessions, mobile_sessions, desktop_sessions, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW()) 
            ON DUPLICATE KEY UPDATE page_views=VALUES(page_views), unique_sessions=VALUES(unique_sessions), direct_sessions=VALUES(direct_sessions), mobile_sessions=VALUES(mobile_sessions), desktop_sessions=VALUES(desktop_sessions), updated_at=NOW()",
            [$yesterday, $pageViews, $uniqueSessions, $directSessions, $mobileSessions, $desktopSessions]
        );

        return "Analytics: Purged {$purgedCount} raw events (>30d). Aggregated traffic for {$yesterday}.";
    }
}
