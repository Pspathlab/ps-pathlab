<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/');
$response = $kernel->handle($request);
file_put_contents('test_home.html', $response->getContent());
echo "Done";
