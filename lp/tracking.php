<?php
// Google Tag Manager for the ads landing pages (container GTM-P5KRF5CN; the main site uses its own container).
// Include as the first thing inside <head>. Not a page on its own.
if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(404); exit; }
?>
<!-- Consent defaults must run BEFORE Tag Manager loads. Same stored choice as the main site (header.php). -->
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
// "gtm.js" is the event that GTM's "All Pages" trigger listens for.
dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
</script>
<!-- Google Tag Manager -->
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-P5KRF5CN"></script>
<!-- End Google Tag Manager -->
