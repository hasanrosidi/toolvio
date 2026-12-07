<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Preload active tool categories & active tools for dynamic header and footer menus
        try {
            $navCategories = (new \App\Models\ToolCategoryModel())->getActiveWithTools();
            service('renderer')->setData(['navCategories' => $navCategories]);
        } catch (\Throwable $e) {
            log_message('error', 'NavCategories Init Error: ' . $e->getMessage());
        }
    }
}
