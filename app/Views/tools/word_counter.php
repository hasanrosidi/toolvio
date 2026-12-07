<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="text-white font-weight-bold"><i class="bi bi-type-italic me-2 text-primary"></i>Word & Character Counter</h1>
        <p class="text-muted">Count words, characters, sentences, paragraphs, and reading time in real-time as you type.</p>
    </div>

    <!-- Live Counter Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">Words</div>
                <div id="cnt_words" class="h2 text-primary font-weight-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">Characters</div>
                <div id="cnt_chars" class="h2 text-white font-weight-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">No Spaces</div>
                <div id="cnt_chars_nospace" class="h2 text-accent font-weight-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">Sentences</div>
                <div id="cnt_sentences" class="h2 text-success font-weight-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">Paragraphs</div>
                <div id="cnt_paragraphs" class="h2 text-warning font-weight-bold mb-0">0</div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="content-section text-center py-3">
                <div class="small text-muted mb-1">Reading Time</div>
                <div id="cnt_reading_time" class="h2 text-info font-weight-bold mb-0">0 sec</div>
            </div>
        </div>
    </div>

    <!-- Textarea -->
    <div class="content-section mb-4">
        <textarea id="textInput" class="form-control bg-dark text-white border-secondary" rows="10" placeholder="Type or paste your text here to count words and characters..."></textarea>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <button id="btnClearText" class="btn btn-outline-custom btn-sm"><i class="bi bi-trash me-1"></i>Clear Text</button>
            <button id="btnCopyText" class="btn btn-primary-custom btn-sm"><i class="bi bi-clipboard me-1"></i>Copy Text</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var txt = document.getElementById('textInput');
    
    function updateCounts() {
        var val = txt.value;
        
        // Characters
        var chars = val.length;
        var charsNoSpace = val.replace(/\s/g, '').length;
        
        // Words
        var trimmed = val.trim();
        var words = trimmed ? trimmed.split(/\s+/).length : 0;
        
        // Sentences
        var sentences = trimmed ? (val.match(/[.!?]+(?=\s|$)/g) || []).length : 0;
        if (words > 0 && sentences === 0) sentences = 1;
        
        // Paragraphs
        var paragraphs = trimmed ? val.split(/\n+/).filter(function(p) { return p.trim().length > 0; }).length : 0;
        
        // Reading time (average 200 words per minute)
        var seconds = Math.ceil((words / 200) * 60);
        var readTime = (seconds < 60) ? seconds + ' sec' : Math.ceil(seconds / 60) + ' min';

        document.getElementById('cnt_words').innerText = words.toLocaleString();
        document.getElementById('cnt_chars').innerText = chars.toLocaleString();
        document.getElementById('cnt_chars_nospace').innerText = charsNoSpace.toLocaleString();
        document.getElementById('cnt_sentences').innerText = sentences.toLocaleString();
        document.getElementById('cnt_paragraphs').innerText = paragraphs.toLocaleString();
        document.getElementById('cnt_reading_time').innerText = readTime;
    }

    txt.addEventListener('input', updateCounts);

    document.getElementById('btnClearText').addEventListener('click', function() {
        txt.value = '';
        updateCounts();
    });

    document.getElementById('btnCopyText').addEventListener('click', function() {
        txt.select();
        navigator.clipboard.writeText(txt.value);
        alert('Text copied to clipboard!');
    });
});
</script>

<?= $this->endSection() ?>
