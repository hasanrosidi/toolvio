-- ============================================================
-- Toolvio - Free Online PDF & Image Tools
-- Database Schema v1.0 (MVP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS online_tools
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE online_tools;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    last_login_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,

    UNIQUE KEY uk_users_email (email),
    KEY idx_users_status (status)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. tool_categories
-- ------------------------------------------------------------
CREATE TABLE tool_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    description TEXT NULL,
    icon VARCHAR(100) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    UNIQUE KEY uk_tool_categories_slug (slug),
    KEY idx_tool_categories_active_sort (is_active, sort_order)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. tools
-- ------------------------------------------------------------
CREATE TABLE tools (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NULL,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    short_description VARCHAR(255) NULL,
    description TEXT NULL,
    icon VARCHAR(100) NULL,
    controller VARCHAR(150) NULL,
    max_files SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    max_file_size_mb SMALLINT UNSIGNED NOT NULL DEFAULT 10,
    max_pages SMALLINT UNSIGNED NULL,
    allowed_extensions VARCHAR(255) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    meta_title VARCHAR(255) NULL,
    meta_description VARCHAR(320) NULL,
    how_to_use TEXT NULL,
    faq_json JSON NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,

    UNIQUE KEY uk_tools_slug (slug),
    KEY idx_tools_category (category_id),
    KEY idx_tools_active_featured (is_active, is_featured),
    KEY idx_tools_sort (sort_order),

    CONSTRAINT fk_tools_category
        FOREIGN KEY (category_id)
        REFERENCES tool_categories(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. conversion_jobs
-- ------------------------------------------------------------
CREATE TABLE conversion_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_token CHAR(36) NOT NULL,
    download_token CHAR(64) NULL,
    tool_id INT UNSIGNED NULL,
    tool_slug VARCHAR(150) NOT NULL,

    status ENUM(
        'pending',
        'processing',
        'completed',
        'failed',
        'expired',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    priority TINYINT UNSIGNED NOT NULL DEFAULT 5,
    input_file_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    total_input_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    output_file_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    total_output_size BIGINT UNSIGNED NOT NULL DEFAULT 0,

    options_json JSON NULL,
    result_json JSON NULL,

    ip_hash CHAR(64) NULL,
    user_agent_hash CHAR(64) NULL,

    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    max_attempts TINYINT UNSIGNED NOT NULL DEFAULT 1,

    error_code VARCHAR(100) NULL,
    error_message TEXT NULL,

    queued_at DATETIME NULL,
    started_at DATETIME NULL,
    completed_at DATETIME NULL,
    expires_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    UNIQUE KEY uk_conversion_jobs_job_token (job_token),
    UNIQUE KEY uk_conversion_jobs_download_token (download_token),

    KEY idx_jobs_status_created (status, created_at),
    KEY idx_jobs_status_priority (status, priority, created_at),
    KEY idx_jobs_tool_created (tool_slug, created_at),
    KEY idx_jobs_expires (expires_at),
    KEY idx_jobs_ip_created (ip_hash, created_at),

    CONSTRAINT fk_conversion_jobs_tool
        FOREIGN KEY (tool_id)
        REFERENCES tools(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. conversion_files
-- ------------------------------------------------------------
CREATE TABLE conversion_files (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id BIGINT UNSIGNED NOT NULL,

    file_role ENUM('input', 'output') NOT NULL,
    original_name VARCHAR(255) NULL,
    stored_name VARCHAR(255) NOT NULL,
    storage_path VARCHAR(500) NOT NULL,

    extension VARCHAR(20) NULL,
    mime_type VARCHAR(150) NULL,
    file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    page_count SMALLINT UNSIGNED NULL,
    file_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,

    checksum_sha256 CHAR(64) NULL,
    is_deleted TINYINT(1) NOT NULL DEFAULT 0,
    deleted_at DATETIME NULL,
    created_at DATETIME NULL,

    KEY idx_conversion_files_job (job_id),
    KEY idx_conversion_files_job_role (job_id, file_role),
    KEY idx_conversion_files_deleted (is_deleted, created_at),

    CONSTRAINT fk_conversion_files_job
        FOREIGN KEY (job_id)
        REFERENCES conversion_jobs(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. article_categories
-- ------------------------------------------------------------
CREATE TABLE article_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    description TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    UNIQUE KEY uk_article_categories_slug (slug)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. articles
-- ------------------------------------------------------------
CREATE TABLE articles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_id BIGINT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL,
    excerpt TEXT NULL,
    content LONGTEXT NOT NULL,
    featured_image VARCHAR(500) NULL,

    status ENUM(
        'draft',
        'published',
        'scheduled',
        'archived'
    ) NOT NULL DEFAULT 'draft',

    meta_title VARCHAR(255) NULL,
    meta_description VARCHAR(320) NULL,
    canonical_url VARCHAR(500) NULL,

    view_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
    published_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,

    UNIQUE KEY uk_articles_slug (slug),
    KEY idx_articles_status_publish (status, published_at),
    KEY idx_articles_author (author_id),
    FULLTEXT KEY ft_articles_search (title, excerpt, content),

    CONSTRAINT fk_articles_author
        FOREIGN KEY (author_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8. article_category_relations
-- ------------------------------------------------------------
CREATE TABLE article_category_relations (
    article_id BIGINT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,

    PRIMARY KEY (article_id, category_id),

    CONSTRAINT fk_article_relation_article
        FOREIGN KEY (article_id)
        REFERENCES articles(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_article_relation_category
        FOREIGN KEY (category_id)
        REFERENCES article_categories(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 9. contact_messages
-- ------------------------------------------------------------
CREATE TABLE contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(255) NULL,
    message TEXT NOT NULL,

    status ENUM(
        'new',
        'read',
        'replied',
        'spam'
    ) NOT NULL DEFAULT 'new',

    ip_hash CHAR(64) NULL,
    replied_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    KEY idx_contact_status_created (status, created_at),
    KEY idx_contact_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 10. settings
-- ------------------------------------------------------------
CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(150) NOT NULL,
    setting_value LONGTEXT NULL,

    value_type ENUM(
        'string',
        'integer',
        'boolean',
        'json',
        'text'
    ) NOT NULL DEFAULT 'string',

    is_public TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    UNIQUE KEY uk_settings_key (setting_key)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 11. rate_limits
-- ------------------------------------------------------------
CREATE TABLE rate_limits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identifier_hash CHAR(64) NOT NULL,
    action_key VARCHAR(100) NOT NULL,
    request_count INT UNSIGNED NOT NULL DEFAULT 1,
    window_started_at DATETIME NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,

    UNIQUE KEY uk_rate_limit_identifier_action (
        identifier_hash,
        action_key
    ),

    KEY idx_rate_limits_expires (expires_at)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 12. activity_logs
-- ------------------------------------------------------------
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    action VARCHAR(120) NOT NULL,
    entity_type VARCHAR(100) NULL,
    entity_id BIGINT UNSIGNED NULL,
    description TEXT NULL,
    ip_hash CHAR(64) NULL,
    metadata_json JSON NULL,
    created_at DATETIME NULL,

    KEY idx_activity_user_created (user_id, created_at),
    KEY idx_activity_entity (entity_type, entity_id),
    KEY idx_activity_action_created (action, created_at),

    CONSTRAINT fk_activity_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB;


-- ============================================================
-- SEED DATA
-- ============================================================

-- Default admin user (password: admin123)
INSERT INTO users (name, email, password_hash, role, status, created_at, updated_at)
VALUES ('Administrator', 'admin@toolvio.com', '$2y$12$Frok4/RtfeZbkq053OtC2OUYqnMQwvrbEhktuUCXIM6gfq/n1qelm', 'admin', 'active', NOW(), NOW());

-- Tool categories
INSERT INTO tool_categories (name, slug, description, icon, sort_order, created_at, updated_at)
VALUES
('PDF Tools', 'pdf-tools', 'Free online tools for processing PDF documents.', 'bi-file-earmark-pdf', 1, NOW(), NOW()),
('Image Tools', 'image-tools', 'Free online tools for processing image files.', 'bi-image', 2, NOW(), NOW());

-- Tools
INSERT INTO tools (category_id, name, slug, short_description, description, icon, controller, max_files, max_file_size_mb, allowed_extensions, is_featured, sort_order, meta_title, meta_description, how_to_use, faq_json, created_at, updated_at)
VALUES
-- PDF Tools
(1, 'Merge PDF', 'merge-pdf', 'Combine multiple PDF files into one document.', 'Merge PDF is a free online tool that allows you to combine multiple PDF files into a single document. Simply upload your PDF files, arrange them in the desired order, and click merge. Your combined PDF will be ready to download in seconds.', 'bi-union', 'Tools\\MergePdf', 20, 10, 'pdf', 1, 1, 'Merge PDF Online Free – Combine PDF Files | Toolvio', 'Merge multiple PDF files into one document online for free. No registration required. Fast, secure, and easy to use.', '<ol><li>Click the upload area or drag and drop your PDF files.</li><li>Arrange files in the desired order by dragging them.</li><li>Click the "Merge PDF" button.</li><li>Download your merged PDF file.</li></ol>', '[{"q":"Is it safe to merge PDF files online?","a":"Yes. All uploaded files are processed securely and automatically deleted after 30 minutes."},{"q":"How many PDF files can I merge at once?","a":"You can merge up to 20 PDF files at once."},{"q":"What is the maximum file size?","a":"Each file can be up to 10 MB."},{"q":"Do I need to create an account?","a":"No. You can merge PDF files without registration."}]', NOW(), NOW()),

(1, 'Split PDF', 'split-pdf', 'Split a PDF file into multiple documents.', 'Split PDF is a free online tool that lets you separate a PDF file into individual pages or custom page ranges. Upload your PDF, specify which pages you want to extract, and download the results instantly.', 'bi-scissors', 'Tools\\SplitPdf', 1, 10, 'pdf', 1, 2, 'Split PDF Online Free – Separate PDF Pages | Toolvio', 'Split PDF files into separate pages or custom ranges online for free. No registration required.', '<ol><li>Upload your PDF file.</li><li>Choose how to split: all pages or custom range.</li><li>Click the "Split PDF" button.</li><li>Download your split PDF files.</li></ol>', '[{"q":"Can I split a specific range of pages?","a":"Yes. You can specify exact page numbers or ranges like 1-3, 5, 7-10."},{"q":"Is the original file modified?","a":"No. Your original file remains unchanged. We create new files from the pages you select."}]', NOW(), NOW()),

(1, 'Rotate PDF', 'rotate-pdf', 'Rotate PDF pages to any angle.', 'Rotate PDF is a free online tool to rotate one or more pages in a PDF file. Fix upside-down or sideways scanned documents easily. Choose 90°, 180°, or 270° rotation for individual pages or the entire document.', 'bi-arrow-repeat', 'Tools\\RotatePdf', 1, 10, 'pdf', 1, 3, 'Rotate PDF Online Free – Fix PDF Page Orientation | Toolvio', 'Rotate PDF pages to fix orientation online for free. Rotate 90, 180, or 270 degrees. No registration required.', '<ol><li>Upload your PDF file.</li><li>Select the rotation angle (90°, 180°, or 270°).</li><li>Choose to rotate all pages or specific pages.</li><li>Click "Rotate PDF" and download the result.</li></ol>', '[{"q":"Can I rotate individual pages?","a":"Yes. You can rotate specific pages or all pages at once."},{"q":"What rotation angles are supported?","a":"You can rotate pages 90°, 180°, or 270° clockwise."}]', NOW(), NOW()),

(1, 'Delete PDF Pages', 'delete-pdf-pages', 'Remove unwanted pages from a PDF file.', 'Delete PDF Pages is a free online tool that allows you to remove specific pages from a PDF document. Upload your PDF, select the pages you want to delete, and download the cleaned document.', 'bi-file-earmark-minus', 'Tools\\DeletePdfPages', 1, 10, 'pdf', 0, 4, 'Delete PDF Pages Online Free – Remove Pages from PDF | Toolvio', 'Remove unwanted pages from PDF files online for free. No registration required.', '<ol><li>Upload your PDF file.</li><li>Enter the page numbers you want to delete.</li><li>Click "Delete Pages" button.</li><li>Download your PDF without the deleted pages.</li></ol>', '[{"q":"Can I undo the deletion?","a":"The original file is not modified. You can always re-upload and try again."},{"q":"Can I delete multiple pages at once?","a":"Yes. Enter multiple page numbers separated by commas."}]', NOW(), NOW()),

(1, 'Extract PDF Pages', 'extract-pdf-pages', 'Extract specific pages from a PDF file.', 'Extract PDF Pages is a free online tool to pull out specific pages from a PDF document into a new file. Perfect for getting just the pages you need without the rest.', 'bi-file-earmark-arrow-down', 'Tools\\ExtractPdfPages', 1, 10, 'pdf', 0, 5, 'Extract PDF Pages Online Free – Pull Pages from PDF | Toolvio', 'Extract specific pages from PDF files into a new document online for free. No registration required.', '<ol><li>Upload your PDF file.</li><li>Enter the page numbers or ranges to extract (e.g., 1-3, 5, 8).</li><li>Click "Extract Pages" button.</li><li>Download your new PDF with only the selected pages.</li></ol>', '[{"q":"What is the difference between split and extract?","a":"Extract creates a single PDF with only the pages you choose. Split separates the PDF into multiple individual files."},{"q":"Can I extract non-consecutive pages?","a":"Yes. Enter page numbers like 1, 3, 5-7 to extract specific pages."}]', NOW(), NOW()),

(1, 'JPG to PDF', 'jpg-to-pdf', 'Convert JPG images to a PDF document.', 'JPG to PDF is a free online converter that turns your JPEG images into a professional PDF document. Upload multiple images and combine them into one PDF file instantly.', 'bi-file-earmark-image', 'Tools\\JpgToPdf', 20, 10, 'jpg,jpeg', 1, 6, 'JPG to PDF Online Free – Convert Images to PDF | Toolvio', 'Convert JPG images to PDF online for free. Combine multiple images into one PDF document. No registration required.', '<ol><li>Upload your JPG/JPEG images.</li><li>Arrange images in the desired order.</li><li>Click "Convert to PDF" button.</li><li>Download your PDF document.</li></ol>', '[{"q":"Can I convert multiple images to one PDF?","a":"Yes. Upload up to 20 images and they will be combined into a single PDF."},{"q":"What image formats are supported?","a":"This tool accepts JPG and JPEG images."},{"q":"Is the image quality preserved?","a":"Yes. Images are embedded in the PDF at their original quality."}]', NOW(), NOW()),

(1, 'PDF to JPG', 'pdf-to-jpg', 'Convert PDF pages to JPG images.', 'PDF to JPG is a free online converter that extracts each page of your PDF as a separate JPG image. Perfect for sharing individual pages or using PDF content in presentations.', 'bi-filetype-jpg', 'Tools\\PdfToJpg', 1, 10, 'pdf', 0, 7, 'PDF to JPG Online Free – Convert PDF to Images | Toolvio', 'Convert PDF pages to JPG images online for free. Extract each page as a separate image. No registration required.', '<ol><li>Upload your PDF file.</li><li>Select image quality (low, medium, high).</li><li>Click "Convert to JPG" button.</li><li>Download your JPG images as a ZIP file.</li></ol>', '[{"q":"Are all pages converted?","a":"Yes. Each page of your PDF will be converted to a separate JPG image."},{"q":"What quality options are available?","a":"You can choose from low (72 DPI), medium (150 DPI), or high (300 DPI) quality."}]', NOW(), NOW()),

-- Image Tools
(2, 'Compress Image', 'compress-image', 'Reduce image file size without losing quality.', 'Compress Image is a free online tool that reduces the file size of your images while maintaining visual quality. Support for JPG, PNG, and WebP formats. Perfect for optimizing images for websites and email.', 'bi-arrows-collapse', 'Tools\\CompressImage', 10, 10, 'jpg,jpeg,png,webp', 1, 8, 'Compress Image Online Free – Reduce Image File Size | Toolvio', 'Compress and reduce image file size online for free. Maintain quality while optimizing JPG, PNG, and WebP images.', '<ol><li>Upload your image files (JPG, PNG, or WebP).</li><li>Select compression quality level.</li><li>Click "Compress Images" button.</li><li>Download your compressed images.</li></ol>', '[{"q":"How much can images be compressed?","a":"Typically 40-80% file size reduction depending on the image and quality setting."},{"q":"Does compression affect image quality?","a":"Our smart compression minimizes visible quality loss. You can choose the compression level."},{"q":"What formats are supported?","a":"JPG, JPEG, PNG, and WebP images are supported."}]', NOW(), NOW()),

(2, 'Resize Image', 'resize-image', 'Change image dimensions to any size.', 'Resize Image is a free online tool to change the width and height of your images. Specify exact dimensions or use percentage scaling. Supports JPG, PNG, and WebP formats.', 'bi-aspect-ratio', 'Tools\\ResizeImage', 10, 10, 'jpg,jpeg,png,webp', 0, 9, 'Resize Image Online Free – Change Image Dimensions | Toolvio', 'Resize images to any dimension online for free. Change width and height of JPG, PNG, and WebP images.', '<ol><li>Upload your image files.</li><li>Enter desired width and height, or use percentage.</li><li>Choose whether to maintain aspect ratio.</li><li>Click "Resize Images" and download the results.</li></ol>', '[{"q":"Can I resize multiple images at once?","a":"Yes. Upload up to 10 images and resize them all to the same dimensions."},{"q":"Will resizing affect image quality?","a":"Enlarging images may reduce quality. Reducing size typically maintains quality."}]', NOW(), NOW()),

(2, 'JPG to PNG', 'jpg-to-png', 'Convert JPG images to PNG format.', 'JPG to PNG is a free online converter that transforms your JPEG images into PNG format with transparency support. Perfect for when you need lossless image quality or transparent backgrounds.', 'bi-file-earmark-arrow-up', 'Tools\\JpgToPng', 10, 10, 'jpg,jpeg', 0, 10, 'JPG to PNG Online Free – Convert JPEG to PNG | Toolvio', 'Convert JPG images to PNG format online for free. Get lossless quality and transparency support.', '<ol><li>Upload your JPG/JPEG images.</li><li>Click "Convert to PNG" button.</li><li>Download your PNG images.</li></ol>', '[{"q":"Why convert JPG to PNG?","a":"PNG format supports transparency and lossless compression, making it ideal for graphics, logos, and images requiring sharp edges."},{"q":"Will the file size increase?","a":"PNG files are typically larger than JPG because PNG uses lossless compression."}]', NOW(), NOW()),

(2, 'PNG to JPG', 'png-to-jpg', 'Convert PNG images to JPG format.', 'PNG to JPG is a free online converter that transforms your PNG images into JPG format for smaller file sizes. Choose the background color for transparent areas and adjust quality settings.', 'bi-file-earmark-arrow-down', 'Tools\\PngToJpg', 10, 10, 'png', 0, 11, 'PNG to JPG Online Free – Convert PNG to JPEG | Toolvio', 'Convert PNG images to JPG format online for free. Reduce file size while maintaining image quality.', '<ol><li>Upload your PNG images.</li><li>Select background color for transparent areas (default: white).</li><li>Adjust quality level.</li><li>Click "Convert to JPG" and download.</li></ol>', '[{"q":"Why convert PNG to JPG?","a":"JPG files are typically much smaller than PNG, making them better for web use and email attachments."},{"q":"What happens to transparency?","a":"JPG does not support transparency. Transparent areas will be filled with the selected background color (default: white)."}]', NOW(), NOW());

-- Settings
INSERT INTO settings (setting_key, setting_value, value_type, is_public, created_at, updated_at)
VALUES
('site_name', 'Toolvio', 'string', 1, NOW(), NOW()),
('site_tagline', 'Simple Tools. Faster Results.', 'string', 1, NOW(), NOW()),
('site_description', 'Free online PDF and image tools. Merge, split, rotate, convert, and compress your files quickly. No registration required.', 'string', 1, NOW(), NOW()),
('max_queue_jobs', '10', 'integer', 0, NOW(), NOW()),
('max_concurrent_jobs', '1', 'integer', 0, NOW(), NOW()),
('default_max_file_size_mb', '10', 'integer', 0, NOW(), NOW()),
('temporary_file_lifetime_minutes', '30', 'integer', 0, NOW(), NOW()),
('maintenance_mode', '0', 'boolean', 0, NOW(), NOW()),
('contact_email', 'hello@toolvio.com', 'string', 1, NOW(), NOW()),
('analytics_code', '', 'text', 0, NOW(), NOW());
