<?php
// WhatsApp number that receives patient reports: country code + number, digits only. Change it here only.
$wa_number = '917860000705';
$wa_link = 'https://wa.me/' . $wa_number . '?text=' . rawurlencode('Hello, I would like to share my report and book a consultation with Dr. Arun Saroha.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/tracking.php'; ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consult a Brain and Spine Surgeon in Gurugram and Dwarka | Dr. Arun Saroha</title>
<meta name="description" content="Book a consultation with Dr. Arun Saroha, neuro and spine surgeon, at Max Hospital, Gurugram or Max Super Speciality Hospital, Dwarka.">
<!-- Ads landing page: kept out of organic search so it does not compete with the main site pages. -->
<meta name="robots" content="noindex, follow">
<link rel="icon" href="/assets/img/SBI-4_11zon.webp">
<link rel="preload" href="/lp/fonts/figtree.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/lp/img/dr-arun-saroha.webp" as="image">
<link rel="stylesheet" href="/lp/style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P5KRF5CN" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

<header class="top"><div class="wrap">
    <img src="/assets/img/logo/logoSSB%207777777_11zon.webp" alt="Spine and Brain India by Dr. Arun Saroha">
    <a class="btn line" href="tel:+917860000705" data-call="header"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg><span class="wide">+91 78600 00705</span><span class="slim">Call now</span></a>
</div></header>

<main>
<section class="hero"><div class="wrap">
    <div class="pitch">
        <h1>Consult a senior brain and spine surgeon in Gurugram</h1>
        <p class="lead">See Dr. Arun Saroha for back, neck or leg pain that is not settling, or a brain or spine diagnosis you want explained.</p>
        <ul class="ticks">
            <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Examination and review of your scans</li>
            <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Non-surgical and surgical options explained</li>
            <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Appointments in Gurugram and Dwarka</li>
        </ul>
        <a class="btn ghost" href="tel:+917860000705" data-call="hero"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>Call +91 78600 00705</a>
    </div>
    <figure class="portrait">
        <img src="/lp/img/dr-arun-saroha.webp" width="620" height="766" fetchpriority="high" alt="Dr. Arun Saroha, neuro and spine surgeon, in a white coat">
        <figcaption><strong>Dr. Arun Saroha</strong><span>Vice Chairman &amp; Unit Head, Spine and Neurosurgery, Max Hospital, Gurugram</span></figcaption>
    </figure>
    <div class="card" id="book">
        <h2>Request an appointment</h2>
        <p>Our team will call you to confirm a time.</p>
        <form id="lead" action="https://app.formester.com/forms/8b968eed-e587-4ac1-9b4a-0c508b75c1cc/submissions" method="POST" accept-charset="UTF-8">
            <label class="f">Full name <input type="text" name="name" autocomplete="name" maxlength="80" required></label>
            <label class="f">Mobile number <input type="tel" name="phone" autocomplete="tel" inputmode="tel" pattern="[0-9+\(\) \-]{10,18}" title="Enter a phone number with at least 10 digits" required></label>
            <label class="f">Email (optional) <input type="email" name="your-email" autocomplete="email" maxlength="120"></label>
            <label class="f">Preferred hospital
                <select name="preferred-hospital"><option>No preference</option><option>Max Hospital, Gurugram</option><option>Max Super Speciality Hospital, Dwarka</option></select>
            </label>
            <label class="ok"><input type="checkbox" name="consent" value="Agreed to Privacy Policy" required><span>I agree that Spine and Brain India may use these details to contact me about my enquiry and appointment, as explained in the <a href="/privacy-policy" target="_blank">Privacy Policy</a>. I can withdraw this at any time.</span></label>
            <input type="hidden" name="source" value="Google Ads landing page">
            <input type="hidden" name="utm_source"><input type="hidden" name="utm_campaign"><input type="hidden" name="utm_term">
            <p class="err" id="err" role="alert" hidden>We could not send your request. Please try again, or call <a href="tel:+917860000705" data-call="form-error">+91 78600 00705</a>.</p>
            <button class="btn" type="submit">Request appointment</button>
            <p class="note">Please do not send medical reports through this form. <a href="<?= $wa_link ?>" target="_blank" rel="noopener" data-wa="form">Share them on WhatsApp</a> instead.</p>
        </form>
    </div>
</div></section>

<div class="wrap"><ul class="facts"><li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3.5 2"/></svg><div><strong>26+ years</strong><span>of experience</span></div></li><li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 14a5 5 0 1 0 0-10 5 5 0 0 0 0 10zM9 13.5L7.5 21l4.5-2.5 4.5 2.5L15 13.5"/></svg><div><strong>Vice Chairman &amp; Unit Head</strong><span>Spine and Neurosurgery, Max Hospital, Gurugram</span></div></li><li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9l10-5 10 5-10 5zM6 11.5V16c3.5 3 8.5 3 12 0v-4.5M22 9v6"/></svg><div><strong>MCh Neurosurgery</strong><span>PGIMER, Chandigarh</span></div></li><li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V6l8-3 8 3v15M2 21h20M12 8v6M9 11h6M9.500 21v-4h5v4"/></svg><div><strong>2 hospitals</strong><span>Gurugram and Dwarka</span></div></li></ul></div>

<section><div class="wrap">
    <h2>When a specialist opinion helps</h2>
    <p class="intro">These are common reasons people are referred to a neuro and spine surgeon.</p>
    <div class="grid">
        <a class="cond" href="#book"><img src="/lp/img/back.webp" width="640" height="400" loading="lazy" alt="Illustration of lower back pain"><span><h3>Back or leg pain</h3><p>Pain that has lasted more than a few weeks, runs down the leg, or keeps returning.</p></span></a>
        <a class="cond" href="#book"><img src="/lp/img/neck.webp" width="640" height="400" loading="lazy" alt="Illustration of the neck spine"><span><h3>Neck or arm pain</h3><p>Pain with tingling, numbness or a weaker grip, or known cervical spondylosis.</p></span></a>
        <a class="cond" href="#book"><img src="/lp/img/disc.webp" width="640" height="400" loading="lazy" alt="X-ray style image of a spinal disc"><span><h3>Slipped disc or stenosis</h3><p>An MRI shows disc or nerve pressure and you want to know what it means for you.</p></span></a>
        <a class="cond" href="#book"><img src="/lp/img/tumour.webp" width="640" height="400" loading="lazy" alt="Illustration of a growth in the brain"><span><h3>Brain or spine tumour</h3><p>A scan has found a growth, and you need the next steps explained.</p></span></a>
        <a class="cond" href="#book"><img src="/lp/img/clot.webp" width="640" height="400" loading="lazy" alt="Illustration of a blocked blood vessel in the brain"><span><h3>Aneurysm or blood clot</h3><p>You are stable and need follow-up or planning after a hospital diagnosis.</p></span></a>
        <a class="cond" href="#book"><img src="/lp/img/opinion.webp" width="640" height="400" loading="lazy" alt="Doctor pointing to a model of the brain"><span><h3>Second opinion</h3><p>You have been advised surgery and would like to discuss the alternatives first.</p></span></a>
    </div>
    <p class="small">Pictures in this section are illustrations.</p>
</div></section>

<section class="report" id="report"><div class="wrap split">
    <div>
        <h2>Share your report on WhatsApp</h2>
        <p>Already have an MRI, CT scan or doctor's report? Send it to our team before your visit, so it is ready for your consultation.</p>
        <ol class="how">
            <li>Tap the button to open our WhatsApp chat</li>
            <li>Attach a photo or PDF of your report</li>
            <li>Our team replies to arrange your appointment</li>
        </ol>
        <a class="btn green" href="<?= $wa_link ?>" target="_blank" rel="noopener" data-wa="report"><svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>Share report on WhatsApp</a>
        <p class="small">By sending a report, you agree that our team may use it to respond to you and arrange your consultation, as explained in the <a href="/privacy-policy" target="_blank">Privacy Policy</a>. Send only your own report, or one you have permission to share. WhatsApp is not for emergencies, and a chat does not replace an examination.</p>
    </div>
    <div class="chat" aria-hidden="true">
        <div class="chat-top"><svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg><span>Spine and Brain India</span></div>
        <div class="chat-body">
            <div class="msg me">Hello, I would like to share my report and book a consultation.</div>
            <div class="msg me file"><b>PDF</b><span>MRI report.pdf</span></div>
            <div class="msg">Thank you. Which hospital suits you, Gurugram or Dwarka?</div>
        </div>
        <p>Example chat</p>
    </div>
</div></section>

<div class="urgent"><div class="wrap"><strong>Is this an emergency?</strong> For sudden weakness, trouble speaking, a seizure, a sudden severe headache, a head or spine injury, or loss of bladder or bowel control, call <a href="tel:112">112</a> or <a href="tel:108">108</a> now. Do not wait for an appointment.</div></div>

<section class="soft"><div class="wrap about">
    <img src="/lp/img/dr-arun-saroha-scrubs.webp" width="788" height="1024" loading="lazy" alt="Dr. Arun Saroha in surgical scrubs with a Max Healthcare name badge">
    <div>
        <h2>Meet Dr. Arun Saroha</h2>
        <p class="role">Vice Chairman &amp; Unit Head, Spine and Neurosurgery, Max Hospital, Gurugram</p>
        <p>Dr. Saroha has more than 26 years of experience in brain and spine conditions. That includes disc disease, spinal stenosis, scoliosis, brain and spine tumours, and children's neurosurgery.</p>
        <p>You will hear what your scans show in plain language, which treatments fit your case, and what each one involves.</p>
        <dl>
            <div><dt>MCh, Neurosurgery</dt><dd>PGIMER, Chandigarh</dd></div>
            <div><dt>MS, General Surgery</dt><dd>PGIMER, Chandigarh</dd></div>
            <div><dt>MBBS</dt><dd>RNT Medical College, Udaipur</dd></div>
            <div><dt>Member</dt><dd>Neurological Society of India</dd></div>
        </dl>
        <a class="btn" href="#book">Book with Dr. Saroha</a>
    </div>
</div></section>

<section class="dark"><div class="wrap split">
    <div>
        <h2>Surgery is not always the answer</h2>
        <p>Many disc and back problems improve with medicines, physiotherapy and time. Your consultation covers every option that suits you.</p>
        <ul class="opts">
            <li><strong>Without surgery</strong>Medicines, physiotherapy, posture changes and follow-up.</li>
            <li><strong>Minimally invasive surgery</strong>Smaller cuts, for selected spine conditions.</li>
            <li><strong>Open or microscopic surgery</strong>When the condition needs it, with risks and recovery explained first.</li>
        </ul>
    </div>
    <img src="/lp/img/theatre.webp" width="900" height="560" loading="lazy" alt="Surgeon working under an operating microscope (illustrative photo)">
</div></section>

<section><div class="wrap">
    <h2>What happens next</h2>
    <p class="intro">Three steps from your request to a plan.</p>
    <ol class="steps">
        <li><h3>We call you</h3><p>Our team confirms the hospital, date, time and consultation fee.</p></li>
        <li><h3>You meet the doctor</h3><p>Bring earlier scans, reports and a list of your medicines.</p></li>
        <li><h3>You get a plan</h3><p>Your diagnosis and options are explained, with their benefits and risks.</p></li>
    </ol>
</div></section>

<section class="soft"><div class="wrap">
    <h2>Where to consult</h2>
    <p class="intro">Choose the hospital that is easier for you to reach.</p>
    <div class="two">
        <div class="loc"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.200 7-11.500a7 7 0 1 0-14 0C5 14.800 12 21 12 21zM12 12a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z"/></svg><div><h3>Max Hospital, Gurugram</h3><p>B Block, Sushant Lok 1, near Huda City Centre, Gurugram 122001</p><a href="https://www.google.com/maps/search/?api=1&amp;query=Max+Hospital+Sushant+Lok+1+Gurugram" target="_blank" rel="noopener">Get directions</a></div></div>
        <div class="loc"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.200 7-11.500a7 7 0 1 0-14 0C5 14.800 12 21 12 21zM12 12a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z"/></svg><div><h3>Max Super Speciality Hospital, Dwarka</h3><p>Plot No. 1, Sector 10, Dwarka, Delhi 110075</p><a href="https://www.google.com/maps/search/?api=1&amp;query=Max+Super+Speciality+Hospital+Sector+10+Dwarka+Delhi" target="_blank" rel="noopener">Get directions</a></div></div>
    </div>
</div></section>

<section><div class="wrap faq">
    <div>
        <h2>Common questions</h2>
        <details open><summary>Will I be told to have surgery?</summary><p>Not necessarily. Advice depends on your symptoms, examination and scans. Many people are treated without an operation. If surgery is suggested, the reasons, risks and alternatives are explained first.</p></details>
        <details><summary>Do I need an MRI before I come?</summary><p>No. Bring any scans you already have. The doctor will tell you if a new one is needed.</p></details>
        <details><summary>How much is the consultation?</summary><p>Fees are set by the hospital. Our team will confirm the current fee when they call you.</p></details>
        <details><summary>Can a family member come with me?</summary><p>Yes, and it often helps. They can add details and remember what was discussed.</p></details>
    </div>
    <aside>
        <img src="/lp/img/dr-arun-saroha-office.webp" width="570" height="455" loading="lazy" alt="Dr. Arun Saroha at the consultation office">
        <div><h3>Ready to talk to a specialist?</h3><p>Request a time online, or speak to our team.</p>
        <a class="btn" href="#book">Request appointment</a><a class="btn line" href="tel:+917860000705" data-call="bottom"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>Call +91 78600 00705</a></div>
    </aside>
</div></section>
</main>

<footer class="foot"><div class="wrap">
    <div class="cols">
        <div>
            <span class="logo"><img src="/assets/img/logo/logoSSB%207777777_11zon.webp" loading="lazy" alt="Spine and Brain India"></span>
            <p><strong>Dr. Arun Saroha</strong><br>Vice Chairman &amp; Unit Head, Spine and Neurosurgery, Max Hospital, Gurugram</p>
        </div>
        <div>
            <h3>Contact</h3>
            <ul>
                <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg><a href="tel:+917860000705" data-call="footer">+91 78600 00705</a></li>
                <li><svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg><a href="<?= $wa_link ?>" target="_blank" rel="noopener" data-wa="footer">Share report on WhatsApp</a></li>
                <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3zM3 7l9 6 9-6"/></svg><a href="mailto:drarunsaroha@gmail.com">drarunsaroha@gmail.com</a></li>
            </ul>
            <a class="btn" href="#book">Request appointment</a>
        </div>
        <div>
            <h3>Hospitals</h3>
            <ul>
                <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.200 7-11.500a7 7 0 1 0-14 0C5 14.800 12 21 12 21zM12 12a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z"/></svg><span><strong>Max Hospital, Gurugram</strong><br>B Block, Sushant Lok 1, near Huda City Centre, Gurugram 122001</span></li>
                <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.200 7-11.500a7 7 0 1 0-14 0C5 14.800 12 21 12 21zM12 12a2.500 2.500 0 1 0 0-5 2.500 2.500 0 0 0 0 5z"/></svg><span><strong>Max Super Speciality Hospital, Dwarka</strong><br>Plot No. 1, Sector 10, Dwarka, Delhi 110075</span></li>
            </ul>
        </div>
        <div>
            <h3>Information</h3>
            <ul>
                <li><a href="/privacy-policy">Privacy Policy</a></li>
                <li><a href="/cookie-policy">Cookie Policy</a></li>
                <li><a href="/terms-of-use">Terms of Use</a></li>
                <li><a href="/disclaimer">Medical Disclaimer</a></li>
                <li><a href="#" class="cookie-settings">Cookie settings</a></li>
            </ul>
        </div>
    </div>
    <div class="legal">
        <p>This page is general information and not medical advice. Results differ from person to person, and every procedure has risks. In an emergency, call <a href="tel:112">112</a> or <a href="tel:108">108</a>.</p>
        <p>&copy; <?= date('Y') ?> Spine and Brain India. All rights reserved.</p>
    </div>
</div></footer>

<div class="bar"><a class="btn line" href="tel:+917860000705" data-call="sticky"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>Call</a><a class="btn green" href="<?= $wa_link ?>" target="_blank" rel="noopener" data-wa="sticky"><svg class="wa" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>Report</a><a class="btn" href="#book">Book</a></div>

<?php include __DIR__ . '/consent.php'; ?>
<script>
(function () {
    var form = document.getElementById('lead'), err = document.getElementById('err'), btn = form.querySelector('button');
    var q = new URLSearchParams(location.search);
    ['utm_source', 'utm_campaign', 'utm_term'].forEach(function (k) { form.elements[k].value = (q.get(k) || '').slice(0, 120); });

    // Only event names go to the dataLayer: never put a name, phone, email or health detail here.
    document.addEventListener('click', function (e) {
        var a = e.target.closest('[data-call]');
        if (a) { dataLayer.push({ event: 'lp_call_click', click_place: a.getAttribute('data-call') }); }
        var w = e.target.closest('[data-wa]');
        if (w) { dataLayer.push({ event: 'lp_whatsapp_click', click_place: w.getAttribute('data-wa') }); }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (btn.disabled) { return; }
        btn.disabled = true; btn.textContent = 'Sending...'; err.hidden = true;
        fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
            .then(function (r) {
                if (!r.ok) { throw new Error('HTTP ' + r.status); }
                try { sessionStorage.setItem('lp_lead', '1'); } catch (x) {}
                location.href = '/lp/thank-you';
            })
            .catch(function () { err.hidden = false; btn.disabled = false; btn.textContent = 'Request appointment'; });
    });
})();
</script>
</body>
</html>
