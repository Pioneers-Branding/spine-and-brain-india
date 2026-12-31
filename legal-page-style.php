<?php
// Shared styles for the legal / policy pages (disclaimer, privacy, cookies, terms, editorial).
// Not a page on its own: a direct request returns 404.
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) {
    http_response_code(404);
    exit;
}
?>
<style>
.sbi-legal{max-width:860px;margin:0 auto;font-size:16px;line-height:1.75;color:#1f2937}
.sbi-legal h2{font-size:24px;font-weight:700;color:#0f172a;margin:36px 0 12px}
.sbi-legal h3{font-size:19px;font-weight:700;color:#0f172a;margin:24px 0 8px}
.sbi-legal p,.sbi-legal li{color:#1f2937}
.sbi-legal ul,.sbi-legal ol{padding-left:22px;margin:0 0 16px}
.sbi-legal li{margin-bottom:6px}
.sbi-legal a{text-decoration:underline}
.sbi-legal .sbi-updated{font-size:14px;color:#475569;margin-bottom:20px}
.sbi-legal .sbi-callout{background:#b91c1c;color:#fff;border-radius:8px;padding:16px 20px;margin:0 0 24px}
.sbi-legal .sbi-callout p,.sbi-legal .sbi-callout strong,.sbi-legal .sbi-callout a{color:#fff;margin:0}
.sbi-legal .sbi-note{background:#f1f5f9;border-left:4px solid #0f172a;padding:14px 18px;margin:0 0 20px;border-radius:4px}
.sbi-legal table{width:100%;border-collapse:collapse;margin:0 0 20px;font-size:15px}
.sbi-legal th,.sbi-legal td{border:1px solid #cbd5e1;padding:10px;text-align:left;vertical-align:top}
.sbi-legal th{background:#f1f5f9;color:#0f172a}
.sbi-legal .sbi-table-wrap{overflow-x:auto}
/* Details the practice must confirm before this page goes live. Remove once filled in. */
.sbi-legal .sbi-todo{background:#fef08a;color:#713f12;padding:1px 6px;border-radius:3px;font-weight:600}
</style>
