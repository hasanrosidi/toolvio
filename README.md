# Toolvio — Free Online PDF, Image & Utility Tools

Toolvio is a full-stack web application built on **CodeIgniter 4** that provides a suite of free online PDF, image, archive, text, and utility tools without requiring user registration. It combines native PHP processing, JavaScript client-side tools, and Python-powered engines (including offline AI background removal via `rembg`) alongside a built-in Admin CMS and privacy-conscious analytics system.

<img width="1803" height="912" alt="1_main" src="https://github.com/user-attachments/assets/d722748f-1f8e-453e-b68a-77f0ac81e9ad" />

<img width="1640" height="911" alt="2_tools" src="https://github.com/user-attachments/assets/60f1890f-8c70-42e4-a63b-4a59aacbc9c7" />


## Key Features

### 1. Online Tools Suite (30 Tools)

#### PDF Tools
- **Merge PDF** (`/merge-pdf`) — Combine multiple PDF files into a single document.
- **Split PDF** (`/split-pdf`) — Split a PDF into individual pages or custom page ranges.
- **Rotate PDF** (`/rotate-pdf`) — Rotate PDF pages by 90°, 180°, or 270°.
- **Delete PDF Pages** (`/delete-pdf-pages`) — Remove specific pages from a PDF.
- **Extract PDF Pages** (`/extract-pdf-pages`) — Extract selected pages into a new PDF.
- **Protect PDF** (`/protect-pdf`) — Encrypt a PDF with password protection.
- **Unlock PDF** (`/unlock-pdf`) — Remove password protection from an authorized PDF.
- **Watermark PDF** (`/watermark-pdf`) — Add text watermarks to PDF pages.
- **Remove Watermark PDF** (`/remove-watermark-pdf`) — Remove watermarks from PDF documents.
- **Compress PDF** (`/compress-pdf`) — Reduce PDF file size.
- **Number PDF** (`/number-pdf`) — Add page numbers to PDF documents.
- **JPG to PDF** (`/jpg-to-pdf`) — Convert JPG images into a PDF document.
- **PDF to JPG** (`/pdf-to-jpg`) — Render PDF pages into JPG images.
- **PDF to Word** (`/pdf-to-word`) — Convert PDF files to editable `.docx` documents.
- **Word to PDF** (`/word-to-pdf`) — Convert Word documents to PDF.

#### Image Tools
- **AI Remove Background** (`/remove-background`) — Offline AI-powered background removal using `rembg` (`u2net` ONNX model) outputting transparent PNGs.
- **Compress Image** (`/compress-image`) — Optimize and reduce image file size.
- **Resize Image** (`/resize-image`) — Resize images to custom dimensions.
- **Crop Image** (`/crop-image`) — Visual image cropping tool.
- **Rotate Image** (`/rotate-image`) — Rotate images to the desired orientation.
- **Convert to WebP** (`/convert-to-webp`) — Convert images to modern WebP format.
- **JPG to PNG** (`/jpg-to-png`) — Convert JPG images to PNG.
- **PNG to JPG** (`/png-to-jpg`) — Convert PNG images to JPG.
- **Instagram Photo Cropper** (`/instagram-photo-cropper`) — Crop photos to Instagram-ready aspect ratios.
- **Instagram 3-9 Box** (`/instagram-3-9-box`) — Split photos into 3x3 / 3–9 grid tiles for Instagram feeds.

#### Archive, Text & Utility Tools
- **ZIP Files** (`/zip-files`) — Compress multiple files into a `.zip` archive.
- **Unzip Files** (`/unzip-files`) — Extract files from a `.zip` archive.
- **Word Counter** (`/word-counter`) — Count words, characters, and text metrics.
- **Case Converter** (`/case-converter`) — Convert text between uppercase, lowercase, title case, etc.
- **QR Code Generator** (`/qr-code-generator`) — Generate QR codes from URLs or text.

---

### 2. Security, Privacy & File Lifecycle
- **Automatic File Expiration**: Uploaded and processed files are managed by `TemporaryFileManager` and automatically purged via a scheduled cron job (`cron/cleanup`).
- **Rate Limiting & Anti-Bot**: Requests to tool processing endpoints are protected by `RateLimitFilter`, CSRF tokens, and per-session math CAPTCHA verification.
- **Security Headers & Admin Auth**: Protected by `SecurityHeadersFilter` and `AuthFilter`.
- **File Validation**: Strict MIME type and file validation via `FileValidator`.

---

### 3. Admin Panel & CMS (`/admin`)
- **Dashboard & Job Monitoring**: Overview of conversion jobs (`conversion_jobs`, `conversion_files`) and manual cron cleanup trigger.
- **Analytics Dashboard**: Tracks page views, tool usage (`tool_opened`, `upload_rejected`, etc.), device types, referrer domains, daily aggregated statistics, and user consent logs.
- **Tools Management**: Enable/disable tools and edit SEO metadata (`meta_title`, `meta_description`, descriptions).
- **Blog CMS**: Create, edit, delete blog articles with category relations and image uploads.
- **Static Pages CMS**: Manage About, Privacy Policy, Terms of Service, and Disclaimer pages.
- **Contact Messages**: View, mark as read, and manage user inquiries from `/contact`.
- **Site Settings**: Configure application-wide key-value settings.

---

## Tech Stack

- **Backend Framework**: PHP 8.2+ / CodeIgniter 4
- **Database**: MySQL / MariaDB (`MySQLi` driver)
- **PHP Libraries** (via Composer):
  - `setasign/fpdi` & `tecnickcom/tcpdf` (PDF manipulation)
  - `smalot/pdfparser` & `phpoffice/phpword` (PDF/Word fallback parsing)
