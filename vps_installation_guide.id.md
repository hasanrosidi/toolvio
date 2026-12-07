# Panduan Lengkap Instalasi Toolvio pada Hosting VPS Linux (Ubuntu 22.04 / 24.04 LTS)

> **Bahasa:** [English](vps_installation_guide.md) | Bahasa Indonesia

Panduan teknis ini menjelaskan langkah demi langkah untuk melakukan deploy dan konfigurasi website **Toolvio** pada server VPS Linux dengan LAMP/LEMP Stack, lengkap dengan setup engine AI Background Remover secara offline.

---

## 🛠️ Persyaratan Sistem Minimum
- **OS**: Ubuntu 22.04 LTS atau Ubuntu 24.04 LTS
- **Spesifikasi**: Minimum 2 GB RAM (Rekomendasi 4 GB RAM untuk kelancaran model AI u2net)
- **Web Server**: Apache2 atau Nginx
- **Engine**: PHP 8.1 / 8.2 / 8.3 & MySQL/MariaDB
- **AI Backend**: Python 3.10+ & library `rembg[cpu]`

---

## 📋 Langkah 1: Update Server & Instalasi Dependensi Sistem
Hubungkan SSH Anda ke server VPS, kemudian jalankan perintah untuk memperbarui paket sistem dan memasang pustaka pendukung:

```bash
# Update repository
sudo apt update && sudo apt upgrade -y

# Install dependensi sistem dasar dan python
sudo apt install -y python3-pip python3-venv python3-dev build-essential \
libgl1-mesa-glx libglib2.0-0 git unzip curl
```

---

## 🐘 Langkah 2: Instalasi Apache/Nginx, PHP, dan Database
Pilih salah satu web server (Apache atau Nginx). Di bawah ini menggunakan **Apache2** (paling umum dan mudah mendukung `.htaccess` CodeIgniter 4):

```bash
# 1. Install Apache & MySQL
sudo apt install -y apache2 mysql-server

# 2. Install PHP dan Ekstensi yang Dibutuhkan CodeIgniter 4
sudo apt install -y php php-cli php-fpm php-mysql php-intl php-mbstring \
php-curl php-xml php-gd php-zip php-json

# 3. Aktifkan modul rewrite Apache (Sangat Penting untuk routing CI4)
sudo a2enmod rewrite
sudo systemctl restart apache2
```

---

## 🐍 Langkah 3: Setup Virtual Environment Python & AI rembg
Agar model AI Background Remover u2net dapat bekerja secara lokal tanpa API key eksternal, setup Python virtualenv di direktori `/var/www/v-env`:

```bash
# 1. Buat folder v-env dan atur kepemilikan awal
sudo mkdir -p /var/www/v-env
sudo chown -R $USER:$USER /var/www/v-env

# 2. Buat virtual environment python
python3 -m venv /var/www/v-env

# 3. Aktifkan virtual environment
source /var/www/v-env/bin/activate

# 4. Pasang library rembg dengan CPU backend (onnxruntime) & Pillow
pip install --upgrade pip
pip install "rembg[cpu]" pillow

# 5. Keluar dari virtual environment
deactivate
```

### Download Model AI u2net secara Manual (Opsional & Direkomendasikan)
Agar saat user menggunakan tool untuk pertama kalinya tidak lambat karena server harus mengunduh file model 170MB, kita buat folder `.u2net` untuk user web server (`www-data`):

```bash
# Buat direktori home untuk www-data jika belum ada, lalu buat folder cache .u2net
sudo mkdir -p /var/www/.u2net
sudo chown -R www-data:www-data /var/www/.u2net

# Unduh model u2net.onnx secara manual ke direktori tersebut
sudo wget -O /var/www/.u2net/u2net.onnx https://github.com/danielgatis/rembg/releases/download/v0.0.0/u2net.onnx
sudo chown www-data:www-data /var/www/.u2net/u2net.onnx
```

---

## 📂 Langkah 4: Upload File Project & Atur Permission
1. Unggah seluruh isi folder project Toolvio Anda ke `/var/www/html/toolvio`.
2. Atur hak akses kepemilikan file agar Apache dapat menulis file temporary hasil konversi ke dalam direktori `writable/` dan `public/uploads/`:

