<?php
// Medical disclaimer shown on every blog post, directly below the title and
// before the article content. Included from each post in /blog/:
//   include __DIR__ . '/../blog-medical-disclaimer.php';
// Not a page on its own: a direct request returns 404.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
    http_response_code(404);
    exit;
}
?>
<style>
.sbi-med-disclaimer{background:#b91c1c;color:#fff;border-radius:8px;padding:16px 20px;margin:0 0 28px;font-size:15px;line-height:1.6;box-shadow:0 2px 8px rgba(0,0,0,.12)}
.sbi-med-disclaimer p{color:#fff!important;margin:0}
.sbi-med-disclaimer strong{color:#fff!important;font-weight:700}
.sbi-med-disclaimer a,.sbi-med-disclaimer a:visited,.sbi-med-disclaimer a:hover{color:#fff!important;text-decoration:underline;font-weight:600}
</style>
<aside class="sbi-med-disclaimer" role="note" aria-label="Medical disclaimer">
    <p><strong>Medical Disclaimer:</strong> This article is AI-assisted and intended for general informational purposes only. It does not replace professional medical advice, diagnosis, or treatment. Please consult a qualified healthcare specialist for advice specific to your condition. <a href="/disclaimer">Read our full disclaimer</a>.</p>
</aside>
