<?php
require 'config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
header('Location: ' . (is_admin() ? 'dashboard.php' : 'products.php'));
exit;
