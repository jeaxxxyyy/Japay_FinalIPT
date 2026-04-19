<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;

try {
    echo "Creating test product...\n";
    $product = Product::create([
        'name' => 'Test Lipstick',
        'description' => 'Beautiful red lipstick',
        'price' => 299.99,
        'quantity' => 50,
        'sku' => 'TEST-001'
    ]);
    echo "✓ Product created with ID: {$product->id}\n";

    echo "\nTesting product retrieval with relationships...\n";
    $products = Product::with(['primaryImage', 'images'])->paginate(10);
    echo "✓ Retrieved products: " . count($products->items()) . "\n";

    echo "\nTesting JSON serialization...\n";
    $json = json_encode($products);
    echo "✓ JSON length: " . strlen($json) . " bytes\n";

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "✗ JSON error: " . json_last_error_msg() . "\n";
    } else {
        echo "✓ JSON serialization successful\n";
    }
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
