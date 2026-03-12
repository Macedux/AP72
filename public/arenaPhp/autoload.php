<?php

spl_autoload_register(function ($class) {
    $file = __DIR__ . "/clases/" . $class . ".php"; 
    if (file_exists($file)) {                       
        require_once $file;
    }
});
