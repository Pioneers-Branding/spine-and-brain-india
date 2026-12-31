<?php
// Shared settings for the ads landing pages. Not a page on its own.
if (realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) { http_response_code(404); exit; }

// WhatsApp number that receives patient chats and reports: country code + number, digits only. Change it here only.
const LP_WA_NUMBER = '917860000705';

function lp_wa_link($message) {
    return 'https://wa.me/' . LP_WA_NUMBER . '?text=' . rawurlencode($message);
}
