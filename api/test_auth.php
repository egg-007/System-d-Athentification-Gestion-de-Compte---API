<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$email = 'test' . rand() . '@test.com';

$request = Illuminate\Http\Request::create('/api/register', 'POST', [
    'name' => 'Test',
    'email' => $email,
    'password' => 'password123'
]);
$request->headers->set('Accept', 'application/json');
$kernel->handle($request);

$request = Illuminate\Http\Request::create('/api/login', 'POST', [
    'email' => $email,
    'password' => 'password123'
]);
$request->headers->set('Accept', 'application/json');
$response = $kernel->handle($request);
$data = json_decode($response->getContent(), true);
$token = $data['token'] ?? null;
echo "LOGIN TOKEN:\n";
echo $token . "\n";

$request = Illuminate\Http\Request::create('/api/refresh', 'POST');
$request->headers->set('Accept', 'application/json');
$request->headers->set('Authorization', 'Bearer ' . $token);
$response = $kernel->handle($request);
echo "REFRESH RESPONSE:\n";
echo $response->getStatusCode() . "\n";
echo $response->getContent() . "\n";
