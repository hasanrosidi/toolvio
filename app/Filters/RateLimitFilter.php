<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $db = \Config\Database::connect();

        $ip = $request->getIPAddress();
        $ipHash = hash('sha256', $ip);
        $action = 'process_tool';
        $now = date('Y-m-d H:i:s');
        $windowSeconds = 60; // 1 minute window
        $maxRequests   = 10; // Max 10 conversion requests per minute

        // Clean expired rate limits
        $db->table('rate_limits')->where('expires_at <', $now)->delete();

        // Check current limit
        $builder = $db->table('rate_limits');
        $record  = $builder->where('identifier_hash', $ipHash)->where('action_key', $action)->get()->getRowArray();

        if ($record) {
            if ($record['request_count'] >= $maxRequests) {
                if ($request->isAJAX()) {
                    $response = service('response');
                    return $response->setStatusCode(429)->setJSON([
                        'success' => false,
                        'message' => 'Rate limit exceeded. Please wait a minute before submitting more files.',
                        'csrf_hash' => csrf_hash(),
                    ]);
                }

                return redirect()->back()->with('error', 'Rate limit exceeded. Please try again in a minute.');
            }

            $builder->where('id', $record['id'])->set('request_count', 'request_count + 1', false)->update();
        } else {
            $builder->insert([
                'identifier_hash'   => $ipHash,
                'action_key'        => $action,
                'request_count'     => 1,
                'window_started_at' => $now,
                'expires_at'        => date('Y-m-d H:i:s', time() + $windowSeconds),
                'created_at'        => $now,
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}
