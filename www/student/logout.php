<?php
require_once dirname(__DIR__) . '/includes/session.php';
session_unset();
session_destroy();
header('Location: /aatol/student/auth.php');
exit;
