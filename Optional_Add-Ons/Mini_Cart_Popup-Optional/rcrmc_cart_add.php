<?php
/** Retired endpoint. Native Zen Cart actions are used by the Mini Cart. */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
http_response_code(410);
echo json_encode(['ok' => false, 'error' => 'Refresh the page to use the updated Mini Cart.']);
