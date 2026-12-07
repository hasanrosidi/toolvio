# Complete Toolvio Installation Guide on Linux VPS Hosting (Ubuntu 22.04 / 24.04 LTS)

> **Language:** English | [Bahasa Indonesia](vps_installation_guide.id.md)

This technical guide explains step by step how to deploy and configure the **Toolvio** website on a Linux VPS server using a LAMP/LEMP stack, complete with an offline AI Background Remover engine setup.

---

## 🛠️ Minimum System Requirements
- **OS**: Ubuntu 22.04 LTS or Ubuntu 24.04 LTS
- **Specs**: Minimum 2 GB RAM (4 GB RAM recommended for smooth `u2net` AI model inference)
- **Web Server**: Apache2 or Nginx
- **Engine**: PHP 8.1 / 8.2 / 8.3 & MySQL/MariaDB
- **AI Backend**: Python 3.10+ & `rembg[cpu]` library

---

## 📋 Step 1: Update Server & Install System Dependencies
Connect to your VPS via SSH, then run the following commands to update system packages and install supporting libraries:

```bash
# Update repository
sudo apt update && sudo apt upgrade -y

# Install base system dependencies and Python
sudo apt install -y python3-pip python3-venv python3-dev build-essential \
libgl1-mesa-glx libglib2.0-0 git unzip curl
```

---

## 🐘 Step 2: Install Apache/Nginx, PHP, and Database
Choose a web server (Apache or Nginx). The example below uses **Apache2** (the most common setup with built-in support for CodeIgniter 4 `.htaccess`):

```bash
# 1. Install Apache & MySQL
sudo apt install -y apache2 mysql-server

# 2. Install PHP and extensions required by CodeIgniter 4
sudo apt install -y php php-cli php-fpm php-mysql php-intl php-mbstring \
php-curl php-xml php-gd php-zip php-json

# 3. Enable Apache rewrite module (required for CI4 routing)
sudo a2enmod rewrite
sudo systemctl restart apache2
```

---

## 🐍 Step 3: Set Up Python Virtual Environment & AI `rembg`
To allow the `u2net` AI Background Remover model to run locally without an external API key, set up a Python virtual environment in `/var/www/v-env`:

```bash
# 1. Create the v-env directory and set initial ownership
sudo mkdir -p /var/www/v-env
sudo chown -R $USER:$USER /var/www/v-env

# 2. Create the Python virtual environment
python3 -m venv /var/www/v-env

# 3. Activate the virtual environment
source /var/www/v-env/bin/activate

# 4. Install rembg with CPU backend (onnxruntime) & Pillow
pip install --upgrade pip
pip install "rembg[cpu]" pillow

# 5. Deactivate the virtual environment
deactivate
```

### Manually Download the `u2net` AI Model (Optional & Recommended)
To avoid a slow first-time request while the server downloads the 170 MB model file, create the `.u2net` cache folder for the web server user (`www-data`):

```bash
# Create the .u2net cache directory for www-data
sudo mkdir -p /var/www/.u2net
sudo chown -R www-data:www-data /var/www/.u2net

# Manually download the u2net.onnx model into that directory
sudo wget -O /var/www/.u2net/u2net.onnx https://github.com/danielgatis/rembg/releases/download/v0.0.0/u2net.onnx
sudo chown www-data:www-data /var/www/.u2net/u2net.onnx
```

---

## 📂 Step 4: Upload Project Files & Set Permissions
1. Upload the entire Toolvio project folder to `/var/www/html/toolvio`.
2. Set file ownership and permissions so Apache can write temporary conversion files to `writable/` and `public/uploads/`:

```bash
# Change folder ownership to the web server user (www-data)
sudo chown -R www-data:www-data /var/www/html/toolvio

# Make writable and public/uploads directories writable
sudo chmod -R 775 /var/www/html/toolvio/writable
sudo chmod -R 775 /var/www/html/toolvio/public/uploads
```

---

## 🌐 Step 5: Configure Apache Virtual Host
Create a new virtual host configuration file for your domain:

```bash
sudo nano /etc/apache2/sites-available/toolvio.conf
```

Paste the following configuration (replace `ServerName` with your domain and point `DocumentRoot` to the project's `public` folder):

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/html/toolvio/public

    <Directory /var/www/html/toolvio/public>
        Options Indexes FollowSymLinks MultiViews
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/toolvio_error.log
    CustomLog ${APACHE_LOG_DIR}/toolvio_access.log combined
</VirtualHost>
```

Enable the new virtual host configuration and restart Apache:
```bash
sudo a2ensite toolvio.conf
sudo a2dissite 000-default.conf
sudo systemctl restart apache2
```

---

## 🗄️ Step 6: Configure MySQL Database
1. Log in to the MySQL shell:
   ```bash
   sudo mysql -u root
   ```
2. Create a new database and user with full privileges:
   ```sql
   CREATE DATABASE online_tools CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'toolvio_user'@'localhost' IDENTIFIED BY 'YourStrongPassword123!';
   GRANT ALL PRIVILEGES ON online_tools.* TO 'toolvio_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```
3. Import the database schema and initial data from your SQL file:
   ```bash
   mysql -u toolvio_user -p online_tools < /path/to/your/database_backup.sql
   ```

---

## ⚙️ Step 7: Configure the `.env` File
Copy CodeIgniter's default `env` file to `.env` and adjust the settings:

```bash
cd /var/www/html/toolvio
cp env .env
nano .env
```

Update the following parameters in `.env`:
```ini
# Set to Production
CI_ENVIRONMENT = production

# Your website's main URL
app.baseURL = 'https://yourdomain.com/'

# VPS Database Configuration
database.default.hostname = localhost
database.default.database = online_tools
database.default.username = toolvio_user
database.default.password = YourStrongPassword123!
database.default.DBDriver = MySQLi
database.default.DBPrefix = 
database.default.port     = 3306
```

*(Note: The `RemoveBackground.php` controller is already configured to automatically detect the `/var/www/v-env/bin/python` binary on a Linux VPS by default.)*

---

## 🧹 Step 8: Set Up Cron Job for Automatic File Cleanup
Toolvio generates temporary files during conversions. To prevent server disk space from filling up, create a cron job to automatically delete expired files (older than 30 minutes) every 5 minutes:

```bash
# Open crontab for the www-data user
sudo crontab -u www-data -e
```

Add the following line at the bottom of the crontab file:
```cron
*/5 * * * * php /var/www/html/toolvio/public/index.php cron cleanup >/dev/null 2>&1
```
Save and exit. This cron job will automatically trigger the cleanup method.

---

## 🔒 Step 9: Install Free SSL (HTTPS via Let's Encrypt Certbot)
Security, AdSense, and user trust require HTTPS. Install a free SSL certificate using Certbot:

```bash
# Install certbot and the Apache plugin
sudo apt install -y certbot python3-certbot-apache

# Generate and install an SSL certificate for your domain
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```
Follow the on-screen prompts and choose the **Redirect** option so all HTTP traffic is automatically redirected to HTTPS.

---

🎉 **Installation Complete!** Your Toolvio website is now live on your VPS with local AI-powered Background Removal (no external API key required), Instagram grid splitter, visual image cropper, database, automated cron cleanup, and secure HTTPS.
