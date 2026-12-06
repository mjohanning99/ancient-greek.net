<?php if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // an include, not a page
include($_SERVER['DOCUMENT_ROOT'].'/header.php'); ?>
