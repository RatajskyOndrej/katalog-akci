<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Pokud probíhá údržba, zobrazí se příslušná stránka.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

// Předáme HTTP požadavek Laravelu.
(require_once __DIR__.'/../bootstrap/app.php')->handleRequest(Request::capture());
