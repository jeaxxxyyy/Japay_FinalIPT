<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$request = \Illuminate\Http\Request::create('/', 'GET');
$kernel->handle($request);

echo "===== MAIL CONFIGURATION DIAGNOSTIC =====\n\n";

$config = config('mail');
echo "Mail Mailer: " . $config['default'] . "\n";
echo "SMTP Config:\n";
$smtp = config('mail.mailers.smtp');
foreach ($smtp as $key => $value) {
    if (is_array($value)) {
        echo "  $key: [array]\n";
    } else {
        echo "  $key: " . $value . "\n";
    }
}

echo "\nFrom Config:\n";
echo "  Address: " . config('mail.from.address') . "\n";
echo "  Name: " . config('mail.from.name') . "\n";

echo "\n===== ENV FILE CONTENTS =====\n";
$envFile = file_get_contents('.env');
$lines = explode("\n", $envFile);
foreach ($lines as $line) {
    if (strpos($line, 'MAIL_') === 0 || strpos($line, 'QUEUE_') === 0) {
        echo $line . "\n";
    }
}

echo "\n===== QUEUE INFO =====\n";
echo "Queue Connection: " . config('queue.default') . "\n";
echo "Database Queue Table: " . config('queue.connections.database.table') . "\n";

echo "\n===== CHECKING JOBS TABLE =====\n";
try {
    $jobCount = DB::table('jobs')->count();
    echo "Jobs in queue: " . $jobCount . "\n";
} catch (\Exception $e) {
    echo "Error checking jobs table: " . $e->getMessage() . "\n";
}
