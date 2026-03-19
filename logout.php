<?php
require_once 'db.php';
ensure_session();
session_unset();
session_destroy();
header('Location: login.php');
exit;
