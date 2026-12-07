<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConversionJobModel;
use App\Models\ContactMessageModel;
use App\Models\ToolModel;
use App\Libraries\TemporaryFileManager;

class Dashboard extends BaseController
{
    public function index()
    {
        $jobModel     = new ConversionJobModel();
        $contactModel = new ContactMessageModel();
        $toolModel    = new ToolModel();
        $tmpFileManager = new TemporaryFileManager();

        $stats = $jobModel->getTodayStats();
        $storageUsage = $tmpFileManager->getStorageUsage();
        $mostUsedTools = $jobModel->getMostUsedTools(5);
        $recentMessages = $contactModel->orderBy('created_at', 'DESC')->findAll(5);
        $recentJobs = $jobModel->orderBy('created_at', 'DESC')->findAll(10);
        $totalToolsCount = $toolModel->where('deleted_at', null)->countAllResults();

        $data = [
            'meta_title'       => 'Admin Dashboard',
            'stats'            => $stats,
            'storage_usage'    => $storageUsage,
            'most_used_tools'  => $mostUsedTools,
            'recent_messages'  => $recentMessages,
            'recent_jobs'      => $recentJobs,
            'total_tools_count'=> $totalToolsCount,
        ];

        return view('admin/dashboard', $data);
    }

    /**
     * Manual Cron Job Trigger Action
     */
    public function runCron()
    {
        $tmpManager = new TemporaryFileManager();
        $stats = $tmpManager->cleanupExpired();

        $db = \Config\Database::connect();
        $thirtyDaysAgo = date('Y-m-d H:i:s', strtotime('-30 days'));
        $db->table('visitor_events')->where('created_at <', $thirtyDaysAgo)->delete();
        $purgedCount = $db->affectedRows();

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

        $msg = sprintf(
            'Cron Job Executed Manually: %d expired job(s) cleaned up (%s freed). Purged %d old analytics logs (>30d).',
            $stats['jobs'],
            $tmpManager->formatBytes($stats['bytes']),
            $purgedCount
        );

        return redirect()->back()->with('success', $msg);
    }
}
