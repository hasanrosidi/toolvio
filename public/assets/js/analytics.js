/**
 * Toolvio Analytics JS Tracker (Privacy-First)
 */
var ToolvioAnalytics = (function () {
    var siteUrl = window.location.origin + '/toolvio/public/';

    function getConsent() {
        return localStorage.getItem('toolvio_cookie_consent');
    }

    function sendEvent(eventName, payload) {
        payload = payload || {};
        payload.event_name = eventName;
        payload.page_path = window.location.pathname;
        payload.referrer = document.referrer || '';

        var url = siteUrl + 'api/analytics/track';
        var data = JSON.stringify(payload);

        if (navigator.sendBeacon) {
            navigator.sendBeacon(url, new Blob([data], { type: 'application/json' }));
        } else {
            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: data,
                keepalive: true
            }).catch(function () {});
        }
    }

    function init() {
        var consent = getConsent();
        if (consent === 'accepted_all' || consent === 'necessary') {
            // Track page view
            sendEvent('page_view');
        }

        // Setup Cookie Consent Banner handlers
        var banner = document.getElementById('cookieConsentBanner');
        var btnAccept = document.getElementById('btnAcceptCookies');
        var btnReject = document.getElementById('btnRejectCookies');

        if (banner && !consent) {
            banner.style.display = 'block';
        }

        if (btnAccept) {
            btnAccept.addEventListener('click', function () {
                localStorage.setItem('toolvio_cookie_consent', 'accepted_all');
                if (banner) banner.style.display = 'none';
                saveConsentOnServer('accepted_all');
                sendEvent('page_view');
            });
        }

        if (btnReject) {
            btnReject.addEventListener('click', function () {
                localStorage.setItem('toolvio_cookie_consent', 'rejected_non_essential');
                if (banner) banner.style.display = 'none';
                saveConsentOnServer('rejected_non_essential');
            });
        }
    }

    function saveConsentOnServer(action) {
        var url = siteUrl + 'api/analytics/consent';
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: action })
        }).catch(function () {});
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        track: sendEvent
    };
})();
