<?= $this->extend('admin/layouts/admin') ?>

<?= $this->section('content') ?>

<!-- Include jQuery & Summernote WYSIWYG Editor CDN -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<style>
/* Custom Dark Mode Styling for Summernote WYSIWYG Editor */
.note-editor.note-frame {
    border-color: var(--border-color) !important;
    background-color: var(--card-bg) !important;
    border-radius: 12px !important;
    overflow: hidden;
}
.note-editor .note-toolbar {
    background-color: rgba(30, 41, 59, 0.95) !important;
    border-bottom-color: var(--border-color) !important;
}
.note-editor .note-editing-area .note-editable {
    background-color: #0f172a !important;
    color: #f8fafc !important;
    min-height: 450px;
    font-size: 1.05rem;
    line-height: 1.7;
}
.note-toolbar .note-btn {
    background-color: rgba(255, 255, 255, 0.08) !important;
    color: #f1f5f9 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}
.note-toolbar .note-btn:hover {
    background-color: var(--accent-color) !important;
    color: #ffffff !important;
}
.note-modal-content {
    background-color: #1e293b !important;
    color: #ffffff !important;
    border-color: var(--border-color) !important;
}
.note-modal-header {
    border-bottom-color: var(--border-color) !important;
}
.note-modal-footer {
    border-top-color: var(--border-color) !important;
}
.note-form-label {
    color: #e2e8f0 !important;
}
.note-input {
    background-color: #0f172a !important;
    color: #ffffff !important;
    border-color: var(--border-color) !important;
}
.note-dropdown-menu {
    background-color: #1e293b !important;
    border-color: var(--border-color) !important;
}
.note-dropdown-item {
    color: #e2e8f0 !important;
}
.note-dropdown-item:hover {
    background-color: var(--accent-color) !important;
    color: #ffffff !important;
}
</style>

<div class="admin-header">
    <div>
        <h1><?= $article ? 'Edit Article: ' . esc($article['title']) : 'Create New Article' ?></h1>
        <p class="text-muted mb-0">Compose articles, tutorials, and SEO content using WYSIWYG editor.</p>
    </div>
    <a href="<?= base_url('admin/articles') ?>" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Back to Articles
    </a>
</div>

<div class="content-section">
    <form action="<?= $article ? base_url('admin/articles/update/' . $article['id']) : base_url('admin/articles/store') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-3">
            <!-- Article Title -->
            <div class="col-md-8">
                <label class="form-label">Article Title *</label>
                <input type="text" name="title" class="form-control form-control-lg" value="<?= old('title', $article['title'] ?? '') ?>" placeholder="e.g. How to Merge Multiple PDF Files Online" required>
            </div>

            <!-- Status -->
            <div class="col-md-4">
                <label class="form-label">Publish Status *</label>
                <select name="status" class="form-select form-select-lg">
                    <option value="draft" <?= (old('status', $article['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= (old('status', $article['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published</option>
                    <option value="scheduled" <?= (old('status', $article['status'] ?? '') === 'scheduled') ? 'selected' : '' ?>>Scheduled</option>
                    <option value="archived" <?= (old('status', $article['status'] ?? '') === 'archived') ? 'selected' : '' ?>>Archived</option>
                </select>
            </div>

            <!-- Slug -->
            <div class="col-12">
                <label class="form-label">URL Slug (leave empty to auto-generate)</label>
                <input type="text" name="slug" class="form-control" value="<?= old('slug', $article['slug'] ?? '') ?>" placeholder="how-to-merge-multiple-pdf-files-online">
            </div>

            <!-- Excerpt -->
            <div class="col-12">
                <label class="form-label">Excerpt / Short Summary</label>
                <textarea name="excerpt" class="form-control" rows="2" placeholder="Brief introduction to display on article list..."><?= old('excerpt', $article['excerpt'] ?? '') ?></textarea>
            </div>

            <!-- Featured Image -->
            <div class="col-md-6">
                <label class="form-label">Featured Image URL</label>
                <input type="text" name="featured_image" class="form-control" value="<?= old('featured_image', $article['featured_image'] ?? '') ?>" placeholder="https://example.com/image.jpg">
            </div>
            <div class="col-md-6">
                <label class="form-label">Or Upload Featured Image File</label>
                <input type="file" name="featured_image_file" class="form-control" accept="image/*">
            </div>

            <!-- Article Content (WYSIWYG Editor) -->
            <div class="col-12 mt-4">
                <label class="form-label">Article Content (WYSIWYG Editor) *</label>
                <textarea name="content" id="articleContent" class="form-control" rows="18" required><?= old('content', $article['content'] ?? '') ?></textarea>
            </div>

            <!-- SEO Settings -->
            <div class="col-12 mt-4">
                <h5 class="text-primary border-bottom border-secondary pb-2">SEO & Social Metadata</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Meta Title</label>
                <input type="text" name="meta_title" class="form-control" value="<?= old('meta_title', $article['meta_title'] ?? '') ?>" placeholder="Custom title tag for search engines">
            </div>
            <div class="col-md-6">
                <label class="form-label">Canonical URL</label>
                <input type="text" name="canonical_url" class="form-control" value="<?= old('canonical_url', $article['canonical_url'] ?? '') ?>" placeholder="https://toolvio.com/blog/...">
            </div>
            <div class="col-12">
                <label class="form-label">Meta Description</label>
                <textarea name="meta_description" class="form-control" rows="2" placeholder="Custom description tag for search engine snippets..."><?= old('meta_description', $article['meta_description'] ?? '') ?></textarea>
            </div>

            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-save me-2"></i> <?= $article ? 'Update Article' : 'Save Article' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    $('#articleContent').summernote({
        placeholder: 'Write visual rich article content here... You can format text, insert headings, tables, links, and drag & drop images!',
        tabsize: 2,
        height: 480,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                if (files.length > 0) {
                    uploadSummernoteImage(files[0]);
                }
            }
        }
    });

    function uploadSummernoteImage(file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

        fetch('<?= base_url('admin/articles/upload-image') ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#articleContent').summernote('insertImage', data.url, function ($image) {
                    $image.addClass('img-fluid rounded my-3');
                });
            } else {
                alert('Image upload failed: ' + (data.message || 'Error occurred'));
            }
        })
        .catch(err => {
            alert('Image upload failed due to connection error.');
        });
    }
});
</script>

<?= $this->endSection() ?>
