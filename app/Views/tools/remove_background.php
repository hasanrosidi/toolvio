<?= $this->extend('layouts/main') ?>
 
<?= $this->section('content') ?>
 
<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="text-white font-weight-bold"><i class="bi bi-person-bounding-box me-2 text-primary"></i>AI Image Background Remover</h1>
        <p class="text-muted">High-precision AI Neural Network background removal powered by python rembg (u2net).</p>
    </div>
 
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="content-section mb-4">
                <!-- Dropzone Area -->
                <div id="uploadBox" class="border border-dashed border-secondary rounded p-5 text-center bg-dark mb-4" style="cursor: pointer;">
                    <i class="bi bi-cloud-arrow-up display-4 text-primary mb-3 d-block"></i>
                    <h5 class="text-white mb-2">Choose Image or Drag & Drop Here</h5>
                    <p class="text-muted small mb-0">Supports JPG, JPEG, PNG, and WebP images up to 15MB. AI automatically isolates mountains, animals, products, and portraits.</p>
                    <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp" class="d-none">
                </div>

                <!-- Selected File Info Card -->
                <div id="fileInfoCard" class="card p-3 mb-4 border-secondary text-white" style="display: none; background: var(--bg-card); border: 1px solid var(--border-color) !important;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-image text-primary display-6 me-3"></i>
                            <div>
                                <h6 class="mb-1" id="selectedFileName">filename.jpg</h6>
                                <span class="text-muted small" id="selectedFileSize">0 KB</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm" id="btnRemoveFile"><i class="bi bi-trash"></i></button>
                    </div>
                </div>

                <!-- Captcha Section -->
                <div class="row justify-content-center mb-4" id="captchaSection" style="display: none;">
                    <div class="col-md-6 text-center">
                        <div class="card p-3 border-secondary" style="background: var(--bg-card); border: 1px solid var(--border-color) !important; border-radius: var(--radius-lg);">
                            <label for="toolCaptcha" class="form-label text-white fw-bold mb-2">Security Check</label>
                            <div class="input-group justify-content-center mx-auto" style="max-width: 300px;">
                                <span class="input-group-text bg-dark text-white border-secondary fw-bold" id="captchaQuestion"><?= $captcha_question ?> = ?</span>
                                <input type="text" class="form-control bg-dark text-white border-secondary text-center fw-bold" id="toolCaptcha" placeholder="Answer">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button to Process -->
                <div class="text-center mb-4" id="submitAction" style="display: none;">
                    <button type="button" class="btn btn-primary-custom px-5 py-2.5 btn-lg font-weight-bold" id="btnSubmit">
                        <i class="bi bi-magic me-2"></i>Remove Background
                    </button>
                </div>
 
                <!-- Processing Spinner Overlay -->
                <div id="loadingOverlay" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-primary mb-3" style="width: 3.5rem; height: 3.5rem;" role="status">
                        <span class="visually-hidden">AI Processing...</span>
                    </div>
                    <h5 class="text-white mb-1"><i class="bi bi-cpu me-2 text-accent"></i>AI Server is Isolating Subject...</h5>
                    <p class="text-muted small">Removing complex background objects, sky, reflections, and rendering pixels.</p>
                </div>
 
                <!-- Control Panel (Hidden until processed) -->
                <div id="processSection" style="display: none;">
                    <style>
                    .checkerboard-bg {
                        background-image: linear-gradient(45deg, #161829 25%, transparent 25%), 
                                          linear-gradient(-45deg, #161829 25%, transparent 25%), 
                                          linear-gradient(45deg, transparent 75%, #161829 75%), 
                                          linear-gradient(-45deg, transparent 75%, #161829 75%);
                        background-size: 20px 20px;
                        background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
                        background-color: #1e2035;
                    }
                    .compare-container {
                        position: relative;
                        width: 100%;
                        overflow: hidden;
                        border-radius: var(--radius-lg);
                        border: 1px solid rgba(255,255,255,0.08);
                        background-color: #161829;
                    }
                    .compare-container img {
                        max-height: 450px;
                        width: 100%;
                        object-fit: contain;
                        display: block;
                        pointer-events: none;
                        -webkit-user-drag: none;
                    }
                    .compare-handle-circle {
                        width: 40px;
                        height: 40px;
                        border-radius: 50%;
                        background: var(--primary);
                        color: #fff;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.4);
                        border: 2.5px solid #fff;
                        transition: transform 0.15s ease, background-color 0.15s ease;
                    }
                    .compare-handle-circle:hover {
                        transform: scale(1.1);
                        background-color: var(--primary-light);
                    }
                    </style>
 
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-8">
                            <div class="compare-wrapper position-relative mx-auto" style="max-width: 600px; user-select: none; -webkit-user-select: none;">
                                <!-- Image Compare Slider -->
                                <div class="compare-container">
                                    <!-- Background: Original (Before) -->
                                    <img id="imgOriginal" class="img-fluid w-100" alt="Original Photo">
                                    
                                    <!-- Foreground overlay: Result (After) -->
                                    <div id="compareOverlay" class="checkerboard-bg" style="position: absolute; top: 0; left: 0; width: 50%; height: 100%; overflow: hidden; border-right: 3px solid var(--primary);">
                                        <img id="imgResult" alt="Clean Result">
                                    </div>
                                    
                                    <!-- Slider Handle -->
                                    <div id="compareHandle" style="position: absolute; top: 0; bottom: 0; left: 50%; width: 40px; margin-left: -20px; cursor: ew-resize; display: flex; align-items: center; justify-content: center; z-index: 10;">
                                        <div class="compare-handle-circle">
                                            <i class="bi bi-arrows-left-right"></i>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between mt-2 px-1">
                                    <span class="text-white small fw-bold"><i class="bi bi-arrow-left me-1" style="color:var(--primary);"></i>Clean AI Result</span>
                                    <span class="text-muted small fw-bold">Original Photo<i class="bi bi-arrow-right ms-1"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- Background Color Options -->
                    <div class="row g-3 mb-4 justify-content-center">
                        <div class="col-md-10 text-center">
                            <label class="form-label text-white mb-2">Background Style / Pass Photo Color</label>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-bg-opt active" data-bg="transparent"><i class="bi bi-grid-3x3-gap me-1"></i>Transparent PNG</button>
                                <button type="button" class="btn btn-outline-custom btn-sm btn-bg-opt" data-bg="#FFFFFF">White Background</button>
                                <button type="button" class="btn btn-outline-custom btn-sm btn-bg-opt" data-bg="#0055FF">Blue (Pass Photo)</button>
                                <button type="button" class="btn btn-outline-custom btn-sm btn-bg-opt" data-bg="#FF0000">Red (Pass Photo)</button>
                                <button type="button" class="btn btn-outline-custom btn-sm btn-bg-opt" data-bg="#000000">Black</button>
                            </div>
                        </div>
                    </div>
 
                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-center gap-3">
                        <button id="btnReset" class="btn btn-outline-custom px-4"><i class="bi bi-arrow-counterclockwise me-1"></i>Upload Another Photo</button>
                        <a id="btnDownload" class="btn btn-primary-custom px-5 py-2 text-decoration-none" href="#" download><i class="bi bi-download me-1"></i>Download Clean Result (PNG)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
<!-- Toast Message Alert container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="validationToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage">
                Error message goes here.
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var uploadBox = document.getElementById('uploadBox');
    var fileInput = document.getElementById('fileInput');
    var fileInfoCard = document.getElementById('fileInfoCard');
    var selectedFileName = document.getElementById('selectedFileName');
    var selectedFileSize = document.getElementById('selectedFileSize');
    var btnRemoveFile = document.getElementById('btnRemoveFile');
    
    var captchaSection = document.getElementById('captchaSection');
    var toolCaptcha = document.getElementById('toolCaptcha');
    var submitAction = document.getElementById('submitAction');
    var btnSubmit = document.getElementById('btnSubmit');
    
    var loadingOverlay = document.getElementById('loadingOverlay');
    var processSection = document.getElementById('processSection');
    var imgOriginal = document.getElementById('imgOriginal');
    var imgResult = document.getElementById('imgResult');
    var btnDownload = document.getElementById('btnDownload');
    var btnReset = document.getElementById('btnReset');
 
    var compareOverlay = document.getElementById('compareOverlay');
    var compareHandle = document.getElementById('compareHandle');
    var isDragging = false;
 
    var selectedFile = null;
    var currentBg = 'transparent';
    var downloadUrl = '';
 
    uploadBox.addEventListener('click', function() { fileInput.click(); });
 
    uploadBox.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadBox.classList.add('border-primary');
    });
 
    uploadBox.addEventListener('dragleave', function() {
        uploadBox.classList.remove('border-primary');
    });
 
    uploadBox.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadBox.classList.remove('border-primary');
        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });
 
    fileInput.addEventListener('change', function() {
        if (fileInput.files.length > 0) {
            handleFile(fileInput.files[0]);
        }
    });
 
    btnRemoveFile.addEventListener('click', function() {
        resetUpload();
    });

    function showValidationToast(msg) {
        var toastEl = document.getElementById('validationToast');
        document.getElementById('toastMessage').innerText = msg;
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    function handleFile(file) {
        if (!file.type.match('image.*')) {
            showValidationToast('Please select a valid image file (JPG, JPEG, PNG, or WebP).');
            return;
        }
        
        selectedFile = file;
        selectedFileName.innerText = file.name;
        selectedFileSize.innerText = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        
        uploadBox.style.display = 'none';
        fileInfoCard.style.display = 'block';
        captchaSection.style.display = 'block';
        submitAction.style.display = 'block';
        toolCaptcha.value = '';
    }
 
    function resetUpload() {
        selectedFile = null;
        fileInput.value = '';
        uploadBox.style.display = 'block';
        fileInfoCard.style.display = 'none';
        captchaSection.style.display = 'none';
        submitAction.style.display = 'none';
    }

    // Submit request to server side Python backend
    btnSubmit.addEventListener('click', function() {
        if (!selectedFile) return;

        var captchaVal = toolCaptcha.value.trim();
        if (!captchaVal) {
            showValidationToast('Please complete the security check (Captcha).');
            toolCaptcha.focus();
            return;
        }

        // Prepare Form Data
        var formData = new FormData();
        formData.append('files[]', selectedFile);
        formData.append('captcha', captchaVal);
        
        // Add CSRF Token
        var csrfName = document.querySelector('meta[name="csrf-name"]');
        var csrfHash = document.querySelector('meta[name="csrf-hash"]');
        if (csrfName && csrfHash) {
            formData.append(csrfName.content, csrfHash.content);
        }

        // Show loading state
        fileInfoCard.style.display = 'none';
        captchaSection.style.display = 'none';
        submitAction.style.display = 'none';
        loadingOverlay.style.display = 'block';

        var xhr = new XMLHttpRequest();
        xhr.open('POST', siteUrl + 'remove-background/process', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onload = function() {
            try {
                var response = JSON.parse(xhr.responseText);
                
                // Update CSRF token hash
                if (response.csrf_hash && csrfHash) {
                    csrfHash.content = response.csrf_hash;
                }

                // Update captcha question if returned
                if (response.new_captcha) {
                    var qElem = document.getElementById('captchaQuestion');
                    var cInput = document.getElementById('toolCaptcha');
                    if (qElem) {
                        qElem.innerText = response.new_captcha + ' = ?';
                    }
                    if (cInput) {
                        cInput.value = '';
                    }
                }

                if (xhr.status === 200 && response.success) {
                    downloadUrl = response.download_url;
                    
                    // Show comparison UI
                    var originalUrl = URL.createObjectURL(selectedFile);
                    imgOriginal.src = originalUrl;
                    imgResult.src = downloadUrl;
                    btnDownload.href = downloadUrl;

                    loadingOverlay.style.display = 'none';
                    processSection.style.display = 'block';
                    updateOverlayBackground();

                    setTimeout(function() {
                        resizeCompareImage();
                        var rect = imgOriginal.getBoundingClientRect();
                        setSliderPosition(rect.left + (rect.width / 2));
                    }, 200);

                } else {
                    loadingOverlay.style.display = 'none';
                    fileInfoCard.style.display = 'block';
                    captchaSection.style.display = 'block';
                    submitAction.style.display = 'block';
                    showValidationToast(response.message || 'Background removal failed. Please try again.');
                }
            } catch (err) {
                loadingOverlay.style.display = 'none';
                fileInfoCard.style.display = 'block';
                captchaSection.style.display = 'block';
                submitAction.style.display = 'block';
                showValidationToast('An unexpected server error occurred.');
            }
        };

        xhr.onerror = function() {
            loadingOverlay.style.display = 'none';
            fileInfoCard.style.display = 'block';
            captchaSection.style.display = 'block';
            submitAction.style.display = 'block';
            showValidationToast('Network error occurred. Please check your connection.');
        };

        xhr.send(formData);
    });

    // Image compare slider logic
    function resizeCompareImage() {
        if (!imgOriginal) return;
        var rect = imgOriginal.getBoundingClientRect();
        imgResult.style.width = rect.width + 'px';
        imgResult.style.height = rect.height + 'px';
    }
 
    function setSliderPosition(x) {
        if (!imgOriginal) return;
        var rect = imgOriginal.getBoundingClientRect();
        var containerWidth = rect.width;
        
        var relativeX = x - rect.left;
        relativeX = Math.max(0, Math.min(containerWidth, relativeX));
        
        var pct = (relativeX / containerWidth) * 100;
        
        compareOverlay.style.width = pct + '%';
        compareHandle.style.left = pct + '%';
    }
 
    function getEventX(e) {
        if (e.touches && e.touches.length > 0) {
            return e.touches[0].clientX;
        }
        return e.clientX;
    }
 
    function updateOverlayBackground() {
        // Since canvasResult is replaced with imgResult, we update color on compareOverlay background
        if (currentBg === 'transparent') {
            compareOverlay.classList.add('checkerboard-bg');
            compareOverlay.style.backgroundColor = '';
        } else {
            compareOverlay.classList.remove('checkerboard-bg');
            compareOverlay.style.backgroundColor = currentBg;
        }
    }
 
    // Slider Drag & Swipe events
    compareHandle.addEventListener('mousedown', function(e) {
        isDragging = true;
        e.preventDefault();
    });
 
    window.addEventListener('mouseup', function() {
        isDragging = false;
    });
 
    window.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        setSliderPosition(getEventX(e));
    });
 
    compareHandle.addEventListener('touchstart', function(e) {
        isDragging = true;
    });
 
    window.addEventListener('touchend', function() {
        isDragging = false;
    });
 
    window.addEventListener('touchmove', function(e) {
        if (!isDragging) return;
        setSliderPosition(getEventX(e));
    });
 
    var compareContainer = document.querySelector('.compare-container');
    if (compareContainer) {
        compareContainer.addEventListener('click', function(e) {
            if (e.target.closest('#compareHandle')) return;
            setSliderPosition(getEventX(e));
        });
    }
 
    imgOriginal.addEventListener('load', function() {
        resizeCompareImage();
        var rect = imgOriginal.getBoundingClientRect();
        setSliderPosition(rect.left + (rect.width / 2));
    });
 
    window.addEventListener('resize', resizeCompareImage);
 
    // Handle background style buttons
    var bgBtns = document.querySelectorAll('.btn-bg-opt');
    bgBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            bgBtns.forEach(function(b) { b.classList.remove('active', 'btn-outline-primary'); b.classList.add('btn-outline-custom'); });
            btn.classList.add('active', 'btn-outline-primary');
            btn.classList.remove('btn-outline-custom');
 
            currentBg = btn.getAttribute('data-bg');
            updateOverlayBackground();
        });
    });
 
    btnReset.addEventListener('click', function() {
        window.location.reload();
    });
});
</script>
 
<?= $this->endSection() ?>
