<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="text-white font-weight-bold"><i class="bi bi-fonts me-2 text-primary"></i>Text Case Converter</h1>
        <p class="text-muted">Instantly convert your text to UPPERCASE, lowercase, Title Case, Sentence case, or Slug-case.</p>
    </div>

    <!-- Textarea -->
    <div class="content-section mb-4">
        <textarea id="caseTextInput" class="form-control bg-dark text-white border-secondary mb-3" rows="8" placeholder="Type or paste your text here to convert case..."></textarea>
        
        <div class="d-flex flex-wrap gap-2 mb-3">
            <button id="btnUpper" class="btn btn-primary-custom btn-sm">UPPERCASE</button>
            <button id="btnLower" class="btn btn-primary-custom btn-sm">lowercase</button>
            <button id="btnTitle" class="btn btn-primary-custom btn-sm">Title Case</button>
            <button id="btnSentence" class="btn btn-primary-custom btn-sm">Sentence case</button>
            <button id="btnSlug" class="btn btn-outline-custom btn-sm">slug-case</button>
            <button id="btnCamel" class="btn btn-outline-custom btn-sm">camelCase</button>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <button id="btnClearCase" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Clear Text</button>
            <button id="btnCopyCase" class="btn btn-success btn-sm"><i class="bi bi-clipboard me-1"></i>Copy Converted Text</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var txt = document.getElementById('caseTextInput');

    document.getElementById('btnUpper').addEventListener('click', function() {
        txt.value = txt.value.toUpperCase();
    });

    document.getElementById('btnLower').addEventListener('click', function() {
        txt.value = txt.value.toLowerCase();
    });

    document.getElementById('btnTitle').addEventListener('click', function() {
        txt.value = txt.value.toLowerCase().replace(/\b\w/g, function(l) { return l.toUpperCase(); });
    });

    document.getElementById('btnSentence').addEventListener('click', function() {
        txt.value = txt.value.toLowerCase().replace(/(^\s*|\.\s*)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
    });

    document.getElementById('btnSlug').addEventListener('click', function() {
        txt.value = txt.value.toLowerCase().trim().replace(/[^\w\s-]/g, '').replace(/[\s_-]+/g, '-').replace(/^-+|-+$/g, '');
    });

    document.getElementById('btnCamel').addEventListener('click', function() {
        txt.value = txt.value.toLowerCase().replace(/[^a-zA-Z0-9]+(.)/g, function(m, chr) { return chr.toUpperCase(); });
    });

    document.getElementById('btnClearCase').addEventListener('click', function() {
        txt.value = '';
    });

    document.getElementById('btnCopyCase').addEventListener('click', function() {
        txt.select();
        navigator.clipboard.writeText(txt.value);
        alert('Converted text copied to clipboard!');
    });
});
</script>

<?= $this->endSection() ?>