- **PHP Extensions**: `intl`, `mbstring`, `gd`, `curl`, `xml`, `zip`, `json`, `mysqli`, `imagick` (required for `pdf-to-jpg`)
- **Python 3.10+ Engines** (`app/ThirdParty/scripts/`):
  - `rembg[cpu]` & `Pillow` (AI Background Remover)
  - `PyMuPDF` (`fitz`) (PDF compression, numbering, protection, unlocking, watermarking, watermark removal)
  - `pdf2docx` & `python-docx` (PDF-to-Word conversion)
  - `docx2pdf` (Word-to-PDF conversion)

---

## Project Structure

```text
toolvio/
├── app/
│   ├── Config/             # Routes, filters, database, and app configuration
│   ├── Controllers/
│   │   ├── Admin/          # Admin CMS, analytics, tools, jobs, settings
│   │   ├── Api/            # Analytics & consent tracking endpoints
│   │   ├── Tools/          # 30 tool controllers extending BaseTool
│   │   ├── Blog.php        # Public blog controller
│   │   ├── Contact.php     # Contact form controller
│   │   ├── Cron.php        # Cleanup & analytics aggregation cron
│   │   ├── Download.php    # Processed file download handler
│   │   ├── Home.php        # Homepage & category listings
│   │   └── Page.php        # Static pages controller
│   ├── Filters/            # AuthFilter, RateLimitFilter, SecurityHeadersFilter
│   ├── Libraries/          # PdfProcessor, ImageProcessor, FileValidator,
│   │                       # JobManager, TemporaryFileManager, AnalyticsTracker
│   ├── Models/             # Database models (Tools, Jobs, Articles, Analytics, etc.)
│   ├── ThirdParty/scripts/ # Python scripts for AI & advanced PDF/DOCX processing
│   └── Views/              # Frontend, tool pages, blog, and admin views
├── public/                 # Web root (index.php, assets, uploads)
├── writable/               # Logs, cache, sessions, temporary conversion storage
├── database_schema.sql     # Database schema
├── composer.json           # PHP dependencies
├── env                     # Environment configuration template
├── VPS.md                  # VPS hosting recommendations (Indonesian)
└── vps_installation_guide.md # Linux VPS deployment guide (Indonesian)
```

---

## Installation & Setup

### 1. Prerequisites
- PHP `>= 8.2` with extensions: `intl`, `mbstring`, `mysqli`, `gd`, `zip`, `curl`, `xml`, and `imagick` (for PDF to JPG).
- Composer
- MySQL / MariaDB
- Python `3.10+` & `pip` (for AI Background Remover and Python-based PDF/DOCX scripts)
- Apache (`mod_rewrite` enabled) or Nginx

### 2. Clone & Install PHP Dependencies
```bash
git clone <repository-url> toolvio
cd toolvio
composer install
```

### 3. Set Up Python Environment
Create a virtual environment (e.g., `/var/www/v-env` on Linux VPS, which `RemoveBackground.php` auto-detects, or a local Python environment on Windows) and install required packages:
```bash
python3 -m venv /var/www/v-env
source /var/www/v-env/bin/activate
pip install --upgrade pip
pip install "rembg[cpu]" pillow pymupdf pdf2docx python-docx docx2pdf
```
*(Optional)* Pre-download the `u2net.onnx` model into `/var/www/.u2net/u2net.onnx` so the first AI background removal request runs immediately without waiting for model download.

### 4. Database Setup
Create a MySQL/MariaDB database and import `database_schema.sql`:
```sql
CREATE DATABASE online_tools CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```bash
mysql -u your_user -p online_tools < database_schema.sql
```

### 5. Environment Configuration
Copy `env` to `.env` and configure your environment, base URL, and database credentials:
```bash
cp env .env
```
Update `.env`:
```ini
CI_ENVIRONMENT = production

app.baseURL = 'https://yourdomain.com/'

database.default.hostname = localhost
database.default.database = online_tools
database.default.username = your_user
database.default.password = your_password
database.default.DBDriver = MySQLi
database.default.port = 3306

# Optional secret key for HTTP cron trigger
CRON_SECRET = your_secure_cron_secret
```

### 6. Directory Permissions & Web Root
Point your web server's `DocumentRoot` to the `public/` directory (never the project root). Ensure `writable/` and `public/uploads/` are writable by the web server user (e.g., `www-data`):
```bash
sudo chown -R www-data:www-data writable public/uploads
sudo chmod -R 775 writable public/uploads
```

### 7. Scheduled Cron Job (Cleanup & Analytics)
Set up a cron job to clean up expired temporary files, purge raw visitor events older than 30 days, and aggregate daily traffic statistics:
```cron
*/5 * * * * php /var/www/html/toolvio/public/index.php cron cleanup >/dev/null 2>&1
```
Alternatively, the cleanup endpoint can be triggered via HTTP:
`GET /cron/cleanup?key=your_secure_cron_secret`

---

## Testing
Run PHPUnit tests using Composer:
```bash
composer test
```

---

## Additional Documentation
- [VPS Hosting Recommendations](VPS.md) *(Indonesian)*
- [Linux VPS Installation Guide](vps_installation_guide.md) ([Bahasa Indonesia](vps_installation_guide.id.md))

## License
This project is built on CodeIgniter 4 and distributed under the [MIT License](LICENSE).
