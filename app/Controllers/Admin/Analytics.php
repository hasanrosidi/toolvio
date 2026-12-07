<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Analytics extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $days = (int) ($this->request->getGet('days') ?? 30);
        $dateLimit = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        // KPIs
        $totalPageViews = $db->table('visitor_events')->where('created_at >=', $dateLimit)->where('event_name', 'page_view')->countAllResults();
        $uniqueSessions = $db->table('visitor_events')->select('COUNT(DISTINCT session_id_hash) as total')->where('created_at >=', $dateLimit)->get()->getRow()->total ?? 0;
        $totalConversions = $db->table('visitor_events')->where('created_at >=', $dateLimit)->where('event_name', 'conversion_completed')->countAllResults();
        $totalDownloads = $db->table('visitor_events')->where('created_at >=', $dateLimit)->where('event_name', 'download_completed')->countAllResults();
        $failedConversions = $db->table('visitor_events')->where('created_at >=', $dateLimit)->where('event_name', 'conversion_failed')->countAllResults();

        // Conversion Rate
        $conversionRate = ($totalPageViews > 0) ? round(($totalConversions / $totalPageViews) * 100, 1) : 0;

        // Top Tools
        $topTools = $db->table('visitor_events')
            ->select('tool_slug, COUNT(*) as usage_count')
            ->where('created_at >=', $dateLimit)
            ->where('tool_slug IS NOT NULL')
            ->where('event_name', 'conversion_completed')
            ->groupBy('tool_slug')
            ->orderBy('usage_count', 'DESC')
            ->limit(10)
            ->get()->getResultArray();

        // Device Breakdown
        $deviceTypes = $db->table('visitor_events')
            ->select('device_type, COUNT(*) as count')
            ->where('created_at >=', $dateLimit)
            ->groupBy('device_type')
            ->get()->getResultArray();

        // Top Referrers
        $topReferrers = $db->table('visitor_events')
            ->select('referrer_domain, COUNT(*) as count')
            ->where('created_at >=', $dateLimit)
            ->groupBy('referrer_domain')
            ->orderBy('count', 'DESC')
            ->limit(10)
            ->get()->getResultArray();

        // Browser Distribution
        $browsers = $db->table('visitor_events')
            ->select('browser_family, COUNT(*) as count')
            ->where('created_at >=', $dateLimit)
            ->groupBy('browser_family')
            ->orderBy('count', 'DESC')
            ->get()->getResultArray();

        return view('admin/analytics/index', [
            'meta_title'        => 'Visitor Analytics & Performance',
            'days'              => $days,
            'totalPageViews'    => $totalPageViews,
            'uniqueSessions'    => $uniqueSessions,
            'totalConversions'  => $totalConversions,
            'totalDownloads'    => $totalDownloads,
            'failedConversions' => $failedConversions,
            'conversionRate'    => $conversionRate,
            'topTools'          => $topTools,
            'deviceTypes'       => $deviceTypes,
            'topReferrers'      => $topReferrers,
            'browsers'          => $browsers,
        ]);
    }
}
