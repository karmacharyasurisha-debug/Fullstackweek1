<?php
require_once 'session_config.php';   // CHANGED: require_once, so it never loads twice

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}