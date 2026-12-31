<?php
// Google Ads tag (gtag.js) and conversions for the ads landing pages. Use gtag OR Tag Manager here, never both:
// Ads tags in both would count every conversion twice.
// Include as the first thing inside <head>. Not a page on its own.
if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(404); exit; }
?>
<!-- Consent defaults must run BEFORE the Google tag loads. Same stored choice as the main site (header.php). -->
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
window.sbiConsent = (function () {
    var c = null;
    try { c = JSON.parse(localStorage.getItem('sbi_consent') || 'null'); } catch (e) {}
    return (c && c.v === 1) ? c : null;
})();
function sbiConsentState(c) {
    return {
        analytics_storage: c && c.analytics ? 'granted' : 'denied',
        ad_storage: c && c.ads ? 'granted' : 'denied',
        ad_user_data: c && c.ads ? 'granted' : 'denied',
        ad_personalization: c && c.ads ? 'granted' : 'denied'
    };
}
gtag('consent', 'default', Object.assign(sbiConsentState(null), { functionality_storage: 'granted', security_storage: 'granted', wait_for_update: 500 }));
if (window.sbiConsent) { gtag('consent', 'update', sbiConsentState(window.sbiConsent)); }
gtag('js', new Date());
gtag('config', 'AW-18634421617');

var LP_CONVERSIONS = {
    lead: 'AW-18634421617/YddECNansNkdEPHqyrVF',
    call: 'AW-18634421617/cGi0CNmnsNkdEPHqyrVF',
    whatsapp: 'AW-18634421617/SYWHCNynsNkdEPHqyrVF'
};
function lpConversion(type) { gtag('event', 'conversion', { send_to: LP_CONVERSIONS[type] }); }

// Only links marked data-call / data-wa count, so taps on the emergency numbers (112, 108) are not conversions.
document.addEventListener('click', function (e) {
    if (e.target.closest('[data-call]')) { lpConversion('call'); }
    if (e.target.closest('[data-wa]')) { lpConversion('whatsapp'); }
});
</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18634421617"></script>
