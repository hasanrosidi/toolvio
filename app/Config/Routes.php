<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public Pages
$routes->get('/', 'Home::index');
$routes->get('tools', 'Home::index');
$routes->get('pdf-tools', 'Home::index');
$routes->get('image-tools', 'Home::index');
$routes->get('text-tools', 'Home::index');
$routes->get('utility-tools', 'Home::index');

// Download Routes
$routes->get('download/(:segment)', 'Download::index/$1');
$routes->get('download/(:segment)/(:num)', 'Download::index/$1/$2');

// Blog Routes
$routes->get('blog', 'Blog::index');
$routes->get('blog/(:segment)', 'Blog::show/$1');

// Analytics Beacon API
$routes->post('api/analytics/track', 'Api\Analytics::track');
$routes->post('api/analytics/consent', 'Api\Analytics::consent');

// PDF Tools
$routes->get('merge-pdf', 'Tools\MergePdf::index');
$routes->post('merge-pdf/process', 'Tools\MergePdf::process', ['filter' => 'rateLimit']);

$routes->get('split-pdf', 'Tools\SplitPdf::index');
$routes->post('split-pdf/process', 'Tools\SplitPdf::process', ['filter' => 'rateLimit']);

$routes->get('rotate-pdf', 'Tools\RotatePdf::index');
$routes->post('rotate-pdf/process', 'Tools\RotatePdf::process', ['filter' => 'rateLimit']);

$routes->get('delete-pdf-pages', 'Tools\DeletePdfPages::index');
$routes->post('delete-pdf-pages/process', 'Tools\DeletePdfPages::process', ['filter' => 'rateLimit']);

$routes->get('extract-pdf-pages', 'Tools\ExtractPdfPages::index');
$routes->post('extract-pdf-pages/process', 'Tools\ExtractPdfPages::process', ['filter' => 'rateLimit']);

$routes->get('protect-pdf', 'Tools\ProtectPdf::index');
$routes->post('protect-pdf/process', 'Tools\ProtectPdf::process', ['filter' => 'rateLimit']);

$routes->get('watermark-pdf', 'Tools\WatermarkPdf::index');
$routes->post('watermark-pdf/process', 'Tools\WatermarkPdf::process', ['filter' => 'rateLimit']);

$routes->get('remove-watermark-pdf', 'Tools\RemoveWatermarkPdf::index');
$routes->post('remove-watermark-pdf/process', 'Tools\RemoveWatermarkPdf::process', ['filter' => 'rateLimit']);

$routes->get('compress-pdf', 'Tools\CompressPdf::index');
$routes->post('compress-pdf/process', 'Tools\CompressPdf::process', ['filter' => 'rateLimit']);

$routes->get('unlock-pdf', 'Tools\UnlockPdf::index');
$routes->post('unlock-pdf/process', 'Tools\UnlockPdf::process', ['filter' => 'rateLimit']);

$routes->get('number-pdf', 'Tools\NumberPdf::index');
$routes->post('number-pdf/process', 'Tools\NumberPdf::process', ['filter' => 'rateLimit']);

$routes->get('jpg-to-pdf', 'Tools\JpgToPdf::index');
$routes->post('jpg-to-pdf/process', 'Tools\JpgToPdf::process', ['filter' => 'rateLimit']);

$routes->get('pdf-to-jpg', 'Tools\PdfToJpg::index');
$routes->post('pdf-to-jpg/process', 'Tools\PdfToJpg::process', ['filter' => 'rateLimit']);

$routes->get('pdf-to-word', 'Tools\PdfToWord::index');
$routes->post('pdf-to-word/process', 'Tools\PdfToWord::process', ['filter' => 'rateLimit']);

$routes->get('word-to-pdf', 'Tools\WordToPdf::index');
$routes->post('word-to-pdf/process', 'Tools\WordToPdf::process', ['filter' => 'rateLimit']);

// Image Tools
$routes->get('compress-image', 'Tools\CompressImage::index');
$routes->post('compress-image/process', 'Tools\CompressImage::process', ['filter' => 'rateLimit']);

$routes->get('resize-image', 'Tools\ResizeImage::index');
$routes->post('resize-image/process', 'Tools\ResizeImage::process', ['filter' => 'rateLimit']);

$routes->get('crop-image', 'Tools\CropImage::index');
$routes->post('crop-image/process', 'Tools\CropImage::process', ['filter' => 'rateLimit']);

$routes->get('instagram-photo-cropper', 'Tools\InstagramPhotoCropper::index');
$routes->post('instagram-photo-cropper/process', 'Tools\InstagramPhotoCropper::process', ['filter' => 'rateLimit']);

