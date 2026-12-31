<?php
require __DIR__ . '/config.php';
$wa_link = lp_wa_link('Hello, I have just requested an appointment with Dr. Arun Saroha on your website. I would like to chat about my consultation.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/tracking.php'; ?>
<script>
// Count a lead once, and only after a real form submission (not on refresh or a direct visit).
try { if (sessionStorage.getItem('lp_lead')) { sessionStorage.removeItem('lp_lead'); lpConversion('lead'); } } catch (e) {}
</script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Request received | Spine and Brain India</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" href="/assets/img/SBI-4_11zon.webp">
<link rel="stylesheet" href="/lp/style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
<header class="top"><div class="wrap">
    <img src="/assets/img/logo/logoSSB%207777777_11zon.webp" alt="Spine and Brain India by Dr. Arun Saroha">
    <a class="btn line" href="tel:+917860000705" data-call="thank-you">Call +91 78600 00705</a>
</div></header>
<section class="end"><div class="wrap">
    <h1>Thank you. We have your request.</h1>
    <p style="margin:16px auto 0;max-width:560px">Our team will call you to confirm the hospital, date and time. Please keep your earlier scans, reports and a list of your medicines ready.</p>
    <div class="chat-now">
        <h2>Want to talk now?</h2>
        <p>Chat with Dr. Arun Saroha's team on WhatsApp. You can ask about your appointment or share your report there.</p>
        <a class="btn green" href="<?= $wa_link ?>" target="_blank" rel="noopener" data-wa="thank-you"><svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>Chat on WhatsApp</a>
    </div>
    <p style="margin-top:26px"><a href="/">Visit our website</a></p>
</div></section>
<div class="urgent"><div class="wrap"><strong>If your symptoms become severe,</strong> do not wait for our call. Dial <a href="tel:112">112</a> or <a href="tel:108">108</a>, or go to the nearest emergency department.</div></div>
<?php include __DIR__ . '/consent.php'; ?>
</body>
</html>
