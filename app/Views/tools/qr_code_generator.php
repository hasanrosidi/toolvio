<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="text-white font-weight-bold"><i class="bi bi-qr-code me-2 text-primary"></i>Free QR Code Generator</h1>
        <p class="text-muted">Create custom QR codes instantly for Website Links, Text, WhatsApp messages, or WiFi credentials.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="content-section mb-4">
                <div class="mb-3">
                    <label for="qrText" class="form-label text-white">Enter URL or Text *</label>
                    <input type="text" id="qrText" class="form-control bg-dark text-white border-secondary" placeholder="https://example.com or any text" value="https://toolvio.com">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="qrSize" class="form-label text-white">QR Code Size</label>
                        <select id="qrSize" class="form-select bg-dark text-white border-secondary">
                            <option value="250">Medium (250x250 px)</option>
                            <option value="350" selected>Large (350x350 px)</option>
                            <option value="500">HD Ultra (500x500 px)</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button id="btnGenerateQr" class="btn btn-primary-custom w-100 py-2"><i class="bi bi-gear-fill me-1"></i>Generate QR Code</button>
                    </div>
                </div>

                <!-- Preview Area -->
                <div class="text-center py-4 bg-dark rounded border border-secondary">
                    <div id="qrImageContainer" class="mb-3">
                        <img id="qrImg" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https://toolvio.com" alt="QR Code Preview" class="img-fluid rounded bg-white p-3 shadow" style="max-width: 280px;">
                    </div>
                    <div>
                        <a id="btnDownloadQr" href="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=https://toolvio.com" download="qrcode.png" target="_blank" class="btn btn-accent-custom"><i class="bi bi-download me-1"></i>Download QR Code Image</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var txt = document.getElementById('qrText');
    var size = document.getElementById('qrSize');
    var img = document.getElementById('qrImg');
    var btnDown = document.getElementById('btnDownloadQr');

    function updateQr() {
        var content = txt.value.trim() || 'https://toolvio.com';
        var sz = size.value || '350';
        var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=' + sz + 'x' + sz + '&data=' + encodeURIComponent(content);
        
        img.src = qrUrl;
        btnDown.href = qrUrl;
    }

    document.getElementById('btnGenerateQr').addEventListener('click', updateQr);
});
</script>

<?= $this->endSection() ?>
