# Rekomendasi VPS Hosting Murah & Sesuai untuk Toolvio

Dokumen ini berisi daftar rekomendasi VPS hosting yang murah, andal, dan memiliki spesifikasi yang sesuai untuk menjalankan seluruh fitur website **Toolvio**, khususnya untuk modul komputasi AI offline **Background Remover (`rembg`)**.

---

## 💻 Kebutuhan Spesifikasi Minimum untuk Komputasi AI
*   **Virtualisasi**: KVM (Dedicated RAM & CPU, hindari OpenVZ).
*   **RAM**: Minimum **2 GB RAM** (Sangat direkomendasikan **4 GB RAM** ke atas). Model AI `u2net.onnx` membutuhkan sekitar 1.2 GB RAM saat dimuat ke memori untuk melakukan inferensi pemotongan gambar.
*   **CPU**: 1 vCPU (Direkomendasikan **2 vCPU** ke atas agar server web tidak macet saat ada user memproses background remover).

---

## 🚀 Daftar Rekomendasi Provider VPS Hosting

### 1. Racknerd (Termurah di Dunia - Mulai dari $1.7/bulan)
Racknerd sangat terkenal di komunitas developer (LowEndTalk) sebagai provider VPS KVM dengan harga promo tahunan yang tidak masuk akal murahnya.
*   **Paket**: KVM VPS Promo Tahunan (Annual Special Deals)
*   **Pilihan Harga & Spesifikasi**:
    *   **2 GB RAM**, 2 vCPU, 30 GB SSD, 2500 GB Bandwidth: **± $20.98 / TAHUN** (Hanya sekitar **Rp 27.000 / bulan**).
    *   **3 GB RAM**, 2 vCPU, 45 GB SSD, 5000 GB Bandwidth: **± $28.80 / TAHUN** (Hanya sekitar **Rp 38.000 / bulan**).
*   **Lokasi Server**: Los Angeles, San Jose, Seattle, New York.
*   **Kekurangan**: Server berada di Amerika Serikat, jadi waktu upload/download file untuk pengunjung Indonesia sedikit lebih lama dibanding server Singapura.

### 2. IDCloudHost (Lokal Indonesia - Mulai dari Rp 50.000/bulan)
Jika Anda menginginkan server berlokasi di Jakarta atau Singapura dengan harga sangat terjangkau, pembayaran lokal, dan sistem *hourly billing* (bayar sesuai penggunaan per jam).
*   **Pilihan Harga & Spesifikasi**:
    *   **2 GB RAM**, 1 vCPU, 40 GB SSD: **Rp 50.000 / bulan** (Sekitar **$3.10 / bulan**).
    *   **4 GB RAM**, 2 vCPU, 60 GB SSD: **Rp 100.000 / bulan** (Sekitar **$6.25 / bulan**).
*   **Lokasi Server**: Jakarta & Singapura.
*   **Kelebihan**: Latensi super rendah untuk pengunjung Indonesia, pembayaran via QRIS/Transfer Bank Lokal.

### 3. OVHcloud Starter (Provider Global Terbesar - Mulai dari $4.2/bulan)
OVH adalah salah satu perusahaan hosting terbesar di Eropa yang terkenal sangat stabil dan memiliki perlindungan Anti-DDoS terbaik di kelasnya.
*   **Paket**: VPS Starter
*   **Spesifikasi**: 1 vCPU, 2 GB RAM, 20 GB SATA SSD, Unmetered Bandwidth.
*   **Estimasi Harga**: **$4.20 / bulan** (Sekitar **Rp 68.000 / bulan**).
*   **Lokasi Server**: Singapura, Australia, Amerika Serikat, Eropa.
*   **Kelebihan**: Memiliki lokasi datacenter di Singapura dengan harga flat tanpa tambahan biaya tersembunyi.

### 4. Niagahoster / Hostinger (KVM Lokal - Mulai dari Rp 90.000/bulan)
*   **Paket**: KVM 2
*   **Spesifikasi**: 2 vCPU, 4 GB RAM, 80 GB NVMe Storage.
*   **Estimasi Harga**: ± Rp 90.000 - Rp 110.000 / bulan.
*   **Lokasi Server**: Singapura atau Jakarta.

### 5. Contabo (Spesifikasi Terbesar - Mulai dari Rp 100.000/bulan)
*   **Paket**: Cloud VPS S
*   **Spesifikasi**: 4 vCPU, 8 GB RAM, 50 GB NVMe / 200 GB SSD Storage.
*   **Estimasi Harga**: Sekitar Rp 100.000 - Rp 140.000 / bulan.
*   **Lokasi Server**: Singapura, Jerman, Amerika Serikat.

---

## 💡 Tips Pengelolaan VPS untuk Toolvio
1.  **Pilih Server Lokasi Singapura atau Jakarta**: Jika sebagian besar target pengunjung Anda adalah orang Indonesia. Ini akan meminimalkan waktu tunggu (*latency*) saat pengunggahan dan pengunduhan berkas.
2.  **Manajemen Folder Temporary**: Pastikan script Cron Job pembersihan berkas konversi (yang ada di panduan instalasi) aktif, agar penyimpanan (*disk space*) VPS Anda tidak penuh oleh file temporary hasil unggahan user.
3.  **Matikan Log Python jika Tidak Dibutuhkan**: Log output Python yang terlalu besar dapat memakan ruang SSD di VPS Anda. Pastikan sistem berjalan lancar lalu biarkan PHP hanya mencatat log jika terjadi error (`log_message('error', ...)`).