$routes->get('instagram-3-9-box', 'Tools\Instagram39Box::index');
$routes->post('instagram-3-9-box/process', 'Tools\Instagram39Box::process', ['filter' => 'rateLimit']);

// ZIP Tools
$routes->get('zip-files', 'Tools\ZipFiles::index');
$routes->post('zip-files/process', 'Tools\ZipFiles::process', ['filter' => 'rateLimit']);

$routes->get('unzip-files', 'Tools\UnzipFiles::index');
$routes->post('unzip-files/process', 'Tools\UnzipFiles::process', ['filter' => 'rateLimit']);

$routes->get('convert-to-webp', 'Tools\ConvertToWebp::index');
$routes->post('convert-to-webp/process', 'Tools\ConvertToWebp::process', ['filter' => 'rateLimit']);

$routes->get('rotate-image', 'Tools\RotateImage::index');
$routes->post('rotate-image/process', 'Tools\RotateImage::process', ['filter' => 'rateLimit']);

$routes->get('remove-background', 'Tools\RemoveBackground::index');
$routes->post('remove-background/process', 'Tools\RemoveBackground::process', ['filter' => 'rateLimit']);

$routes->get('jpg-to-png', 'Tools\JpgToPng::index');
$routes->post('jpg-to-png/process', 'Tools\JpgToPng::process', ['filter' => 'rateLimit']);

$routes->get('png-to-jpg', 'Tools\PngToJpg::index');
$routes->post('png-to-jpg/process', 'Tools\PngToJpg::process', ['filter' => 'rateLimit']);

// Text Tools
$routes->get('word-counter', 'Tools\WordCounter::index');
$routes->get('case-converter', 'Tools\CaseConverter::index');

// Utility Tools
$routes->get('qr-code-generator', 'Tools\QrCodeGenerator::index');

// Download Route
$routes->get('download/(:segment)', 'Download::index/$1');

// Static Pages
$routes->get('about', 'Page::about');
$routes->get('contact', 'Contact::index');
$routes->post('contact/send', 'Contact::send');
$routes->get('privacy-policy', 'Page::privacyPolicy');
$routes->get('terms-of-service', 'Page::termsOfService');
$routes->get('disclaimer', 'Page::disclaimer');

// Maintenance / Cron
$routes->get('cron/cleanup', 'Cron::cleanup');

// Admin Auth Routes (unprotected)
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::attemptLogin');
$routes->get('admin/logout', 'Admin\Auth::logout');

// Admin Protected Routes
$routes->group('admin', ['filter' => 'adminAuth'], static function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Analytics Dashboard
    $routes->get('analytics', 'Admin\Analytics::index');

    // Tools management
    $routes->get('tools', 'Admin\Tools::index');
    $routes->get('tools/edit/(:num)', 'Admin\Tools::edit/$1');
    $routes->post('tools/update/(:num)', 'Admin\Tools::update/$1');
    $routes->get('tools/toggle/(:num)', 'Admin\Tools::toggleStatus/$1');

    // Blog CMS Articles
    $routes->get('articles', 'Admin\Articles::index');
    $routes->get('articles/create', 'Admin\Articles::create');
    $routes->post('articles/store', 'Admin\Articles::store');
    $routes->get('articles/edit/(:num)', 'Admin\Articles::edit/$1');
    $routes->post('articles/update/(:num)', 'Admin\Articles::update/$1');
    $routes->get('articles/delete/(:num)', 'Admin\Articles::delete/$1');
    $routes->post('articles/upload-image', 'Admin\Articles::uploadImage');

    // Static Pages CMS
    $routes->get('pages', 'Admin\Pages::index');
    $routes->get('pages/edit/(:num)', 'Admin\Pages::edit/$1');
    $routes->post('pages/update/(:num)', 'Admin\Pages::update/$1');

    // Jobs
    $routes->get('conversion-jobs', 'Admin\ConversionJobs::index');
    $routes->get('conversion-jobs/view/(:num)', 'Admin\ConversionJobs::view/$1');
    $routes->get('conversion-jobs/delete/(:num)', 'Admin\ConversionJobs::delete/$1');

    // Contact Messages
    $routes->get('contact-messages', 'Admin\ContactMessages::index');
    $routes->get('contact-messages/read/(:num)', 'Admin\ContactMessages::markAsRead/$1');
    $routes->get('contact-messages/delete/(:num)', 'Admin\ContactMessages::delete/$1');

    // Settings
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings/update', 'Admin\Settings::update');

    // Manual Cron Job Trigger
    $routes->get('cron/run', 'Admin\Dashboard::runCron');
});
