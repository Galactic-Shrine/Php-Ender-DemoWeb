<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';

use App\Kernel;
use GalacticShrine\Ender\HttpFoundation\Request;

(new Kernel(dirname(__DIR__)))->Handle(Request::FromGlobals())->Send();
