<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$request = \Illuminate\Http\Request::create('/', 'GET');
$kernel->handle($request);

$soa = \App\Models\StatementOfAccount::first();
echo "SOA Status: " . $soa->status . "\n";
echo "Sent At: " . ($soa->sent_at ? $soa->sent_at->format('Y-m-d H:i:s') : 'Not sent') . "\n";