```bash
# Ubah kepemilikan folder ke user web server (www-data)
sudo chown -R www-data:www-data /var/www/html/toolvio

# Atur permission folder writable dan public/uploads agar bisa ditulis (Writable)
sudo chmod -R 775 /var/www/html/toolvio/writable
sudo chmod -R 775 /var/www/html/toolvio/public/uploads
```

---

## 🌐 Langkah 5: Konfigurasi Virtual Host Apache
Buat berkas konfigurasi baru untuk domain Anda:

```bash
sudo nano /etc/apache2/sites-available/toolvio.conf
```

Tempel konfigurasi berikut (sesuaikan `ServerName` dengan domain Anda, arahkan `DocumentRoot` ke folder `public` project):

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

Aktifkan konfigurasi virtual host baru dan restart web server:
```bash
sudo a2ensite toolvio.conf
sudo a2dissite 000-default.conf
sudo systemctl restart apache2
```

---

## 🗄️ Langkah 6: Konfigurasi Database MySQL
1. Masuk ke terminal MySQL:
   ```bash
   sudo mysql -u root
   ```
2. Buat database baru dan user baru dengan akses penuh:
   ```sql
   CREATE DATABASE online_tools CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'toolvio_user'@'localhost' IDENTIFIED BY 'PasswordKuatAnda123!';
   GRANT ALL PRIVILEGES ON online_tools.* TO 'toolvio_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```
3. Import skema dan data awal dari database local Anda menggunakan file SQL ekspor:
   ```bash
   mysql -u toolvio_user -p online_tools < /path/to/your/database_backup.sql
   ```

---

## ⚙️ Langkah 7: Konfigurasi Berkas `.env`
Salin berkas `env` bawaan CodeIgniter menjadi `.env` lalu sesuaikan pengaturannya:

```bash
cd /var/www/html/toolvio
cp env .env
nano .env
```

Sesuaikan parameter berikut di dalam file `.env`:
```ini
# Atur ke Production
CI_ENVIRONMENT = production

# URL Utama Website Anda
app.baseURL = 'https://yourdomain.com/'

# Konfigurasi Database VPS
database.default.hostname = localhost
database.default.database = online_tools
database.default.username = toolvio_user
database.default.password = PasswordKuatAnda123!
database.default.DBDriver = MySQLi
database.default.DBPrefix = 
database.default.port     = 3306
```

*(Catatan: Controller `RemoveBackground.php` sudah otomatis dikonfigurasi untuk mendeteksi python binary `/var/www/v-env/bin/python` di VPS secara default).*

---

## 🧹 Langkah 8: Setup Cron Job untuk Cleanup Berkas Otomatis
Sistem Toolvio menghasilkan file temporary hasil konversi. Agar disk server tidak penuh, buat cron job untuk menghapus berkas-berkas lama (lebih dari 30 menit) secara otomatis setiap 5 menit:

```bash
# Buka crontab untuk user www-data
sudo crontab -u www-data -e
```

Tambahkan baris berikut di baris paling bawah berkas crontab:
```cron
*/5 * * * * php /var/www/html/toolvio/public/index.php cron cleanup >/dev/null 2>&1
```
Simpan dan keluar. Cron job ini akan memicu method pembersihan secara otomatis.

---

## 🔒 Langkah 9: Pasang SSL Gratis (HTTPS Certbot Let's Encrypt)
Keamanan AdSense & User require HTTPS. Pasang SSL gratis menggunakan Certbot:

```bash
# Install certbot dan modul apache
sudo apt install -y certbot python3-certbot-apache

# Generate dan pasang sertifikat SSL untuk domain Anda
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```
Ikuti petunjuk di layar, pilih opsi **Redirect** agar seluruh lalu lintas HTTP diarahkan secara otomatis ke HTTPS.

---

🎉 **Instalasi Selesai!** Website Toolvio Anda kini sudah aktif di VPS dengan fitur Background Remover bertenaga AI lokal (tanpa API Key luar), pemotong grid Instagram, visual cropper, database, cron cleanup, dan protokol HTTPS yang aman.
