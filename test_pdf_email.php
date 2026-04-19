<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$request = \Illuminate\Http\Request::create('/', 'GET');
$kernel->handle($request);

// Test 1: Check if SOA exists
$soa = \App\Models\StatementOfAccount::first();
if ($soa) {
    echo "✓ SOA found: ID {$soa->id} for user {$soa->user->name}\n";

    // Test 2: Try to generate PDF
    try {
        $user = $soa->user;
        $orders = $soa->orders()->get();
        $billingPeriod = $soa->billing_period;

        $html = view('soa-pdf', [
            'soa' => $soa,
            'user' => $user,
            'orders' => $orders,
            'billingPeriod' => $billingPeriod,
        ])->render();

        $pdf = \PDF::loadHTML($html);
        echo "✓ PDF generated successfully\n";
        echo "  Filename would be: SOA_" . str_replace(' ', '_', $user->name) . "_" . str_replace(' ', '_', $billingPeriod) . ".pdf\n";

    } catch (\Exception $e) {
        echo "✗ PDF generation failed: " . $e->getMessage() . "\n";
    }

    // Test 3: Check email config
    $mailConfig = config('mail');
    echo "\n✓ Mail Configuration:\n";
    echo "  Mailer: " . $mailConfig['default'] . "\n";
    echo "  Host: " . config('mail.mailers.smtp.host') . "\n";
    echo "  Port: " . config('mail.mailers.smtp.port') . "\n";
    echo "  Encryption: " . config('mail.mailers.smtp.scheme') . "\n";

} else {
    echo "✗ No SOA found in database\n";
    echo "  Run: php artisan migrate && php artisan seed\n";
}
