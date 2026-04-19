<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class TestController extends Controller
{
    public function test()
    {
        \Log::info('TestController::test called');
        $response = Inertia::render('Test', [
            'message' => 'Hello World',
        ]);
        \Log::info('Inertia response created');
        return $response;
    }
}
