<?php
ob_start();
require_once 'core/init.php';
require_once 'app/__header.php';
require_once 'app/__router.php';
require_once 'app/__footer.php';
ob_end_flush();
