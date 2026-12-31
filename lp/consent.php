<?php
// Compact consent bar for the ads landing pages. Shares its stored choice with the main site banner in footer.php.
if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(404); exit; }
?>
<div class="consent" id="consent" role="dialog" aria-label="Your privacy choices" hidden>
    <p>With your permission, we use analytics and advertising cookies to measure visits and our ads. They stay off unless you accept. See our <a href="/cookie-policy" target="_blank">Cookie Policy</a>.</p>
    <div><button type="button" data-consent="0">Reject</button><button type="button" data-consent="1">Accept</button></div>
</div>
<script>
(function () {
    var box = document.getElementById('consent');
    box.addEventListener('click', function (e) {
        var b = e.target.closest('[data-consent]');
        if (!b) { return; }
        var had = window.sbiConsent && (window.sbiConsent.analytics || window.sbiConsent.ads);
        var on = b.getAttribute('data-consent') === '1';
        var c = { v: 1, analytics: on, ads: on, ts: new Date().toISOString() };
        try { localStorage.setItem('sbi_consent', JSON.stringify(c)); } catch (err) {}
        window.sbiConsent = c;
        gtag('consent', 'update', sbiConsentState(c));
        dataLayer.push({ event: 'sbi_consent_update', sbi_analytics: on, sbi_ads: on });
        box.hidden = true;
        if (had && !on) { location.reload(); }
    });
    document.addEventListener('click', function (e) {
        if (e.target.closest('.cookie-settings')) { e.preventDefault(); box.hidden = false; }
    });
    if (!window.sbiConsent) { box.hidden = false; }
})();
</script>
