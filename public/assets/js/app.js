/**
 * Toolvio - Main Application JavaScript
 * Handles: navbar scroll, search, animations, mobile menu
 */
document.addEventListener('DOMContentLoaded', function () {

    // --- Navbar scroll effect ---
    const navbar = document.querySelector('.navbar-main');
    if (navbar) {
        window.addEventListener('scroll', function () {
            navbar.classList.toggle('scrolled', window.scrollY > 30);
        });
    }

    // --- Tool search ---
    const searchInput = document.getElementById('toolSearch');
    const searchResults = document.getElementById('searchResults');

    if (searchInput && searchResults && typeof toolsData !== 'undefined') {
        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            if (q.length < 2) {
                searchResults.classList.remove('active');
                return;
            }

            const matches = toolsData.filter(function (t) {
                return t.name.toLowerCase().includes(q) ||
                       t.short_description.toLowerCase().includes(q);
            });

            if (matches.length === 0) {
                searchResults.innerHTML = '<div class="p-3 text-center text-muted">No tools found.</div>';
            } else {
                searchResults.innerHTML = matches.map(function (t) {
                    return '<a href="' + siteUrl + t.slug + '" class="search-result-item">' +
                           '<i class="bi ' + t.icon + '"></i>' +
                           '<span>' + t.name + '</span></a>';
                }).join('');
            }
            searchResults.classList.add('active');
        });

        // Close search on click outside
        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.remove('active');
            }
        });
    }

    // --- Scroll animations (IntersectionObserver) ---
    const animElements = document.querySelectorAll('[data-animate]');
    if (animElements.length > 0) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        animElements.forEach(function (el) {
            el.style.opacity = '0';
            observer.observe(el);
        });
    }

    // --- FAQ accordion smooth scroll ---
    const faqButtons = document.querySelectorAll('.faq-section .accordion-button');
    faqButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            setTimeout(function () {
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 350);
        });
    });

    // --- Flash messages auto-dismiss ---
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const closeBtn = alert.querySelector('.btn-close');
            if (closeBtn) closeBtn.click();
        }, 5000);
    });
});

/**
 * Format file size to human readable
 */
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

/**
 * Show toast notification
 */
function showToast(message, type) {
    type = type || 'info';
    var colors = {
        success: 'alert-success-custom',
        error: 'alert-error-custom',
        warning: 'alert-warning-custom',
        info: 'alert-custom'
    };
    var toast = document.createElement('div');
    toast.className = 'alert-custom ' + (colors[type] || colors.info) + ' position-fixed animate-fadeInUp';
    toast.style.cssText = 'top:20px;right:20px;z-index:9999;max-width:400px;';
    toast.innerHTML = message + '<button type="button" class="btn-close btn-close-white ms-3" onclick="this.parentElement.remove()"></button>';
    document.body.appendChild(toast);
    setTimeout(function () {
        if (toast.parentElement) toast.remove();
    }, 4000);
}
