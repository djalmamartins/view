<?php
require __DIR__.'/../vendor/autoload.php';
use MovesCode\View\Engine;
$view=(new Engine(__DIR__.'/views'))->share('appName','MovesOS');
echo $view->render('home',['title'=>'Dashboard']);

