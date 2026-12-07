/**
 * Toolvio - Tool Page JavaScript
 * Handles: file upload, drag & drop, processing, download
 */
(function () {
    'use strict';

    var uploadArea, fileInput, fileList, processBtn, processingArea, downloadArea;
    var selectedFiles = [];
    var toolSlug = '';
    var maxFiles = 1;
    var maxFileSizeMb = 10;
    var allowedExtensions = [];

    /**
     * Initialize tool page
     */
    function initToolPage(config) {
        toolSlug = config.slug || '';
        maxFiles = config.maxFiles || 1;
        maxFileSizeMb = config.maxFileSizeMb || 10;
        allowedExtensions = (config.allowedExtensions || '').split(',').map(function (e) { return e.trim().toLowerCase(); });

        uploadArea = document.getElementById('uploadArea');
        fileInput = document.getElementById('fileInput');
        fileList = document.getElementById('fileList');
        processBtn = document.getElementById('processBtn');
        processingArea = document.getElementById('processingArea');
        downloadArea = document.getElementById('downloadArea');

        if (!uploadArea || !fileInput) return;

        // Click to upload
        uploadArea.addEventListener('click', function (e) {
            if (e.target.closest('.file-item') || e.target.closest('.file-remove')) return;
            fileInput.click();
        });

        // File input change
        fileInput.addEventListener('change', function () {
            addFiles(this.files);
            this.value = '';
        });

        // Drag and drop
        uploadArea.addEventListener('dragover', function (e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.add('drag-over');
        });

        uploadArea.addEventListener('dragleave', function (e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('drag-over');
        });

        uploadArea.addEventListener('drop', function (e) {
            e.preventDefault();
            e.stopPropagation();
            this.classList.remove('drag-over');
            addFiles(e.dataTransfer.files);
        });

        // Process button
        if (processBtn) {
            processBtn.addEventListener('click', function () {
                processFiles();
            });
        }
    }

    /**
     * Add files with validation
     */
    function addFiles(fileArray) {
        for (var i = 0; i < fileArray.length; i++) {
            var file = fileArray[i];

            // Check max files
            if (selectedFiles.length >= maxFiles) {
                showToast('Maximum ' + maxFiles + ' file(s) allowed.', 'warning');
                break;
            }

            // Check extension
            var ext = file.name.split('.').pop().toLowerCase();
            if (allowedExtensions.length > 0 && allowedExtensions[0] !== '' && allowedExtensions.indexOf(ext) === -1) {
                showToast('File type .' + ext + ' is not allowed. Accepted: ' + allowedExtensions.join(', '), 'error');
                continue;
            }

            // Check file size
            if (file.size > maxFileSizeMb * 1024 * 1024) {
                showToast('File "' + file.name + '" exceeds the maximum size of ' + maxFileSizeMb + ' MB.', 'error');
                continue;
            }

            selectedFiles.push(file);
        }

        renderFileList();
        toggleProcessBtn();

        if (typeof window.onFileSelected === 'function') {
            window.onFileSelected(selectedFiles);
        }
    }

    /**
     * Render file list
     */
    function renderFileList() {
        if (!fileList) return;

        if (selectedFiles.length === 0) {
            fileList.innerHTML = '';
            fileList.style.display = 'none';
            return;
        }

        fileList.style.display = 'block';
        var html = '';
        for (var i = 0; i < selectedFiles.length; i++) {
            var f = selectedFiles[i];
            var ext = f.name.split('.').pop().toLowerCase();
            var iconClass = ext === 'pdf' ? 'bi-file-earmark-pdf' : 'bi-file-earmark-image';

            html += '<li class="file-item" data-index="' + i + '">' +
                (maxFiles > 1 ? '<span class="drag-handle"><i class="bi bi-grip-vertical"></i></span>' : '') +
                '<div class="file-icon"><i class="bi ' + iconClass + '"></i></div>' +
                '<div class="file-info">' +
                    '<div class="file-name" title="' + escapeHtml(f.name) + '">' + escapeHtml(f.name) + '</div>' +
                    '<div class="file-size">' + formatFileSize(f.size) + '</div>' +
                '</div>' +
                '<button type="button" class="file-remove" onclick="ToolUploader.removeFile(' + i + ')" title="Remove file">' +
                    '<i class="bi bi-x-lg"></i>' +
                '</button>' +
                '</li>';
        }
        fileList.innerHTML = html;

        // Enable drag reorder if multiple files allowed
        if (maxFiles > 1 && selectedFiles.length > 1) {
            enableDragReorder();
        }
    }

    /**
     * Remove file at index
     */
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        renderFileList();
        toggleProcessBtn();

        if (typeof window.onFileSelected === 'function') {
            window.onFileSelected(selectedFiles);
        }
    }

    /**
     * Toggle process button visibility
     */
    function toggleProcessBtn() {
        var captchaSec = document.getElementById('captchaSection');
        if (processBtn) {
            processBtn.style.display = selectedFiles.length > 0 ? 'inline-block' : 'none';
        }
        if (captchaSec) {
            captchaSec.style.display = selectedFiles.length > 0 ? 'block' : 'none';
        }
    }

    /**
     * Process files via AJAX
     */
    function processFiles() {
        if (selectedFiles.length === 0) return;

        var captchaInput = document.getElementById('toolCaptcha');
        if (captchaInput && !captchaInput.value.trim()) {
            showToast('Please complete the security check (Captcha) before processing.', 'warning');
            captchaInput.focus();
            return;
        }

        var formData = new FormData();
        if (captchaInput) {
            formData.append('captcha', captchaInput.value.trim());
        }

        // Add files
        for (var i = 0; i < selectedFiles.length; i++) {
            formData.append('files[]', selectedFiles[i]);
        }

        // Add CSRF token
        var csrfName = document.querySelector('meta[name="csrf-name"]');
        var csrfHash = document.querySelector('meta[name="csrf-hash"]');
        if (csrfName && csrfHash) {
            formData.append(csrfName.content, csrfHash.content);
        }

        // Add tool options
        var optionsForm = document.getElementById('toolOptionsForm');
        if (optionsForm) {
            var inputs = optionsForm.querySelectorAll('input, select, textarea');
            inputs.forEach(function (input) {
                if (input.name) {
                    if (input.type === 'checkbox') {
                        formData.append(input.name, input.checked ? '1' : '0');
                    } else if (input.type === 'radio') {
                        if (input.checked) formData.append(input.name, input.value);
                    } else {
                        formData.append(input.name, input.value);
                    }
                }
            });
        }

        // Show processing state
        showProcessing();

        var xhr = new XMLHttpRequest();
        xhr.open('POST', siteUrl + toolSlug + '/process', true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.upload.addEventListener('progress', function (e) {
            if (e.lengthComputable) {
                var pct = Math.round((e.loaded / e.total) * 50);
                updateProgress(pct, 'Uploading files... ' + pct + '%');
            }
        });

        xhr.onload = function () {
            try {
                var response = JSON.parse(xhr.responseText);

                // Update CSRF token if returned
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
                    updateProgress(100, 'Processing complete!');
                    setTimeout(function () {
                        showDownload(response.download_url, response.filename || 'result', response.extracted_files, response.download_token);
                    }, 500);
                } else {
                    hideProcessing();
                    showToast(response.message || 'Processing failed. Please try again.', 'error');
                }
            } catch (e) {
                hideProcessing();
                showToast('An unexpected error occurred. Please try again.', 'error');
            }
        };

        xhr.onerror = function () {
            hideProcessing();
            showToast('Network error. Please check your connection and try again.', 'error');
        };

        xhr.send(formData);
    }

    /**
     * Show processing state
     */
    function showProcessing() {
        if (uploadArea) uploadArea.style.display = 'none';
        if (fileList) fileList.style.display = 'none';
        if (processBtn) processBtn.style.display = 'none';
        var optionsEl = document.querySelector('.tool-options');
        if (optionsEl) optionsEl.style.display = 'none';
        if (processingArea) {
            processingArea.classList.add('active');
        }
        if (downloadArea) downloadArea.classList.remove('active');
    }

    /**
     * Hide processing state
     */
    function hideProcessing() {
        if (uploadArea) uploadArea.style.display = '';
        if (fileList) {
            fileList.style.display = selectedFiles.length > 0 ? 'block' : 'none';
        }
        if (processBtn) processBtn.style.display = selectedFiles.length > 0 ? 'inline-block' : 'none';
        var optionsEl = document.querySelector('.tool-options');
        if (optionsEl) optionsEl.style.display = '';
        if (processingArea) processingArea.classList.remove('active');
    }

    /**
     * Update progress bar
     */
    function updateProgress(pct, text) {
        var fill = document.querySelector('.progress-fill');
        var statusText = document.querySelector('.status-text');
        if (fill) fill.style.width = pct + '%';
        if (statusText) statusText.textContent = text || 'Processing...';
    }

    /**
     * Show download area
     */
    function showDownload(url, filename, extractedFiles, downloadToken) {
        if (processingArea) processingArea.classList.remove('active');
        if (downloadArea) {
            downloadArea.classList.add('active');
            var dlLink = downloadArea.querySelector('.download-link');
            if (dlLink) {
                dlLink.href = url;
                dlLink.setAttribute('download', filename);
            }

            // Render Extracted Individual Files List if present
            var extractedContainer = document.getElementById('extractedFilesList');
            if (!extractedContainer) {
                extractedContainer = document.createElement('div');
                extractedContainer.id = 'extractedFilesList';
                extractedContainer.className = 'mt-4 text-start';
                downloadArea.appendChild(extractedContainer);
            }

            if (extractedFiles && extractedFiles.length > 0) {
                var html = '<h5 class="text-white mb-3"><i class="bi bi-folder2-open me-2 text-primary"></i>Extracted Files (' + extractedFiles.length + ')</h5>';
                html += '<ul class="list-group mb-3" style="max-height: 350px; overflow-y: auto;">';
                for (var i = 0; i < extractedFiles.length; i++) {
                    var item = extractedFiles[i];
                    var ext = item.name.split('.').pop().toLowerCase();
                    var icon = 'bi-file-earmark';
                    if (['jpg', 'jpeg', 'png', 'webp', 'gif'].indexOf(ext) !== -1) icon = 'bi-file-earmark-image';
                    else if (ext === 'pdf') icon = 'bi-file-earmark-pdf';
                    else if (['doc', 'docx'].indexOf(ext) !== -1) icon = 'bi-file-earmark-word';
                    else if (['xls', 'xlsx', 'csv'].indexOf(ext) !== -1) icon = 'bi-file-earmark-excel';

                    var fileDlUrl = siteUrl + 'download/' + downloadToken + '/' + item.index;

                    html += '<li class="list-group-item bg-dark text-white border-secondary d-flex justify-content-between align-items-center py-2 px-3 mb-1 rounded">' +
                        '<div class="d-flex align-items-center me-2 text-truncate">' +
                            '<i class="bi ' + icon + ' fs-5 me-2 text-primary"></i>' +
                            '<div>' +
                                '<div class="fw-bold text-truncate" style="max-width: 320px;">' + escapeHtml(item.name) + '</div>' +
                                '<small class="text-muted">' + item.size + '</small>' +
                            '</div>' +
                        '</div>' +
                        '<a href="' + fileDlUrl + '" class="btn btn-sm btn-outline-success text-nowrap" download="' + escapeHtml(item.name) + '">' +
                            '<i class="bi bi-download me-1"></i>Download' +
                        '</a>' +
                    '</li>';
                }
                html += '</ul>';
                extractedContainer.innerHTML = html;
                extractedContainer.style.display = 'block';
            } else {
                extractedContainer.style.display = 'none';
                extractedContainer.innerHTML = '';
            }
        }
    }

    /**
     * Reset tool to initial state
     */
    function resetTool() {
        selectedFiles = [];
        var captchaInput = document.getElementById('toolCaptcha');
        if (captchaInput) captchaInput.value = '';
        renderFileList();
        toggleProcessBtn();
        hideProcessing();
        if (downloadArea) downloadArea.classList.remove('active');
        if (uploadArea) uploadArea.style.display = '';
    }

    /**
     * Enable drag reorder for file list
     */
    function enableDragReorder() {
        var items = fileList.querySelectorAll('.file-item');
        var draggedItem = null;

        items.forEach(function (item) {
            item.draggable = true;

            item.addEventListener('dragstart', function () {
                draggedItem = this;
                this.style.opacity = '0.5';
            });

            item.addEventListener('dragend', function () {
                this.style.opacity = '1';
                draggedItem = null;
            });

            item.addEventListener('dragover', function (e) {
                e.preventDefault();
            });

            item.addEventListener('drop', function (e) {
                e.preventDefault();
                if (draggedItem && draggedItem !== this) {
                    var fromIdx = parseInt(draggedItem.dataset.index);
                    var toIdx = parseInt(this.dataset.index);
                    var temp = selectedFiles[fromIdx];
                    selectedFiles.splice(fromIdx, 1);
                    selectedFiles.splice(toIdx, 0, temp);
                    renderFileList();
                }
            });
        });
    }

    /**
     * Escape HTML special characters
     */
    function escapeHtml(str) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // Expose public API
    window.ToolUploader = {
        init: initToolPage,
        removeFile: removeFile,
        reset: resetTool,
        getFiles: function () { return selectedFiles; }
    };

})();
