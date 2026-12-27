<?php
require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);

$blade->share('username', $_SESSION['username'] ?? null);