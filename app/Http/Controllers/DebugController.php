<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class DebugController extends Controller
{
    public function testJson()
    {
        return response()->json([
            'message' => 'Hello World',
            'timestamp' => now(),
        ]);
    }

    public function testHtml()
    {
        return response()->view('test', [
            'message' => 'Hello from Blade',
        ]);
    }
}
