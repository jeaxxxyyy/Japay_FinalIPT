<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$request = \Illuminate\Http\Request::create('/', 'GET');
$kernel->handle($request);

echo "===== TESTING EMAIL JOB =====\n\n";

$soa = \App\Models\StatementOfAccount::first();

if (!$soa) {
    echo "❌ No Statement of Account found\n";
    exit(1);
}

echo "📋 SOA: " . $soa->id . " - " . $soa->user->name . " <" . $soa->user->email . ">\n\n";

// Dispatch the job
echo "📤 Queuing email job...\n";
try {
    \App\Jobs\SendStatementOfAccountJob::dispatch($soa->user, $soa);
    echo "✅ Job dispatched successfully\n\n";

    // Check queue
    $jobCount = DB::table('jobs')->count();
    echo "📊 Jobs in queue: " . $jobCount . "\n";
    echo "⏳ Watch queue worker terminal for job processing...\n";

} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
