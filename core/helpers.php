<?php

require 'config.php';
require 'vendor/autoload.php';  // Autoload Composer packages

use eftec\bladeone\BladeOne;

function view($name, $data = []) {
    $views = BASE_PATH . '/views';
    $cache = BASE_PATH . '/cache';
    $blade = new BladeOne($views, $cache, BladeOne::MODE_SLOW);

    try {        
        // Output the rendered template
        echo $blade->run($name, $data);
    } catch (Exception $e) {
        throw new Exception("View [{$name}] rendering failed: " . $e->getMessage());
    }
}

function redirect($url) {
    header("Location: $url");
    exit;
}