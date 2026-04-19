<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables')->bootstrap($app);
$app->make('Illuminate\Foundation\Bootstrap\RegisterProviders')->bootstrap($app);
$app->make('Illuminate\Foundation\Bootstrap\BootProviders')->bootstrap($app);

$soa = \App\Models\StatementOfAccount::first();
if ($soa) {
    echo "SOA ID: " . $soa->id . "\n";
    echo "User: " . $soa->user->name . "\n";
    echo "Period: " . $soa->billing_period . "\n";
    echo "Status: " . $soa->status . "\n";
} else {
    echo "No SOA found\n";
}
