<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/tracking.php'; ?>
<script>
// Count a lead once, and only after a real form submission (not on refresh or a direct visit).
try { if (sessionStorage.getItem('lp_lead')) { sessionStorage.removeItem('lp_lead'); dataLayer.push({ event: 'lp_lead' }); } } catch (e) {}
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Request received | Spine and Brain India</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/assets/img/SBI-4_11zon.webp">
<link rel="stylesheet" href="/lp/style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P5KRF5CN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<header class="top"><div class="wrap">
    <img src="/assets/img/logo/logoSSB%207777777_11zon.webp" alt="Spine and Brain India by Dr. Arun Saroha">
    <a class="btn line" href="tel:+917860000705" data-call="thank-you">Call +91 78600 00705</a>
</div></header>
<section class="end"><div class="wrap">
    <h1>Thank you. We have your request.</h1>
    <p style="margin:16px auto 0;max-width:560px">Our team will call you to confirm the hospital, date and time. Please keep your earlier scans, reports and a list of your medicines ready.</p>
    <div class="row"><a class="btn" href="/">Visit our website</a></div>
</div></section>
<div class="urgent"><div class="wrap"><strong>If your symptoms become severe,</strong> do not wait for our call. Dial <a href="tel:112">112</a> or <a href="tel:108">108</a>, or go to the nearest emergency department.</div></div>
<script>
document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-call]');
    if (a) { dataLayer.push({ event: 'lp_call_click', click_place: a.getAttribute('data-call') }); }
});
</script>
<?php include __DIR__ . '/consent.php'; ?>
</body>
</html>
