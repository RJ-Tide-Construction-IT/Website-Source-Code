<?php
// The services/ folder has no page of its own, so anyone who opens
// rjtide.com/services/ is sent to the homepage, which lists every service,
// instead of an error.
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
redirect(BASE_URL . '/', true);
