<?php
// Admin panel: menu (v2), question form (v3), chat logs (v7).
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/admin/menu.php';
require_once __DIR__ . '/admin/page-questions.php';
require_once __DIR__ . '/admin/save-question.php';
require_once __DIR__ . '/admin/delete-question.php';
require_once __DIR__ . '/admin/assets.php';
require_once __DIR__ . '/admin/logs-menu.php';
require_once __DIR__ . '/admin/page-logs.php';
require_once __DIR__ . '/admin/clear-logs.php';

